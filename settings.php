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
 * Settings for BbCo mailing.
 *
 * @package    local_bbcomailing
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {

    // Category to group settings and management pages.
    $ADMIN->add('localplugins', new admin_category('local_bbcomailing_cat',
        get_string('pluginname', 'local_bbcomailing')));

    // Settings page.
    $settings = new admin_settingpage('local_bbcomailing_settings',
        get_string('settings'));

    $settings->add(new admin_setting_configtext(
        'local_bbcomailing/batchsize',
        get_string('batchsize', 'local_bbcomailing'),
        get_string('batchsize_desc', 'local_bbcomailing'),
        50,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'local_bbcomailing/senddelay',
        get_string('senddelay', 'local_bbcomailing'),
        get_string('senddelay_desc', 'local_bbcomailing'),
        30,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'local_bbcomailing/emailthrottle',
        get_string('emailthrottle', 'local_bbcomailing'),
        get_string('emailthrottle_desc', 'local_bbcomailing'),
        1,
        PARAM_INT
    ));

    $ADMIN->add('local_bbcomailing_cat', $settings);

    // Management page (templates + batches).
    $ADMIN->add('local_bbcomailing_cat', new admin_externalpage(
        'local_bbcomailing_manage',
        get_string('manage', 'local_bbcomailing'),
        new moodle_url('/local/bbcomailing/index.php'),
        'local/bbcomailing:manage'
    ));

    // Send emails page.
    $ADMIN->add('local_bbcomailing_cat', new admin_externalpage(
        'local_bbcomailing_send',
        get_string('sendmails', 'local_bbcomailing'),
        new moodle_url('/local/bbcomailing/send.php'),
        'local/bbcomailing:manage'
    ));
}
