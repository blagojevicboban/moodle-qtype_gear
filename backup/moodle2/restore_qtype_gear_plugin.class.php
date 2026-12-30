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
 * Restore of the GEAR question options.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Restores qtype_gear_options.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class restore_qtype_gear_plugin extends restore_qtype_plugin {
    /**
     * Returns the paths to be handled by the plugin at question level.
     *
     * @return restore_path_element[]
     */
    protected function define_question_plugin_structure() {
        return [new restore_path_element('gear', $this->get_pathfor('/gear'))];
    }

    /**
     * Process the qtype/gear element.
     *
     * @param array $data
     */
    public function process_gear($data) {
        global $DB;

        $data = (object) $data;
        $oldid = $data->id;

        if ($this->get_mappingid('question_created', $this->get_old_parentid('question'))) {
            $data->questionid = $this->get_new_parentid('question');
            if (!isset($data->hidepartname)) {
                $data->hidepartname = 1;
            }
            if (!isset($data->height)) {
                $data->height = 360;
            }
            if (!isset($data->selectionmode)) {
                $data->selectionmode = 'single';
            }
            if (!isset($data->tolerance)) {
                $data->tolerance = 0.25;
            }
            $newid = $DB->insert_record('qtype_gear_options', $data);
            $this->set_mapping('qtype_gear_options', $oldid, $newid);
        }
    }

    /**
     * Restore uploaded model files after the question is restored.
     */
    protected function after_execute_question() {
        $this->add_related_files('qtype_gear', 'model', 'question');
    }

    /**
     * Exclude primary and foreign keys from identity hash.
     *
     * @return array
     */
    protected function define_excluded_identity_hash_fields(): array {
        return ['/gear/id', '/gear/questionid'];
    }

    /**
     * Links in the combined feedback to decode on restore.
     *
     * @return restore_decode_content[]
     */
    public static function define_decode_contents() {
        $fields = ['correctfeedback', 'partiallycorrectfeedback', 'incorrectfeedback'];
        return [new restore_decode_content('qtype_gear_options', $fields, 'qtype_gear_options')];
    }
}
