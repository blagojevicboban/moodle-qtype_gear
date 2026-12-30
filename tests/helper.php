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
 * Test helper for qtype_gear.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Test helper class for the GEAR pick-a-part question type.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_gear_test_helper extends question_test_helper {
    /**
     * Test question keys provided by this helper.
     *
     * @return string[]
     */
    public function get_test_questions() {
        return ['heart'];
    }

    /**
     * Build form data for a sample GEAR heart question.
     *
     * @return stdClass
     */
    public function get_gear_question_form_data_heart() {
        $fromform = new stdClass();
        $fromform->name = 'Identify the aorta';
        $fromform->questiontext = ['text' => 'Click the aorta on the 3D heart model.', 'format' => FORMAT_HTML];
        $fromform->defaultmark = 1.0;
        $fromform->generalfeedback = [
            'text' => 'The aorta is the main artery leaving the left ventricle.',
            'format' => FORMAT_HTML,
        ];
        $fromform->model = 'library:human_heart.glb';
        $fromform->clip = 'Beat';
        $fromform->correctparts = "Aorta\nleft ventricle";
        $fromform->hidepartname = 1;
        $fromform->height = 420;
        $fromform->correctfeedback = ['text' => 'Well done!', 'format' => FORMAT_HTML];
        $fromform->partiallycorrectfeedback = ['text' => 'Partly right.', 'format' => FORMAT_HTML];
        $fromform->incorrectfeedback = ['text' => 'Try again.', 'format' => FORMAT_HTML];
        $fromform->penalty = 0.3333333;
        $fromform->hint = [
            ['text' => 'Look at the top arch.', 'format' => FORMAT_HTML],
        ];
        return $fromform;
    }

    /**
     * Build a question definition object for a sample GEAR heart question.
     *
     * @return qtype_gear_question
     */
    public function make_gear_question_heart() {
        question_bank::load_question_definition_classes('gear');
        $q = new qtype_gear_question();
        test_question_maker::initialise_a_question($q);
        $q->name = 'Identify the aorta';
        $q->questiontext = 'Click the aorta on the 3D heart model.';
        $q->generalfeedback = 'The aorta is the main artery leaving the left ventricle.';
        $q->qtype = question_bank::get_qtype('gear');
        $q->model = 'library:human_heart.glb';
        $q->clip = 'Beat';
        $q->correctparts = "Aorta\nleft ventricle";
        $q->hidepartname = 1;
        $q->height = 420;
        return $q;
    }
}
