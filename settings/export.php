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
 * Export course module filters in YAML format.
 *
 * @package    tool_coursefilters
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/course/format/toolkit/lib.php');

admin_externalpage_setup('tool_coursefilters');
$PAGE->set_pagetype('admin-setting-tool_coursefilters');
require_sesskey();

$id = optional_param('id', 0, PARAM_INT);
$all = optional_param('all', 0, PARAM_INT);
$ids = optional_param_array('ids', [], PARAM_INT);

$exporter = new \tool_coursefilters\export_manager();

if ($id) {
    $result = $exporter->export_single_filter($id);
} elseif ($all) {
    $result = $exporter->export_bulk_filters();
} elseif (!empty($ids)) {
    $result = $exporter->export_bulk_filters($ids);
} else {
    redirect(new moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php'));
}

if ($result) {
    send_temp_file($result['path'], $result['name']);
} else {
    redirect(
        new moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php'),
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:nofilters'),
        null,
        \core\output\notification::NOTIFY_WARNING
    );
}
