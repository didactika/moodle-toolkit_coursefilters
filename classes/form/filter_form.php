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

namespace tool_coursefilters\form;

use format_toolkit\features\lang_manager;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

/**
 * Form to create and edit filter rules.
 *
 * @package    tool_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class filter_form extends \moodleform {

    protected function definition() {
        global $PAGE, $DB;

        $mform = $this->_form;

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        $mform->addElement('header', 'general', lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_configuration'));

        $mform->addElement('text', 'name', lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_name'), ['size' => '50']);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', get_string('required'), 'required', null, 'client');

        $mform->addElement('text', 'match_pattern', lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_match_pattern'), ['size' => '60']);
        $mform->setType('match_pattern', PARAM_RAW);
        $mform->addElement(
            'static',
            'match_pattern_help',
            '',
            \html_writer::tag(
                'small',
                s(lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_match_pattern_help')),
                ['class' => 'form-text text-muted']
            )
        );
        $mform->addRule('match_pattern', get_string('required'), 'required', null, 'client');

        $allmodules = $DB->get_records_menu('modules', ['visible' => 1], 'name ASC', 'name, name');
        $moduleoptions = [];
        foreach ($allmodules as $modname => $unused) {
            $moduleoptions[$modname] = get_string('modulename', 'mod_' . $modname);
        }
        $mform->addElement('select', 'target_modules', lang_manager::get_string('tool_coursefilters', 'course_modules_filters:target_modules'), $moduleoptions);
        $mform->getElement('target_modules')->setMultiple(true);

        $fieldoptions = [
            'name'        => get_string('name', 'core'),
            'description' => get_string('description', 'core'),
        ];
        $mform->addElement('select', 'target_fields', lang_manager::get_string('tool_coursefilters', 'course_modules_filters:target_fields'), $fieldoptions);
        $mform->getElement('target_fields')->setMultiple(true);
        $mform->setDefault('target_fields', ['name', 'description']);

        $mform->addElement('textarea', 'template', lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_template'), ['rows' => 4, 'cols' => 60]);
        $mform->setType('template', PARAM_RAW);
        $mform->addElement(
            'static',
            'template_help',
            '',
            \html_writer::tag(
                'small',
                s(lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_template_help')),
                ['class' => 'form-text text-muted']
            )
        );
        $mform->addRule('template', get_string('required'), 'required', null, 'client');

        $mform->addElement('advcheckbox', 'ignore_display', lang_manager::get_string('tool_coursefilters', 'course_modules_filters:ignore_display'));
        $mform->setDefault('ignore_display', 0);

        $mform->addElement('advcheckbox', 'status', lang_manager::get_string('tool_coursefilters', 'course_modules_filters:filter_status'), get_string('active', 'core'));
        $mform->setDefault('status', 1);

        $registeredhandlers = \tool_coursefilters\base_filter::get_registered_handlers();
        foreach ($registeredhandlers as $handlerclass) {
            $handlerclass::add_form_fields($mform);
        }

        $mform->addElement('header', 'test_header', lang_manager::get_string('tool_coursefilters', 'course_modules_filters:test_header'));
        $mform->addElement('static', 'test_desc', '', lang_manager::get_string('tool_coursefilters', 'course_modules_filters:test_desc'));
        $mform->addElement('text', 'test_input', lang_manager::get_string('tool_coursefilters', 'course_modules_filters:test_input'), ['size' => 60]);
        $mform->setType('test_input', PARAM_RAW);

        $previewhtml = \html_writer::div(
            \html_writer::div(
                \html_writer::span(
                    \html_writer::tag('i', '', ['class' => 'icon fa fa-info-circle fa-fw', 'aria-hidden' => 'true']),
                    'icon-box',
                    ['aria-hidden' => 'true']
                ) . \html_writer::div(
                    s(lang_manager::get_string('tool_coursefilters', 'course_modules_filters:test_initial')),
                    'ftk-alert-body'
                ),
                'alert alert-light ftk-alert-rich mb-0',
                ['role' => 'status']
            ),
            'mt-3',
            ['id' => 'toolkit_live_preview']
        );
        $mform->addElement('html', $previewhtml);

        $togglejs = "
        require(['jquery'], function($) {
            function toggleModuleSections() {
                var selected = $('#id_target_modules').val() || [];
                $('fieldset[id$=\"_options\"]').hide();
                selected.forEach(function(modname) {
                    $('#id_' + modname + '_options').show();
                });
            }
            $('#id_target_modules').on('change', toggleModuleSections);
            setTimeout(toggleModuleSections, 100);
        });
        ";
        $PAGE->requires->js_amd_inline($togglejs);

        $previewstrings = [
            'waiting' => lang_manager::get_string('tool_coursefilters', 'course_modules_filters:test_waiting'),
            'success' => lang_manager::get_string('tool_coursefilters', 'course_modules_filters:test_success'),
            'nomatch' => lang_manager::get_string('tool_coursefilters', 'course_modules_filters:test_nomatch'),
            'error'   => lang_manager::get_string('tool_coursefilters', 'course_modules_filters:test_error'),
        ];

        \tool_coursefilters\feature::register_amd();
        $PAGE->requires->js_call_amd('tool_coursefilters/rule_edition_preview', 'init', [$previewstrings]);

        $this->add_action_buttons(true, get_string('savechanges'));
    }

    public function set_data($default_values) {
        if (is_object($default_values)) {
            $default_values = (array)$default_values;
        }
        $this->data_preprocessing($default_values);
        parent::set_data((object)$default_values);
    }

    public function data_preprocessing(&$default_values) {
        if (!empty($default_values['display_options'])) {
            $options = is_array($default_values['display_options'])
                ? $default_values['display_options']
                : json_decode($default_values['display_options'], true);

            if (is_array($options)) {
                if (isset($options['ignore_display'])) {
                    $default_values['ignore_display'] = !empty($options['ignore_display']) ? 1 : 0;
                }

                if (isset($options['url']) && is_array($options['url'])) {
                    $default_values['url_replace_type'] = $options['url']['replace_type'] ?? 'preview';
                    $default_values['url_hide_name'] = !empty($options['url']['hide_name']) ? 1 : 0;
                    $default_values['url_align'] = $options['url']['align'] ?? 'center';
                    $default_values['url_width'] = $options['url']['width'] ?? '100%';
                }
            }
        }

        if (!empty($default_values['target_modules']) && is_string($default_values['target_modules'])) {
            $default_values['target_modules'] = json_decode($default_values['target_modules'], true);
        }
        if (!empty($default_values['target_fields']) && is_string($default_values['target_fields'])) {
            $default_values['target_fields'] = json_decode($default_values['target_fields'], true);
        }
    }

    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        if (!empty($data['match_pattern'])) {
            $testregex = '#' . str_replace('#', '\#', $data['match_pattern']) . '#iu';

            if (@preg_match($testregex, '') === false) {
                $errors['match_pattern'] = lang_manager::get_string('tool_coursefilters', 'course_modules_filters:invalidregex');
            }
        }

        return $errors;
    }

    public function get_data() {
        $data = parent::get_data();
        if ($data) {
            $targetmodules = !empty($data->target_modules) && is_array($data->target_modules) ? array_values($data->target_modules) : [];
            $data->target_modules = !empty($targetmodules) ? json_encode($targetmodules) : null;

            if (!empty($data->target_fields) && is_array($data->target_fields)) {
                $data->target_fields = json_encode(array_values($data->target_fields));
            } else {
                $data->target_fields = null;
            }

            $displayoptions = [];
            $displayoptions['ignore_display'] = !empty($data->ignore_display) ? 1 : 0;

            $data->target_modules_array = $targetmodules;
            $registeredhandlers = \tool_coursefilters\base_filter::get_registered_handlers();
            foreach ($registeredhandlers as $handlerclass) {
                $handlerclass::prepare_data_for_db($data, $displayoptions);
            }

            unset($data->target_modules_array);
            unset($data->ignore_display);

            $data->display_options = !empty($displayoptions) ? json_encode($displayoptions) : null;
        }
        return $data;
    }
}
