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
        $this->assertContains('selectionmode', $fields);
        $this->assertContains('partaliases', $fields);
        $this->assertContains('camera', $fields);
        $question = $this->make();
        $this->assertSame(1, $question->hidepartname);
    }

    /**
     * Multi-part mode grades partial credit and penalises wrong extra picks.
     */
    public function test_multi_part_partial_grading(): void {
        $question = $this->make();
        $question->selectionmode = 'multi';
        $question->correctparts = "Aorta\nLeft_Ventricle";

        $this->assertSame(1.0, $question->grade_response(['answer' => "Aorta\nLeft_Ventricle"])[0]);
        $this->assertSame(0.5, $question->grade_response(['answer' => 'Aorta'])[0]);
        $this->assertSame(\question_state::$gradedpartial, $question->grade_response(['answer' => 'Aorta'])[1]);
        $this->assertSame(0.5, $question->grade_response(['answer' => "Aorta\nLeft_Ventricle\nWrong_Part"])[0]);
        $this->assertSame(0.0, $question->grade_response(['answer' => 'Wrong_Part'])[0]);
    }

    /**
     * 3D point mode grades by Euclidean distance to targetpoint within tolerance.
     */
    public function test_point_mode_grading(): void {
        $question = $this->make();
        $question->selectionmode = 'point';
        $question->targetpoint = '1.0, 2.0, -0.5';
        $question->tolerance = 0.25;

        $this->assertSame(1.0, $question->grade_response(['answer' => '1.1,2.1,-0.5'])[0]);
        $this->assertSame(0.0, $question->grade_response(['answer' => '1.5,2.0,-0.5'])[0]);
        $this->assertFalse($question->is_complete_response(['answer' => 'not-a-point']));
        $this->assertTrue($question->is_complete_response(['answer' => '1,2,3']));
    }

    /**
     * Part aliases replace internal mesh names in summaries and response classification.
     */
    public function test_part_aliases_and_classification(): void {
        $question = $this->make();
        $question->id = 42;
        $question->partaliases = "Aorta = Main artery\nleft ventricle = Left heart chamber";

        $this->assertSame('Main artery / Left heart chamber', $question->get_right_answer_summary());
        $this->assertSame('Main artery', $question->summarise_response(['answer' => 'aorta']));

        $classified = $question->classify_response(['answer' => 'Vena_Cava']);
        $this->assertArrayHasKey(42, $classified);
        $this->assertSame('other', $classified[42]->responseclassid);
        $this->assertSame('Vena_Cava', $classified[42]->response);
        $this->assertSame(0.0, $classified[42]->fraction);
        $this->assertSame('part1', $question->classify_response(['answer' => 'Left Ventricle'])[42]->responseclassid);
    }

    /**
     * Every class of a classified response is one of the possible responses, in all modes.
     *
     * @dataProvider classification_provider
     * @param string $mode
     * @param string $answer
     * @param string[] $expected class ids by subquestion
     */
    public function test_classes_are_possible_responses(string $mode, string $answer, array $expected): void {
        $question = $this->make();
        $question->id = 42;
        $question->selectionmode = $mode;
        $question->targetpoint = '1,2,3';
        $data = (object) ['id' => 42, 'options' => (object) [
            'selectionmode' => $mode,
            'correctparts' => $question->correctparts,
            'partaliases' => '',
        ]];
        $possible = (new \qtype_gear())->get_possible_responses($data);
        $classified = $question->classify_response(['answer' => $answer]);
        $this->assertSame($expected, array_map(fn($class) => $class->responseclassid, $classified));
        foreach ($classified as $subquestion => $class) {
            $this->assertArrayHasKey($class->responseclassid, $possible[$subquestion]);
        }
    }

    /**
     * Data for test_classes_are_possible_responses.
     *
     * @return array
     */
    public static function classification_provider(): array {
        return [
            'single, right' => ['single', 'aorta', [42 => 'part0']],
            'single, wrong' => ['single', 'Vena_Cava', [42 => 'other']],
            'multi, mixed' => ['multi', "Left ventricle\nVena_Cava\nX", ['part1' => 'part1', 'other' => 'other']],
            'point, hit' => ['point', '1,2,3.1', [42 => 'hit']],
            'point, miss' => ['point', '5,2,3', [42 => 'miss']],
        ];
    }

    /**
     * A camera view is six numbers that fit in the database field.
     */
    public function test_camera_validation(): void {
        $this->assertTrue(\qtype_gear_question::is_valid_camera('0,1,2.5,-3,0,0'));
        $this->assertFalse(\qtype_gear_question::is_valid_camera('0,1,2'));
        $this->assertFalse(\qtype_gear_question::is_valid_camera('a,1,2,3,4,5'));
        $this->assertFalse(\qtype_gear_question::is_valid_camera(str_repeat('0', 120) . ',1,2,3,4,5'));
    }
}
