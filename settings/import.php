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
 * @package    local_toolkit_coursefilters
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('local_toolkit_coursefilters');
$PAGE->set_pagetype('admin-setting-local_toolkit_coursefilters');
$PAGE->requires->js_call_amd('format_toolkit/select_menu', 'init');

$manageurl = new moodle_url('/local/toolkit_coursefilters/settings/manage.php');
$PAGE->set_url(new moodle_url('/local/toolkit_coursefilters/settings/import.php'));

$form = new \local_toolkit_coursefilters\form\import_filters_form();

if ($form->is_cancelled()) {
    redirect($manageurl);
} else if ($data = $form->get_data()) {
    require_sesskey();

    $content = $form->get_file_content('importfile');

    $importer = new \local_toolkit_coursefilters\import_manager();
    $results = $importer->import_from_yaml($content, $data->conflictaction);

    if (!empty($results['errors'])) {
        foreach ($results['errors'] as $err) {
            \core\notification::error($err);
        }
    } else {
        $msg = get_string('course_modules_filters:import_success', 'local_toolkit_coursefilters', [
            'imported' => $results['imported'],
            'skipped' => $results['skipped'],
        ]);

        \local_toolkit_coursefilters\manager::purge_caches();

        redirect($manageurl, $msg, null, \core\output\notification::NOTIFY_SUCCESS);
    }
}

$context = [
    'title' => get_string('course_modules_filters:import_filters', 'local_toolkit_coursefilters'),
    'subtitle' => get_string('course_modules_filters:filter_management_desc', 'local_toolkit_coursefilters'),
    'iconhtml' => $OUTPUT->pix_icon('i/import', ''),
    'backurl' => $manageurl->out(false),
    'formhtml' => $form->render(),
];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_toolkit_coursefilters/settings/form_page', $context);
echo $OUTPUT->footer();
