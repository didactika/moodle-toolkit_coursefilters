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
 * Manage course module filters admin page.
 *
 * @package    local_toolkit_coursefilters
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use local_toolkit_coursefilters\manager;

$title = get_string('course_modules_filters:course_filters', 'local_toolkit_coursefilters');
if (!\format_toolkit\features\feature_manager::handle_feature_status(
    'local_toolkit_coursefilters',
    $title,
    'local_toolkit_coursefilters'
)) {
    exit;
}

admin_externalpage_setup('local_toolkit_coursefilters');
$PAGE->set_pagetype('admin-setting-local_toolkit_coursefilters');
$PAGE->requires->js_call_amd('format_toolkit/table_reorder', 'init');

$action = optional_param('action', '', PARAM_ALPHANUMEXT);
$id = optional_param('id', 0, PARAM_INT);
$ids = optional_param_array('ids', [], PARAM_INT);

$manageurl = new moodle_url('/local/toolkit_coursefilters/settings/manage.php');

if (optional_param('reorder_filters', 0, PARAM_BOOL)) {
    require_sesskey();
    $order = array_values(optional_param_array('order', [], PARAM_INT));
    manager::reorder_filters($order);
    if (optional_param('ajax', 0, PARAM_BOOL)) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'ok']);
        exit;
    }
    redirect($manageurl);
}

if ($action) {
    require_sesskey();

    if ($action === 'delete' && $id) {
        manager::delete_filter($id);
        redirect(
            $manageurl,
            get_string('course_modules_filters:filterdeleted', 'local_toolkit_coursefilters'),
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    } else if ($action === 'toggle' && $id) {
        manager::toggle_filter_status($id);
        redirect($manageurl, get_string('changessaved'), null, \core\output\notification::NOTIFY_SUCCESS);
    } else if ($action === 'bulk_delete' && !empty($ids)) {
        foreach ($ids as $bulkid) {
            manager::delete_filter($bulkid);
        }
        redirect($manageurl, get_string('changessaved'), null, \core\output\notification::NOTIFY_SUCCESS);
    } else if ($action === 'bulk_enable' && !empty($ids)) {
        $table = manager::get_table_name();
        foreach ($ids as $bulkid) {
            $filterrecord = $DB->get_record($table, ['id' => $bulkid]);
            if ($filterrecord && !$filterrecord->status) {
                manager::toggle_filter_status($bulkid);
            }
        }
        redirect($manageurl, get_string('changessaved'), null, \core\output\notification::NOTIFY_SUCCESS);
    } else if ($action === 'bulk_disable' && !empty($ids)) {
        $table = manager::get_table_name();
        foreach ($ids as $bulkid) {
            $filterrecord = $DB->get_record($table, ['id' => $bulkid]);
            if ($filterrecord && $filterrecord->status) {
                manager::toggle_filter_status($bulkid);
            }
        }
        redirect($manageurl, get_string('changessaved'), null, \core\output\notification::NOTIFY_SUCCESS);
    }
}

$filters = manager::get_all_filters();
$sesskey = sesskey();
$exportactionurl = new moodle_url('/local/toolkit_coursefilters/settings/export.php');
$exportallurl = new moodle_url('/local/toolkit_coursefilters/settings/export.php', [
    'all' => 1,
    'sesskey' => $sesskey,
]);

$filteritems = [];
foreach ($filters as $filter) {
    $isenabled = !empty($filter->status);
    $filtername = format_string($filter->name);
    $togglelabel = get_string($isenabled ? 'disable' : 'enable', 'core');

    $modules = json_decode($filter->target_modules ?? '', true) ?: [];
    $modnames = array_map(static function($m) {
        return get_string('modulename', "mod_$m");
    }, $modules);

    $baseurlparams = ['id' => $filter->id, 'sesskey' => $sesskey];
    $toggleurl = new moodle_url(
        '/local/toolkit_coursefilters/settings/manage.php',
        array_merge(['action' => 'toggle'], $baseurlparams)
    );
    $editurl = new moodle_url('/local/toolkit_coursefilters/settings/edit.php', ['id' => $filter->id]);
    $deleteurl = new moodle_url(
        '/local/toolkit_coursefilters/settings/manage.php',
        array_merge(['action' => 'delete'], $baseurlparams)
    );
    $exporturl = new moodle_url('/local/toolkit_coursefilters/settings/export.php', $baseurlparams);

    $filteritems[] = [
        'id' => (int)$filter->id,
        'name' => $filtername,
        'isenabled' => $isenabled,
        'hasmodules' => !empty($modnames),
        'modnames' => implode(', ', $modnames),
        'matchpattern' => $filter->match_pattern,
        'draglabel' => get_string('role_views_drag_handle', 'format_toolkit', $filtername),
        'togglelabel' => $togglelabel,
        'toggleurl' => $toggleurl->out(false),
        'editurl' => $editurl->out(false),
        'exporturl' => $exporturl->out(false),
        'deleteurl' => $deleteurl->out(false),
        'confirmitemmsg' => get_string('deletecheck', 'moodle', $filtername),
    ];
}

$context = [
    'manageurl' => $manageurl->out(false),
    'addurl' => (new moodle_url('/local/toolkit_coursefilters/settings/edit.php'))->out(false),
    'importurl' => (new moodle_url('/local/toolkit_coursefilters/settings/import.php'))->out(false),
    'exporturl' => $exportactionurl->out(false),
    'exportallurl' => $exportallurl->out(false),
    'sesskey' => $sesskey,
    'isdisabled' => !\format_toolkit\features\feature_manager::is_feature_enabled('local_toolkit_coursefilters'),
    'hasfilters' => !empty($filteritems),
    'filtercount' => count($filteritems),
    'initialselectedcount' => get_string('course_modules_filters:selected_count', 'local_toolkit_coursefilters', 0),
    'selectedcounttemplate' => get_string('course_modules_filters:selected_count', 'local_toolkit_coursefilters', '{$a}'),
    'bulkconfirmmsg' => get_string('course_modules_filters:deletecheckbulk', 'local_toolkit_coursefilters'),
    'filters' => $filteritems,
];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_toolkit_coursefilters/settings/manage', $context);
echo $OUTPUT->footer();
