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
 * GEAR pick-a-part question renderer.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Renders a GEAR question: the question text, the 3D model, chosen part, clear button and review colour legend.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_gear_renderer extends qtype_with_combined_feedback_renderer {
    /**
     * The question text, the model and the field that holds the chosen part.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    public function formulation_and_controls(question_attempt $qa, question_display_options $options): string {
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        $answer = trim($response['answer'] ?? '');
        $inputname = $qa->get_qt_field_name('answer');
        $viewerid = $qa->get_qt_field_name('viewer');
        $labelid = $qa->get_qt_field_name('chosen');
        $clearid = $qa->get_qt_field_name('clear');
        $showpartname = empty($question->hidepartname) || !empty($options->correctness) || !empty($options->rightanswer);
        $height = max(200, min(800, (int) ($question->height ?: 360)));
        $iscorrect = ($answer !== '' && $question->is_right_part($answer));

        $output = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        $output .= html_writer::div('', 'qtype-gear-viewer', ['id' => $viewerid, 'style' => 'height: ' . $height . 'px']);
        $output .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $inputname, 'value' => $answer]);

        if ($answer === '') {
            $chosenlabel = get_string('nopick', 'qtype_gear');
        } else if ($showpartname) {
            $chosenlabel = s($answer);
        } else {
            $chosenlabel = get_string('partselected', 'qtype_gear');
        }
        $chosen = html_writer::span(
            $chosenlabel,
            'qtype-gear-chosen fw-bold',
            ['id' => $labelid, 'aria-live' => 'polite']
        );
        $feedback = '';
        if ($options->correctness && $answer !== '') {
            $fraction = $question->grade_response($response)[0];
            $feedback = ' ' . $this->feedback_image($fraction);
        }
        $clearbutton = '';
        if (!$options->readonly) {
            $clearattrs = [
                'type' => 'button',
                'id' => $clearid,
                'class' => 'btn btn-sm btn-outline-secondary ms-2 qtype-gear-clear',
            ];
            if ($answer === '') {
                $clearattrs['hidden'] = 'hidden';
            }
            $clearbutton = ' ' . html_writer::tag('button', get_string('clearselection', 'qtype_gear'), $clearattrs);
        }
        $output .= html_writer::div(
            get_string('chosenpart', 'qtype_gear') . ' ' . $chosen . $feedback . $clearbutton,
            'ablock mt-2'
        );

        $showlegend = !empty($options->readonly) && !empty($options->correctness) && !empty($options->rightanswer);
        if ($showlegend && $answer !== '' && !$iscorrect) {
            $wrongswatch = html_writer::span('', 'qtype-gear-swatch qtype-gear-swatch-wrong', ['aria-hidden' => 'true']);
            $rightswatch = html_writer::span('', 'qtype-gear-swatch qtype-gear-swatch-correct', ['aria-hidden' => 'true']);
            $output .= html_writer::div(
                $wrongswatch . ' ' . get_string('legend_yourpick', 'qtype_gear') . ' · ' .
                $rightswatch . ' ' . get_string('legend_rightpart', 'qtype_gear'),
                'qtype-gear-legend small mt-1'
            );
        }

        if ($qa->get_state() == question_state::$invalid) {
            $output .= html_writer::div($question->get_validation_error($response), 'validationerror');
        }

        $this->page->requires->js_call_amd('qtype_gear/pick', 'init', [[
            'viewer' => $viewerid,
            'input' => $inputname,
            'label' => $labelid,
            'clear' => $options->readonly ? '' : $clearid,
            'source' => $question->get_model_source($qa),
            'clip' => (string) $question->clip,
            'readonly' => (bool) $options->readonly,
            'selected' => $answer,
            'correctness' => !empty($options->correctness),
            'iscorrect' => $iscorrect,
            'rightparts' => !empty($options->rightanswer) ? $question->right_parts() : [],
            'hidepartname' => !$showpartname,
            'ariaLabel' => get_string('viewerlabel', 'qtype_gear'),
            'none' => get_string('nopick', 'qtype_gear'),
            'partselected' => get_string('partselected', 'qtype_gear'),
            'loading' => get_string('loading', 'qtype_gear'),
            'error' => get_string('error_load', 'qtype_gear'),
        ]]);
        return $output;
    }

    /**
     * The right answer in the review.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function correct_response(question_attempt $qa): string {
        $question = $qa->get_question();
        return get_string('correctparts', 'qtype_gear', s($question->get_right_answer_summary()));
    }

    /**
     * The combined feedback for the response.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function specific_feedback(question_attempt $qa): string {
        return $this->combined_feedback($qa);
    }
}
