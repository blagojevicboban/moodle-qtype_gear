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
 * Editing form for GEAR 3D questions (single part, multi-part or 3D point).
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * GEAR question editing form: model, animation, height, camera preset, selection mode,
 * right parts or 3D target point, and human-readable part aliases.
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

        $modes = [
            'single' => get_string('mode_single', 'qtype_gear'),
            'multi' => get_string('mode_multi', 'qtype_gear'),
            'point' => get_string('mode_point', 'qtype_gear'),
        ];
        $mform->addElement('select', 'selectionmode', get_string('selectionmode', 'qtype_gear'), $modes);
        $mform->setDefault('selectionmode', 'single');
        $mform->addHelpButton('selectionmode', 'selectionmode', 'qtype_gear');

        $cambuttons = html_writer::div(
            html_writer::tag('button', get_string('usecamera', 'qtype_gear'), [
                'type' => 'button',
                'id' => 'qtype_gear_usecamera',
                'class' => 'btn btn-sm btn-outline-secondary me-2',
            ]) .
            html_writer::tag('button', get_string('resetcamera', 'qtype_gear'), [
                'type' => 'button',
                'id' => 'qtype_gear_resetcamera',
                'class' => 'btn btn-sm btn-outline-secondary',
            ]),
            'mt-2'
        );
        $previewhtml = html_writer::div('', 'qtype-gear-editpreview', ['id' => 'qtype_gear_preview', 'style' => 'height: 320px'])
            . html_writer::tag('datalist', '', ['id' => 'qtype_gear_clips'])
            . $cambuttons
            . html_writer::div(get_string('preview_help', 'qtype_gear'), 'form-text')
            . html_writer::div('', 'qtype-gear-partlist mt-2', ['id' => 'qtype_gear_partlist']);
        $mform->addElement('static', 'gearpreview', get_string('preview', 'qtype_gear'), $previewhtml);

        $mform->addElement('text', 'camera', get_string('camera', 'qtype_gear'), ['size' => 50]);
        $mform->setType('camera', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('camera', 'camera', 'qtype_gear');

        $mform->addElement(
            'textarea',
            'correctparts',
            get_string('correctparts_label', 'qtype_gear'),
            ['rows' => 4, 'cols' => 40]
        );
        $mform->setType('correctparts', PARAM_TEXT);
        $mform->addHelpButton('correctparts', 'correctparts_label', 'qtype_gear');
        $mform->hideIf('correctparts', 'selectionmode', 'eq', 'point');

        $mform->addElement('text', 'targetpoint', get_string('targetpoint', 'qtype_gear'), ['size' => 30]);
        $mform->setType('targetpoint', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('targetpoint', 'targetpoint', 'qtype_gear');
        $mform->hideIf('targetpoint', 'selectionmode', 'neq', 'point');

        $mform->addElement('text', 'tolerance', get_string('tolerance', 'qtype_gear'), ['size' => 10]);
        $mform->setType('tolerance', PARAM_FLOAT);
        $mform->setDefault('tolerance', 0.25);
        $mform->addHelpButton('tolerance', 'tolerance', 'qtype_gear');
        $mform->hideIf('tolerance', 'selectionmode', 'neq', 'point');

        $mform->addElement(
            'textarea',
            'partaliases',
            get_string('partaliases', 'qtype_gear'),
            ['rows' => 3, 'cols' => 40]
        );
        $mform->setType('partaliases', PARAM_TEXT);
        $mform->addHelpButton('partaliases', 'partaliases', 'qtype_gear');
        $mform->hideIf('partaliases', 'selectionmode', 'eq', 'point');

        $mform->addElement('advcheckbox', 'hidepartname', get_string('hidepartname', 'qtype_gear'));
        $mform->setDefault('hidepartname', 1);
        $mform->addHelpButton('hidepartname', 'hidepartname', 'qtype_gear');
        $mform->hideIf('hidepartname', 'selectionmode', 'eq', 'point');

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
            'mode' => 'id_selectionmode',
            'targetpoint' => 'id_targetpoint',
            'camera' => 'id_camera',
            'usecamera' => 'qtype_gear_usecamera',
            'resetcamera' => 'qtype_gear_resetcamera',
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
     * Check the model source, viewer height, selection mode target and right parts.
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
        $mode = $fromform['selectionmode'] ?? 'single';
        if ($mode === 'point') {
            if (qtype_gear_question::parse_point((string) ($fromform['targetpoint'] ?? '')) === null) {
                $errors['targetpoint'] = get_string('error_targetpoint', 'qtype_gear');
            }
            if ((float) ($fromform['tolerance'] ?? 0) <= 0) {
                $errors['tolerance'] = get_string('error_tolerance', 'qtype_gear');
            }
        } else {
            if (!qtype_gear_question::split_parts($fromform['correctparts'] ?? '')) {
                $errors['correctparts'] = get_string('error_noparts', 'qtype_gear');
            }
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
