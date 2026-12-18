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
 * Add or edit a course module filter admin page.
 *
 * @package    local_toolkit_coursefilters
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

$id = optional_param('id', 0, PARAM_INT);
admin_externalpage_setup('local_toolkit_coursefilters');
$PAGE->set_pagetype('admin-setting-local_toolkit_coursefilters');
$PAGE->requires->js_call_amd('format_toolkit/select_menu', 'init');

$editurl = new moodle_url('/local/toolkit_coursefilters/settings/edit.php', ['id' => $id]);
$PAGE->set_url($editurl);

$rulesurl = new moodle_url('/local/toolkit_coursefilters/settings/manage.php');
$mform = new \local_toolkit_coursefilters\form\filter_form();

if ($mform->is_cancelled()) {
    redirect($rulesurl);
}

$table = \local_toolkit_coursefilters\manager::get_table_name();

if ($id) {
    $rule = $DB->get_record($table, ['id' => $id], '*', MUST_EXIST);

    $rule->target_modules = json_decode($rule->target_modules, true) ?: [];
    $rule->target_fields = json_decode($rule->target_fields, true) ?: [];

    if (!empty($rule->display_options)) {
        $doptions = @json_decode($rule->display_options, true) ?: [];
        foreach ($doptions as $modname => $options) {
            if (is_array($options)) {
                foreach ($options as $key => $value) {
                    $formkey = $modname . '_' . $key;
                    $rule->{$formkey} = $value;
                }
            }
        }
    }

    $mform->set_data($rule);
    $pagetitle = get_string('course_modules_filters:editfilter', 'local_toolkit_coursefilters');
} else {
    $pagetitle = get_string('course_modules_filters:addnewfilter', 'local_toolkit_coursefilters');
}

if ($data = $mform->get_data()) {
    $currenttime = time();
    $data->timemodified = $currenttime;

    if (!empty($data->id)) {
        $DB->update_record($table, $data);
        $notification = get_string('course_modules_filters:filtersaved', 'local_toolkit_coursefilters');
    } else {
        $data->timecreated = $currenttime;
        $data->sortorder = $DB->count_records($table);
        $DB->insert_record($table, $data);
        $notification = get_string('course_modules_filters:filteradded', 'local_toolkit_coursefilters');
    }

    \local_toolkit_coursefilters\manager::purge_caches();

    redirect($rulesurl, $notification, null, \core\output\notification::NOTIFY_SUCCESS);
}

$context = [
    'title' => $pagetitle,
    'subtitle' => get_string('course_modules_filters:filter_configuration', 'local_toolkit_coursefilters'),
    'iconhtml' => $OUTPUT->pix_icon('i/filter', ''),
    'backurl' => $rulesurl->out(false),
    'formhtml' => $mform->render(),
];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_toolkit_coursefilters/settings/form_page', $context);
echo $OUTPUT->footer();
