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
 * Send form for queueing emails.
 *
 * @package    local_bbcomailing
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_bbcomailing\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Form for selecting a template and entering recipients.
 *
 * @package    local_bbcomailing
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class send_form extends \moodleform {

    /**
     * Define the form fields.
     */
    protected function definition() {
        $mform = $this->_form;

        // Template selector - expects $this->_customdata['templates'] as [id => subject].
        $options = $this->_customdata['templates'] ?? [];

        $mform->addElement('select', 'tplid', get_string('template', 'local_bbcomailing'), $options);
        $mform->addRule('tplid', get_string('required'), 'required', null, 'client');

        // Separator selector.
        $separators = [
            '' => get_string('separator_none', 'local_bbcomailing'),
            ',' => get_string('separator_comma', 'local_bbcomailing'),
            ';' => get_string('separator_semicolon', 'local_bbcomailing'),
            "\t" => get_string('separator_tab', 'local_bbcomailing'),
            '|' => get_string('separator_pipe', 'local_bbcomailing'),
        ];
        $mform->addElement('select', 'separator', get_string('separator', 'local_bbcomailing'), $separators);

        // Recipients textarea.
        $mform->addElement(
            'textarea',
            'recipients',
            get_string('recipients', 'local_bbcomailing'),
            ['rows' => 15, 'cols' => 80]
        );
        $mform->addRule('recipients', get_string('required'), 'required', null, 'client');
        $mform->addHelpButton('recipients', 'recipients', 'local_bbcomailing');

        $this->add_action_buttons(true, get_string('preview', 'local_bbcomailing'));
    }

    /**
     * Validate the form data.
     *
     * @param array $data Form data.
     * @param array $files Uploaded files.
     * @return array Validation errors.
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        if (!empty($data['recipients'])) {
            $result = \local_bbcomailing\manager::parse_recipients($data['recipients'], $data['separator'] ?? '');
            if (!empty($result['errors'])) {
                $errors['recipients'] = implode('<br>', $result['errors']);
            }
        }

        return $errors;
    }
}
