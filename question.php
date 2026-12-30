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
 * GEAR pick-a-part question.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/question/type/questionbase.php');

/**
 * A GEAR question: the student answers by clicking a part of a 3D model; the response is the name of the part.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_gear_question extends question_graded_automatically {
    /** @var string Feedback for a right response. */
    public $correctfeedback = '';

    /** @var int Format of the feedback for a right response. */
    public $correctfeedbackformat = FORMAT_HTML;

    /** @var string Feedback for a partly right response. */
    public $partiallycorrectfeedback = '';

    /** @var int Format of the feedback for a partly right response. */
    public $partiallycorrectfeedbackformat = FORMAT_HTML;

    /** @var string Feedback for a wrong response. */
    public $incorrectfeedback = '';

    /** @var int Format of the feedback for a wrong response. */
    public $incorrectfeedbackformat = FORMAT_HTML;

    /** @var string library:file.glb or a glTF URL of this site. */
    public $model = '';

    /** @var string Animation clip to play. */
    public $clip = '';

    /** @var string Names of the right parts, one per line. */
    public $correctparts = '';

    /** @var int Whether to hide the clicked part name during an attempt. */
    public $hidepartname = 1;

    /** @var int Viewer height in pixels (200 to 800). */
    public $height = 360;

    /**
     * Split a list of part names (one per line) into trimmed, non-empty names.
     *
     * @param string $text
     * @return string[]
     */
    public static function split_parts(string $text): array {
        $names = [];
        foreach (preg_split('/\R/', $text) as $line) {
            $line = trim($line);
            if ($line !== '') {
                $names[] = $line;
            }
        }
        return $names;
    }

    /**
     * The right part names of this question.
     *
     * @return string[]
     */
    public function right_parts(): array {
        return self::split_parts($this->correctparts);
    }

    /**
     * The response is one field: the name of the clicked part.
     *
     * @return array
     */
    public function get_expected_data() {
        return ['answer' => PARAM_TEXT];
    }

    /**
     * The first right part.
     *
     * @return array
     */
    public function get_correct_response() {
        $parts = $this->right_parts();
        return $parts ? ['answer' => $parts[0]] : [];
    }

    /**
     * Text of a response for reports.
     *
     * @param array $response
     * @return string|null
     */
    public function summarise_response(array $response) {
        $answer = trim($response['answer'] ?? '');
        return $answer === '' ? null : $answer;
    }

    /**
     * Whether the student chose a part.
     *
     * @param array $response
     * @return bool
     */
    public function is_complete_response(array $response) {
        return trim($response['answer'] ?? '') !== '';
    }

    /**
     * The message when the response cannot be graded.
     *
     * @param array $response
     * @return string
     */
    public function get_validation_error(array $response) {
        if ($this->is_gradable_response($response)) {
            return '';
        }
        return get_string('pleasepick', 'qtype_gear');
    }

    /**
     * Whether two responses are the same.
     *
     * @param array $prevresponse
     * @param array $newresponse
     * @return bool
     */
    public function is_same_response(array $prevresponse, array $newresponse) {
        return question_utils::arrays_same_at_key_missing_is_blank($prevresponse, $newresponse, 'answer');
    }

    /**
     * Whether a part name is one of the right ones (case and surrounding space do not matter).
     *
     * @param string $name
     * @return bool
     */
    public function is_right_part(string $name): bool {
        $name = \core_text::strtolower(trim($name));
        foreach ($this->right_parts() as $part) {
            if (\core_text::strtolower($part) === $name) {
                return true;
            }
        }
        return false;
    }

    /**
     * Grade a response: full mark for a right part, nothing otherwise.
     *
     * @param array $response
     * @return array [fraction, state]
     */
    public function grade_response(array $response) {
        $answer = trim($response['answer'] ?? '');
        $fraction = ($answer !== '' && $this->is_right_part($answer)) ? 1.0 : 0.0;
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }

    /**
     * The right answer for the review.
     *
     * @return string
     */
    public function get_right_answer_summary() {
        return implode(' / ', $this->right_parts());
    }

    /**
     * Resolve the model source for rendering: prefer an uploaded question file if present, else the model field.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function get_model_source(question_attempt $qa): string {
        if (!empty($this->id) && !empty($this->contextid)) {
            $fs = get_file_storage();
            $files = $fs->get_area_files($this->contextid, 'qtype_gear', 'model', $this->id, 'itemid, filepath, filename', false);
            if ($files) {
                $file = reset($files);
                return $qa->rewrite_pluginfile_urls(
                    '@@PLUGINFILE@@/' . rawurlencode($file->get_filename()),
                    'qtype_gear',
                    'model',
                    $this->id
                );
            }
        }
        return (string) $this->model;
    }

    /**
     * Allow the files of the uploaded model, combined feedback and hints to be shown.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @param string $component
     * @param string $filearea
     * @param array $args
     * @param bool $forcedownload
     * @return bool
     */
    public function check_file_access($qa, $options, $component, $filearea, $args, $forcedownload) {
        if ($component == 'qtype_gear' && $filearea == 'model') {
            return true;
        }
        if ($component == 'question' && in_array($filearea, ['correctfeedback', 'partiallycorrectfeedback', 'incorrectfeedback'])) {
            return $this->check_combined_feedback_file_access($qa, $options, $filearea, $args);
        }
        if ($component == 'question' && $filearea == 'hint') {
            return $this->check_hint_file_access($qa, $options, $args);
        }
        return parent::check_file_access($qa, $options, $component, $filearea, $args, $forcedownload);
    }
}
