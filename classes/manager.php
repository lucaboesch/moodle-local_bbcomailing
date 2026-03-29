<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Manager class for BbCo mailing
 *
 * @package    local_bbcomailing
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_bbcomailing;

use core\output\tabobject;
use core\url as moodle_url;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/lib/filelib.php');

/**
 * Manager class with core business logic for the BbCo mailing plugin.
 *
 * @package    local_bbcomailing
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class manager {
    /** @var array Cache of loaded templates, keyed by id. */
    private static array $tplcache = [];

    /** @var int Status pending. */
    const STATUS_PENDING = 0;

    /** @var int Status sent. */
    const STATUS_SENT = 1;

    /** @var int Status failed. */
    const STATUS_FAILED = 2;

    /** @var int Status cancelled. */
    const STATUS_CANCELLED = 3;

    /** @var int Status unsubscribed. */
    const STATUS_UNSUBSCRIBED = 4;

    /** @var int Status suppressed due to bounce history. */
    const STATUS_SUPPRESSED = 5;

    /**
     * Save (insert or update) a template.
     *
     * @param \stdClass $data Template data with subject, html, and optionally id.
     * @return int The template id.
     */
    public static function save_template(\stdClass $data): int {
        global $DB, $USER;

        $now = time();

        if (!empty($data->id)) {
            $data->timemodified = $now;
            $DB->update_record('local_bbcomailing_tpl', $data);
            return $data->id;
        }

        $data->userid = $USER->id;
        $data->timecreated = $now;
        $data->timemodified = $now;
        return $DB->insert_record('local_bbcomailing_tpl', $data);
    }

    /**
     * Get a template by id.
     *
     * @param int $id Template id.
     * @return \stdClass|null The template record or null.
     */
    public static function get_template(int $id): ?\stdClass {
        global $DB;

        $record = $DB->get_record('local_bbcomailing_tpl', ['id' => $id]);
        return $record ?: null;
    }

    /**
     * Get all templates ordered by timemodified DESC.
     *
     * @return array Array of template records.
     */
    public static function get_templates(): array {
        global $DB;

        return $DB->get_records('local_bbcomailing_tpl', null, 'timemodified DESC');
    }

    /**
     * Copy (duplicate) a template and its associated files.
     *
     * @param int $id Source template id.
     * @return int The new template id.
     */
    public static function copy_template(int $id): int {
        global $DB, $USER;

        $source = self::get_template($id);
        if (!$source) {
            throw new \moodle_exception('invalidrecord', 'error', '', 'local_bbcomailing_tpl');
        }

        $now = time();
        $newrecord = clone $source;
        unset($newrecord->id);
        $newrecord->name = $source->name . ' (' . get_string('copy', 'moodle') . ')';
        $newrecord->userid = $USER->id;
        $newrecord->timecreated = $now;
        $newrecord->timemodified = $now;

        $newid = $DB->insert_record('local_bbcomailing_tpl', $newrecord);

        // Copy associated files from the templatehtml file area.
        $context = \context_system::instance();
        $fs = get_file_storage();
        $files = $fs->get_area_files($context->id, 'local_bbcomailing', 'templatehtml', $id);
        foreach ($files as $file) {
            $newfilerecord = [
                'contextid' => $context->id,
                'component' => 'local_bbcomailing',
                'filearea' => 'templatehtml',
                'itemid' => $newid,
                'filepath' => $file->get_filepath(),
                'filename' => $file->get_filename(),
            ];
            $fs->create_file_from_storedfile($newfilerecord, $file);
        }

        return $newid;
    }

    /**
     * Delete a template and its associated files.
     *
     * @param int $id Template id.
     * @return bool True on success.
     */
    public static function delete_template(int $id): bool {
        global $DB;

        // Cancel pending sends associated with this template.
        $DB->set_field_select(
            'local_bbcomailing_send',
            'status',
            self::STATUS_CANCELLED,
            'tplid = :tplid AND status = :pending',
            ['tplid' => $id, 'pending' => self::STATUS_PENDING]
        );

        $context = \context_system::instance();
        $fs = get_file_storage();
        $fs->delete_area_files($context->id, 'local_bbcomailing', 'templatehtml', $id);

        return $DB->delete_records('local_bbcomailing_tpl', ['id' => $id]);
    }

    /**
     * Parse recipients text into structured records.
     *
     * @param string $data The raw text with recipient data.
     * @param string $separator Column separator (empty = email only per line).
     * @return array ['records' => [...], 'errors' => [...], 'headers' => [...]]
     */
    public static function parse_recipients(string $data, string $separator): array {
        $records = [];
        $errors = [];
        $headers = [];

        $lines = preg_split('/\r\n|\r|\n/', trim($data));

        if (empty($lines) || (count($lines) === 1 && trim($lines[0]) === '')) {
            $errors[] = get_string('error_norecipients', 'local_bbcomailing');
            return ['records' => $records, 'errors' => $errors, 'headers' => $headers];
        }

        if (empty($separator)) {
            // Each line is just an email.
            foreach ($lines as $linenum => $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                if (strlen($line) > 1024) {
                    $errors[] = get_string('error_rowtoolong', 'local_bbcomailing', $linenum + 1);
                    continue;
                }
                if (!validate_email($line)) {
                    $errors[] = get_string('error_invalidemail', 'local_bbcomailing', ['line' => $linenum + 1, 'email' => $line]);
                    continue;
                }
                $records[] = ['email' => $line, 'fields' => []];
            }
        } else {
            // First line is headers.
            $headerline = trim(array_shift($lines));
            if (strlen($headerline) > 1024) {
                $errors[] = get_string('error_rowtoolong', 'local_bbcomailing', 1);
                return ['records' => $records, 'errors' => $errors, 'headers' => $headers];
            }

            $headers = array_map('trim', explode($separator, $headerline));
            $emailcol = array_search('email', array_map('strtolower', $headers));

            if ($emailcol === false) {
                $errors[] = get_string('error_noemailcolumn', 'local_bbcomailing');
                return ['records' => $records, 'errors' => $errors, 'headers' => $headers];
            }

            $colcount = count($headers);

            foreach ($lines as $linenum => $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }

                $actualline = $linenum + 2; // Plus 2 because header was line 1, and $linenum is 0-based.

                if (strlen($line) > 1024) {
                    $errors[] = get_string('error_rowtoolong', 'local_bbcomailing', $actualline);
                    continue;
                }

                $cols = explode($separator, $line);

                if (count($cols) !== $colcount) {
                    $errors[] = get_string(
                        'error_columncount',
                        'local_bbcomailing',
                        ['line' => $actualline, 'expected' => $colcount, 'got' => count($cols)]
                    );
                    continue;
                }

                $cols = array_map('trim', $cols);
                $email = $cols[$emailcol];

                if (!validate_email($email)) {
                    $errors[] = get_string(
                        'error_invalidemail',
                        'local_bbcomailing',
                        ['line' => $actualline, 'email' => $email]
                    );
                    continue;
                }

                $fields = [];
                foreach ($headers as $i => $header) {
                    if ($i === $emailcol) {
                        continue;
                    }
                    $fields[$header] = $cols[$i];
                }

                $records[] = ['email' => $email, 'fields' => $fields];
            }
        }

        // Check maximum recipients limit.
        $maxrecipients = (int) get_config('local_bbcomailing', 'maxrecipients');
        if ($maxrecipients > 0 && count($records) > $maxrecipients) {
            $errors[] = get_string('error_toomanyrecipients', 'local_bbcomailing', $maxrecipients);
        }

        // If any errors, discard all records (requirement: no data loaded on any error).
        if (!empty($errors)) {
            $records = [];
        }

        return ['records' => $records, 'errors' => $errors, 'headers' => $headers];
    }

    /**
     * Queue send records in the database.
     *
     * @param int $tplid Template id.
     * @param array $records Array of ['email' => ..., 'fields' => [...]] records.
     * @return array ['batchcode' => string, 'queued' => int, 'skipped' => int]
     */
    public static function queue_sends(int $tplid, array $records): array {
        global $DB;

        $batchcode = bin2hex(random_bytes(10));
        $now = time();
        $skipped = 0;

        $emails = array_column($records, 'email');
        $availablemails = self::emails_availables($emails);

        $tosend = [];
        foreach ($records as $record) {
            // Skip unsubscribed or suppressed emails at queue time.
            if (!in_array($record['email'], $availablemails)) {
                $skipped++;
                continue;
            }

            $send = new \stdClass();
            $send->tplid = $tplid;
            $send->batchcode = $batchcode;
            $send->email = $record['email'];
            $send->fields = json_encode($record['fields']);
            $send->code = bin2hex(random_bytes(16));
            $send->status = self::STATUS_PENDING;
            $send->timecreated = $now;
            $send->sendtime = 0;

            // Look up the Moodle user by email.
            $user = $DB->get_record('user', ['email' => $record['email']], 'id', IGNORE_MULTIPLE);
            $send->userid = $user ? $user->id : 0;

            $tosend[] = $send;
        }

        if (!empty($tosend)) {
            $DB->insert_records('local_bbcomailing_send', $tosend);
        }

        return [
            'batchcode' => $batchcode,
            'queued' => count($records) - $skipped,
            'skipped' => $skipped,
        ];
    }

    /**
     * Process the email queue (called by scheduled task).
     */
    public static function process_queue(): int {
        global $DB;

        $batchsize = (int) get_config('local_bbcomailing', 'batchsize');
        if ($batchsize <= 0) {
            $batchsize = 50;
        }

        $senddelay = (int) get_config('local_bbcomailing', 'senddelay');
        if ($senddelay <= 0) {
            $senddelay = 30;
        }

        $cutoff = time() - ($senddelay * 60);

        $sends = $DB->get_records_select(
            'local_bbcomailing_send',
            'status = :status AND timecreated <= :cutoff',
            ['status' => self::STATUS_PENDING, 'cutoff' => $cutoff],
            'timecreated ASC, id ASC',
            '*',
            0,
            $batchsize
        );

        $emailthrottle = (int) get_config('local_bbcomailing', 'emailthrottle');
        if ($emailthrottle < 0) {
            $emailthrottle = 1;
        }

        $count = count($sends);
        self::$tplcache = [];
        $i = 0;
        foreach ($sends as $send) {
            self::send_single_email($send);
            $i++;
            if ($emailthrottle > 0 && $i < $count) {
                sleep($emailthrottle);
            }
        }

        return $count;
    }

    /**
     * Send a single email.
     *
     * @param \stdClass $send The send record.
     */
    private static function send_single_email(\stdClass $send): void {
        global $CFG, $DB;

        // Check unsubscribe at send time (may have unsubscribed after queuing).
        if (self::is_unsubscribed($send->email)) {
            $DB->update_record('local_bbcomailing_send', (object) [
                'id' => $send->id,
                'status' => self::STATUS_CANCELLED,
                'sendtime' => time(),
            ]);
            return;
        }

        // Check suppression at send time (may have been suppressed after queuing).
        if (self::is_suppressed($send->email)) {
            $DB->update_record('local_bbcomailing_send', (object) [
                'id' => $send->id,
                'status' => self::STATUS_SUPPRESSED,
                'sendtime' => time(),
            ]);
            return;
        }

        if (!isset(self::$tplcache[$send->tplid])) {
            self::$tplcache[$send->tplid] = $DB->get_record('local_bbcomailing_tpl', ['id' => $send->tplid]) ?: false;
        }
        $template = self::$tplcache[$send->tplid];
        if (!$template) {
            $DB->update_record('local_bbcomailing_send', (object) [
                'id' => $send->id,
                'status' => self::STATUS_FAILED,
                'sendtime' => time(),
            ]);
            return;
        }

        $subject = $template->subject;
        $context = \context_system::instance();

        // Convert @@PLUGINFILE@@ to absolute URLs for email delivery.
        $html = \file_rewrite_pluginfile_urls(
            $template->html,
            'pluginfile.php',
            $context->id,
            'local_bbcomailing',
            'templatehtml',
            $send->tplid
        );

        // Replace wildcards from fields.
        $fields = json_decode($send->fields, true);
        if (is_array($fields)) {
            foreach ($fields as $key => $value) {
                $subject = str_replace('{' . $key . '}', $value, $subject);
                $html = str_replace('{' . $key . '}', s($value), $html);
            }
        }

        // Add unsubscribe link and tracking pixel before </body>.
        $unsubscribeurl = $CFG->wwwroot . '/local/bbcomailing/unsubscribe.php?code=' . $send->code;
        $unsubscribelink = '<div style="text-align:center;font-size:12px;color:#999;margin-top:20px;padding:10px;">'
            . '<a href="' . $unsubscribeurl . '" style="color:#999;">'
            . get_string('unsubscribe', 'local_bbcomailing') . '</a></div>';
        $trackingpixel = '<img src="' . $CFG->wwwroot . '/local/bbcomailing/trace.php?code=' . $send->code .
            '" width="1" height="1" alt="" style="display:none" />';
        $footer = $unsubscribelink . $trackingpixel;

        if (stripos($html, '</body>') !== false) {
            $html = str_ireplace('</body>', $footer . '</body>', $html);
        } else {
            $html .= $footer;
        }

        // Determine the recipient user.
        $noreply = \core\user::get_noreply_user();

        $sendername = get_config('local_bbcomailing', 'sendername');
        if (!empty($sendername)) {
            $noreply->firstname = $sendername;
        }

        $user = null;

        if (!empty($send->userid) && $send->userid > 0) {
            $user = $DB->get_record('user', ['id' => $send->userid]);
            if ($user && $user->deleted) {
                $user = null;
            }
        }

        if (!$user) {
            $user = new \stdClass();
            $user->id = -1 * $send->id;
            $user->email = $send->email;
            $user->deleted = 0;
            $user->suspended = 0;
            $user->auth = 'manual';
            $user->firstaccess = 0;
            $user->mailformat = 1;
            $user->firstname = '';
            $user->lastname = '';
            $user->firstnamephonetic = '';
            $user->lastnamephonetic = '';
            $user->middlename = '';
            $user->alternatename = '';
            $user->username = $send->email;
            $user->maildisplay = 1;
            $user->emailstop = 0;
        }

        $plaintext = html_to_text($html);

        // Add bulk email headers required by Gmail/Yahoo since Feb 2024 for high-volume senders.
        $noreply->customheaders = [
            'Precedence: bulk',
            'X-Auto-Response-Suppress: OOF, AutoReply',
            'List-Unsubscribe: <' . $unsubscribeurl . '>',
            'List-Unsubscribe-Post: List-Unsubscribe=One-Click',
        ];

        $result = email_to_user($user, $noreply, $subject, $plaintext, $html);

        $update = new \stdClass();
        $update->id = $send->id;
        $update->sendtime = time();
        $update->status = $result ? self::STATUS_SENT : self::STATUS_FAILED;
        $DB->update_record('local_bbcomailing_send', $update);

        // Track bounces: record failure or clear on success.
        if ($result) {
            self::clear_bounces($send->email);
        } else {
            self::record_bounce($send->email);
        }
    }

    /**
     * Cancel all pending sends in a batch.
     *
     * @param string $batchcode The batch code.
     * @return int Number of affected rows.
     */
    public static function cancel_batch(string $batchcode): int {
        global $DB;

        $count = $DB->count_records('local_bbcomailing_send', [
            'batchcode' => $batchcode,
            'status' => self::STATUS_PENDING,
        ]);

        if ($count > 0) {
            $DB->set_field_select(
                'local_bbcomailing_send',
                'status',
                self::STATUS_CANCELLED,
                'batchcode = :batchcode AND status = :pending',
                [
                    'batchcode' => $batchcode,
                    'pending' => self::STATUS_PENDING,
                ]
            );
        }

        return $count;
    }

    /**
     * Get a summary of all batches.
     *
     * @return array Array of batch summary records.
     */
    public static function get_batches(): array {
        global $DB;

        $sql = "SELECT batchcode, tplid,
                       MIN(timecreated) AS timecreated,
                       COUNT(*) AS total,
                       SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) AS pending,
                       SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS sent,
                       SUM(CASE WHEN viewtime IS NOT NULL THEN 1 ELSE 0 END) AS viewed,
                       SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) AS failed,
                       SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) AS cancelled,
                       SUM(CASE WHEN status = 4 THEN 1 ELSE 0 END) AS unsubscribed,
                       SUM(CASE WHEN status = 5 THEN 1 ELSE 0 END) AS suppressed
                  FROM {local_bbcomailing_send}
              GROUP BY batchcode, tplid
              ORDER BY timecreated DESC";

        return $DB->get_records_sql($sql);
    }

    /**
     * Get all sends for a specific batch.
     *
     * @param string $batchcode The batch code.
     * @return array Array of send records.
     */
    public static function get_batch_sends(string $batchcode): array {
        global $DB;

        return $DB->get_records('local_bbcomailing_send', ['batchcode' => $batchcode], 'id ASC');
    }

    /**
     * Generate a preview of a template with sample data.
     *
     * @param int $tplid Template id.
     * @param array $fields Associative array of field name => value pairs.
     * @return string The rendered HTML.
     */
    public static function get_preview(int $tplid, array $fields): string {
        $template = self::get_template($tplid);
        if (!$template) {
            return '';
        }

        $context = \context_system::instance();
        $html = \file_rewrite_pluginfile_urls(
            $template->html,
            'pluginfile.php',
            $context->id,
            'local_bbcomailing',
            'templatehtml',
            $tplid
        );

        foreach ($fields as $key => $value) {
            $html = str_replace('{' . $key . '}', $value, $html);
        }

        return $html;
    }

    /**
     * Sanitize HTML for email delivery.
     *
     * Restricts to tags/attributes universally supported by email clients
     * (Gmail, Outlook, Apple Mail, Yahoo).
     *
     * @param string $html Raw HTML content.
     * @return string Sanitized HTML.
     */
    public static function sanitize_email_html(string $html): string {
        global $CFG;

        require_once($CFG->libdir . '/htmlpurifier/HTMLPurifier.safe-includes.php');

        $config = \HTMLPurifier_Config::createDefault();

        $cachedir = "$CFG->localcachedir/htmlpurifier";
        if (!file_exists($cachedir)) {
            make_localcache_directory('htmlpurifier', false);
        }
        $config->set('Cache.SerializerPath', $cachedir);
        $config->set('Core.Encoding', 'UTF-8');
        $config->set('HTML.Doctype', 'HTML 4.01 Transitional');

        // Whitelist: only tags/attributes supported by major email clients.
        $config->set(
            'HTML.Allowed',
            'div[style|class|align],p[style|class|align],br,' .
            'h1[style|class|align],h2[style|class|align],h3[style|class|align],' .
            'h4[style|class|align],h5[style|class|align],h6[style|class|align],' .
            'blockquote[style|class],pre[style|class],hr[style],' .
            'table[style|class|width|height|role|cellpadding|cellspacing|border|align|bgcolor],' .
            'thead,tbody,tfoot,' .
            'tr[style|class|bgcolor|align|valign],' .
            'td[style|class|width|height|colspan|rowspan|align|valign|bgcolor],' .
            'th[style|class|width|height|colspan|rowspan|align|valign|bgcolor],' .
            'span[style|class],a[href|style|class|title|target],' .
            'strong,b,em,i,u,s,strike,sub,sup,small,big,' .
            'img[src|alt|width|height|style|class|border],' .
            'ul[style|class],ol[style|class|type|start],li[style|class],' .
            'center'
        );

        // Whitelist: only CSS properties supported by email clients.
        $config->set(
            'CSS.AllowedProperties',
            'color,background-color,background,background-image,background-repeat,' .
            'background-position,background-size,' .
            'font-family,font-size,font-weight,font-style,' .
            'text-decoration,text-align,line-height,letter-spacing,' .
            'width,max-width,height,min-height,' .
            'margin,margin-top,margin-right,margin-bottom,margin-left,' .
            'padding,padding-top,padding-right,padding-bottom,padding-left,' .
            'border,border-top,border-right,border-bottom,border-left,' .
            'border-color,border-width,border-style,border-collapse,border-spacing,' .
            'vertical-align,list-style-type,white-space'
        );

        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);
        $config->set('Attr.EnableID', false);
        $config->set('HTML.TargetBlank', true);
        $config->set('AutoFormat.RemoveEmpty', false);

        // Register email-specific HTML attributes not in HTMLPurifier's default schema.
        $config->set('HTML.DefinitionID', 'bbcomailing-email');
        $config->set('HTML.DefinitionRev', 4);
        if ($def = $config->maybeGetRawHTMLDefinition()) {
            $def->addAttribute('table', 'role', 'Enum#presentation');
            $def->addAttribute('table', 'height', 'Length');
        }

        $purifier = new \HTMLPurifier($config);
        return $purifier->purify($html);
    }

    /**
     * Render navigation tabs for the plugin pages.
     *
     * @param string $selected The selected tab id ('manage' or 'send').
     * @return string HTML for the tabs.
     */
    public static function render_tabs(string $selected): string {
        global $OUTPUT;

        $tabs = [];
        $tabs[] = new tabobject(
            'manage',
            new moodle_url('/local/bbcomailing/index.php'),
            get_string('manage', 'local_bbcomailing')
        );
        $tabs[] = new tabobject(
            'templates',
            new moodle_url('/local/bbcomailing/templates.php'),
            get_string('templates', 'local_bbcomailing')
        );
        $tabs[] = new tabobject(
            'send',
            new moodle_url('/local/bbcomailing/send.php'),
            get_string('sendmails', 'local_bbcomailing')
        );

        return $OUTPUT->tabtree($tabs, $selected);
    }

    /**
     * Process an unsubscribe request by code.
     *
     * Cancels all pending emails for the same email address and marks
     * the referenced send record as unsubscribed.
     *
     * @param string $code The unique send code.
     * @return bool True if the unsubscribe was processed, false if the code was not found.
     */
    public static function unsubscribe(string $code): bool {
        global $DB;

        $record = $DB->get_record('local_bbcomailing_send', ['code' => $code]);
        if (!$record) {
            return false;
        }

        // Add to the unsubscribe table (ignore if already there).
        if (!$DB->record_exists('local_bbcomailing_unsub', ['email' => $record->email])) {
            $DB->insert_record('local_bbcomailing_unsub', (object) [
                'email' => $record->email,
                'timecreated' => time(),
            ]);
        }

        // Cancel all pending emails for this address.
        $DB->set_field_select(
            'local_bbcomailing_send',
            'status',
            self::STATUS_CANCELLED,
            'email = ? AND status = ?',
            [$record->email, self::STATUS_PENDING]
        );

        // Mark this record as unsubscribed.
        $DB->update_record('local_bbcomailing_send', (object) [
            'id' => $record->id,
            'status' => self::STATUS_UNSUBSCRIBED,
        ]);

        return true;
    }

    /**
     * Check if an email address is unsubscribed.
     *
     * @param string $email The email address.
     * @return bool True if the email is in the unsubscribe list.
     */
    public static function is_unsubscribed(string $email): bool {
        global $DB;

        return $DB->record_exists('local_bbcomailing_unsub', ['email' => $email]);
    }

    /**
     * Check if an email address is suppressed due to bounce history.
     *
     * @param string $email The email address.
     * @return bool True if the email is suppressed.
     */
    public static function is_suppressed(string $email): bool {
        global $DB;

        return $DB->record_exists('local_bbcomailing_bounce', ['email' => $email, 'suppressed' => 1]);
    }

    /**
     * Record a send failure (bounce) for an email address.
     *
     * Increments the consecutive failure counter. If the counter reaches the
     * configured threshold, the address is marked as suppressed.
     *
     * @param string $email The email address.
     */
    public static function record_bounce(string $email): void {
        global $DB;

        $threshold = (int) get_config('local_bbcomailing', 'bouncethreshold');
        if ($threshold <= 0) {
            // Bounce suppression disabled.
            return;
        }

        $now = time();
        $record = $DB->get_record('local_bbcomailing_bounce', ['email' => $email]);

        if ($record) {
            $record->consecutivefails++;
            $record->timelastfail = $now;

            if ($record->consecutivefails >= $threshold && !$record->suppressed) {
                $record->suppressed = 1;
                $record->timesuppressed = $now;
            }

            $DB->update_record('local_bbcomailing_bounce', $record);
        } else {
            $record = new \stdClass();
            $record->email = $email;
            $record->consecutivefails = 1;
            $record->suppressed = ($threshold <= 1) ? 1 : 0;
            $record->timefirstfail = $now;
            $record->timelastfail = $now;
            $record->timesuppressed = ($threshold <= 1) ? $now : 0;

            $DB->insert_record('local_bbcomailing_bounce', $record);
        }
    }

    /**
     * Clear bounce history for an email address after a successful send.
     *
     * @param string $email The email address.
     */
    public static function clear_bounces(string $email): void {
        global $DB;

        $DB->delete_records('local_bbcomailing_bounce', ['email' => $email]);
    }

    /**
     * Filter an array of emails returning only those that are available
     * (not unsubscribed and not suppressed by bounce history).
     *
     * @param array $emails List of email addresses.
     * @return array Emails that are neither unsubscribed nor suppressed.
     */
    public static function emails_availables(array $emails): array {
        global $DB;

        $emails = array_unique($emails);

        if (empty($emails)) {
            return [];
        }

        [$insql1, $params1] = $DB->get_in_or_equal($emails, SQL_PARAMS_NAMED, 'unsub');
        [$insql2, $params2] = $DB->get_in_or_equal($emails, SQL_PARAMS_NAMED, 'bounce');

        $sql = "SELECT email FROM {local_bbcomailing_unsub} WHERE email $insql1
                UNION
                SELECT email FROM {local_bbcomailing_bounce} WHERE suppressed = 1 AND email $insql2";

        $excluded = array_flip($DB->get_fieldset_sql($sql, array_merge($params1, $params2)));

        return array_values(array_filter($emails, function ($email) use ($excluded) {
            return !isset($excluded[$email]);
        }));
    }
}
