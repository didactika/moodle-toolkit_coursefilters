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

namespace local_toolkit_coursefilters;

use format_toolkit\features\tool_base;
use stdClass;
use cm_info;

/**
 * Main feature class for local_toolkit_coursefilters.
 *
 * @package    local_toolkit_coursefilters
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
            $hasvisualembed = !empty($data->modulefilters->is_preview)
                || !empty($data->modulefilters->is_html)
                || !empty($data->modulefilters->is_iframe);
            if ($applied && $hasvisualembed && empty($data->modulefilters->is_replace_name)) {
                $data->modulefiltershtml = $this->render_template('modulefilters', $data->modulefilters);
            }
        }
    }

    /**
     * Returns administrative settings links for course filters.
     *
     * @return array
     */
    public function get_settings_links(): array {
        return [
            [
                'url' => new \moodle_url('/local/toolkit_coursefilters/settings/manage.php'),
                'title' => $this->get_string('course_modules_filters:course_filters'),
            ],
        ];
    }
}
