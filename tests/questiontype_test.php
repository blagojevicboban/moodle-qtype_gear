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
 * Unit tests for qtype_gear save/load and Moodle XML import/export.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_gear;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/type/gear/questiontype.php');
require_once($CFG->dirroot . '/question/format/xml/format.php');

/**
 * Tests for \qtype_gear persistence and XML round-trip.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_gear
 */
final class questiontype_test extends \advanced_testcase {
    /**
     * Save, reload and round-trip a GEAR question through Moodle XML.
     */
    public function test_save_load_and_xml_roundtrip(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $cat = $generator->create_question_category();
        $qtype = new \qtype_gear();
        $formdata = \test_question_maker::get_question_form_data('gear', 'heart');
        $formdata->category = "{$cat->id},{$cat->contextid}";

        $question = new \stdClass();
        $question->category = $cat->id;
        $question->qtype = 'gear';
        $question->createdby = 2;

        $saved = $qtype->save_question($question, $formdata);
        $loaded = \question_bank::load_question_data($saved->id);

        $this->assertSame('library:human_heart.glb', $loaded->options->model);
        $this->assertSame('Beat', $loaded->options->clip);
        $this->assertSame("Aorta\nleft ventricle", $loaded->options->correctparts);
        $this->assertEquals(1, $loaded->options->hidepartname);
        $this->assertEquals(420, $loaded->options->height);
        $this->assertSame('Well done!', $loaded->options->correctfeedback);
        $this->assertCount(1, $loaded->hints);

        $format = new \qformat_xml();
        $xml = $format->writequestion($loaded);
        $this->assertStringContainsString('<hidepartname>1</hidepartname>', $xml);
        $this->assertStringContainsString('<height>420</height>', $xml);

        $parsed = $format->readquestions(["<quiz>\n{$xml}\n</quiz>"]);
        $this->assertCount(1, $parsed);
        $imported = $parsed[0];
        $this->assertSame('library:human_heart.glb', $imported->model);
        $this->assertSame('Beat', $imported->clip);
        $this->assertSame(1, $imported->hidepartname);
        $this->assertSame(420, $imported->height);
        $this->assertCount(1, $imported->hint);
    }

    /**
     * Save a question with an uploaded model.
     *
     * @param \stdClass $category
     * @return \stdClass question data
     */
    private function save_with_model_file(\stdClass $category): \stdClass {
        global $USER;
        $draftid = file_get_unused_draft_itemid();
        get_file_storage()->create_file_from_string([
            'contextid' => \context_user::instance($USER->id)->id,
            'component' => 'user',
            'filearea' => 'draft',
            'itemid' => $draftid,
            'filepath' => '/',
            'filename' => 'my model.glb',
        ], 'glTF test');
        $formdata = \test_question_maker::get_question_form_data('gear', 'heart');
        $formdata->category = "{$category->id},{$category->contextid}";
        $formdata->modelfile = $draftid;
        $formdata->selectionmode = 'multi';
        $formdata->camera = '0,1,2,0,0,0';
        $question = (object) ['category' => $category->id, 'qtype' => 'gear', 'createdby' => $USER->id];
        $saved = (new \qtype_gear())->save_question($question, $formdata);
        return \question_bank::load_question_data($saved->id);
    }

    /**
     * The uploaded model survives the export to and the import from Moodle XML.
     */
    public function test_model_file_in_xml(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $category = $this->getDataGenerator()->get_plugin_generator('core_question')->create_question_category();
        $format = new \qformat_xml();
        $xml = $format->writequestion($this->save_with_model_file($category));
        $imported = $format->readquestions(["<quiz>\n{$xml}\n</quiz>"])[0];
        $this->assertSame('multi', $imported->selectionmode);
        $this->assertSame('0,1,2,0,0,0', $imported->camera);
        $files = file_get_drafarea_files($imported->modelfile)->list;
        $this->assertCount(1, $files);
        $this->assertSame('my model.glb', $files[0]->filename);
    }

    /**
     * The options and the uploaded model survive a course backup and restore, exactly once.
     */
    public function test_model_file_in_backup(): void {
        global $CFG, $DB, $USER;
        require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
        require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');
        require_once($CFG->dirroot . '/mod/quiz/locallib.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $course->id]);
        $context = $CFG->branch >= 500 ? \context_module::instance($quiz->cmid) : \context_course::instance($course->id);
        $category = $this->getDataGenerator()->get_plugin_generator('core_question')
            ->create_question_category(['contextid' => $context->id]);
        $question = $this->save_with_model_file($category);
        quiz_add_quiz_question($question->id, $quiz);

        $bc = new \backup_controller(
            \backup::TYPE_1COURSE,
            $course->id,
            \backup::FORMAT_MOODLE,
            \backup::INTERACTIVE_NO,
            \backup::MODE_IMPORT,
            $USER->id
        );
        $backupid = $bc->get_backupid();
        $bc->execute_plan();
        $bc->destroy();
        // Without the original the restore has to create the question again.
        $DB->set_field('question', 'name', 'Changed', ['id' => $question->id]);
        $newcourse = $this->getDataGenerator()->create_course();
        $rc = new \restore_controller(
            $backupid,
            $newcourse->id,
            \backup::INTERACTIVE_NO,
            \backup::MODE_GENERAL,
            $USER->id,
            \backup::TARGET_NEW_COURSE
        );
        $this->assertTrue($rc->execute_precheck());
        $rc->execute_plan();
        $rc->destroy();

        $restored = $DB->get_record('question', ['qtype' => 'gear', 'name' => 'Identify the aorta'], '*', MUST_EXIST);
        $options = $DB->get_record('qtype_gear_options', ['questionid' => $restored->id], '*', MUST_EXIST);
        $this->assertSame('multi', $options->selectionmode);
        $files = $DB->get_records_select(
            'files',
            "component = 'qtype_gear' AND filearea = 'model' AND filename <> '.' AND itemid <> ?",
            [$question->id]
        );
        $this->assertCount(1, $files);
        $this->assertEquals($restored->id, reset($files)->itemid);
    }
}
