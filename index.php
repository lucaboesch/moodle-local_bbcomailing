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

use core\url as moodle_url;
use core\context\system as context_system;

require(__DIR__ . '/../../config.php');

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

$table = new \local_bbcomailing\table\batches_table($PAGE->url);
$table->out(20, true);

echo $OUTPUT->footer();
