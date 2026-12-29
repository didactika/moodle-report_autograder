<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace report_autograder;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/report/autograder/lib.php');

/**
 * The guided tour that the plugin ships.
 *
 * @package     report_autograder
 * @copyright   2026 Didactika.org
 * @author      Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers      ::report_autograder_import_tours
 */
final class tour_test extends \advanced_testcase {
    /** @var string The name under which the tour is stored. */
    private const NAME = 'tour_report_name,report_autograder';

    /**
     * Every text of the definition is a string of the plugin, and every step that points at an element says which.
     */
    public function test_the_definition_names_existing_strings_and_targets(): void {
        global $CFG;

        $tour = json_decode(file_get_contents($CFG->dirroot . '/report/autograder/tours/report.json'));

        $this->assertSame(self::NAME, $tour->name);
        $this->assertSame('/report/autograder/index.php%', $tour->pathmatch);
        $this->assertCount(7, $tour->steps);

        $texts = [$tour->name, $tour->description];
        foreach ($tour->steps as $step) {
            array_push($texts, $step->title, $step->content);
            if ((int) $step->targettype === \tool_usertours\target::TARGET_SELECTOR) {
                $this->assertNotSame('', $step->targetvalue);
            }
        }
        foreach ($texts as $text) {
            [$identifier, $component] = explode(',', $text);
            $this->assertTrue(get_string_manager()->string_exists($identifier, $component), $text);
        }
        $this->assertSame(range(0, 6), array_map(static function (\stdClass $step): int {
            return (int) $step->sortorder;
        }, $tour->steps));
    }

    /**
     * The tour is added once: a tour that is already there stays as it is.
     */
    public function test_the_tour_is_imported_only_once(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        foreach ($DB->get_records('tool_usertours_tours', ['name' => self::NAME]) as $record) {
            \tool_usertours\tour::instance($record->id)->remove();
        }

        $this->assertSame(1, report_autograder_import_tours());
        $this->assertSame(0, report_autograder_import_tours());

        $tourid = $DB->get_field('tool_usertours_tours', 'id', ['name' => self::NAME], MUST_EXIST);
        $this->assertSame(7, $DB->count_records('tool_usertours_steps', ['tourid' => $tourid]));
    }
}
