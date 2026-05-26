<?php
namespace AcademicDates;

if (!function_exists('academic_year')) {
    function academic_year(): string {
        return (new AcademicCalendar())->getCurrentAcademicYear();
    }
}

if (!function_exists('current_semester')) {
    function current_semester(): int {
        return (new AcademicCalendar())->getCurrentSemester();
    }
}

if (!function_exists('format_date_ru')) {
    function format_date_ru(string $date, string $fmt = 'd.m.Y'): string {
        return DateHelper::formatRu($date, $fmt);
    }
}