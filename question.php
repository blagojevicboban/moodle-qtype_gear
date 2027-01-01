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
 * GEAR 3D pick-a-part / multi-part / 3D-point question.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/question/type/questionbase.php');

/**
 * A GEAR question: the student answers by clicking one part, multiple parts, or a 3D point on a model.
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

    /** @var string Selection mode: single, multi or point. */
    public $selectionmode = 'single';

    /** @var string Target 3D point "x,y,z" for point mode. */
    public $targetpoint = '';

    /** @var float 3D distance tolerance radius for point mode. */
    public $tolerance = 0.25;

    /** @var string Human-readable aliases, "Mesh_Name = Display Name" per line. */
    public $partaliases = '';

    /** @var string Saved initial camera preset "px,py,pz,tx,ty,tz". */
    public $camera = '';

    /** @var int|bool May students ask the Lab Tutor for hints on this question. */
    public $aihints = 0;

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
     * Split part names into a case-insensitive deduplicated list.
     *
     * @param string $text
     * @return string[]
     */
    public static function split_unique_parts(string $text): array {
        $seen = [];
        $unique = [];
        foreach (self::split_parts($text) as $part) {
            $key = \core_text::strtolower($part);
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $unique[] = $part;
            }
        }
        return $unique;
    }

    /**
     * Parse human-readable part aliases ("Mesh_Name = Display Name" per line) into a lowercase-keyed map.
     *
     * @param string $text
     * @return array<string, string>
     */
    public static function parse_aliases(string $text): array {
        $map = [];
        foreach (preg_split('/\R/', $text) as $line) {
            $pos = strpos($line, '=');
            if ($pos === false) {
                continue;
            }
            $mesh = trim(substr($line, 0, $pos));
            $label = trim(substr($line, $pos + 1));
            if ($mesh !== '' && $label !== '') {
                $map[\core_text::strtolower($mesh)] = $label;
            }
        }
        return $map;
    }

    /**
     * Parse a 3D point string "x,y,z" into three finite floats, or null when invalid.
     *
     * @param string $text
     * @return float[]|null
     */
    public static function parse_point(string $text): ?array {
        $parts = array_map('trim', explode(',', trim($text)));
        if (count($parts) !== 3) {
            return null;
        }
        $coords = [];
        foreach ($parts as $p) {
            if ($p === '' || !is_numeric($p)) {
                return null;
            }
            $val = (float) $p;
            if (!is_finite($val)) {
                return null;
            }
            $coords[] = $val;
        }
        return $coords;
    }

    /**
     * Whether a text is a camera view: six numbers "px,py,pz,tx,ty,tz" that fit in the database field.
     *
     * @param string $text
     * @return bool
     */
    public static function is_valid_camera(string $text): bool {
        $parts = explode(',', $text);
        return strlen($text) <= 120 && count($parts) === 6 && count(array_filter($parts, 'is_numeric')) === 6;
    }

    /**
     * Return the lowercase-keyed alias map for this question.
     *
     * @return array<string, string>
     */
    public function alias_map(): array {
        return self::parse_aliases((string) $this->partaliases);
    }

    /**
     * Return the human-readable display name for a mesh part name.
     *
     * @param string $name
     * @return string
     */
    public function display_part_name(string $name): string {
        $map = $this->alias_map();
        $key = \core_text::strtolower(trim($name));
        return $map[$key] ?? trim($name);
    }

    /**
     * Normalised selection mode ('single', 'multi' or 'point').
     *
     * @return string
     */
    public function mode(): string {
        return in_array($this->selectionmode, ['single', 'multi', 'point'], true) ? $this->selectionmode : 'single';
    }

    /**
     * The right part names of this question.
     *
     * @return string[]
     */
    public function right_parts(): array {
        return self::split_unique_parts((string) $this->correctparts);
    }

    /**
     * The response is one field: the chosen part name, newline-separated part names, or 3D point coordinates.
     *
     * @return array
     */
    public function get_expected_data() {
        return ['answer' => PARAM_RAW];
    }

    /**
     * A sample right response.
     *
     * @return array
     */
    public function get_correct_response() {
        if ($this->mode() === 'point') {
            $target = trim((string) $this->targetpoint);
            return $target !== '' ? ['answer' => $target] : [];
        }
        $parts = $this->right_parts();
        if (!$parts) {
            return [];
        }
        if ($this->mode() === 'multi') {
            return ['answer' => implode("\n", $parts)];
        }
        return ['answer' => $parts[0]];
    }

    /**
     * Text of a response for reports.
     *
     * @param array $response
     * @return string|null
     */
    public function summarise_response(array $response) {
        $answer = trim($response['answer'] ?? '');
        if ($answer === '') {
            return null;
        }
        if ($this->mode() === 'point') {
            $pt = self::parse_point($answer);
            return $pt ? sprintf('(%.3f, %.3f, %.3f)', $pt[0], $pt[1], $pt[2]) : $answer;
        }
        if ($this->mode() === 'multi') {
            $labels = array_map([$this, 'display_part_name'], self::split_unique_parts($answer));
            return implode(', ', $labels);
        }
        return $this->display_part_name($answer);
    }

    /**
     * Whether the student chose a part or point.
     *
     * @param array $response
     * @return bool
     */
    public function is_complete_response(array $response) {
        $answer = trim($response['answer'] ?? '');
        if ($answer === '') {
            return false;
        }
        if ($this->mode() === 'point') {
            return self::parse_point($answer) !== null;
        }
        return count(self::split_unique_parts($answer)) > 0;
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
     * Grade a response according to the selection mode (single, multi with partial credit, or 3D point).
     *
     * @param array $response
     * @return array [fraction, state]
     */
    public function grade_response(array $response) {
        $answer = trim($response['answer'] ?? '');
        if ($answer === '') {
            return [0.0, question_state::$gradedwrong];
        }
        $mode = $this->mode();
        if ($mode === 'point') {
            $target = self::parse_point((string) $this->targetpoint);
            $picked = self::parse_point($answer);
            if (!$target || !$picked) {
                return [0.0, question_state::$gradedwrong];
            }
            $dx = $picked[0] - $target[0];
            $dy = $picked[1] - $target[1];
            $dz = $picked[2] - $target[2];
            $dist = sqrt($dx * $dx + $dy * $dy + $dz * $dz);
            $tol = max(0.0001, (float) $this->tolerance);
            $fraction = $dist <= $tol ? 1.0 : 0.0;
            return [$fraction, question_state::graded_state_for_fraction($fraction)];
        }
        if ($mode === 'multi') {
            $right = $this->right_parts();
            if (!$right) {
                return [0.0, question_state::$gradedwrong];
            }
            $picked = self::split_unique_parts($answer);
            $hits = 0;
            $wrong = 0;
            foreach ($picked as $part) {
                if ($this->is_right_part($part)) {
                    $hits++;
                } else {
                    $wrong++;
                }
            }
            $fraction = max(0.0, min(1.0, ($hits - $wrong) / count($right)));
            return [$fraction, question_state::graded_state_for_fraction($fraction)];
        }
        $fraction = $this->is_right_part($answer) ? 1.0 : 0.0;
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }

    /**
     * Classify a response for the quiz statistics. The classes are those of qtype_gear::get_possible_responses().
     *
     * @param array $response
     * @return array
     */
    public function classify_response(array $response) {
        if (!$this->is_complete_response($response)) {
            return [$this->id => question_classified_response::no_response()];
        }
        if ($this->mode() === 'point') {
            [$fraction] = $this->grade_response($response);
            $classid = $fraction >= 1.0 ? 'hit' : 'miss';
            return [$this->id => new question_classified_response($classid, $this->summarise_response($response), $fraction)];
        }

        $rightparts = array_map([\core_text::class, 'strtolower'], $this->right_parts());
        if ($this->mode() === 'single') {
            $index = array_search(\core_text::strtolower(trim($response['answer'])), $rightparts, true);
            $classid = $index === false ? 'other' : 'part' . $index;
            $fraction = $index === false ? 0.0 : 1.0;
            return [$this->id => new question_classified_response($classid, $this->summarise_response($response), $fraction)];
        }

        // Several parts: every right part is a subquestion, all wrong picks together are one more.
        $classified = [];
        $wrong = [];
        foreach (self::split_unique_parts($response['answer']) as $part) {
            $index = array_search(\core_text::strtolower($part), $rightparts, true);
            if ($index === false) {
                $wrong[] = $this->display_part_name($part);
                continue;
            }
            $id = 'part' . $index;
            $classified[$id] = new question_classified_response($id, $this->display_part_name($part), 1 / count($rightparts));
        }
        if ($wrong) {
            $classified['other'] = new question_classified_response('other', implode(', ', $wrong), 0.0);
        }
        return $classified;
    }

    /**
     * The right answer for the review.
     *
     * @return string
     */
    public function get_right_answer_summary() {
        if ($this->mode() === 'point') {
            $pt = self::parse_point((string) $this->targetpoint);
            return $pt ? sprintf('(%.3f, %.3f, %.3f)', $pt[0], $pt[1], $pt[2]) : trim((string) $this->targetpoint);
        }
        $labels = array_map([$this, 'display_part_name'], $this->right_parts());
        $separator = $this->mode() === 'multi' ? ', ' : ' / ';
        return implode($separator, $labels);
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
