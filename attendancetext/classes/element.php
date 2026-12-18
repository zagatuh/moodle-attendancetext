<?php
// This file is part of the Moodle plugin customcertelement_attendancetext.
// GNU GPL v3 or later.

namespace customcertelement_attendancetext;

use mod_customcert\element\persistable_element_interface;
use mod_customcert\element as base_element;
use mod_customcert\element\preparable_form_interface;
use mod_customcert\element\renderable_element_interface;
use mod_customcert\element_helper;
use mod_customcert\service\element_renderer;
use MoodleQuickForm;
use pdf;
use stdClass;

/**
 * One text element that replaces user, course, date and Attendance placeholders.
 *
 * @package customcertelement_attendancetext
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class element extends base_element implements
    persistable_element_interface,
    preparable_form_interface,
    renderable_element_interface {

    /** Build the element form. */
    public function build_form(MoodleQuickForm $mform): void {
        $mform->addElement('textarea', 'text', get_string('text', 'customcertelement_attendancetext'),
            ['rows' => 8, 'cols' => 60]);
        $mform->setType('text', PARAM_RAW);
        $mform->addHelpButton('text', 'text', 'customcertelement_attendancetext');
        element_helper::render_common_form_elements($mform, $this->showposxy);
    }

    /** Populate the form with the saved value. */
    public function prepare_form(MoodleQuickForm $mform): void {
        $value = $this->get_value();
        if ($value !== null) {
            $mform->getElement('text')->setValue($value);
        }
    }

    /** Normalise the saved form data. */
    public function normalise_data(stdClass $formdata): array {
        return [
            'text' => (string)($formdata->text ?? ''),
            'font' => (string)($formdata->font ?? ''),
            'fontsize' => (int)($formdata->fontsize ?? 0),
            'colour' => (string)($formdata->colour ?? ''),
            'width' => (int)($formdata->width ?? 0),
        ];
    }

    /** Render the final PDF element for the certificate recipient. */
    public function render(pdf $pdf, bool $preview, stdClass $user,
            ?element_renderer $renderer = null): void {
        $content = $this->get_text($user);
        if ($renderer) {
            $renderer->render_content($this, $content);
        } else {
            element_helper::render_content($pdf, $this, $content);
        }
    }

    /** Render the editor preview; dynamic placeholders remain visible here. */
    public function render_html(?element_renderer $renderer = null): string {
        $content = $this->get_text(null);
        if ($renderer) {
            return (string)$renderer->render_content($this, $content);
        }
        return element_helper::render_html_content($this, $content);
    }

    /** Return the persisted text value. */
    public function get_value(): ?string {
        $payload = $this->get_payload();
        if (array_key_exists('text', $payload)) {
            return is_scalar($payload['text']) ? (string)$payload['text'] : null;
        }
        return null;
    }

    /** Build the formatted text, optionally resolving placeholders for a recipient. */
    private function get_text(?stdClass $user): string {
        $context = element_helper::get_context($this->get_id());
        $content = (string)($this->get_value() ?? '');
        if ($user !== null) {
            $content = $this->replace_placeholders($content, $user);
        }
        return format_text($content, FORMAT_HTML, ['context' => $context]);
    }

    /** Replace supported tokens in the configured text. */
    private function replace_placeholders(string $content, stdClass $user): string {
        $course = $this->get_current_course();
        $attendance = null;
        $attendancecalculated = false;

        return preg_replace_callback(
            '/\{(user|course|coursefield|attendance):([a-z0-9_]+)(?:\|([^{}]*))?\}/i',
            function(array $match) use ($user, $course, &$attendance, &$attendancecalculated): string {
                $context = strtolower($match[1]);
                $field = strtolower($match[2]);
                $fallback = $match[3] ?? '';
                $value = null;
                $knownfield = false;

                if ($context === 'user') {
                    $knownfield = in_array($field, ['firstname', 'lastname', 'fullname', 'email', 'username'], true);
                    $value = $this->get_user_field($user, $field);
                } else if ($context === 'course') {
                    $knownfield = in_array($field, ['fullname', 'shortname', 'startdate', 'enddate'], true);
                    $value = $this->get_course_field($course, $field);
                } else if ($context === 'coursefield') {
                    $knownfield = true;
                    $value = $this->get_course_custom_field($course, $field);
                } else if ($context === 'attendance') {
                    $knownfield = in_array($field, ['percentage', 'percentage_all'], true);
                    if (!$attendancecalculated) {
                        $attendance = $course ? $this->get_attendance_percentages((int)$course->id, (int)$user->id) : null;
                        $attendancecalculated = true;
                    }
                    if ($attendance !== null && array_key_exists($field, $attendance)) {
                        $value = $attendance[$field];
                    }
                }

                if (!$knownfield) {
                    return $match[0];
                }
                if ($value === null || $value === '') {
                    return $fallback !== '' ? s($fallback) : ($context === 'attendance' ? 'Não apurado' : '');
                }
                return s((string)$value);
            },
            $content
        ) ?? $content;
    }

    /** Retrieve an allowed user field. */
    private function get_user_field(stdClass $user, string $field): ?string {
        switch ($field) {
            case 'firstname':
                return (string)($user->firstname ?? '');
            case 'lastname':
                return (string)($user->lastname ?? '');
            case 'fullname':
                return fullname($user);
            case 'email':
                return (string)($user->email ?? '');
            case 'username':
                return (string)($user->username ?? '');
            default:
                return null;
        }
    }

    /** Retrieve course details with dates formatted for display. */
    private function get_course_field(?stdClass $course, string $field): ?string {
        if ($course === null) {
            return null;
        }
        switch ($field) {
            case 'fullname':
                return format_string((string)$course->fullname);
            case 'shortname':
                return format_string((string)$course->shortname);
            case 'startdate':
                return !empty($course->startdate) ? userdate((int)$course->startdate, '%d/%m/%Y', 99, false) : null;
            case 'enddate':
                return !empty($course->enddate) ? userdate((int)$course->enddate, '%d/%m/%Y', 99, false) : null;
            default:
                return null;
        }
    }

    /**
     * Retrieve a course custom field by its shortname.
     *
     * Uses Moodle's core course custom fields API. The shortname is the
     * identifier configured under Site administration > Courses > Course
     * custom fields.
     */
    private function get_course_custom_field(?stdClass $course, string $shortname): ?string {
        if ($course === null || $shortname === '') {
            return null;
        }

        if (!class_exists('\\core_course\\customfield\\course_handler')) {
            return null;
        }

        try {
            $handler = \core_course\customfield\course_handler::create();
            $fielddata = $handler->get_instance_data((int)$course->id, true);

            foreach ($fielddata as $data) {
                $field = $data->get_field();
                if ($field && (string)$field->get('shortname') === $shortname) {
                    $value = $data->get_value();
                    if (is_scalar($value)) {
                        return (string)$value;
                    }
                    return null;
                }
            }
        } catch (\Throwable $exception) {
            debugging('Could not read course custom field: ' . $exception->getMessage(), DEBUG_DEVELOPER);
        }

        return null;
    }

    /**
     * Resolve the actual course where the certificate is being issued.
     * Course-local templates are resolved through Custom Certificate. For a
     * site-wide template, the certificate view's current PAGE course is used.
     */
    private function get_current_course(): ?stdClass {
        global $DB, $PAGE, $SITE;

        if (isset($PAGE->course) && !empty($PAGE->course->id) &&
                (int)$PAGE->course->id !== (int)$SITE->id) {
            return $PAGE->course;
        }

        $courseid = element_helper::get_courseid($this->get_id());
        if ($courseid && (int)$courseid !== (int)$SITE->id) {
            return $DB->get_record('course', ['id' => (int)$courseid]) ?: null;
        }

        return null;
    }

    /**
     * Calculate attendance across all Attendance activities in the course.
     * 'percentage' uses sessions already taken; 'percentage_all' includes
     * the maximum points of all sessions, including sessions not yet taken.
     */
    private function get_attendance_percentages(int $courseid, int $userid): ?array {
        global $CFG, $DB;

        if (!file_exists($CFG->dirroot . '/mod/attendance/classes/summary.php')) {
            return null;
        }
        require_once($CFG->dirroot . '/mod/attendance/classes/summary.php');

        $instances = $DB->get_records('attendance', ['course' => $courseid], 'id ASC', 'id');
        if (!$instances) {
            return null;
        }

        $takenpoints = 0.0;
        $takenmaxpoints = 0.0;
        $allmaxpoints = 0.0;

        foreach ($instances as $instance) {
            $summary = new \mod_attendance_summary((int)$instance->id, [$userid]);
            $takensummary = $summary->get_taken_sessions_summary_for($userid);
            $allsessionsummary = $summary->get_all_sessions_summary_for($userid);

            $takenpoints += (float)$takensummary->takensessionspoints;
            $takenmaxpoints += (float)$takensummary->takensessionsmaxpoints;
            $allmaxpoints += (float)$allsessionsummary->allsessionsmaxpoints;
        }

        $completed = $takenmaxpoints > 0
            ? format_float(($takenpoints / $takenmaxpoints) * 100, 2, true, true) . '%'
            : null;
        $all = $allmaxpoints > 0
            ? format_float(($takenpoints / $allmaxpoints) * 100, 2, true, true) . '%'
            : null;

        return [
            'percentage' => $completed,
            'percentage_all' => $all,
        ];
    }
}
