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

require_once(__DIR__ . '/../../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/course/format/toolkit/lib.php');

$id = optional_param('id', 0, PARAM_INT);
admin_externalpage_setup('tool_coursefilters');
$PAGE->set_pagetype('admin-setting-tool_coursefilters');

$editurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/edit.php', ['id' => $id]);
$PAGE->set_url($editurl);

$rulesurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php');
$mform = new \tool_coursefilters\form\filter_form();

if ($mform->is_cancelled()) {
    redirect($rulesurl);
}

$table = \tool_coursefilters\manager::get_table_name();

if ($id) {
    $rule = $DB->get_record($table, ['id' => $id], '*', MUST_EXIST);

    $rule->target_modules = json_decode($rule->target_modules, true) ?: [];
    $rule->target_fields = json_decode($rule->target_fields, true) ?: [];

    if (!empty($rule->display_options)) {
        $d_options = @json_decode($rule->display_options, true) ?: [];
        foreach ($d_options as $modname => $options) {
            if (is_array($options)) {
                foreach ($options as $key => $value) {
                    $formkey = $modname . '_' . $key;
                    $rule->{$formkey} = $value;
                }
            }
        }
    }

    $mform->set_data($rule);
    $pagetitle = \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:editfilter');
} else {
    $pagetitle = \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:addnewfilter');
}

if ($data = $mform->get_data()) {
    $currenttime = time();
    $data->timemodified = $currenttime;

    if (!empty($data->id)) {
        $DB->update_record($table, $data);
        $notification = \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filtersaved');
    } else {
        $data->timecreated = $currenttime;
        $data->sortorder = $DB->count_records($table);
        $DB->insert_record($table, $data);
        $notification = \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filteradded');
    }

    \tool_coursefilters\manager::purge_caches();

    redirect($rulesurl, $notification, null, \core\output\notification::NOTIFY_SUCCESS);
}

echo $OUTPUT->header();
echo $OUTPUT->heading($pagetitle);

$mform->display();

echo $OUTPUT->footer();
