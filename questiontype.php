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
        return ['qtype_gear_options', 'model', 'clip', 'correctparts'];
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
     * The right parts are the possible right responses.
     *
     * @param stdClass $questiondata
     * @return array
     */
    public function get_possible_responses($questiondata) {
        $parts = qtype_gear_question::split_parts($questiondata->options->correctparts ?? '');
        $responses = [];
        foreach ($parts as $part) {
            $responses[$part] = new question_possible_response($part, 1);
        }
        $responses[null] = question_possible_response::no_response();
        return [$questiondata->id => $responses];
    }
}
