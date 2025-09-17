<?php
defined('MOODLE_INTERNAL') || die();

require_once("$CFG->libdir/externallib.php");
require_once($CFG->dirroot . '/mod/page/lib.php');
require_once($CFG->dirroot . '/course/lib.php');

class local_versapath_external extends external_api {

    public static function create_page_parameters() {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course ID'),
            'name'     => new external_value(PARAM_TEXT, 'Page name'),
            'intro'    => new external_value(PARAM_RAW, 'Page description', VALUE_DEFAULT, ''),
            'content'  => new external_value(PARAM_RAW, 'Page content HTML', VALUE_DEFAULT, '<p>Placeholder</p>')
        ]);
    }

    public static function create_page($courseid, $name, $intro = '', $content = '<p>Placeholder</p>') {
        global $USER, $DB;

        $params = self::validate_parameters(self::create_page_parameters(), [
            'courseid' => $courseid,
            'name'     => $name,
            'intro'    => $intro,
            'content'  => $content
        ]);

        $course = get_course($params['courseid']);
        require_capability('moodle/course:manageactivities', context_course::instance($course->id));

        // 1️⃣ Insert into page table
        $page = new stdClass();
        $page->course        = $course->id;
        $page->name          = $params['name'];
        $page->intro         = $params['intro'];
        $page->introformat   = FORMAT_HTML;
        $page->content       = $params['content'];
        $page->contentformat = FORMAT_HTML;
        $page->timemodified  = time();
        $page->visible       = 1;

        $instanceid = $DB->insert_record('page', $page);
        if (!$instanceid) {
            throw new moodle_exception('Failed to insert page into database');
        }

        // 2️⃣ Create course module
        $cm = new stdClass();
        $cm->course   = $course->id;
        $cm->module   = $DB->get_field('modules', 'id', ['name' => 'page']);
        $cm->instance = $instanceid;
        $cm->section  = 0; // General section
        $cm->visible  = 1;
        $cm->added    = time();

        $cmid = add_course_module($cm);
        if (!$cmid) {
            throw new moodle_exception('Failed to create course module');
        }

        // 3️⃣ Assign module to section
        course_add_cm_to_section($course, $cmid, 0);

        // Debug logs
        error_log("VersaPath: Page created: name=" . $page->name . ", courseid=" . $course->id);
        error_log("VersaPath: cmid=" . $cmid . ", instance=" . $instanceid);

        // Return response
        return [
            'cmid'     => $cmid,       // Course module ID (for tracking progress)
            'instance' => $instanceid, // Page instance ID (for fetching content)
            'name'     => $page->name,
            'courseid' => $course->id
        ];
    }

    public static function create_page_returns() {
        return new external_single_structure([
            'cmid'     => new external_value(PARAM_INT, 'Course module ID'),
            'instance' => new external_value(PARAM_INT, 'Page instance ID'),
            'name'     => new external_value(PARAM_TEXT, 'Page name'),
            'courseid' => new external_value(PARAM_INT, 'Course ID')
        ]);
    }
}
