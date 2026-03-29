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
 * Template editing form.
 *
 * @package    local_bbcomailing
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_bbcomailing\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Form for creating and editing email templates.
 *
 * @package    local_bbcomailing
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class template_form extends \moodleform {
    /**
     * Define the form fields.
     */
    protected function definition() {
        global $PAGE;

        $mform = $this->_form;

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        $mform->addElement('text', 'name', get_string('name', 'local_bbcomailing'), ['maxlength' => 255, 'size' => 80]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', get_string('required'), 'required', null, 'client');

        $mform->addElement('text', 'subject', get_string('subject', 'local_bbcomailing'), ['maxlength' => 511, 'size' => 80]);
        $mform->setType('subject', PARAM_TEXT);
        $mform->addRule('subject', get_string('required'), 'required', null, 'client');

        $mform->addElement('checkbox', 'usehtmleditor', get_string('usehtmleditor', 'local_bbcomailing'));
        $mform->setDefault('usehtmleditor', 1);

        // Editor with file management enabled for inline images.
        $editoroptions = [
            'maxfiles' => -1,
            'maxbytes' => 0,
            'context' => \context_system::instance(),
        ];
        $editorattrs = ['id' => 'id_html_editor_bbcomailing'];
        $mform->addElement('editor', 'html_editor', get_string('htmlcontent', 'local_bbcomailing'), $editorattrs, $editoroptions);
        $mform->setType('html_editor', PARAM_RAW);
        $mform->hideIf('html_editor', 'usehtmleditor', 'notchecked');

        // Restrict TinyMCE to email-safe tags and toolbar (only when raw HTML is not allowed).
        if (empty(get_config('local_bbcomailing', 'allowrawhtml'))) {
            $PAGE->requires->js_call_amd('local_bbcomailing/emaileditor', 'init', ['id_html_editor_bbcomailing']);
        }

        $mform->addElement(
            'textarea',
            'html_text',
            get_string('htmlcontent', 'local_bbcomailing'),
            ['rows' => 20, 'cols' => 80]
        );
        $mform->setType('html_text', PARAM_RAW);
        $mform->hideIf('html_text', 'usehtmleditor', 'checked');

        $this->add_action_buttons();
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

        if (empty(trim($data['subject']))) {
            $errors['subject'] = get_string('required');
        }

        $haseditor = !empty($data['usehtmleditor']) && !empty($data['html_editor']['text'])
            && trim($data['html_editor']['text']) !== '';
        $hastext = empty($data['usehtmleditor']) && !empty($data['html_text'])
            && trim($data['html_text']) !== '';

        if (!$haseditor && !$hastext) {
            if (!empty($data['usehtmleditor'])) {
                $errors['html_editor'] = get_string('required');
            } else {
                $errors['html_text'] = get_string('required');
            }
        }

        return $errors;
    }
}
