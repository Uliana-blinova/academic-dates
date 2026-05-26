<?php
namespace AcademicDates;

class DateHelper
{
    private static array $months = [
        '', 'января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
        'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'
    ];

    public static function formatRu(string $date, string $format = 'd.m.Y'): string
    {
        if ($format === 'full') {
            $dt = new \DateTime($date);
            return $dt->format('d') . ' ' . self::$months[$dt->format('n')] . ' ' . $dt->format('Y');
        }
        return date($format, strtotime($date));
    }

    public static function getAge(string $birthDate): int
    {
        return (int)(new \DateTime())->diff(new \DateTime($birthDate))->y;
    }

    public static function isValidPastDate(string $date): bool
    {
        $dt = \DateTime::createFromFormat('Y-m-d', $date);
        return $dt && $dt->format('Y-m-d') === $date && $dt <= new \DateTime();
    }
}