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

use tool_coursefilters\base_filter;
use tool_coursefilters\generic;

/**
 * Manager for the unified management and execution of Course Filters.
 *
 * @package    tool_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class manager {

    /** @var array|null Static cache for all filters */
    protected static $allfilters = null;
    /** @var array|null Static cache for active filters */
    protected static $activefilters = null;
    /** @var string|null Cached table name */
    protected static $tablename = null;

    /**
     * Resolves the canonical table name tool_coursefilters, ensuring the schema exists.
     */
    public static function get_table_name(): string {
        global $DB;
        if (self::$tablename !== null) {
            return self::$tablename;
        }

        $dbman = $DB->get_manager();
        if (!$dbman->table_exists('tool_coursefilters')) {
            \format_toolkit\features\feature_manager::ensure_feature_tables('tool_coursefilters', true);
        }

        self::$tablename = 'tool_coursefilters';
        return self::$tablename;
    }

    /**
     * Helper to get the cache instance.
     */
    protected static function get_cache(): \cache {
        try {
            return \cache::make('tool_coursefilters', 'coursefilters');
        } catch (\Exception $e) {
            return \cache::make_from_params(\cache_store::MODE_APPLICATION, 'tool_coursefilters', 'coursefilters');
        }
    }

    /**
     * Clears static and MUC caches.
     */
    public static function purge_caches(): void {
        self::$allfilters = null;
        self::$activefilters = null;
        try {
            self::get_cache()->delete('all');
        } catch (\Exception $e) {
            // Ignore if cache not yet initialized.
        }
    }

    /**
     * Retrieves all registered filters, sorted by priority.
     *
     * @return array
     */
    public static function get_all_filters(): array {
        if (self::$allfilters !== null) {
            return self::$allfilters;
        }

        $cache = self::get_cache();
        $filters = false;
        try {
            $filters = $cache->get('all');
        } catch (\Exception $e) {
            $filters = false;
        }

        if ($filters === false) {
            global $DB;
            $table = self::get_table_name();
            $filters = $DB->get_records($table, [], 'sortorder ASC, id ASC');

            foreach ($filters as $filter) {
                $filter->target_modules_arr = json_decode($filter->target_modules ?? '', true) ?: [];
                $filter->target_fields_arr = json_decode($filter->target_fields ?? '', true) ?: [];
                $filter->display_options_arr = json_decode($filter->display_options ?? '', true) ?: [];

                $pattern = $filter->match_pattern ?? '';
                $filter->compiled_pattern = '#' . str_replace('#', '\#', $pattern) . '#iu';
            }

            try {
                $cache->set('all', $filters);
            } catch (\Exception $e) {
                // Ignore.
            }
        }

        self::$allfilters = $filters;
        return self::$allfilters;
    }

    /**
     * Retrieves only the active filters.
     *
     * @return array
     */
    public static function get_active_filters(): array {
        if (self::$activefilters !== null) {
            return self::$activefilters;
        }

        $allfilters = self::get_all_filters();
        self::$activefilters = array_filter($allfilters, function($filter) {
            return !empty($filter->status);
        });

        return self::$activefilters;
    }

    /**
     * Evaluates and applies the matching filter with the highest priority.
     * Stops execution at the first valid match.
     *
     * @param \stdClass $data Mustache template data passed by reference.
     * @param \cm_info $mod Current course module.
     * @return bool True if a filter was applied, False otherwise.
     */
    public static function apply_highest_priority_filter(\stdClass &$data, \cm_info $mod): bool {
        $filters = self::get_active_filters();
        $registeredhandlers = base_filter::get_registered_handlers();

        foreach ($filters as $filter) {
            $targets = $filter->target_modules_arr;

            if (empty($targets) || !in_array($mod->modname, $targets)) {
                continue;
            }

            $applied = false;

            if (isset($registeredhandlers[$mod->modname])) {
                $handlerclass = $registeredhandlers[$mod->modname];
                if ($handlerclass::apply_rule($data, $mod, $filter)) {
                    $applied = true;
                }
            }

            if (!$applied && generic::apply_rule($data, $mod, $filter)) {
                $applied = true;
            }

            if ($applied) {
                if (!empty($data->modulefilters->hide_name) && empty($data->editing)) {
                    $data->hide_native_name = true;
                }

                $options = $filter->display_options_arr;

                if (!empty($options['ignore_display'])) {
                    $standardurl = new \moodle_url('/mod/' . $mod->modname . '/view.php', ['id' => $mod->id]);
                    $standardurlstr = $standardurl->out(false);

                    $data->hasurl = true;
                    $data->url = $standardurlstr;

                    if (property_exists($data, 'onclick')) {
                        unset($data->onclick);
                    }

                    $clean_onclick = function(&$item) use (&$clean_onclick, $standardurlstr) {
                        if (is_array($item)) {
                            if (array_key_exists('onclick', $item)) {
                                unset($item['onclick']);
                            }
                            if (array_key_exists('url', $item) && is_string($item['url'])) {
                                $item['url'] = $standardurlstr;
                            }
                            if (isset($item['displayvalue']) && is_string($item['displayvalue'])) {
                                $item['displayvalue'] = preg_replace('/onclick="[^"]*"/i', '', $item['displayvalue']);
                            }
                            foreach ($item as &$val) {
                                if (is_array($val) || is_object($val)) {
                                    $clean_onclick($val);
                                }
                            }
                        } elseif (is_object($item)) {
                            if (property_exists($item, 'onclick')) {
                                unset($item->onclick);
                            }
                            if (property_exists($item, 'url') && is_string($item->url)) {
                                $item->url = $standardurlstr;
                            }
                            if (property_exists($item, 'displayvalue') && is_string($item->displayvalue)) {
                                $item->displayvalue = preg_replace('/onclick="[^"]*"/i', '', $item->displayvalue);
                            }
                            foreach (get_object_vars($item) as $key => $val) {
                                if (is_array($val) || is_object($val)) {
                                    $clean_onclick($item->$key);
                                }
                            }
                        }
                    };

                    $clean_onclick($data);
                }

                return true;
            }
        }

        return false;
    }

    /**
     * Toggles the enabled/disabled state of a filter.
     *
     * @param int $id
     */
    public static function toggle_filter_status(int $id): void {
        global $DB;
        $table = self::get_table_name();
        $filter = $DB->get_record($table, ['id' => $id], 'id, status', MUST_EXIST);
        $filter->status = $filter->status ? 0 : 1;
        $DB->update_record($table, $filter);

        self::purge_caches();
    }

    /**
     * Physically removes a filter from the database.
     *
     * @param int $id
     */
    public static function delete_filter(int $id): void {
        global $DB;
        $table = self::get_table_name();
        $DB->delete_records($table, ['id' => $id]);

        self::purge_caches();
    }

    /**
     * Shifts the hierarchy of a filter by recalculating numerical order.
     *
     * @param int $id
     * @param string $direction ('moveup' or 'movedown')
     */
    public static function move_filter_priority(int $id, string $direction): void {
        global $DB;
        $table = self::get_table_name();
        $filters = self::get_all_filters();
        $sequence = array_keys($filters);
        $pos = array_search($id, $sequence);

        if ($pos === false) return;

        $swap_pos = ($direction === 'moveup') ? $pos - 1 : $pos + 1;

        if (isset($sequence[$swap_pos])) {
            $current = $filters[$sequence[$pos]];
            $swap = $filters[$sequence[$swap_pos]];

            $temp = $current->sortorder;
            $current->sortorder = $swap->sortorder;
            $swap->sortorder = $temp;

            if ($current->sortorder == $swap->sortorder) {
                $current->sortorder = $pos;
                $swap->sortorder = $swap_pos;
            }

            $update_current = (object)['id' => $current->id, 'sortorder' => $current->sortorder];
            $update_swap = (object)['id' => $swap->id, 'sortorder' => $swap->sortorder];

            $DB->update_record($table, $update_current);
            $DB->update_record($table, $update_swap);

            self::purge_caches();
        }
    }

    /**
     * Persists a complete filter priority ordering submitted via drag-and-drop.
     *
     * @param int[] $orderedids Ordered list of filter IDs.
     */
    public static function reorder_filters(array $orderedids): void {
        global $DB;

        $table = self::get_table_name();
        $filters = self::get_all_filters();
        if (empty($filters)) {
            return;
        }

        $normalized = [];
        $seen = [];
        foreach ($orderedids as $rawid) {
            $id = (int)$rawid;
            if ($id > 0 && isset($filters[$id]) && !isset($seen[$id])) {
                $normalized[] = $id;
                $seen[$id] = true;
            }
        }
        foreach (array_keys($filters) as $existingid) {
            $id = (int)$existingid;
            if (!isset($seen[$id])) {
                $normalized[] = $id;
                $seen[$id] = true;
            }
        }

        foreach ($normalized as $position => $filterid) {
            if ((int)$filters[$filterid]->sortorder !== $position) {
                $DB->update_record($table, (object)['id' => $filterid, 'sortorder' => $position]);
            }
        }

        self::purge_caches();
    }
}
