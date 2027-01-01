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
 * Question type class for the GEAR pick-a-part question.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/engine/lib.php');
require_once($CFG->dirroot . '/question/type/gear/question.php');

/**
 * The GEAR question type: the student clicks a part of a 3D model; the server compares the name of the part.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_gear extends question_type {
    /**
     * Extra database fields stored in qtype_gear_options.
     *
     * @return array
     */
    public function extra_question_fields(): array {
        return [
            'qtype_gear_options', 'model', 'clip', 'correctparts', 'hidepartname', 'height',
            'selectionmode', 'targetpoint', 'tolerance', 'partaliases', 'camera',
            'aihints',
        ];
    }

    /**
     * The combined feedback fields of qtype_gear_options, kept apart from the extra question fields, because the
     * form sends the texts as editor arrays.
     */
    const FEEDBACK_FIELDS = [
        'correctfeedback', 'correctfeedbackformat',
        'partiallycorrectfeedback', 'partiallycorrectfeedbackformat',
        'incorrectfeedback', 'incorrectfeedbackformat',
    ];

    /**
     * Save the question options, the combined feedback and the hints.
     *
     * @param object $question
     */
    public function save_question_options($question) {
        global $DB;
        $height = (int) ($question->height ?? 360);
        if ($height < 200 || $height > 800) {
            $height = 360;
        }
        $question->height = $height;
        $mode = $question->selectionmode ?? 'single';
        $question->selectionmode = in_array($mode, ['single', 'multi', 'point'], true) ? $mode : 'single';
        $tol = (float) ($question->tolerance ?? 0.25);
        $question->tolerance = $tol > 0 ? $tol : 0.25;
        $target = trim((string) ($question->targetpoint ?? ''));
        $question->targetpoint = qtype_gear_question::parse_point($target) !== null ? \core_text::substr($target, 0, 100) : '';
        $question->partaliases = (string) ($question->partaliases ?? '');
        $camera = trim((string) ($question->camera ?? ''));
        $question->camera = qtype_gear_question::is_valid_camera($camera) ? $camera : '';
        parent::save_question_options($question);
        $options = $DB->get_record('qtype_gear_options', ['questionid' => $question->id], '*', MUST_EXIST);
        $options = $this->save_combined_feedback_helper($options, $question, $question->context, false);
        $DB->update_record('qtype_gear_options', $options);
        if (!empty($question->modelfile)) {
            file_save_draft_area_files(
                $question->modelfile,
                $question->context->id,
                'qtype_gear',
                'model',
                $question->id,
                ['subdirs' => 0, 'maxfiles' => 1]
            );
        }
        $this->save_hints($question);
    }

    /**
     * Load the options, with the combined feedback.
     *
     * @param object $question
     * @return bool
     */
    public function get_question_options($question) {
        global $DB;
        parent::get_question_options($question);
        $record = $DB->get_record('qtype_gear_options', ['questionid' => $question->id]);
        foreach (self::FEEDBACK_FIELDS as $field) {
            $default = substr($field, -6) === 'format' ? FORMAT_HTML : '';
            $question->options->$field = $record->$field ?? $default;
        }
        return true;
    }

    /**
     * Populate question instance fields from question data.
     *
     * @param question_definition $question
     * @param object $questiondata
     */
    protected function initialise_question_instance(question_definition $question, $questiondata) {
        parent::initialise_question_instance($question, $questiondata);
        $this->initialise_combined_feedback($question, $questiondata);
    }

    /**
     * Export a question to Moodle XML.
     *
     * @param object $question
     * @param qformat_xml $format
     * @param mixed $extra
     * @return string
     */
    public function export_to_xml($question, qformat_xml $format, $extra = null) {
        $xml = '';
        foreach (['model', 'clip', 'correctparts', 'selectionmode', 'targetpoint', 'partaliases', 'camera'] as $field) {
            $xml .= "    <{$field}>" . $format->xml_escape($question->options->$field ?? '') . "</{$field}>\n";
        }
        $hide = (int) ($question->options->hidepartname ?? 1);
        $height = (int) ($question->options->height ?? 360);
        $tolerance = (float) ($question->options->tolerance ?? 0.25);
        $xml .= "    <hidepartname>{$hide}</hidepartname>\n";
        $xml .= "    <height>{$height}</height>\n";
        $xml .= "    <tolerance>{$tolerance}</tolerance>\n";
        $xml .= '    <aihints>' . (int) ($question->options->aihints ?? 0) . "</aihints>\n";
        if (!empty($question->id) && !empty($question->contextid)) {
            $fs = get_file_storage();
            $files = $fs->get_area_files(
                $question->contextid,
                'qtype_gear',
                'model',
                $question->id,
                'itemid, filepath, filename',
                false
            );
            if ($files) {
                $xml .= $format->write_files($files);
            }
        }
        return $xml . $format->write_combined_feedback($question->options, $question->id, $question->contextid);
    }

    /**
     * Import a question from Moodle XML.
     *
     * The method of the base class reads no hints and expects answers, which this type does not have.
     *
     * @param array $data
     * @param object $question
     * @param qformat_xml $format
     * @param mixed $extra
     * @return object|bool the question, or false when it is of another type
     */
    public function import_from_xml($data, $question, qformat_xml $format, $extra = null) {
        if (($data['@']['type'] ?? '') !== $this->name()) {
            return false;
        }
        $imported = $format->import_headers($data);
        $imported->qtype = $this->name();
        foreach (['model', 'clip', 'correctparts', 'targetpoint', 'partaliases', 'camera'] as $field) {
            $imported->$field = $format->getpath($data, ['#', $field, 0, '#'], '');
        }
        $mode = $format->getpath($data, ['#', 'selectionmode', 0, '#'], 'single');
        $imported->selectionmode = in_array($mode, ['single', 'multi', 'point'], true) ? $mode : 'single';
        $imported->hidepartname = (int) $format->getpath($data, ['#', 'hidepartname', 0, '#'], 1);
        $imported->aihints = (int) $format->getpath($data, ['#', 'aihints', 0, '#'], 0);
        $height = (int) $format->getpath($data, ['#', 'height', 0, '#'], 360);
        $imported->height = ($height >= 200 && $height <= 800) ? $height : 360;
        $tol = (float) $format->getpath($data, ['#', 'tolerance', 0, '#'], 0.25);
        $imported->tolerance = $tol > 0 ? $tol : 0.25;
        if (!empty($data['#']['file'])) {
            $imported->modelfile = $format->import_files_as_draft($data['#']['file']);
        }
        $format->import_combined_feedback($imported, $data, false);
        $format->import_hints($imported, $data, false, false, $format->get_format($imported->questiontextformat));
        return $imported;
    }

    /**
     * Whether a model source is allowed: a library file of mod_gear or a glTF file of this site.
     *
     * @param string $source
     * @return bool
     */
    public static function is_valid_source(string $source): bool {
        global $CFG;
        $source = trim($source);
        if (strpos($source, 'library:') === 0) {
            return (bool) preg_match('/^[a-z0-9_]+\.glb$/', substr($source, 8));
        }
        $base = parse_url($CFG->wwwroot);
        $url = parse_url($source);
        if ($url === false || empty($url['path'])) {
            return false;
        }
        if (!empty($url['host']) && (($url['host'] ?? '') !== ($base['host'] ?? ''))) {
            return false;
        }
        return (bool) preg_match('/\.(glb|gltf)$/i', $url['path']);
    }

    /**
     * The classes of responses for the quiz statistics, see qtype_gear_question::classify_response().
     *
     * @param stdClass $questiondata
     * @return array
     */
    public function get_possible_responses($questiondata) {
        $options = $questiondata->options;
        $mode = $options->selectionmode ?? 'single';
        if ($mode === 'point') {
            return [$questiondata->id => [
                'hit' => new question_possible_response(get_string('correct', 'question'), 1),
                'miss' => new question_possible_response(get_string('incorrect', 'question'), 0),
                null => question_possible_response::no_response(),
            ]];
        }

        $aliases = qtype_gear_question::parse_aliases((string) ($options->partaliases ?? ''));
        $parts = qtype_gear_question::split_unique_parts((string) ($options->correctparts ?? ''));
        $fraction = $mode === 'multi' && $parts ? 1 / count($parts) : 1;
        $responses = [];
        foreach ($parts as $index => $part) {
            $label = $aliases[\core_text::strtolower($part)] ?? $part;
            $responses['part' . $index] = new question_possible_response($label, $fraction);
        }
        $responses['other'] = new question_possible_response(get_string('didnotmatchanyanswer', 'question'), 0);
        if ($mode === 'multi') {
            $subquestions = [];
            foreach ($responses as $id => $response) {
                $subquestions[$id] = [$id => $response];
            }
            return $subquestions;
        }
        $responses[null] = question_possible_response::no_response();
        return [$questiondata->id => $responses];
    }

    /**
     * Move the files of the question to another context.
     *
     * @param int $questionid question id
     * @param int $oldcontextid old context id
     * @param int $newcontextid new context id
     */
    public function move_files($questionid, $oldcontextid, $newcontextid) {
        parent::move_files($questionid, $oldcontextid, $newcontextid);
        $fs = get_file_storage();
        $fs->move_area_files_to_new_context($oldcontextid, $newcontextid, 'qtype_gear', 'model', $questionid);
        $this->move_files_in_combined_feedback($questionid, $oldcontextid, $newcontextid);
        $this->move_files_in_hints($questionid, $oldcontextid, $newcontextid);
    }

    /**
     * Delete the files of the question.
     *
     * @param int $questionid question id
     * @param int $contextid context id
     */
    protected function delete_files($questionid, $contextid) {
        parent::delete_files($questionid, $contextid);
        $fs = get_file_storage();
        $fs->delete_area_files($contextid, 'qtype_gear', 'model', $questionid);
        $this->delete_files_in_combined_feedback($questionid, $contextid);
        $this->delete_files_in_hints($questionid, $contextid);
    }
}
