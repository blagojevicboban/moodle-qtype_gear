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
 * Editing form for GEAR pick-a-part questions.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * GEAR question editing form: the model, the animation and the right parts, with a preview where a click on a part
 * adds its name to the list.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_gear_edit_form extends question_edit_form {
    /** @var string[] The models of the library of mod_gear. */
    public const LIBRARY = [
        'mechanical_gearbox',
        'solar_system',
        'human_heart',
        'engine_4stroke',
        'nacl_crystal',
        'dc_motor',
        'plant_cell',
        'water_molecule',
    ];

    /**
     * Add the GEAR fields.
     *
     * @param MoodleQuickForm $mform
     */
    protected function definition_inner($mform) {
        $mform->addElement('header', 'gearheader', get_string('gearheader', 'qtype_gear'));
        $mform->setExpanded('gearheader');

        $choices = [];
        foreach (self::LIBRARY as $id) {
            $choices['library:' . $id . '.glb'] = get_string('model_' . $id, 'qtype_gear');
        }
        $mform->addElement('select', 'modelpick', get_string('modelpick', 'qtype_gear'), $choices);
        $mform->setType('modelpick', PARAM_RAW);
        $mform->addElement('text', 'model', get_string('model', 'qtype_gear'), ['size' => 60]);
        $mform->setType('model', PARAM_RAW_TRIMMED);
        $mform->setDefault('model', 'library:mechanical_gearbox.glb');
        $mform->addRule('model', null, 'required', null, 'client');
        $mform->addHelpButton('model', 'model', 'qtype_gear');

        $mform->addElement('text', 'clip', get_string('clip', 'qtype_gear'), ['size' => 30]);
        $mform->setType('clip', PARAM_TEXT);

        $mform->addElement(
            'static',
            'gearpreview',
            get_string('preview', 'qtype_gear'),
            html_writer::div('', 'qtype-gear-editpreview', ['id' => 'qtype_gear_preview', 'style' => 'height: 320px']) .
            html_writer::div(get_string('preview_help', 'qtype_gear'), 'form-text')
        );

        $mform->addElement(
            'textarea',
            'correctparts',
            get_string('correctparts_label', 'qtype_gear'),
            ['rows' => 4, 'cols' => 40]
        );
        $mform->setType('correctparts', PARAM_TEXT);
        $mform->addRule('correctparts', null, 'required', null, 'client');
        $mform->addHelpButton('correctparts', 'correctparts_label', 'qtype_gear');

        $mform->addElement('advcheckbox', 'hidepartname', get_string('hidepartname', 'qtype_gear'));
        $mform->setDefault('hidepartname', 1);
        $mform->addHelpButton('hidepartname', 'hidepartname', 'qtype_gear');

        $this->add_combined_feedback_fields(false);
        $this->add_interactive_settings();

        global $PAGE;
        $PAGE->requires->js_call_amd('qtype_gear/editpreview', 'init', [[
            'viewer' => 'qtype_gear_preview',
            'pick' => 'id_modelpick',
            'model' => 'id_model',
            'clip' => 'id_clip',
            'parts' => 'id_correctparts',
            'ariaLabel' => get_string('preview', 'qtype_gear'),
            'loading' => get_string('loading', 'qtype_gear'),
            'error' => get_string('error_load', 'qtype_gear'),
        ]]);
    }

    /**
     * The field values of an existing question.
     *
     * @param object $question
     * @return object
     */
    protected function data_preprocessing($question) {
        $question = parent::data_preprocessing($question);
        $question = $this->data_preprocessing_combined_feedback($question, false);
        $question = $this->data_preprocessing_hints($question, false, false);
        return $question;
    }

    /**
     * Check the model source and the list of right parts.
     *
     * @param array $fromform
     * @param array $files
     * @return array
     */
    public function validation($fromform, $files) {
        $errors = parent::validation($fromform, $files);
        if (!qtype_gear::is_valid_source($fromform['model'] ?? '')) {
            $errors['model'] = get_string('error_model', 'qtype_gear');
        }
        if (!qtype_gear_question::split_parts($fromform['correctparts'] ?? '')) {
            $errors['correctparts'] = get_string('error_noparts', 'qtype_gear');
        }
        return $errors;
    }

    /**
     * The question type name.
     *
     * @return string
     */
    public function qtype() {
        return 'gear';
    }
}
