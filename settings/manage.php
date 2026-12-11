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
 * @package    tool_coursefilters
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/course/format/toolkit/lib.php');

use tool_coursefilters\manager;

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
$PAGE->requires->js_call_amd('format_toolkit/table_reorder', 'init');

$action = optional_param('action', '', PARAM_ALPHANUMEXT);
$id = optional_param('id', 0, PARAM_INT);
$ids = optional_param_array('ids', [], PARAM_INT);

$manageurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php');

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
            \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filterdeleted'),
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

echo $OUTPUT->header();

$addurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/edit.php');
$importurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/import.php');
$exportallurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/export.php', [
    'all' => 1,
    'sesskey' => sesskey(),
]);

$filters = manager::get_all_filters();

echo html_writer::start_div('ftk');

$countbadge = !empty($filters)
    ? html_writer::span((string)count($filters), 'badge badge-pill badge-secondary')
    : '';

$importbtn = html_writer::link(
    $importurl,
    $OUTPUT->pix_icon('i/import', '') . s(get_string('import')),
    ['class' => 'btn btn-outline-secondary d-inline-flex align-items-center']
);
$exportallbtn = !empty($filters)
    ? html_writer::link(
        $exportallurl,
        $OUTPUT->pix_icon('i/export', '') . s(
            \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:export_all')
        ),
        ['class' => 'btn btn-outline-secondary d-inline-flex align-items-center']
    )
    : '';
$addbtn = html_writer::link(
    $addurl,
    $OUTPUT->pix_icon('t/add', '') . s(
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:addnewfilter')
    ),
    ['class' => 'btn btn-primary d-inline-flex align-items-center']
);

$header = html_writer::start_tag('header', ['data-region' => 'page-header']);
$header .= html_writer::start_div('ftk-header-row');
$header .= html_writer::start_div('ftk-header-main');
$header .= html_writer::span($OUTPUT->pix_icon('i/filter', ''), 'icon-box', ['aria-hidden' => 'true']);
$header .= html_writer::div(
    html_writer::div(
        html_writer::tag(
            'h2',
            s(\format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:course_filters')),
            ['class' => 'h4 ftk-title']
        ) . $countbadge,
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
$header .= html_writer::div($importbtn . $exportallbtn . $addbtn, 'ftk-header-actions');
$header .= html_writer::end_div();
$header .= html_writer::end_tag('header');
echo $header;

if (!\format_toolkit\features\feature_manager::is_feature_enabled('tool_coursefilters')) {
    echo html_writer::div(
        html_writer::span($OUTPUT->pix_icon('i/warning', ''), 'icon-box', ['aria-hidden' => 'true'])
            . html_writer::div(
                s(\format_toolkit\features\lang_manager::get_string(
                    'tool_coursefilters',
                    'course_modules_filters:filter_disabled_warning'
                )),
                'ftk-alert-body'
            ),
        'alert alert-warning ftk-alert-rich mb-0',
        ['role' => 'alert']
    );
}

if (empty($filters)) {
    $empty = html_writer::start_tag('section', ['class' => 'card']);
    $empty .= html_writer::start_div('ftk-empty-dashed', ['data-region' => 'empty']);
    $empty .= html_writer::span($OUTPUT->pix_icon('i/filter', ''), 'icon-box', ['aria-hidden' => 'true']);
    $empty .= html_writer::tag(
        'p',
        s(\format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:nofilters')),
        ['class' => 'ftk-empty-title']
    );
    $empty .= html_writer::end_div();
    $empty .= html_writer::end_tag('section');
    echo $empty;
} else {
    $confirmbulkmsg = \format_toolkit\features\lang_manager::get_string(
        'tool_coursefilters',
        'course_modules_filters:deletecheckbulk'
    );

    echo html_writer::start_tag('section', ['class' => 'card']);
    echo html_writer::start_tag('form', ['method' => 'post', 'action' => $manageurl->out(false), 'id' => 'filters-manage-form']);
    echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);

    echo html_writer::start_div(
        'card-header d-none align-items-center justify-content-between flex-wrap',
        ['id' => 'bulk-actions-container']
    );
    echo html_writer::tag(
        'span',
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:selected_count', 0),
        ['class' => 'font-weight-bold', 'id' => 'bulk-count-display']
    );

    echo html_writer::start_div('ftk-actions');
    echo html_writer::tag(
        'button',
        $OUTPUT->pix_icon('t/show', '') . s(get_string('enable')),
        [
            'type' => 'submit',
            'name' => 'action',
            'value' => 'bulk_enable',
            'id' => 'bulk-enable-btn',
            'class' => 'btn btn-sm btn-outline-primary d-none align-items-center',
        ]
    );
    echo html_writer::tag(
        'button',
        $OUTPUT->pix_icon('t/hide', '') . s(get_string('disable')),
        [
            'type' => 'submit',
            'name' => 'action',
            'value' => 'bulk_disable',
            'id' => 'bulk-disable-btn',
            'class' => 'btn btn-sm btn-outline-secondary d-none align-items-center',
        ]
    );
    echo html_writer::tag(
        'button',
        $OUTPUT->pix_icon('i/export', '') . s(get_string('export', 'core_grades')),
        [
            'type' => 'submit',
            'formaction' => (new moodle_url('/course/format/toolkit/tool/coursefilters/settings/export.php'))->out(false),
            'class' => 'btn btn-sm btn-outline-secondary d-inline-flex align-items-center',
        ]
    );
    echo html_writer::tag(
        'button',
        $OUTPUT->pix_icon('t/delete', '') . s(get_string('delete')),
        [
            'type' => 'submit',
            'name' => 'action',
            'value' => 'bulk_delete',
            'class' => 'btn btn-sm btn-danger d-inline-flex align-items-center',
            'data-modal' => 'confirmation',
            'data-modal-type' => 'delete',
            'data-modal-title' => get_string('confirm', 'core'),
            'data-modal-content' => $confirmbulkmsg,
            'data-modal-yes-button' => get_string('delete', 'core'),
        ]
    );
    echo html_writer::end_div();
    echo html_writer::end_div();

    $dragicon = '<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">'
        . '<circle cx="5.5" cy="3.5" r="1.35"/><circle cx="10.5" cy="3.5" r="1.35"/>'
        . '<circle cx="5.5" cy="8" r="1.35"/><circle cx="10.5" cy="8" r="1.35"/>'
        . '<circle cx="5.5" cy="12.5" r="1.35"/><circle cx="10.5" cy="12.5" r="1.35"/>'
        . '</svg>';

    $dragheadercell = new html_table_cell(
        html_writer::span(get_string('role_views_order_actions', 'format_toolkit'), 'sr-only')
    );
    $dragheadercell->header = true;
    $dragheadercell->attributes['data-column'] = 'drag';

    $selectallbox = html_writer::empty_tag('input', [
        'type' => 'checkbox',
        'id' => 'select-all-filters',
        'aria-label' => get_string('selectall'),
    ]);

    $actionshead = new html_table_cell(get_string('actions'));
    $actionshead->header = true;
    $actionshead->attributes['data-column'] = 'actions';

    $table = new html_table();
    $table->attributes = [
        'class' => 'table table-hover mb-0',
        'data-reorder-table' => '1',
        'data-reorder-url' => $manageurl->out(false),
        'data-reorder-sesskey' => sesskey(),
        'data-reorder-action' => 'reorder_filters',
        'data-reorder-field' => 'order[]',
    ];
    $table->head = [
        $dragheadercell,
        $selectallbox,
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_name'),
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:target_modules'),
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_match_pattern'),
        $actionshead,
    ];
    $table->align = ['center', 'center', 'left', 'left', 'left', 'right'];

    foreach ($filters as $filter) {
        $isenabled = !empty($filter->status);
        $togglelabel = get_string($isenabled ? 'disable' : 'enable', 'core');
        $toggleicon = $OUTPUT->pix_icon($isenabled ? 't/hide' : 't/show', $togglelabel);

        $modules = json_decode($filter->target_modules ?? '', true) ?: [];
        $modnames = array_map(function($m) {
            return get_string('modulename', "mod_$m");
        }, $modules);
        $modvisual = empty($modnames)
            ? html_writer::tag('em', get_string('none'), ['class' => 'text-muted'])
            : implode(', ', $modnames);

        $baseurlparams = ['id' => $filter->id, 'sesskey' => sesskey()];
        $toggleurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php', array_merge(['action' => 'toggle'], $baseurlparams));
        $editurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/edit.php', ['id' => $filter->id]);
        $deleteurl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php', array_merge(['action' => 'delete'], $baseurlparams));
        $exporturl = new moodle_url('/course/format/toolkit/tool/coursefilters/settings/export.php', $baseurlparams);

        $confirmitemmsg = get_string('deletecheck', 'moodle', format_string($filter->name));

        $draglabel = get_string('role_views_drag_handle', 'format_toolkit', format_string($filter->name));
        $dragbtn = html_writer::tag('button', $dragicon, [
            'type' => 'button',
            'class' => 'btn btn-link btn-icon btn-sm ftk-drag-handle',
            'title' => $draglabel,
            'aria-label' => $draglabel,
        ]);
        $dragcell = new html_table_cell($dragbtn);
        $dragcell->attributes['data-column'] = 'drag';

        $actions = [
            html_writer::link($toggleurl, $toggleicon, [
                'class' => 'btn btn-link btn-icon btn-sm',
                'title' => $togglelabel,
                'aria-label' => $togglelabel,
            ]),
            html_writer::link($editurl, $OUTPUT->pix_icon('t/edit', get_string('edit')), [
                'class' => 'btn btn-link btn-icon btn-sm',
                'title' => get_string('edit'),
                'aria-label' => get_string('edit'),
            ]),
            html_writer::link($exporturl, $OUTPUT->pix_icon('i/export', get_string('export', 'core_grades')), [
                'class' => 'btn btn-link btn-icon btn-sm',
                'title' => get_string('export', 'core_grades'),
                'aria-label' => get_string('export', 'core_grades'),
            ]),
            html_writer::link($deleteurl, $OUTPUT->pix_icon('t/delete', get_string('delete')), [
                'class' => 'btn btn-link btn-icon btn-sm text-danger',
                'title' => get_string('delete'),
                'aria-label' => get_string('delete'),
                'data-modal' => 'confirmation',
                'data-modal-type' => 'delete',
                'data-modal-title' => get_string('confirm', 'core'),
                'data-modal-content' => $confirmitemmsg,
                'data-modal-yes-button' => get_string('delete', 'core'),
                'data-modal-destination' => $deleteurl->out(false),
            ]),
        ];

        $checkbox = html_writer::empty_tag('input', [
            'type' => 'checkbox',
            'name' => 'ids[]',
            'value' => $filter->id,
            'class' => 'filter-select',
            'data-status' => $isenabled ? '1' : '0',
            'aria-label' => format_string($filter->name),
        ]);

        $actionscell = new html_table_cell(
            html_writer::span(implode('', $actions), 'd-inline-flex align-items-center flex-nowrap')
        );
        $actionscell->attributes['data-column'] = 'actions';

        $row = new html_table_row([
            $dragcell,
            $checkbox,
            html_writer::tag('strong', format_string($filter->name)),
            $modvisual,
            html_writer::tag('code', s($filter->match_pattern), ['class' => 'ftk-code']),
            $actionscell,
        ]);
        $row->attributes['data-drag-row'] = '1';
        $row->attributes['data-item-id'] = (string)$filter->id;
        if (!$isenabled) {
            $row->attributes['class'] = 'dimmed_text';
        }
        $table->data[] = $row;
    }

    echo html_writer::div(html_writer::table($table), 'table-responsive');
    echo html_writer::end_tag('form');
    echo html_writer::end_tag('section');

    $strselectedtemplate = addslashes_js(
        \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:selected_count', '{$a}')
    );

    echo html_writer::tag('script', "
        document.getElementById('filters-manage-form').addEventListener('change', e => {
            if (e.target.id === 'select-all-filters') {
                document.querySelectorAll('.filter-select').forEach(c => {
                    c.checked = e.target.checked;
                });
            }
            let chk = Array.from(document.querySelectorAll('.filter-select:checked'));
            document.getElementById('bulk-actions-container').className = chk.length
                ? 'card-header d-flex align-items-center justify-content-between flex-wrap'
                : 'card-header d-none align-items-center justify-content-between flex-wrap';
            if (chk.length) {
                let countStr = '{$strselectedtemplate}'.replace('{\$a}', chk.length);
                document.getElementById('bulk-count-display').textContent = countStr;
                document.getElementById('bulk-enable-btn').className = chk.some(c => c.dataset.status == '0')
                    ? 'btn btn-sm btn-outline-primary d-inline-flex align-items-center'
                    : 'd-none';
                document.getElementById('bulk-disable-btn').className = chk.some(c => c.dataset.status == '1')
                    ? 'btn btn-sm btn-outline-secondary d-inline-flex align-items-center'
                    : 'd-none';
            }
        });
    ");
}

echo html_writer::end_div();
echo $OUTPUT->footer();
