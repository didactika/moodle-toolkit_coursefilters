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

defined('MOODLE_INTERNAL') || die();

/**
 * Generic content filter applying regex replacements across module names and descriptions.
 *
 * @package    tool_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class generic {

    public static function apply_rule(\stdClass &$data, \cm_info $mod, \stdClass $filter): bool {
        $targets = $filter->target_fields_arr;
        $pattern = $filter->compiled_pattern;
        $template = $filter->template;
        $applied = false;

        if (empty($pattern) || empty($targets)) {
            return false;
        }

        if (in_array('name', $targets)) {
            if (@preg_match($pattern, $mod->name)) {
                $newname = preg_replace($pattern, $template, $mod->name);

                if (trim($newname) !== '') {
                    self::set_new_name($data, $mod, $newname);
                }

                if (!isset($data->modulefilters)) {
                    $data->modulefilters = new \stdClass();
                    $data->modulefilters->content = '';
                    $data->modulefilters->is_replace_name = true;
                }

                $applied = true;
            }
        }

        if (in_array('description', $targets)) {
            if (isset($data->text) && @preg_match($pattern, $data->text)) {
                $data->text = preg_replace($pattern, $template, $data->text);
                $applied = true;
            }

            if (isset($data->altcontent) && @preg_match($pattern, $data->altcontent)) {
                $data->altcontent = preg_replace($pattern, $template, $data->altcontent);
                $applied = true;
            }
        }

        return $applied;
    }

    /**
     * Safely applies the name change throughout the activity data object (Moodle 4.x).
     */
    public static function set_new_name(\stdClass &$data, \cm_info $mod, string $newname): void {
        if (trim($newname) === '') {
            return;
        }

        $oldname = $mod->name;

        $data->instancename = $newname;
        $data->title        = $newname;
        $data->activityname = $newname;
        if (isset($data->name)) {
            $data->name = $newname;
        }

        if (isset($data->cmname['activityname']['displayvalue'])) {
            $data->cmname['activityname']['displayvalue'] = preg_replace(
                '/(<span class="instancename">).*?(<span class="accesshide)/is',
                '$1' . $newname . ' $2',
                $data->cmname['activityname']['displayvalue']
            );
        }

        self::replace_exact_recursive($data, $oldname, $newname, ['text', 'altcontent', 'modulefilters']);

        $old_escaped = htmlspecialchars($oldname, ENT_COMPAT);
        $new_escaped = htmlspecialchars($newname, ENT_COMPAT);
        if ($old_escaped !== $oldname) {
            self::replace_exact_recursive($data, $old_escaped, $new_escaped, ['text', 'altcontent', 'modulefilters']);
        }
    }

    /**
     * Helper function to traverse the entire data object
     */
    public static function replace_exact_recursive(&$node, $search, $replace, array $skip_keys = []) {
        if (is_string($node)) {
            if (strpos($node, $search) !== false) {
                $node = str_replace($search, $replace, $node);
            }
        } elseif (is_array($node)) {
            foreach ($node as $key => &$child) {
                if (in_array($key, $skip_keys, true)) continue;
                self::replace_exact_recursive($child, $search, $replace, $skip_keys);
            }
        } elseif (is_object($node)) {
            foreach (get_object_vars($node) as $key => $value) {
                if (in_array($key, $skip_keys, true)) continue;
                self::replace_exact_recursive($node->$key, $search, $replace, $skip_keys);
            }
        }
    }
}
