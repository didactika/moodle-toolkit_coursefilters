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

admin_externalpage_setup('tool_coursefilters');
$PAGE->set_pagetype('admin-setting-tool_coursefilters');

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
            'skipped'  => $results['skipped']
        ]);

        \tool_coursefilters\manager::purge_caches();

        redirect($manageurl, $msg, null, \core\output\notification::NOTIFY_SUCCESS);
    }
}

echo $OUTPUT->header();
echo $OUTPUT->heading(\format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:import_filters'));

$form->display();

echo $OUTPUT->footer();
