<?php
// This file is part of Moodle - http://moodle.org/.

defined('MOODLE_INTERNAL') || die();

/**
 * Upgrade steps for local_th_bundleassign_api.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_th_bundleassign_api_upgrade($oldversion) {
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2026081800) {
        $table = new xmldb_table('th_combo');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('name', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $table->add_field('shortname', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $table->add_field('study_time', XMLDB_TYPE_NUMBER, '10, 2', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('courses', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2026081800, 'local', 'th_bundleassign_api');
    }

    if ($oldversion < 2026081806) {
        $table = new xmldb_table('th_bundleassign_api');
        $field = new xmldb_field(
            'type',
            XMLDB_TYPE_CHAR,
            '20',
            null,
            XMLDB_NOTNULL,
            null,
            'combo',
            'status'
        );

        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Backfill existing service records from their saved enrolment payload.
        $records = $DB->get_recordset('th_bundleassign_api', null, '', 'id, all_remote_course');
        foreach ($records as $record) {
            $courses = json_decode($record->all_remote_course, true);
            $type = strtolower(trim((string)($courses[0]['type'] ?? 'combo')));
            if ($type === 'service') {
                $DB->set_field('th_bundleassign_api', 'type', 'service', ['id' => $record->id]);
            }
        }
        $records->close();

        upgrade_plugin_savepoint(true, 2026081806, 'local', 'th_bundleassign_api');
    }

    if ($oldversion < 2026082400) {
        $combotable = new xmldb_table('th_combo');
        $shortnameindex = new xmldb_index('shortname', XMLDB_INDEX_UNIQUE, ['shortname']);
        if (!$dbman->index_exists($combotable, $shortnameindex)) {
            $dbman->add_index($combotable, $shortnameindex);
        }

        $stagetable = new xmldb_table('th_combo_stage');
        $stagetable->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $stagetable->add_field('comboid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $stagetable->add_field('name', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $stagetable->add_field('sequence', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $stagetable->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $stagetable->add_key('comboid', XMLDB_KEY_FOREIGN, ['comboid'], 'th_combo', ['id']);
        $stagetable->add_index('combosequence', XMLDB_INDEX_UNIQUE, ['comboid', 'sequence']);
        if (!$dbman->table_exists($stagetable)) {
            $dbman->create_table($stagetable);
        }

        $slottable = new xmldb_table('th_combo_slot');
        $slottable->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $slottable->add_field('stageid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $slottable->add_field('name', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $slottable->add_field('study_time', XMLDB_TYPE_NUMBER, '10, 2', null, XMLDB_NOTNULL, null, '0');
        $slottable->add_field('sequence', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $slottable->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $slottable->add_key('stageid', XMLDB_KEY_FOREIGN, ['stageid'], 'th_combo_stage', ['id']);
        $slottable->add_index('stagesequence', XMLDB_INDEX_UNIQUE, ['stageid', 'sequence']);
        if (!$dbman->table_exists($slottable)) {
            $dbman->create_table($slottable);
        }

        $coursemaptable = new xmldb_table('th_combo_slot_course');
        $coursemaptable->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $coursemaptable->add_field('slotid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $coursemaptable->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $coursemaptable->add_field('sequence', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $coursemaptable->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $coursemaptable->add_key('slotid', XMLDB_KEY_FOREIGN, ['slotid'], 'th_combo_slot', ['id']);
        $coursemaptable->add_key('courseid', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);
        $coursemaptable->add_index('slotcourse', XMLDB_INDEX_UNIQUE, ['slotid', 'courseid']);
        $coursemaptable->add_index('slotsequence', XMLDB_INDEX_UNIQUE, ['slotid', 'sequence']);
        if (!$dbman->table_exists($coursemaptable)) {
            $dbman->create_table($coursemaptable);
        }

        // Existing JSON data is intentionally discarded; new writes use the normalized tables.
        $coursesfield = new xmldb_field('courses');
        if ($dbman->field_exists($combotable, $coursesfield)) {
            $dbman->drop_field($combotable, $coursesfield);
        }

        upgrade_plugin_savepoint(true, 2026082400, 'local', 'th_bundleassign_api');
    }

    if ($oldversion < 2026082700) {
        $table = new xmldb_table('th_bundleassign_api_log');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('username', XMLDB_TYPE_CHAR, '100', null, XMLDB_NOTNULL, null, null);
        $table->add_field('combo_shortname', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $table->add_field('status', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, 'success');
        $table->add_field('requestdata', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null);
        $table->add_field('responsedata', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null);
        $table->add_field('durationms', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_index('status', XMLDB_INDEX_NOTUNIQUE, ['status']);
        $table->add_index('timecreated', XMLDB_INDEX_NOTUNIQUE, ['timecreated']);
        $table->add_index('username', XMLDB_INDEX_NOTUNIQUE, ['username']);

        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2026082700, 'local', 'th_bundleassign_api');
    }

    if ($oldversion < 2026082701) {
        // Refresh role capabilities so managers receive viewlogs by default.
        upgrade_plugin_savepoint(true, 2026082701, 'local', 'th_bundleassign_api');
    }

    if ($oldversion < 2026082900) {
        $table = new xmldb_table('th_bundleassign_api_log');
        $field = new xmldb_field('action', XMLDB_TYPE_CHAR, '30', null, XMLDB_NOTNULL, null, 'enrol', 'id');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $index = new xmldb_index('action', XMLDB_INDEX_NOTUNIQUE, ['action']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }
        upgrade_plugin_savepoint(true, 2026082900, 'local', 'th_bundleassign_api');
    }

    if ($oldversion < 2026112502) {
        $bundleassign = new xmldb_table('th_bundleassign_api');
        $typefield = new xmldb_field('type', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, 'combo', 'status');
        if (!$dbman->field_exists($bundleassign, $typefield)) {
            $dbman->add_field($bundleassign, $typefield);
        }

        $companytable = new xmldb_table('th_company');
        $companytable->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $companytable->add_field('name', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $companytable->add_field('company_code', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $companytable->add_field('lms_company_id', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $companytable->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $companytable->add_index('company_code_uix', XMLDB_INDEX_UNIQUE, ['company_code']);
        $companytable->add_index('lms_company_id_uix', XMLDB_INDEX_UNIQUE, ['lms_company_id']);
        if (!$dbman->table_exists($companytable)) {
            $dbman->create_table($companytable);
        }

        $combotable = new xmldb_table('th_combo');
        $combotable->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $combotable->add_field('name', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $combotable->add_field('shortname', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $combotable->add_field('study_time', XMLDB_TYPE_NUMBER, '10, 2', null, XMLDB_NOTNULL, null, '0');
        $combotable->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $combotable->add_index('shortname', XMLDB_INDEX_UNIQUE, ['shortname']);
        if (!$dbman->table_exists($combotable)) {
            $dbman->create_table($combotable);
        }

        $stagetable = new xmldb_table('th_combo_stage');
        $stagetable->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $stagetable->add_field('comboid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $stagetable->add_field('name', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $stagetable->add_field('sequence', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $stagetable->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $stagetable->add_key('comboid', XMLDB_KEY_FOREIGN, ['comboid'], 'th_combo', ['id']);
        $stagetable->add_index('combosequence', XMLDB_INDEX_UNIQUE, ['comboid', 'sequence']);
        if (!$dbman->table_exists($stagetable)) {
            $dbman->create_table($stagetable);
        }

        $slottable = new xmldb_table('th_combo_slot');
        $slottable->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $slottable->add_field('stageid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $slottable->add_field('name', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $slottable->add_field('study_time', XMLDB_TYPE_NUMBER, '10, 2', null, XMLDB_NOTNULL, null, '0');
        $slottable->add_field('sequence', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $slottable->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $slottable->add_key('stageid', XMLDB_KEY_FOREIGN, ['stageid'], 'th_combo_stage', ['id']);
        $slottable->add_index('stagesequence', XMLDB_INDEX_UNIQUE, ['stageid', 'sequence']);
        if (!$dbman->table_exists($slottable)) {
            $dbman->create_table($slottable);
        }

        $coursemaptable = new xmldb_table('th_combo_slot_course');
        $coursemaptable->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $coursemaptable->add_field('slotid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $coursemaptable->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $coursemaptable->add_field('sequence', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $coursemaptable->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $coursemaptable->add_key('slotid', XMLDB_KEY_FOREIGN, ['slotid'], 'th_combo_slot', ['id']);
        $coursemaptable->add_key('courseid', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);
        $coursemaptable->add_index('slotcourse', XMLDB_INDEX_UNIQUE, ['slotid', 'courseid']);
        $coursemaptable->add_index('slotsequence', XMLDB_INDEX_UNIQUE, ['slotid', 'sequence']);
        if (!$dbman->table_exists($coursemaptable)) {
            $dbman->create_table($coursemaptable);
        }

        $logtable = new xmldb_table('th_bundleassign_api_log');
        $logtable->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $logtable->add_field('action', XMLDB_TYPE_CHAR, '30', null, XMLDB_NOTNULL, null, 'enrol');
        $logtable->add_field('username', XMLDB_TYPE_CHAR, '100', null, null, null, null);
        $logtable->add_field('combo_shortname', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $logtable->add_field('status', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, 'success');
        $logtable->add_field('requestdata', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $logtable->add_field('responsedata', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $logtable->add_field('durationms', XMLDB_TYPE_INTEGER, '10', null, null, null, '0');
        $logtable->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $logtable->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $logtable->add_index('status', XMLDB_INDEX_NOTUNIQUE, ['status']);
        $logtable->add_index('action', XMLDB_INDEX_NOTUNIQUE, ['action']);
        $logtable->add_index('timecreated', XMLDB_INDEX_NOTUNIQUE, ['timecreated']);
        $logtable->add_index('username', XMLDB_INDEX_NOTUNIQUE, ['username']);
        if (!$dbman->table_exists($logtable)) {
            $dbman->create_table($logtable);
        }

        upgrade_plugin_savepoint(true, 2026112502, 'local', 'th_bundleassign_api');
    }

    if ($oldversion < 2026112601) {
        $bundleassign = new xmldb_table('th_bundleassign_api');
        $unitfield = new xmldb_field(
            'study_time_unit',
            XMLDB_TYPE_CHAR,
            '10',
            null,
            XMLDB_NOTNULL,
            null,
            'month',
            'study_time'
        );
        if (!$dbman->field_exists($bundleassign, $unitfield)) {
            $dbman->add_field($bundleassign, $unitfield);
        }

        // Preserve any legacy UAT config if present, otherwise default to month.
        $currentunit = get_config('local_th_bundleassign_api', 'study_time_unit');
        if ($currentunit === false || $currentunit === '') {
            $legacyunit = get_config('local_th_bundleassign_api', 'service_study_time_unit');
            $legacyunit = strtolower(trim((string)$legacyunit));
            if (!in_array($legacyunit, ['day', 'week', 'month', 'year'], true)) {
                $legacyunit = 'month';
            }
            set_config('study_time_unit', $legacyunit, 'local_th_bundleassign_api');
        }

        upgrade_plugin_savepoint(true, 2026112601, 'local', 'th_bundleassign_api');
    }

    return true;
}
