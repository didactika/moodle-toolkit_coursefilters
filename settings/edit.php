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
 * @package    tool_coursefilters
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/course/format/toolkit/lib.php');

$id = optional_param('id', 0, PARAM_INT);
admin_externalpage_setup('tool_coursefilters');
$PAGE->set_pagetype('admin-setting-tool_coursefilters');
$PAGE->requires->js_call_amd('format_toolkit/select_menu', 'init');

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

echo html_writer::start_div('ftk');

$backbtn = html_writer::link(
    $rulesurl,
    $OUTPUT->pix_icon('i/return', '') . s(get_string('back')),
    ['class' => 'btn btn-outline-secondary d-inline-flex align-items-center']
);

$header = html_writer::start_tag('header', ['data-region' => 'page-header']);
$header .= html_writer::start_div('ftk-header-row');
$header .= html_writer::start_div('ftk-header-main');
$header .= html_writer::span($OUTPUT->pix_icon('i/filter', ''), 'icon-box', ['aria-hidden' => 'true']);
$header .= html_writer::div(
    html_writer::div(
        html_writer::tag('h2', s($pagetitle), ['class' => 'h4 ftk-title']),
        'ftk-title-row'
    ) . html_writer::tag(
        'p',
        s(\format_toolkit\features\lang_manager::get_string(
            'tool_coursefilters',
            'course_modules_filters:filter_configuration'
        )),
        ['class' => 'ftk-subtitle']
    )
);
$header .= html_writer::end_div();
$header .= html_writer::div($backbtn, 'ftk-header-actions');
$header .= html_writer::end_div();
$header .= html_writer::end_tag('header');
echo $header;

echo html_writer::start_tag('section', ['class' => 'card']);
echo html_writer::start_div('card-body');
$mform->display();
echo html_writer::end_div();
echo html_writer::end_tag('section');

echo html_writer::end_div();

echo $OUTPUT->footer();
