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

/**
 * Hook callback handlers for local_toolkit_coursefilters.
 *
 * @package    local_toolkit_coursefilters
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Registers this feature with format_toolkit.
     *
     * @param \format_toolkit\hook\register_features $hook Hook registry instance.
     */
    public static function register_feature(\format_toolkit\hook\register_features $hook): void {
        $hook->register(new feature());
    }
}
