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
 * English strings for local_toolkit_coursefilters.
 *
 * @package    local_toolkit_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['course_modules_filters:addnewfilter'] = 'Add new filter';
$string['course_modules_filters:align'] = 'Resource alignment';
$string['course_modules_filters:align_center'] = 'Center';
$string['course_modules_filters:conflict_action'] = 'Action on conflict';
$string['course_modules_filters:conflict_overwrite'] = 'Overwrite existing';
$string['course_modules_filters:conflict_rename'] = 'Rename (keep both)';
$string['course_modules_filters:conflict_skip'] = 'Skip existing';
$string['course_modules_filters:course_filters'] = 'Course filter management';
$string['course_modules_filters:deletecheckbulk'] = 'Are you sure you want to delete the selected filters?';
$string['course_modules_filters:editfilter'] = 'Edit filter';
$string['course_modules_filters:enable_course_filters'] = 'Enable course module filters';
$string['course_modules_filters:enable_course_filters_desc'] = 'Allows scanning and transforming specific aspects of modules in the course view based on dynamic filters.';
$string['course_modules_filters:export_all'] = 'Export all';
$string['course_modules_filters:filter_configuration'] = 'Filter configuration';
$string['course_modules_filters:filter_disabled_warning'] = 'Warning: The course filter engine is disabled in the general settings.';
$string['course_modules_filters:filter_management_desc'] = 'Configure the snippets to be replaced and the parameters the plugin should detect to automatically transform them into interactive elements.';
$string['course_modules_filters:filter_match_pattern'] = 'Matching Pattern (Regex)';
$string['course_modules_filters:filter_match_pattern_help'] = 'Regular expression that will trigger the filter. You don\'t need to add delimiters (like / or #). You can use classic capture groups () or named groups, for example: ^https:\\/\\/www\\.youtube\\.com\\/watch\\?v=(?P<id_video>[a-zA-Z0-9_-]+)$';
$string['course_modules_filters:filter_match_type'] = 'Course module type to apply';
$string['course_modules_filters:filter_name'] = 'Filter name';
$string['course_modules_filters:filter_replace_type'] = 'Output Format';
$string['course_modules_filters:filter_status'] = 'Filter status';
$string['course_modules_filters:filter_template'] = 'Replacement Template';
$string['course_modules_filters:filter_template_help'] = 'Resulting HTML code. Use curly braces or the dollar sign to inject the capture groups for your Regular Expression. You can use numbers for regular groups ({1}, $1) or names for named groups ({id_video}, $id_video). Example: <iframe src="https://youtube.com/embed/{id_video}"></iframe>';
$string['course_modules_filters:filteradded'] = 'New filter added successfully.';
$string['course_modules_filters:filterdeleted'] = 'The filter has been deleted successfully.';
$string['course_modules_filters:filtersaved'] = 'The filter has been saved successfully.';
$string['course_modules_filters:hide_name'] = 'Hide module name';
$string['course_modules_filters:hide_name_desc'] = 'Hide the name of the modules affected by the filter.';
$string['course_modules_filters:ignore_display'] = 'Ignore Moodle display settings (allows interaction with embeds like iframes)';
$string['course_modules_filters:import_filters'] = 'Import filters';
$string['course_modules_filters:import_success'] = 'Successfully imported {$a->imported} filter(s), {$a->skipped} skipped.';
$string['course_modules_filters:invalid_yaml_file'] = 'The uploaded file does not contain valid YAML or JSON data.';
$string['course_modules_filters:invalidregex'] = 'The regular expression is invalid. Please check the parentheses and regex syntax.';
$string['course_modules_filters:item_missing_required_fields'] = 'Item #{$a} is missing required fields (name, match_pattern, or template).';
$string['course_modules_filters:match_type_text'] = 'Text-type module';
$string['course_modules_filters:match_type_url'] = 'URL-type module';
$string['course_modules_filters:no_file_uploaded'] = 'No file was uploaded.';
$string['course_modules_filters:nofilters'] = 'No filters have been configured yet. Click "Add new filter" to get started.';
$string['course_modules_filters:selected_count'] = '{$a} selected';
$string['course_modules_filters:target_fields'] = 'Target fields';
$string['course_modules_filters:target_modules'] = 'Target modules';
$string['course_modules_filters:test_desc'] = 'Test your Regular Expression and your Template before saving.';
$string['course_modules_filters:test_error'] = 'Syntax error in the Regular Expression:';
$string['course_modules_filters:test_header'] = 'Real-Time Tester';
$string['course_modules_filters:test_initial'] = 'The template result will appear here...';
$string['course_modules_filters:test_input'] = 'Test Text / URL';
$string['course_modules_filters:test_nomatch'] = 'The test text does not match your Regex Pattern.';
$string['course_modules_filters:test_success'] = 'Match successful! HTML Result:';
$string['course_modules_filters:test_waiting'] = 'Waiting for test data... Enter the Regex Pattern and a test URL/Text.';
$string['course_modules_filters:test_warn'] = 'Toolkit Filter: Not all tester items were found.';
$string['course_modules_filters:type_html'] = 'HTML Snippet / Text';
$string['course_modules_filters:type_iframe_embed'] = 'Iframe embedded';
$string['course_modules_filters:type_preview'] = 'Embedded thumbnail preview';
$string['course_modules_filters:type_replace_name'] = 'Replace name';
$string['course_modules_filters:url_options'] = 'URL options';
$string['course_modules_filters:width'] = 'Maximum width';
$string['course_modules_filters:width_help'] = 'Defines the horizontal size of the element. You can use pixels (e.g., 320px, 600px) or percentages (e.g., 100%, 50%). The default is 320px.';
$string['plugindescription'] = 'Allows scanning and transforming specific aspects of modules in the course view based on dynamic filters.';
$string['pluginname'] = 'Course module filters';
$string['privacy:metadata'] = 'The Course module filters plugin does not store any personal data.';
