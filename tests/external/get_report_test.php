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

namespace report_autograder\external;

use core_external\external_api;
use local_autograder\local\config\config_repository;
use report_autograder\local\query\scope;

/**
 * The service the table is actually filled from.
 *
 * Everything the browser shows arrives through here, and a field the returns
 * structure does not declare is not a missing column — it is a fatal error in
 * the middle of the page. So each call is put through
 * `external_api::clean_returnvalue()`, which is what the real request does and
 * what nothing else in these tests does.
 *
 * @package     report_autograder
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers      \report_autograder\external\get_report
 */
final class get_report_test extends \advanced_testcase {
    /** @var \stdClass The course. */
    private \stdClass $course;

    /** @var \stdClass An autograded assignment that separates its groups. */
    private \stdClass $cm;

    /** @var \stdClass The teacher. */
    private \stdClass $teacher;

    /**
     * A course with a group, three students, and an autograded assignment set
     * to separate groups — so that every optional field the service can return
     * has a chance to appear.
     */
    protected function setUp(): void {
        parent::setUp();

        $this->resetAfterTest();
        $this->setAdminUser();

        $generator = $this->getDataGenerator();
        $this->course = $generator->create_course();
        $group = $generator->create_group(['courseid' => $this->course->id, 'name' => 'Group A']);
        $this->teacher = $generator->create_and_enrol($this->course, 'editingteacher');

        foreach (['Ana', 'Bruno', 'Carla'] as $name) {
            $student = $generator->create_and_enrol($this->course, 'student', ['firstname' => $name]);
            $generator->create_group_member(['groupid' => $group->id, 'userid' => $student->id]);
        }

        $assign = $generator->create_module('assign', [
            'course' => $this->course->id,
            'grade' => 100,
            'groupmode' => SEPARATEGROUPS,
        ]);
        $this->cm = get_coursemodule_from_instance('assign', $assign->id, $this->course->id, false, MUST_EXIST);

        config_repository::upsert_for_cm(
            (int) $this->cm->id,
            (int) $this->course->id,
            true,
            'point',
            70.0,
            null,
            DAYSECS,
            (int) $this->teacher->id
        );
    }

    /**
     * One page of the activity report, in the shape the service promises.
     */
    public function test_it_returns_a_page_in_the_declared_shape(): void {
        $result = $this->call(['cmid' => (int) $this->cm->id]);

        $this->assertSame(3, $result['totalrecords']);
        $this->assertCount(3, $result['data']);

        $row = $result['data'][0];
        $this->assertSame('Group A', $row['groups'], 'The group column travels with the row.');
        $this->assertTrue((bool) $row['shows_groups']);
    }

    /**
     * The students of each status come with the total, add up to it and leave out the status filter.
     */
    public function test_it_counts_the_students_of_each_status(): void {
        $result = $this->call(['cmid' => (int) $this->cm->id]);

        $counts = array_column($result['statuscounts'], 'count', 'key');
        $this->assertSame(3, array_sum($counts), 'Every student is in one status.');
        $this->assertSame(
            ['pending', 'graded', 'manual', 'failed', 'notautograded', 'notengaged'],
            array_column($result['statuscounts'], 'key')
        );

        // Choosing a status narrows the rows and not the numbers: they say what each chip would show.
        $narrowed = $this->call([
            'cmid' => (int) $this->cm->id,
            'filters' => [['name' => 'status', 'value' => 'notengaged']],
        ]);
        $this->assertSame($counts, array_column($narrowed['statuscounts'], 'count', 'key'));
    }

    /**
     * Turning a page does not count again.
     */
    public function test_a_page_turn_does_not_count_the_statuses(): void {
        $result = get_report::execute((int) $this->cm->id, 0, 1, 2, [], 'user_name', 'asc', false);
        $result = external_api::clean_returnvalue(get_report::execute_returns(), $result);

        $this->assertSame(-1, $result['totalrecords']);
        $this->assertSame([], $result['statuscounts']);
    }

    /**
     * The number of each status is the number of rows that filtering by it returns, whether or not failures can be seen.
     *
     * @param bool $canseefailures Whether the reader holds report/autograder:viewfailed.
     * @dataProvider failure_visibility_provider
     */
    public function test_each_status_count_matches_the_rows_of_its_filter(bool $canseefailures): void {
        global $DB;

        $userids = array_keys(get_enrolled_users(\context_course::instance($this->course->id), 'mod/assign:submit'));
        sort($userids);
        foreach (['failed', 'cancelled'] as $index => $decision) {
            $DB->insert_record('local_autograder_decision', (object) [
                'cmid' => (int) $this->cm->id,
                'courseid' => (int) $this->course->id,
                'userid' => $userids[$index],
                'status' => $decision,
                'baselineduedate' => time(),
                'duedatereason' => 'submission',
                'scheduledgradetime' => time(),
                'timecreated' => time(),
                'timemodified' => time(),
            ]);
        }
        if (!$canseefailures) {
            $reader = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
            $this->setUser($reader);
        }

        $counts = array_column($this->call(['cmid' => (int) $this->cm->id])['statuscounts'], 'count', 'key');

        $this->assertSame(2, $counts['notautograded'], 'The cancelled and the failed decision.');
        foreach ($counts as $status => $count) {
            $filtered = $this->call([
                'cmid' => (int) $this->cm->id,
                'filters' => [['name' => 'status', 'value' => $status]],
            ]);
            $this->assertSame($count, $filtered['totalrecords'], "The rows of {$status}.");
        }
    }

    /**
     * Whether the reader may see the failures.
     *
     * @return array<string, array{bool}>
     */
    public static function failure_visibility_provider(): array {
        return [
            'with the capability' => [true],
            'without the capability' => [false],
        ];
    }

    /**
     * On the report of an assignment, each row links to the grading screen for that student.
     */
    public function test_each_row_of_an_assignment_links_to_its_grader(): void {
        $rows = $this->call(['cmid' => (int) $this->cm->id])['data'];

        $this->assertCount(3, $rows);
        foreach ($rows as $row) {
            $url = new \moodle_url($row['grade_user_url']);
            $this->assertStringContainsString('/mod/assign/view.php', $url->out_omit_querystring());
            $this->assertEquals((int) $this->cm->id, $url->get_param('id'));
            $this->assertSame('grader', $url->get_param('action'));
        }
        $this->assertCount(3, array_unique(array_column($rows, 'grade_user_url')));
    }

    /**
     * A reader who may not grade the assignment is offered no link to the grader.
     */
    public function test_a_reader_who_cannot_grade_gets_no_grading_link(): void {
        global $DB;

        $context = \context_module::instance($this->cm->id);
        $roleid = (int) $DB->get_field('role', 'id', ['shortname' => 'editingteacher'], MUST_EXIST);
        assign_capability('mod/assign:grade', CAP_PROHIBIT, $roleid, $context->id, true);
        $reader = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $this->setUser($reader);

        $rows = $this->call(['cmid' => (int) $this->cm->id])['data'];

        $this->assertCount(3, $rows);
        foreach ($rows as $row) {
            $this->assertArrayNotHasKey('grade_user_url', $row);
        }
    }

    /**
     * The course report offers no grading link: the grading screens are opened from the report of the activity.
     */
    public function test_the_course_report_has_no_grading_links(): void {
        $rows = $this->call(['courseid' => (int) $this->course->id])['data'];

        $this->assertNotEmpty($rows);
        foreach ($rows as $row) {
            $this->assertArrayNotHasKey('grade_user_url', $row);
            $this->assertArrayNotHasKey('show_forum_grader', $row);
        }
    }

    /**
     * On the report of a forum, the rows offer the grader of the forum instead of a link.
     */
    public function test_the_rows_of_a_forum_offer_the_forum_grader(): void {
        $forum = $this->getDataGenerator()->create_module('forum', ['course' => $this->course->id, 'grade_forum' => 100]);
        $cm = get_coursemodule_from_instance('forum', $forum->id, $this->course->id, false, MUST_EXIST);
        config_repository::upsert_for_cm(
            (int) $cm->id,
            (int) $this->course->id,
            true,
            'point',
            70.0,
            null,
            DAYSECS,
            (int) $this->teacher->id
        );

        $rows = $this->call(['cmid' => (int) $cm->id])['data'];

        $this->assertNotEmpty($rows);
        foreach ($rows as $row) {
            $this->assertTrue($row['show_forum_grader']);
            $this->assertArrayNotHasKey('grade_user_url', $row);
        }
    }

    /**
     * Paging is the server's job, so it has to be the server that limits.
     */
    public function test_it_pages_on_the_server(): void {
        $first = $this->call(['cmid' => (int) $this->cm->id, 'limit' => 2]);
        $second = $this->call(['cmid' => (int) $this->cm->id, 'limit' => 2, 'page' => 1]);

        $this->assertSame(3, $first['totalrecords']);
        $this->assertCount(2, $first['data']);
        $this->assertCount(1, $second['data']);
        $this->assertNotSame($first['data'][0]['rowkey'], $second['data'][0]['rowkey']);
    }

    /**
     * The filters the bar sends arrive as filters.
     */
    public function test_it_honours_the_filters_it_is_sent(): void {
        $result = $this->call([
            'cmid' => (int) $this->cm->id,
            'filters' => [['name' => 'searchname', 'value' => 'Bruno']],
        ]);

        $this->assertSame(1, $result['totalrecords']);
        $this->assertStringContainsString('Bruno', $result['data'][0]['user_name']);
    }

    /**
     * A student asking for the report of their own activity is refused: the
     * service checks the same capability the page does.
     */
    public function test_it_refuses_somebody_who_may_not_see_the_report(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->setUser($student);

        $this->expectException(\required_capability_exception::class);
        $this->call(['cmid' => (int) $this->cm->id]);
    }

    /**
     * The course report answers through the same service.
     */
    public function test_the_wider_reports_answer_too(): void {
        $course = $this->call(['courseid' => (int) $this->course->id]);

        $this->assertSame(3, $course['totalrecords']);
        $this->assertSame(
            scope::LEVEL_SITE,
            scope::from_params(0, 0)->level(),
            'The site report is the one asked for with neither parameter.'
        );
    }

    /**
     * The site-wide report will not run until it is narrowed.
     *
     * Unfiltered it asks the database about every gradable enrolment on the
     * site at once, which is the one question here big enough to hold the
     * database down on its own. A course or an activity lets it run.
     */
    public function test_the_site_report_waits_for_a_filter(): void {
        $waiting = $this->call([]);

        $this->assertTrue($waiting['needsfilter'], 'Unfiltered, it must not run at all.');
        $this->assertSame([], $waiting['data']);

        $narrowed = $this->call([
            'filters' => [['name' => 'courseid', 'value' => (string) $this->course->id]],
        ]);

        $this->assertFalse($narrowed['needsfilter'], 'Narrowed to a course, it runs.');
        $this->assertSame(3, $narrowed['totalrecords']);
    }

    /**
     * Calls the service the way a real request does, return validation and all.
     *
     * @param array $args Overrides for the service's parameters.
     * @return array The cleaned return value.
     */
    private function call(array $args): array {
        $defaults = [
            'cmid' => 0,
            'courseid' => 0,
            'page' => 0,
            'limit' => 0,
            'filters' => [],
            'sortcolumn' => 'user_name',
            'sortdir' => 'asc',
        ];
        $args = array_merge($defaults, $args);

        $result = get_report::execute(
            $args['cmid'],
            $args['courseid'],
            $args['page'],
            $args['limit'],
            $args['filters'],
            $args['sortcolumn'],
            $args['sortdir']
        );

        return external_api::clean_returnvalue(get_report::execute_returns(), $result);
    }
}
