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

namespace tool_coursefilters;

use tool_coursefilters\manager;

defined('MOODLE_INTERNAL') || die();

/**
 * Manager for importing filters from YAML files.
 *
 * @package    tool_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class import_manager {

    protected function fallback_parse(string $content): array {
        $lines = explode("\n", $content);
        $result = [];
        $filter = null;
        $current_key = null;
        $sub_key = null;

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || strpos($trimmed, '#') === 0) continue;

            if (preg_match('/^-\s*name:\s*(.*)$/', $line, $matches)) {
                if ($filter !== null) {
                    $result[] = $filter;
                }
                $filter = [
                    'name' => $this->clean_scalar($matches[1]),
                    'target_modules' => [],
                    'target_fields' => [],
                    'display_options' => [],
                    'template' => ''
                ];
                $current_key = 'root';
                continue;
            }

            if ($filter === null) continue;

            if (preg_match('/^\s{2}([a-z_]+):\s*(.*)$/', $line, $matches)) {
                $key = $matches[1];
                $val = trim($matches[2]);

                if ($val === '|' || $val === '>-' || $val === '>') {
                    $current_key = 'multiline_' . $key;
                    $filter[$key] = '';
                } elseif ($val === '') {
                    $current_key = $key;
                } else {
                    $filter[$key] = $this->clean_scalar($val);
                    $current_key = 'root';
                }
                continue;
            }

            if (strpos($current_key, 'multiline_') === 0) {
                $actual_key = str_replace('multiline_', '', $current_key);
                if (preg_match('/^\s{4}(.*)$/', $line, $matches)) {
                    $filter[$actual_key] .= ($filter[$actual_key] === '' ? '' : "\n") . $matches[1];
                    continue;
                }
            }

            if ($current_key === 'target_modules' || $current_key === 'target_fields') {
                if (preg_match('/^\s{4}-\s*(.*)$/', $line, $matches)) {
                    $filter[$current_key][] = $this->clean_scalar($matches[1]);
                    continue;
                }
            }

            if ($current_key === 'display_options') {
                if (preg_match('/^\s{4}([a-z_]+):\s*(.*)$/', $line, $matches)) {
                    $sub_key = $matches[1];
                    $val = trim($matches[2]);
                    if ($val === '') {
                        $filter['display_options'][$sub_key] = [];
                    } else {
                        $filter['display_options'][$sub_key] = $this->clean_scalar($val);
                    }
                    continue;
                }

                if ($sub_key !== null && preg_match('/^\s{6}([a-z_]+):\s*(.*)$/', $line, $matches)) {
                    $filter['display_options'][$sub_key][$matches[1]] = $this->clean_scalar($matches[2]);
                    continue;
                }
            }
        }

        if ($filter !== null) {
            $result[] = $filter;
        }

        return $result;
    }

    protected function clean_scalar(string $val) {
        $val = trim($val);
        if ($val === 'true') return true;
        if ($val === 'false') return false;
        if ($val === 'null') return null;
        if (is_numeric($val)) return $val + 0;

        if ((str_starts_with($val, '"') && str_ends_with($val, '"')) ||
            (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
            return stripcslashes(substr($val, 1, -1));
        }

        return $val;
    }

    public function import_from_yaml(string $yamlcontent, string $conflictaction = 'rename'): array {
        global $DB;
        $table = manager::get_table_name();

        $results = ['imported' => 0, 'skipped' => 0, 'errors' => []];

        $data = null;
        if (function_exists('yaml_parse')) {
            $data = @yaml_parse($yamlcontent);
        }

        if (empty($data) || !is_array($data)) {
            $data = $this->fallback_parse($yamlcontent);
        }

        if (empty($data)) {
            $results['errors'][] = \format_toolkit\features\lang_manager::get_string('tool_coursefilters', 'course_modules_filters:invalid_yaml_file');
            return $results;
        }

        $currentmaxsortorder = (int)$DB->get_field_sql("SELECT MAX(sortorder) FROM {{$table}}");

        foreach ($data as $index => $item) {
            $itemnum = $index + 1;

            if (empty($item['name']) || empty($item['match_pattern']) || empty($item['template'])) {
                $results['errors'][] = \format_toolkit\features\lang_manager::get_string(
                    'tool_coursefilters',
                    'course_modules_filters:item_missing_required_fields',
                    $itemnum
                );
                continue;
            }

            $existing = $DB->get_record($table, ['name' => $item['name']]);

            if ($existing) {
                if ($conflictaction === 'skip') {
                    $results['skipped']++;
                    continue;
                } elseif ($conflictaction === 'overwrite') {
                    $record = $this->prepare_record_from_import($item);
                    $record->id = $existing->id;
                    $record->sortorder = $existing->sortorder;
                    $record->timemodified = time();

                    $DB->update_record($table, $record);
                    $results['imported']++;
                    continue;
                } elseif ($conflictaction === 'rename') {
                    $item['name'] = $this->generate_unique_name($item['name']);
                }
            }

            $currentmaxsortorder++;
            $record = $this->prepare_record_from_import($item);
            $record->sortorder = $currentmaxsortorder;
            $record->timecreated = time();
            $record->timemodified = time();

            $DB->insert_record($table, $record);
            $results['imported']++;
        }

        manager::purge_caches();

        return $results;
    }

    protected function prepare_record_from_import(array $item): \stdClass {
        $record = new \stdClass();
        $record->name = clean_param($item['name'], PARAM_TEXT);
        $record->match_pattern = $item['match_pattern'];
        $record->template = $item['template'];
        $record->status = isset($item['status']) ? (int)$item['status'] : 1;

        $record->target_modules = json_encode($item['target_modules'] ?? []);
        $record->target_fields = json_encode($item['target_fields'] ?? []);
        $record->display_options = json_encode($item['display_options'] ?? []);

        return $record;
    }

    protected function generate_unique_name(string $basename): string {
        global $DB;
        $table = manager::get_table_name();
        $suffix = 1;
        $newname = $basename . ' (copy)';

        while ($DB->record_exists($table, ['name' => $newname])) {
            $suffix++;
            $newname = $basename . " (copy $suffix)";
        }

        return $newname;
    }
}
