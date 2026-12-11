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
 * Manager for exporting filters to YAML format.
 *
 * @package    tool_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class export_manager {

    public function export_single_filter(int $id): array {
        global $DB;
        $table = manager::get_table_name();
        $filter = $DB->get_record($table, ['id' => $id], '*', MUST_EXIST);
        $data = [$this->format_filter_data($filter)];

        return $this->create_temp_file($data, $filter->name);
    }

    public function export_bulk_filters(array $ids = []): ?array {
        global $DB;
        $table = manager::get_table_name();

        if (!empty($ids)) {
            list($insql, $params) = $DB->get_in_or_equal($ids);
            $filters = $DB->get_records_select($table, "id $insql", $params, 'sortorder ASC');
        } else {
            $filters = $DB->get_records($table, null, 'sortorder ASC');
        }

        if (empty($filters)) {
            return null;
        }

        $data = array_map([$this, 'format_filter_data'], array_values($filters));

        return $this->create_temp_file($data, 'bulk_export');
    }

    protected function create_temp_file(array $data, string $prefix): array {
        $tempdir = make_request_directory();
        $filename = 'filters_' . clean_param($prefix, PARAM_ALPHANUMEXT) . '_' . date('Ymd_His') . '.yaml';
        $filepath = $tempdir . '/' . $filename;

        file_put_contents($filepath, $this->array_to_yaml($data));

        return ['path' => $filepath, 'name' => $filename];
    }

    protected function format_filter_data(\stdClass $filter): array {
        return [
            'name'            => $filter->name,
            'match_pattern'   => $filter->match_pattern,
            'template'        => $filter->template,
            'target_modules'  => json_decode($filter->target_modules, true) ?: [],
            'target_fields'   => json_decode($filter->target_fields, true) ?: [],
            'display_options' => json_decode($filter->display_options, true) ?: [],
            'status'          => (int)$filter->status,
        ];
    }

    protected function array_to_yaml(array $data): string {
        $yaml = "# Course Modules Filters Export\n";
        $yaml .= "# Generated: " . date('Y-m-d H:i:s') . "\n\n";

        foreach ($data as $item) {
            $yaml .= "- name: " . $this->escape_yaml_value($item['name']) . "\n";
            $yaml .= "  match_pattern: " . $this->escape_yaml_value($item['match_pattern']) . "\n";
            $yaml .= "  status: " . $item['status'] . "\n";

            $yaml .= "  target_modules:\n";
            foreach ($item['target_modules'] as $mod) {
                $yaml .= "    - " . $mod . "\n";
            }

            $yaml .= "  target_fields:\n";
            foreach ($item['target_fields'] as $field) {
                $yaml .= "    - " . $field . "\n";
            }

            $yaml .= "  template: |\n";
            $template_lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $item['template']));
            foreach ($template_lines as $line) {
                $yaml .= "    " . $line . "\n";
            }

            if (!empty($item['display_options'])) {
                $yaml .= "  display_options:\n";
                $yaml .= $this->nested_array_to_yaml($item['display_options'], 4);
            }

            $yaml .= "\n";
        }

        return $yaml;
    }

    protected function nested_array_to_yaml(array $arr, int $indent = 4): string {
        $output = '';
        $spaces = str_repeat(' ', $indent);

        foreach ($arr as $key => $value) {
            if (is_array($value)) {
                $output .= $spaces . $key . ":\n";
                $output .= $this->nested_array_to_yaml($value, $indent + 2);
            } else {
                $output .= $spaces . $key . ": " . $this->escape_yaml_value($value) . "\n";
            }
        }
        return $output;
    }

    protected function escape_yaml_value($val): string {
        if (is_bool($val)) return $val ? 'true' : 'false';
        if (is_numeric($val)) return (string)$val;
        if (is_null($val)) return 'null';

        if (strpbrk($val, ":#{}[]|>&*?!\n\"'") !== false || is_numeric($val)) {
            return '"' . addcslashes($val, '"\\') . '"';
        }
        return $val;
    }
}
