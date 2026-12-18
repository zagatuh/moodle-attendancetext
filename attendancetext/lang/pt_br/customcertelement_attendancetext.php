<?php
// This file is part of the Moodle plugin customcertelement_attendancetext.
// GNU GPL v3 or later.

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Texto dinâmico + frequência';
$string['text'] = 'Texto';
$string['text_help'] = 'Digite o parágrafo completo e use os marcadores abaixo. Os dados são substituídos quando o certificado é emitido.\n\nUsuário: {user:firstname}, {user:lastname}, {user:fullname}, {user:email}\nCurso: {course:fullname}, {course:shortname}, {course:startdate}, {course:enddate}\nAttendance: {attendance:percentage} (sessões já registradas) ou {attendance:percentage_all} (todas as sessões, inclusive as ainda não registradas).\n\nExemplo: Frequência de {attendance:percentage} no curso {course:fullname}.';
