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
 * Abstract class for module-specific filter handlers.
 *
 * @package    tool_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class base_filter {

    /**
     * Mapping of Moodle modules to their special filter handler classes.
     * To extend a new module (e.g., 'quiz'), create its class and register it here.
     */
    public static function get_registered_handlers(): array {
        return [
            'url' => \tool_coursefilters\mod_url::class,
        ];
    }

    abstract public static function add_form_fields(\MoodleQuickForm $mform): void;
    abstract public static function prepare_data_for_db(\stdClass $data, array &$displayoptions): void;
    abstract public static function apply_rule(\stdClass $data, \cm_info $mod, \stdClass $rule): bool;
}
