<?php

declare(strict_types=1);

namespace Webgriffe\SyliusFixturesPlugin\Fixture\Factory;

/**
 * PHP reads "third saturday of october" as the one of the current year, even when it has already passed: a date
 * bound to a season has to move to the next year instead, so the demo store never shows an expired one.
 */
final class SeasonalDate
{
    private const PATTERN = '/^(first|second|third|fourth|last) [a-z]+ of (january|february|march|april|may|june|july|august|september|october|november|december)( \d{2}:\d{2})?$/i';

    private function __construct()
    {
    }

    public static function matches(mixed $value): bool
    {
        return is_string($value) && 1 === preg_match(self::PATTERN, $value);
    }

    public static function next(string $value, \DateTimeImmutable $now): string
    {
        $today = $now->setTime(0, 0);
        $date = $today->modify($value);
        if ($date < $today) {
            $date = $today->modify('first day of january next year')->modify($value);
        }

        return $date->format('Y-m-d H:i:s');
    }
}
