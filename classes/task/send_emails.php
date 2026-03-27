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
 * Scheduled task to send queued emails.
 *
 * @package    local_bbcomailing
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_bbcomailing\task;

/**
 * Scheduled task class for sending queued emails.
 *
 * @package    local_bbcomailing
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class send_emails extends \core\task\scheduled_task {
    /**
     * Get the name of this task.
     *
     * @return string Task name.
     */
    public function get_name() {
        return get_string('send_emailstask', 'local_bbcomailing');
    }

    /**
     * Execute the task.
     */
    public function execute() {
        $count = \local_bbcomailing\manager::process_queue();
        mtrace("BbCo mailing: $count emails processed.");
    }
}
