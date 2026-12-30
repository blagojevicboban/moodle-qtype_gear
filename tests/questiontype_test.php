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
}
