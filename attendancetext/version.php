<?php
// This file is part of the Moodle plugin customcertelement_attendancetext.
// GNU GPL v3 or later.

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'customcertelement_attendancetext';
$plugin->version = 2026121801;
$plugin->requires = 2023042400;
$plugin->maturity = MATURITY_ALPHA;
$plugin->release = '0.1.2 (experimental)';
$plugin->dependencies = [
    'mod_customcert' => 2026042019,
    'mod_attendance' => 2026042100,
];
