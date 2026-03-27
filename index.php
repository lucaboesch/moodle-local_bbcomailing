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
 * Batch overview.
 *
 * @package    local_bbcomailing
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use core\output\html_writer;
use core_table\output\html_table;
use core\url as moodle_url;
use core\context\system as context_system;

require_once('../../config.php');

require_login();
$context = context_system::instance();
require_capability('local/bbcomailing:manage', $context);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/bbcomailing/index.php'));
$PAGE->set_title(get_string('pluginname', 'local_bbcomailing'));
$PAGE->set_heading(get_string('pluginname', 'local_bbcomailing'));
$PAGE->set_pagelayout('admin');

// Handle batch cancellation.
$cancel = optional_param('cancel', '', PARAM_ALPHANUMEXT);
if ($cancel && confirm_sesskey()) {
    \local_bbcomailing\manager::cancel_batch($cancel);
    redirect($PAGE->url, get_string('batchcancelled', 'local_bbcomailing'));
}

echo $OUTPUT->header();

// Navigation tabs.
echo \local_bbcomailing\manager::render_tabs('manage');

// Batches table.
echo $OUTPUT->heading(get_string('batches', 'local_bbcomailing'), 3);
$batches = \local_bbcomailing\manager::get_batches();
if (empty($batches)) {
    echo html_writer::tag('p', get_string('nodata', 'local_bbcomailing'));
} else {
    $table = new html_table();
    $table->head = [
        get_string('batch', 'local_bbcomailing'),
        get_string('templateused', 'local_bbcomailing'),
        get_string('timecreated', 'local_bbcomailing'),
        get_string('totalrecords', 'local_bbcomailing'),
        get_string('totalsent', 'local_bbcomailing'),
        get_string('totalfailed', 'local_bbcomailing'),
        get_string('totalpending', 'local_bbcomailing'),
        get_string('totalcancelled', 'local_bbcomailing'),
        get_string('actions', 'local_bbcomailing'),
    ];
    $table->attributes['class'] = 'generaltable';
    foreach ($batches as $batch) {
        $tpl = \local_bbcomailing\manager::get_template($batch->tplid);
        $tplname = $tpl ? s($tpl->name) : '-';
        $viewurl = new moodle_url('/local/bbcomailing/batch.php', ['batchcode' => $batch->batchcode]);
        $actions = html_writer::link($viewurl, get_string('view', 'local_bbcomailing'));
        if ($batch->pending > 0) {
            $cancelurl = new moodle_url(
                '/local/bbcomailing/index.php',
                ['cancel' => $batch->batchcode, 'sesskey' => sesskey()]
            );
            $actions .= ' | ';
            $actions .= html_writer::link(
                $cancelurl,
                get_string('cancelbatch', 'local_bbcomailing'),
                ['onclick' => 'return confirm("' . get_string('cancelbatch_confirm', 'local_bbcomailing') . '")']
            );
        }
        $table->data[] = [
            html_writer::link($viewurl, substr($batch->batchcode, 0, 8) . '...'),
            $tplname,
            userdate($batch->timecreated),
            $batch->total,
            $batch->sent,
            $batch->failed,
            $batch->pending,
            $batch->cancelled,
            $actions,
        ];
    }
    echo html_writer::table($table);
}

echo $OUTPUT->footer();
