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

namespace local_toolkit_coursefilters\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

/**
 * Form to import filters from file.
 *
 * @package    local_toolkit_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class import_filters_form extends \moodleform {

    public function definition() {
        $mform = $this->_form;

        $mform->addElement(
            'header',
            'importheader',
            get_string('course_modules_filters:import_filters', 'local_toolkit_coursefilters')
        );

        $mform->addElement('filepicker', 'importfile', get_string('file'), null, [
            'accepted_types' => ['.yaml', '.yml', '.json']
        ]);
        $mform->addRule('importfile', null, 'required', null, 'client');

        $options = [
            'rename'    => get_string('course_modules_filters:conflict_rename', 'local_toolkit_coursefilters'),
            'overwrite' => get_string('course_modules_filters:conflict_overwrite', 'local_toolkit_coursefilters'),
            'skip'      => get_string('course_modules_filters:conflict_skip', 'local_toolkit_coursefilters'),
        ];
        $mform->addElement(
            'select',
            'conflictaction',
            get_string('course_modules_filters:conflict_action', 'local_toolkit_coursefilters'),
            $options
        );
        $mform->setDefault('conflictaction', 'rename');

        $this->add_action_buttons(true, get_string('import'));
    }
}
