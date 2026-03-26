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
 * Local plugin "Local Seed" - Database upgrade file.
 *
 * @package   local_localseed
 * @copyright 2024 Your Name/Organization
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Upgrade callback for Local Seed plugin database schema.
 *
 * Handles database schema changes across plugin versions.
 * Each version increment should have upgrade code to migrate data.
 *
 * @param int $oldversion The previously installed version code.
 * @return bool True on success, false on failure.
 * @throws \Exception If upgrade fails.
 */
function xmldb_local_localseed_upgrade(int $oldversion): bool {
    global $DB;

    $dbman = $DB->get_manager();

    // Version 2024010200 - Example: Add a new field to existing table.
    if ($oldversion < 2024010200) {
        $table = new xmldb_table('local_localseed_data');
        $field = new xmldb_field(
            'notes',                    // Field name.
            XMLDB_TYPE_TEXT,            // Field type.
            null,                       // Field length (null for text).
            null,                       // Unsigned.
            false,                      // Not null.
            null,                       // Default value.
            'Additional notes'          // Field comment.
        );

        // Add field if it does not exist.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Update version checkpoint.
        upgrade_plugin_savepoint(true, 2024010200, 'local', 'localseed');
    }

    // Example: Version 2024010300 - Create an index.
    if ($oldversion < 2024010300) {
        $table = new xmldb_table('local_localseed_data');
        $index = new xmldb_index('created_idx', XMLDB_INDEX_NOTUNIQUE, array('created'));

        // Check if index does not exist, then add it.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Update the version in the database.
        upgrade_plugin_savepoint(true, 2024010300, 'local', 'localseed');
    }

    return true;
}
