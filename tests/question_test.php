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
 * Tests of the GEAR question.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_gear;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/type/gear/question.php');
require_once($CFG->dirroot . '/question/type/gear/questiontype.php');

/**
 * Tests of the GEAR question.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_gear_question
 * @covers     \qtype_gear
 */
final class question_test extends \advanced_testcase {
    /**
     * A question with two right parts.
     *
     * @return \qtype_gear_question
     */
    private function make(): \qtype_gear_question {
        $question = new \qtype_gear_question();
        $question->model = 'library:human_heart.glb';
        $question->correctparts = "Aorta\n  left ventricle \n\n";
        return $question;
    }

    /**
     * A right part gets full mark, case and spaces do not matter.
     */
    public function test_grading(): void {
        $question = $this->make();
        $this->assertSame(1.0, $question->grade_response(['answer' => ' aorta '])[0]);
        $this->assertSame(1.0, $question->grade_response(['answer' => 'Left Ventricle'])[0]);
        $this->assertSame(0.0, $question->grade_response(['answer' => 'Vena cava'])[0]);
        $this->assertSame(0.0, $question->grade_response([])[0]);
    }

    /**
     * Completeness, summary and the right answer.
     */
    public function test_response_helpers(): void {
        $question = $this->make();
        $this->assertFalse($question->is_complete_response(['answer' => '  ']));
        $this->assertTrue($question->is_complete_response(['answer' => 'Aorta']));
        $this->assertNull($question->summarise_response([]));
        $this->assertSame('Aorta', $question->summarise_response(['answer' => 'Aorta']));
        $this->assertSame(['answer' => 'Aorta'], $question->get_correct_response());
        $this->assertSame('Aorta / left ventricle', $question->get_right_answer_summary());
    }

    /**
     * Only the library and glTF files of this site are accepted as the model.
     */
    public function test_model_source(): void {
        $this->assertTrue(\qtype_gear::is_valid_source('library:human_heart.glb'));
        $this->assertFalse(\qtype_gear::is_valid_source('library:../x.glb'));
        $this->assertFalse(\qtype_gear::is_valid_source('https://evil.example/m.glb'));
        $this->assertFalse(\qtype_gear::is_valid_source('/pluginfile.php/1/x/model.png'));
        $this->assertTrue(\qtype_gear::is_valid_source('/pluginfile.php/1/mod_resource/content/0/model.glb'));
    }

    /**
     * Extra question fields include hidepartname and it defaults to hidden.
     */
    public function test_hidepartname_default_and_extra_fields(): void {
        $qtype = new \qtype_gear();
        $fields = $qtype->extra_question_fields();
        $this->assertContains('hidepartname', $fields);
        $question = $this->make();
        $this->assertSame(1, $question->hidepartname);
    }
}
