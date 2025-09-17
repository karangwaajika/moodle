<?php
defined('MOODLE_INTERNAL') || die();
require_once($CFG->libdir . "/externallib.php");

class local_singlepage_external extends external_api {

    public static function get_page_parameters() {
        return new external_function_parameters([
            'pageid' => new external_value(PARAM_INT, 'Page instance ID')
        ]);
    }

    public static function get_page($pageid) {
        global $DB;

        $params = self::validate_parameters(self::get_page_parameters(), ['pageid' => $pageid]);

        // Fetch the page record
        $page = $DB->get_record('page', ['id' => $params['pageid']], '*', MUST_EXIST);

        // Permission check
        require_capability('mod/page:view', context_course::instance($page->course));

        return [
            'id'      => $page->id,
            'course'  => $page->course,
            'name'    => $page->name,
            'intro'   => $page->intro,
            'content' => $page->content
        ];
    }

    public static function get_page_returns() {
        return new external_single_structure([
            'id'      => new external_value(PARAM_INT, 'Page instance ID'),
            'course'  => new external_value(PARAM_INT, 'Course ID'),
            'name'    => new external_value(PARAM_TEXT, 'Page name'),
            'intro'   => new external_value(PARAM_RAW, 'Introduction HTML'),
            'content' => new external_value(PARAM_RAW, 'Page HTML content')
        ]);
    }
}
