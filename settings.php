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
 * Local plugin "Local Seed" - Settings page.
 *
 * @package   local_localseed
 * @copyright 2024 Your Name/Organization
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Only define settings if we're in the site administration context.
if ($hassiteconfig) {
    // Create the main settings page for this plugin.
    $settingspage = new admin_settingpage(
        'local_localseed',
        get_string('pluginname', 'local_localseed')
    );

    // Add a heading section to organize plugin settings.
    $settingspage->add(new admin_setting_heading(
        'local_localseed_settings',
        get_string('setting_heading', 'local_localseed'),
        get_string('setting_heading_desc', 'local_localseed')
    ));

    // Example: Boolean setting to enable/disable a feature.
    $settingspage->add(new admin_setting_configcheckbox(
        'local_localseed/enable_feature',
        get_string('enable_feature', 'local_localseed'),
        get_string('enable_feature_desc', 'local_localseed'),
        1
    ));

    // Example: Text input setting with validation.
    $settingspage->add(new admin_setting_configtext(
        'local_localseed/api_key',
        get_string('api_key', 'local_localseed'),
        get_string('api_key_desc', 'local_localseed'),
        ''
    ));

    // Example: Dropdown selection setting.
    $selectoptions = [
        'option1' => get_string('option1', 'local_localseed'),
        'option2' => get_string('option2', 'local_localseed'),
        'option3' => get_string('option3', 'local_localseed'),
    ];
    $settingspage->add(new admin_setting_configselect(
        'local_localseed/select_option',
        get_string('select_option', 'local_localseed'),
        get_string('select_option_desc', 'local_localseed'),
        'option1',
        $selectoptions
    ));

    // Example: Textarea for longer configuration text.
    $settingspage->add(new admin_setting_configtextarea(
        'local_localseed/description',
        get_string('description', 'local_localseed'),
        get_string('description_desc', 'local_localseed'),
        ''
    ));

    // Register the settings page with the admin interface.
    $ADMIN->add('localplugins', $settingspage);
}
