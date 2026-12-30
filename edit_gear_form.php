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
 * GEAR question editing form: the model (library, URL or uploaded glTF), animation, height and right parts,
 * with a live preview and clickable list of all model parts.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_gear_edit_form extends question_edit_form {
    /** @var string[] Fallback list of mod_gear library models. */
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
        $defaultclips = [];
        if (class_exists('\mod_gear\local\library')) {
            foreach (\mod_gear\local\library::get_models() as $entry) {
                $choices[$entry['source']] = $entry['name'];
                $defaultclips[$entry['source']] = $entry['clip'];
            }
        } else {
            foreach (self::LIBRARY as $id) {
                $choices['library:' . $id . '.glb'] = get_string('model_' . $id, 'qtype_gear');
            }
        }
        $choices['custom'] = get_string('model_custom', 'qtype_gear');

        $mform->addElement('select', 'modelpick', get_string('modelpick', 'qtype_gear'), $choices);
        $mform->setType('modelpick', PARAM_RAW);

        $mform->addElement('text', 'model', get_string('model', 'qtype_gear'), ['size' => 60]);
        $mform->setType('model', PARAM_RAW_TRIMMED);
        $mform->setDefault('model', 'library:mechanical_gearbox.glb');
        $mform->addHelpButton('model', 'model', 'qtype_gear');

        $mform->addElement(
            'filemanager',
            'modelfile',
            get_string('modelfile', 'qtype_gear'),
            null,
            ['subdirs' => 0, 'maxfiles' => 1, 'accepted_types' => ['.glb', '.gltf']]
        );
        $mform->addHelpButton('modelfile', 'modelfile', 'qtype_gear');

        $mform->addElement('text', 'clip', get_string('clip', 'qtype_gear'), ['size' => 30, 'list' => 'qtype_gear_clips']);
        $mform->setType('clip', PARAM_TEXT);

        $mform->addElement('text', 'height', get_string('height', 'qtype_gear'), ['size' => 6]);
        $mform->setType('height', PARAM_INT);
        $mform->setDefault('height', 360);
        $mform->addHelpButton('height', 'height', 'qtype_gear');

        $previewhtml = html_writer::div('', 'qtype-gear-editpreview', ['id' => 'qtype_gear_preview', 'style' => 'height: 320px'])
            . html_writer::tag('datalist', '', ['id' => 'qtype_gear_clips'])
            . html_writer::div(get_string('preview_help', 'qtype_gear'), 'form-text')
            . html_writer::div('', 'qtype-gear-partlist mt-2', ['id' => 'qtype_gear_partlist']);
        $mform->addElement('static', 'gearpreview', get_string('preview', 'qtype_gear'), $previewhtml);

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

        $uploadedurl = '';
        if (!empty($this->question->id) && !empty($this->context->id)) {
            $fs = get_file_storage();
            $files = $fs->get_area_files(
                $this->context->id,
                'qtype_gear',
                'model',
                $this->question->id,
                'itemid, filepath, filename',
                false
            );
            if ($files) {
                $file = reset($files);
                $uploadedurl = moodle_url::make_pluginfile_url(
                    $this->context->id,
                    'qtype_gear',
                    'model',
                    $this->question->id,
                    $file->get_filepath(),
                    $file->get_filename()
                )->out(false);
            }
        }

        global $PAGE;
        $PAGE->requires->js_call_amd('qtype_gear/editpreview', 'init', [[
            'viewer' => 'qtype_gear_preview',
            'pick' => 'id_modelpick',
            'model' => 'id_model',
            'clip' => 'id_clip',
            'cliplist' => 'qtype_gear_clips',
            'parts' => 'id_correctparts',
            'partlist' => 'qtype_gear_partlist',
            'defaultclips' => $defaultclips,
            'uploadedurl' => $uploadedurl,
            'ariaLabel' => get_string('preview', 'qtype_gear'),
            'loading' => get_string('loading', 'qtype_gear'),
            'error' => get_string('error_load', 'qtype_gear'),
            'partlistlabel' => get_string('partlist_label', 'qtype_gear'),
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
        $draftid = file_get_submitted_draft_itemid('modelfile');
        file_prepare_draft_area(
            $draftid,
            $this->context->id,
            'qtype_gear',
            'model',
            !empty($question->id) ? (int) $question->id : null,
            ['subdirs' => 0, 'maxfiles' => 1]
        );
        $question->modelfile = $draftid;
        return $question;
    }

    /**
     * Check whether the teacher uploaded a glTF/GLB file into the modelfile draft area.
     *
     * @param int $draftid
     * @return bool
     */
    private function has_draft_model_file(int $draftid): bool {
        global $USER;
        if ($draftid <= 0 || empty($USER->id)) {
            return false;
        }
        $usercontext = context_user::instance($USER->id);
        $fs = get_file_storage();
        $files = $fs->get_area_files($usercontext->id, 'user', 'draft', $draftid, 'id', false);
        return !empty($files);
    }

    /**
     * Check the model source, viewer height and the list of right parts.
     *
     * @param array $fromform
     * @param array $files
     * @return array
     */
    public function validation($fromform, $files) {
        $errors = parent::validation($fromform, $files);
        $hasupload = $this->has_draft_model_file((int) ($fromform['modelfile'] ?? 0));
        if (!$hasupload && !qtype_gear::is_valid_source($fromform['model'] ?? '')) {
            $errors['model'] = get_string('error_model', 'qtype_gear');
        }
        $height = (int) ($fromform['height'] ?? 360);
        if ($height < 200 || $height > 800) {
            $errors['height'] = get_string('error_height', 'qtype_gear');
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
