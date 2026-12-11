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

$title = \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:course_filters');
if (!\format_toolkit\features\feature_manager::handle_feature_status(
    'tool_coursefilters',
    $title,
    'tool_coursefilters'
)) {
    exit;
}

admin_externalpage_setup('tool_coursefilters');
$PAGE->set_pagetype('admin-setting-tool_coursefilters');

$action = optional_param('action', '', PARAM_ALPHANUMEXT);
$id = optional_param('id', 0, PARAM_INT);
$ids = optional_param_array('ids', [], PARAM_INT);

$manageurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php');

use tool_coursefilters\manager;

if ($action) {
    require_sesskey();

    if ($action === 'delete' && $id) {
        manager::delete_filter($id);
        redirect(
            $manageurl,
            \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filterdeleted'),
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    } elseif ($action === 'toggle' && $id) {
        manager::toggle_filter_status($id);
        redirect($manageurl, get_string('changessaved'), null, \core\output\notification::NOTIFY_SUCCESS);
    } elseif (($action === 'moveup' || $action === 'movedown') && $id) {
        manager::move_filter_priority($id, $action);
        redirect($manageurl);
    } elseif ($action === 'bulk_delete' && !empty($ids)) {
        foreach ($ids as $bulk_id) manager::delete_filter($bulk_id);
        redirect($manageurl, get_string('changessaved'), null, \core\output\notification::NOTIFY_SUCCESS);
    } elseif ($action === 'bulk_enable' && !empty($ids)) {
        global $DB;
        $table = manager::get_table_name();
        foreach ($ids as $bulk_id) {
            $f = $DB->get_record($table, ['id' => $bulk_id]);
            if ($f && !$f->status) manager::toggle_filter_status($bulk_id);
        }
        redirect($manageurl, get_string('changessaved'), null, \core\output\notification::NOTIFY_SUCCESS);
    } elseif ($action === 'bulk_disable' && !empty($ids)) {
        global $DB;
        $table = manager::get_table_name();
        foreach ($ids as $bulk_id) {
            $f = $DB->get_record($table, ['id' => $bulk_id]);
            if ($f && $f->status) manager::toggle_filter_status($bulk_id);
        }
        redirect($manageurl, get_string('changessaved'), null, \core\output\notification::NOTIFY_SUCCESS);
    }
}

echo $OUTPUT->header();

$addurl       = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/edit.php');
$importurl    = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/import.php');
$exportallurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/export.php', ['all' => 1, 'sesskey' => sesskey()]);

echo html_writer::start_div('d-flex justify-content-between align-items-center mb-3');
echo $OUTPUT->heading(\format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:course_filters'), 2, 'mb-0');

$import_content    = html_writer::tag('i', '', ['class' => 'fa fa-upload mr-2']) . get_string('import');
$exportall_content = html_writer::tag('i', '', ['class' => 'fa fa-file-archive-o mr-2'])
    . \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:export_all');

echo html_writer::div(
    html_writer::link($importurl, $import_content, ['class' => 'btn btn-primary mr-2']) .
    html_writer::link($exportallurl, $exportall_content, ['class' => 'btn btn-outline-secondary'])
);
echo html_writer::end_div();

if (!\format_toolkit\features\feature_manager::is_feature_enabled('tool_coursefilters')) {
    echo $OUTPUT->notification(
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_disabled_warning'),
        \core\output\notification::NOTIFY_WARNING
    );
}

echo html_writer::tag(
    'p',
    \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_management_desc'),
    ['class' => 'text-muted mb-4']
);

$filters = manager::get_all_filters();

if (empty($filters)) {
    echo $OUTPUT->notification(
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:nofilters'),
        'info',
        false
    );
} else {
    echo html_writer::start_tag('form', ['method' => 'post', 'action' => $manageurl, 'id' => 'filters-manage-form']);
    echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);

    $confirmbulkmsg = addslashes_js(
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:deletecheckbulk')
    );

    echo html_writer::start_div('mb-3', ['id' => 'bulk-actions-wrapper']);
    echo html_writer::start_div('d-none align-items-center', ['id' => 'bulk-actions-container']);

    echo html_writer::tag(
        'span',
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:selected_count', 0),
        ['class' => 'font-weight-bold mr-3', 'id' => 'bulk-count-display']
    );

    echo html_writer::tag('button', $OUTPUT->pix_icon('t/show', '', 'moodle', ['class' => 'text-white mr-1']) . get_string('enable'), ['type' => 'submit', 'name' => 'action', 'value' => 'bulk_enable', 'id' => 'bulk-enable-btn', 'class' => 'btn btn-sm btn-info text-white mr-2 d-none align-items-center']);

    $disable_content = html_writer::tag('i', '', ['class' => 'fa fa-ban mr-1']) . get_string('disable');
    echo html_writer::tag('button', $disable_content, ['type' => 'submit', 'name' => 'action', 'value' => 'bulk_disable', 'id' => 'bulk-disable-btn', 'class' => 'btn btn-sm btn-secondary bulk-btn-disable mr-1 d-none align-items-center']);

    echo html_writer::tag('button', $OUTPUT->pix_icon('i/export', '', 'moodle', ['class' => 'text-white mr-1']) . get_string('export', 'core_grades'), ['type' => 'submit', 'formaction' => (new moodle_url('/course/format/toolkit/tool/coursefilters/settings/export.php'))->out(), 'class' => 'btn btn-sm btn-info text-white mr-2 d-flex align-items-center']);
    echo html_writer::tag('button', $OUTPUT->pix_icon('t/delete', '', 'moodle', ['class' => 'text-white mr-1']) . get_string('delete'), ['type' => 'submit', 'name' => 'action', 'value' => 'bulk_delete', 'class' => 'btn btn-sm btn-danger d-flex align-items-center', 'onclick' => "return confirm('{$confirmbulkmsg}');"]);

    echo html_writer::end_div();
    echo html_writer::end_div();

    $table = new html_table();
    $table->attributes['class'] = 'admintable generaltable';
    $table->head = [
        html_writer::empty_tag('input', ['type' => 'checkbox', 'id' => 'select-all-filters']),
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_name'),
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:target_modules'),
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_match_pattern'),
        get_string('actions')
    ];

    $count = count($filters);
    $filterlist = array_values($filters);

    foreach ($filterlist as $index => $filter) {
        $is_enabled = !empty($filter->status);
        $toggleicon = $OUTPUT->pix_icon($is_enabled ? 't/hide' : 't/show', get_string($is_enabled ? 'disable' : 'enable', 'core'));

        $modules = json_decode($filter->target_modules ?? '', true) ?: [];
        $modnames = array_map(function($m) { return get_string('modulename', "mod_$m"); }, $modules);
        $modvisual = empty($modnames) ? html_writer::tag('em', get_string('none')) : implode(', ', $modnames);

        $baseurlparams = ['id' => $filter->id, 'sesskey' => sesskey()];
        $toggleurl   = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php', array_merge(['action' => 'toggle'], $baseurlparams));
        $editurl     = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/edit.php', ['id' => $filter->id]);
        $deleteurl   = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php', array_merge(['action' => 'delete'], $baseurlparams));
        $moveupurl   = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php', array_merge(['action' => 'moveup'], $baseurlparams));
        $movedownurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php', array_merge(['action' => 'movedown'], $baseurlparams));
        $exporturl   = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/export.php', $baseurlparams);

        $confirmitemmsg = get_string('deletecheck', 'moodle', format_string($filter->name));

        $actions = [];

        $actions[] = ($index > 0) ? html_writer::link($moveupurl, $OUTPUT->pix_icon('t/up', get_string('moveup')), ['class' => 'mr-2']) : html_writer::span($OUTPUT->spacer(), 'mr-2');
        $actions[] = ($index < $count - 1) ? html_writer::link($movedownurl, $OUTPUT->pix_icon('t/down', get_string('movedown')), ['class' => 'mr-2']) : html_writer::span($OUTPUT->spacer(), 'mr-2');

        $actions[] = html_writer::link($toggleurl, $toggleicon, ['class' => 'mr-2']);
        $actions[] = html_writer::link($editurl, $OUTPUT->pix_icon('t/edit', get_string('edit')), ['class' => 'mr-2']);
        $actions[] = html_writer::link($exporturl, $OUTPUT->pix_icon('i/export', get_string('export', 'core_grades')), ['class' => 'mr-2', 'title' => get_string('export', 'core_grades')]);
        $actions[] = html_writer::link($deleteurl, $OUTPUT->pix_icon('t/delete', get_string('delete')), ['data-confirm' => $confirmitemmsg]);

        $checkbox = html_writer::empty_tag('input', ['type' => 'checkbox', 'name' => 'ids[]', 'value' => $filter->id, 'class' => 'filter-select', 'data-status' => $is_enabled ? '1' : '0']);

        $row = new html_table_row([$checkbox, format_string($filter->name), $modvisual, html_writer::tag('code', s($filter->match_pattern)), implode('', $actions)]);
        if (!$is_enabled) $row->attributes['class'] = 'dimmed_text';
        $table->data[] = $row;
    }

    echo html_writer::table($table);
    echo html_writer::end_tag('form');

    $strselectedtemplate = addslashes_js(
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:selected_count', '{$a}')
    );

    echo html_writer::tag('script', "
        document.getElementById('filters-manage-form').addEventListener('change', e => {
            if (e.target.id === 'select-all-filters') {
                document.querySelectorAll('.filter-select').forEach(c => c.checked = e.target.checked);
            }
            let chk = Array.from(document.querySelectorAll('.filter-select:checked'));
            document.getElementById('bulk-actions-container').className = chk.length ? 'd-flex align-items-center' : 'd-none';
            if(chk.length) {
                let countStr = '{$strselectedtemplate}'.replace('{\$a}', chk.length);
                document.getElementById('bulk-count-display').textContent = countStr;
                document.getElementById('bulk-enable-btn').className = chk.some(c => c.dataset.status=='0') ? 'btn btn-sm btn-info text-white mr-2 d-flex align-items-center' : 'd-none';
                document.getElementById('bulk-disable-btn').className = chk.some(c => c.dataset.status=='1') ? 'btn btn-sm btn-secondary bulk-btn-disable mr-1 d-flex align-items-center' : 'd-none';
            }
        });
    ");
}

echo html_writer::div(
    html_writer::link(
        $addurl,
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:addnewfilter'),
        ['class' => 'btn btn-primary']
    ),
    'mt-3 mb-4'
);

echo $OUTPUT->footer();
