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
 * Import course module filters from YAML admin page.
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
$PAGE->requires->js_call_amd('format_toolkit/select_menu', 'init');

$manageurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php');
$PAGE->set_url(new moodle_url('/course/format/toolkit/tool/coursefilters/settings/import.php'));

$form = new \tool_coursefilters\form\import_filters_form();

if ($form->is_cancelled()) {
    redirect($manageurl);
} else if ($data = $form->get_data()) {
    require_sesskey();

    $content = $form->get_file_content('importfile');

    $importer = new \tool_coursefilters\import_manager();
    $results = $importer->import_from_yaml($content, $data->conflictaction);

    if (!empty($results['errors'])) {
        foreach ($results['errors'] as $err) {
            \core\notification::error($err);
        }
    } else {
        $msg = \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:import_success', [
            'imported' => $results['imported'],
            'skipped' => $results['skipped'],
        ]);

        \tool_coursefilters\manager::purge_caches();

        redirect($manageurl, $msg, null, \core\output\notification::NOTIFY_SUCCESS);
    }
}

echo $OUTPUT->header();

$pagetitle = \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:import_filters');

echo html_writer::start_div('ftk');

$backbtn = html_writer::link(
    $manageurl,
    $OUTPUT->pix_icon('i/return', '') . s(get_string('back')),
    ['class' => 'btn btn-outline-secondary d-inline-flex align-items-center']
);

$header = html_writer::start_tag('header', ['data-region' => 'page-header']);
$header .= html_writer::start_div('ftk-header-row');
$header .= html_writer::start_div('ftk-header-main');
$header .= html_writer::span($OUTPUT->pix_icon('i/import', ''), 'icon-box', ['aria-hidden' => 'true']);
$header .= html_writer::div(
    html_writer::div(
        html_writer::tag('h2', s($pagetitle), ['class' => 'h4 ftk-title']),
        'ftk-title-row'
    ) . html_writer::tag(
        'p',
        s(\format_toolkit\features\lang_manager::get_string(
            'tool_coursefilters',
            'course_modules_filters:filter_management_desc'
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
$form->display();
echo html_writer::end_div();
echo html_writer::end_tag('section');

echo html_writer::end_div();

echo $OUTPUT->footer();
