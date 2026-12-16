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

/**
 * Generic content filter applying regex replacements across module names and descriptions.
 *
 * @package    tool_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class generic {

    /**
     * Interpolates {key} and $key placeholders in a single pass using regex matches.
     *
     * @param string $template Replacement template containing {key} or $key placeholders.
     * @param array $matches Matches array from preg_match / preg_replace_callback.
     * @param bool $escape Whether matched values should be HTML-escaped via s().
     * @return string Interpolated string.
     */
    public static function interpolate_template(string $template, array $matches, bool $escape = false): string {
        return preg_replace_callback(
            '/\{([a-zA-Z0-9_]+)\}|\$([a-zA-Z0-9_]+)/',
            static function (array $placeholder) use ($matches, $escape): string {
                $key = $placeholder[1] !== '' ? $placeholder[1] : $placeholder[2];
                $lookup = ctype_digit($key) ? (int)$key : $key;

                if (!array_key_exists($lookup, $matches)) {
                    return $placeholder[0];
                }

                $value = (string)$matches[$lookup];
                return $escape ? s($value) : $value;
            },
            $template
        );
    }

    /**
     * Applies a generic regex filter rule to module name and/or description.
     *
     * @param \stdClass $data Template data passed by reference.
     * @param \cm_info $mod Current course module.
     * @param \stdClass $filter Filter record with compiled pattern.
     * @return bool True if the filter matched and modified any field.
     */
    public static function apply_rule(\stdClass &$data, \cm_info $mod, \stdClass $filter): bool {
        $targets = !empty($filter->target_fields_arr) ? $filter->target_fields_arr : ['name', 'description'];
        $pattern = $filter->compiled_pattern ?? '';
        if (empty($pattern) && !empty($filter->match_pattern)) {
            $pattern = '#' . str_replace('#', '\#', $filter->match_pattern) . '#iu';
        }
        $template = $filter->template;
        $applied = false;

        if (empty($pattern)) {
            return false;
        }

        if (in_array('name', $targets)) {
            if (@preg_match($pattern, $mod->name)) {
                $newname = preg_replace_callback(
                    $pattern,
                    static function (array $matches) use ($template): string {
                        return self::interpolate_template($template, $matches, false);
                    },
                    $mod->name
                );

                if ($newname !== null && trim($newname) !== '') {
                    self::set_new_name($data, $mod, $newname);
                }

                $applied = true;
            }
        }

        if (in_array('description', $targets)) {
            if (isset($data->text) && is_string($data->text) && @preg_match($pattern, $data->text)) {
                $replacedtext = preg_replace_callback(
                    $pattern,
                    static function (array $matches) use ($template): string {
                        return self::interpolate_template($template, $matches, false);
                    },
                    $data->text
                );
                if ($replacedtext !== null) {
                    $data->text = $replacedtext;
                    $applied = true;
                }
            }

            if (isset($data->altcontent) && is_string($data->altcontent) && @preg_match($pattern, $data->altcontent)) {
                $replacedalt = preg_replace_callback(
                    $pattern,
                    static function (array $matches) use ($template): string {
                        return self::interpolate_template($template, $matches, false);
                    },
                    $data->altcontent
                );
                if ($replacedalt !== null) {
                    $data->altcontent = $replacedalt;
                    $applied = true;
                }
            }
        }

        if ($applied) {
            if (!isset($data->modulefilters) || !is_object($data->modulefilters)) {
                $data->modulefilters = new \stdClass();
            }
            if (
                empty($data->modulefilters->is_preview) &&
                empty($data->modulefilters->is_html) &&
                empty($data->modulefilters->is_iframe)
            ) {
                $data->modulefilters->content = '';
                $data->modulefilters->is_replace_name = true;
            }
        }

        return $applied;
    }

    /**
     * Safely applies the name change throughout the activity data object (Moodle 4.x).
     *
     * @param \stdClass $data Template data passed by reference.
     * @param \cm_info $mod Current course module.
     * @param string $newname Replacement name (may contain safe inline markup).
     */
    public static function set_new_name(\stdClass &$data, \cm_info $mod, string $newname): void {
        if (trim($newname) === '') {
            return;
        }

        $plainname = trim(strip_tags($newname));
        if ($plainname === '') {
            $plainname = $newname;
        }

        $data->instancename = $newname;
        $data->title        = $newname;
        $data->activityname = $plainname;
        if (isset($data->name)) {
            $data->name = $plainname;
        }

        if (
            isset($data->cmname['activityname']['displayvalue']) &&
            is_string($data->cmname['activityname']['displayvalue'])
        ) {
            $displayvalue = $data->cmname['activityname']['displayvalue'];
            $count = 0;

            // Preserve the screen-reader accesshide span when Moodle emitted one inside .instancename.
            $updated = preg_replace_callback(
                '/(<span\s+class="instancename"[^>]*>)(.*?)(<span\s+class="accesshide[^"]*"[^>]*>.*?<\/span>\s*<\/span>)/is',
                static function (array $matches) use ($newname): string {
                    return $matches[1] . $newname . ' ' . $matches[3];
                },
                $displayvalue,
                1,
                $count
            );

            if ($count === 0) {
                $updated = preg_replace_callback(
                    '/(<span\s+class="instancename"[^>]*>)(.*?)(<\/span>)/is',
                    static function (array $matches) use ($newname): string {
                        return $matches[1] . $newname . $matches[3];
                    },
                    $displayvalue,
                    1,
                    $count
                );
            }

            if ($count === 0) {
                $oldname = $mod->name;
                $oldescaped = htmlspecialchars($oldname, ENT_COMPAT);
                if ($oldname !== '' && strpos($displayvalue, $oldname) !== false) {
                    $pos = strpos($displayvalue, $oldname);
                    $updated = substr_replace($displayvalue, $newname, $pos, strlen($oldname));
                } else if ($oldescaped !== '' && strpos($displayvalue, $oldescaped) !== false) {
                    $pos = strpos($displayvalue, $oldescaped);
                    $updated = substr_replace($displayvalue, $newname, $pos, strlen($oldescaped));
                } else {
                    $updated = $displayvalue;
                }
            }

            $data->cmname['activityname']['displayvalue'] = $updated;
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
