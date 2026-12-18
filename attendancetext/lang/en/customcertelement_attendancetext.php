<?php
// This file is part of the Moodle plugin customcertelement_attendancetext.
// GNU GPL v3 or later.

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Dynamic text + attendance';
$string['text'] = 'Text';
$string['text_help'] = 'Enter the complete paragraph and use the placeholders below. Values are replaced when the certificate is issued.\n\nUser: {user:firstname}, {user:lastname}, {user:fullname}, {user:email}\nCourse: {course:fullname}, {course:shortname}, {course:startdate}, {course:enddate}\nAttendance: {attendance:percentage} (sessions already taken) or {attendance:percentage_all} (all sessions, including sessions not yet taken).\n\nExample: Attendance of {attendance:percentage} in {course:fullname}.';
