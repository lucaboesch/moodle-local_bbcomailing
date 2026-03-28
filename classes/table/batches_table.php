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
 * Batches table for BbCo mailing.
 *
 * @package    local_bbcomailing
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_bbcomailing\table;

use core\output\html_writer;
use core\url as moodle_url;
use core_table\sql_table;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/tablelib.php');

/**
 * Table to display batch summaries with pagination and sorting.
 *
 * @package    local_bbcomailing
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class batches_table extends sql_table {
    /**
     * Constructor.
     *
     * @param moodle_url $baseurl The base URL for the table.
     */
    public function __construct(moodle_url $baseurl) {
        parent::__construct('local_bbcomailing_batches');

        $columns = [
            'batchcode',
            'tplid',
            'timecreated',
            'total',
            'sent',
            'viewed',
            'failed',
            'pending',
            'cancelled',
            'unsubscribed',
            'suppressed',
            'actions',
        ];

        $headers = [
            get_string('batch', 'local_bbcomailing'),
            get_string('templateused', 'local_bbcomailing'),
            get_string('timecreated', 'local_bbcomailing'),
            get_string('totalrecords', 'local_bbcomailing'),
            get_string('totalsent', 'local_bbcomailing'),
            get_string('totalviewed', 'local_bbcomailing'),
            get_string('totalfailed', 'local_bbcomailing'),
            get_string('totalpending', 'local_bbcomailing'),
            get_string('totalcancelled', 'local_bbcomailing'),
            get_string('totalunsubscribed', 'local_bbcomailing'),
            get_string('totalsuppressed', 'local_bbcomailing'),
            get_string('actions', 'local_bbcomailing'),
        ];

        $this->define_columns($columns);
        $this->define_headers($headers);
        $this->define_baseurl($baseurl);

        $this->sortable(true, 'timecreated', SORT_DESC);
        $this->no_sorting('actions');

        $this->set_attribute('class', 'generaltable');

        $fields = "batchcode, tplid,
                   MIN(timecreated) AS timecreated,
                   COUNT(*) AS total,
                   SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) AS pending,
                   SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS sent,
                   SUM(CASE WHEN viewtime IS NOT NULL THEN 1 ELSE 0 END) AS viewed,
                   SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) AS failed,
                   SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) AS cancelled,
                   SUM(CASE WHEN status = 4 THEN 1 ELSE 0 END) AS unsubscribed,
                   SUM(CASE WHEN status = 5 THEN 1 ELSE 0 END) AS suppressed";

        $from = "{local_bbcomailing_send}";
        $where = "1 = 1";

        $this->set_sql($fields, $from, $where);
        $this->set_count_sql("SELECT COUNT(DISTINCT batchcode) FROM {local_bbcomailing_send}");
    }

    /**
     * Override query_db to add GROUP BY to the query.
     *
     * @param int $pagesize Number of records per page.
     * @param bool $useinitialsbar Whether to use the initials bar.
     */
    public function query_db($pagesize, $useinitialsbar = true) {
        global $DB;

        if (!$this->is_downloading()) {
            $this->pagesize($pagesize, $DB->count_records_sql(
                "SELECT COUNT(DISTINCT batchcode) FROM {local_bbcomailing_send}"
            ));
        }

        $sort = $this->get_sql_sort();
        $sort = $sort ? "ORDER BY $sort" : "ORDER BY timecreated DESC";

        $sql = "SELECT {$this->sql->fields}
                  FROM {$this->sql->from}
                 WHERE {$this->sql->where}
              GROUP BY batchcode, tplid
                 $sort";

        if (!$this->is_downloading()) {
            $this->rawdata = $DB->get_records_sql(
                $sql,
                $this->sql->params,
                $this->get_page_start(),
                $this->get_page_size()
            );
        } else {
            $this->rawdata = $DB->get_records_sql($sql, $this->sql->params);
        }
    }

    /**
     * Format the batchcode column.
     *
     * @param \stdClass $row The row data.
     * @return string
     */
    public function col_batchcode($row) {
        $viewurl = new moodle_url('/local/bbcomailing/batch.php', ['batchcode' => $row->batchcode]);
        return html_writer::link($viewurl, substr($row->batchcode, 0, 8) . '...');
    }

    /**
     * Format the template column.
     *
     * @param \stdClass $row The row data.
     * @return string
     */
    public function col_tplid($row) {
        $tpl = \local_bbcomailing\manager::get_template($row->tplid);
        return $tpl ? s($tpl->name) : '-';
    }

    /**
     * Format the timecreated column.
     *
     * @param \stdClass $row The row data.
     * @return string
     */
    public function col_timecreated($row) {
        return userdate($row->timecreated);
    }

    /**
     * Format the actions column.
     *
     * @param \stdClass $row The row data.
     * @return string
     */
    public function col_actions($row) {
        $viewurl = new moodle_url('/local/bbcomailing/batch.php', ['batchcode' => $row->batchcode]);
        $actions = html_writer::link($viewurl, get_string('view', 'local_bbcomailing'));

        if ($row->pending > 0) {
            $cancelurl = new moodle_url(
                '/local/bbcomailing/index.php',
                ['cancel' => $row->batchcode, 'sesskey' => sesskey()]
            );
            $actions .= ' | ';
            $actions .= html_writer::link(
                $cancelurl,
                get_string('cancelbatch', 'local_bbcomailing'),
                ['onclick' => 'return confirm("' . get_string('cancelbatch_confirm', 'local_bbcomailing') . '")']
            );
        }

        return $actions;
    }
}
