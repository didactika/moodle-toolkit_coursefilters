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
 * Settings configuration for local_toolkit_coursefilters.
 *
 * @package    local_toolkit_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    if (!$ADMIN->locate('local_toolkit_coursefilters')) {
        $strtitle = get_string('course_modules_filters:course_filters', 'local_toolkit_coursefilters');

        $managepage = new admin_externalpage(
            'local_toolkit_coursefilters',
            $strtitle,
            new moodle_url('/local/toolkit_coursefilters/settings/manage.php'),
            'moodle/site:config'
        );

        if ($ADMIN->locate('format_toolkit_category')) {
            $ADMIN->add('format_toolkit_category', $managepage);
        } else {
            $ADMIN->add('localplugins', $managepage);
        }
    }
}
