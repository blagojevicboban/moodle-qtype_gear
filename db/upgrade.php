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
 * Upgrade steps of qtype_gear.
 *
 * @package    qtype_gear
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade the GEAR question type.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_qtype_gear_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2026122401) {
        $table = new xmldb_table('qtype_gear_options');
        $previous = 'correctparts';
        foreach (['correctfeedback', 'partiallycorrectfeedback', 'incorrectfeedback'] as $name) {
            $text = new xmldb_field($name, XMLDB_TYPE_TEXT, null, null, null, null, null, $previous);
            if (!$dbman->field_exists($table, $text)) {
                $dbman->add_field($table, $text);
            }
            $format = new xmldb_field($name . 'format', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '1', $name);
            if (!$dbman->field_exists($table, $format)) {
                $dbman->add_field($table, $format);
            }
            $previous = $name . 'format';
        }
        upgrade_plugin_savepoint(true, 2026122401, 'qtype', 'gear');
    }

    if ($oldversion < 2026123002) {
        $table = new xmldb_table('qtype_gear_options');
        $field = new xmldb_field('hidepartname', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '1', 'correctparts');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026123002, 'qtype', 'gear');
    }

    if ($oldversion < 2026123003) {
        $table = new xmldb_table('qtype_gear_options');
        $field = new xmldb_field('height', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '360', 'hidepartname');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026123003, 'qtype', 'gear');
    }

    if ($oldversion < 2026123004) {
        $table = new xmldb_table('qtype_gear_options');
        $fields = [
            new xmldb_field('selectionmode', XMLDB_TYPE_CHAR, '10', null, XMLDB_NOTNULL, null, 'single', 'height'),
            new xmldb_field('targetpoint', XMLDB_TYPE_CHAR, '100', null, null, null, null, 'selectionmode'),
            new xmldb_field('tolerance', XMLDB_TYPE_NUMBER, '10, 4', null, XMLDB_NOTNULL, null, '0.2500', 'targetpoint'),
            new xmldb_field('partaliases', XMLDB_TYPE_TEXT, null, null, null, null, null, 'tolerance'),
            new xmldb_field('camera', XMLDB_TYPE_CHAR, '120', null, null, null, null, 'partaliases'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026123004, 'qtype', 'gear');
    }

    if ($oldversion < 2027010101) {
        $table = new xmldb_table('qtype_gear_options');
        $field = new xmldb_field('aihints', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'incorrectfeedbackformat');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2027010101, 'qtype', 'gear');
    }

    return true;
}
