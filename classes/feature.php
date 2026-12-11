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

use format_toolkit\features\tool_base;
use format_toolkit\features\feature_manager;
use stdClass;
use cm_info;

defined('MOODLE_INTERNAL') || die();

if (!class_exists(\format_toolkit\features\tool_base::class)) {
    require_once(__DIR__ . '/../../../classes/features/tool_base.php');
}

/**
 * Main feature class for tool_coursefilters.
 *
 * @package    tool_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature extends tool_base {

    /**
     * Applies course filters to the activity's template data.
     *
     * @param stdClass $data Template data passed by reference.
     * @param cm_info $cm Current course module object.
     */
    public function extend_cm_data(stdClass &$data, cm_info $cm): void {
        if (!isset($data->modulefilters)) {
            $data->modulefilters = new stdClass();
        }

        if ($this->is_enabled()) {
            $applied = manager::apply_highest_priority_filter($data, $cm);
            if ($applied && !empty($data->modulefilters) && empty($data->modulefilters->is_replace_name)) {
                $data->modulefiltershtml = $this->render_template('modulefilters', $data->modulefilters);
            }
        }
    }

    /**
     * Registers require.js paths for tool_coursefilters AMD modules.
     */
    public static function register_amd(): void {
        global $CFG, $PAGE;

        $dir = feature_manager::get_component_directory('tool_coursefilters');
        if ($dir && strpos($dir, $CFG->dirroot) === 0) {
            $rel = substr($dir, strlen($CFG->dirroot)) . '/amd/build';
            $amdurl = new \moodle_url($rel);
        } else {
            $amdurl = new \moodle_url('/course/format/toolkit/tool/coursefilters/amd/build');
        }

        $PAGE->requires->js_amd_inline("
            require.config({
                paths: {
                    'tool_coursefilters/rule_edition_preview': '{$amdurl->out(false)}/rule_edition_preview.min'
                }
            });
        ");
    }

    /**
     * Returns administrative settings links for course filters.
     *
     * @return array
     */
    public function get_settings_links(): array {
        return [
            [
                'url' => new \moodle_url('/course/format/toolkit/tool/coursefilters/settings/manage.php'),
                'title' => $this->get_string('course_modules_filters:course_filters'),
            ],
        ];
    }
}
