<?php

declare(strict_types=1);

namespace Tests\Webgriffe\SyliusFixturesPlugin\Unit\Fixture\Factory;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Webgriffe\SyliusFixturesPlugin\Fixture\Factory\SeasonalDate;

#[CoversClass(SeasonalDate::class)]
final class SeasonalDateTest extends TestCase
{
    #[DataProvider('seasonalDates')]
    public function testItFindsTheNextOccurrence(string $value, string $now, string $expected): void
    {
        self::assertTrue(SeasonalDate::matches($value));
        self::assertSame($expected, SeasonalDate::next($value, new \DateTimeImmutable($now)));
    }

    /** @return iterable<string, array{string, string, string}> */
    public static function seasonalDates(): iterable
    {
        yield 'still to come' => ['third saturday of october', '2026-03-31 15:00', '2026-10-17 00:00:00'];
        yield 'today' => ['third saturday of october', '2026-10-17 15:00', '2026-10-17 00:00:00'];
        yield 'already passed' => ['third saturday of october', '2026-10-18 09:00', '2027-10-16 00:00:00'];
        yield 'with a time' => ['last sunday of october 23:59', '2026-12-31 15:00', '2027-10-31 23:59:00'];
        yield 'from a leap day' => ['third saturday of may', '2028-02-29 15:00', '2028-05-20 00:00:00'];
    }

    #[DataProvider('otherValues')]
    public function testItIgnoresAnyOtherValue(mixed $value): void
    {
        self::assertFalse(SeasonalDate::matches($value));
    }

    /** @return iterable<string, array{mixed}> */
    public static function otherValues(): iterable
    {
        yield 'absolute date' => ['2026-10-17'];
        yield 'relative date' => ['saturday +3 weeks 18:00'];
        yield 'text' => ['Harvest on the third saturday of october'];
        yield 'choices' => [['red_meat', 'cheese']];
    }
}
