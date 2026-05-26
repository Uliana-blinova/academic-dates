<?php
namespace AcademicDates;

class AcademicCalendar
{
    public function getCurrentAcademicYear(): string
    {
        $year = (int)date('Y');
        $month = (int)date('m');
        return ($month >= 9) ? "$year/" . ($year + 1) : ($year - 1) . "/$year";
    }

    public function getCurrentSemester(): int
    {
        $month = (int)date('m');
        return ($month >= 9 || $month <= 1) ? 1 : 2;
    }

    public function calculateCourse(string $enrollmentDate): int
    {
        $enroll = new \DateTime($enrollmentDate);
        $now = new \DateTime();
        $diff = $now->diff($enroll);
        
        $course = $diff->y + 1;
        return max(1, min($course, 6));
    }

    public function getSemesterDates(int $year, int $semester): array
    {
        if ($semester === 1) {
            return [
                'start' => "$year-09-01",
                'end'   => ($year + 1) . "-01-31"
            ];
        }
        return [
            'start' => "$year-02-01",
            'end'   => "$year-06-30"
        ];
    }
}