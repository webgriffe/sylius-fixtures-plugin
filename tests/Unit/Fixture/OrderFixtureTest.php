<?php

declare(strict_types=1);

namespace Tests\Webgriffe\SyliusFixturesPlugin\Unit\Fixture;

use Doctrine\Persistence\ObjectManager;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Sylius\Bundle\CoreBundle\Fixture\Factory\OrderExampleFactory;
use Sylius\Component\Core\Model\Order;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\Processor;
use Webgriffe\SyliusFixturesPlugin\Fixture\OrderFixture;

#[CoversClass(OrderFixture::class)]
final class OrderFixtureTest extends TestCase
{
    public function testItSpreadsTheOrdersOverTheConfiguredPeriod(): void
    {
        $dates = $this->loadOrders(['amount' => 50, 'completed_since' => '-4 weeks']);

        self::assertCount(50, $dates);
        self::assertGreaterThanOrEqual(new \DateTime('-4 weeks -1 minute'), min($dates));
        self::assertLessThanOrEqual(new \DateTime(), max($dates));

        $sortedDates = $dates;
        sort($sortedDates);
        self::assertEquals($sortedDates, $dates);
    }

    public function testItSpreadsTheOrdersOverTheLastYearByDefault(): void
    {
        $dates = $this->loadOrders(['amount' => 200]);

        self::assertGreaterThanOrEqual(new \DateTime('-1 year -1 minute'), min($dates));
        self::assertLessThan(new \DateTime('-4 weeks'), min($dates));
    }

    #[DataProvider('invalidPeriods')]
    public function testItRejectsAnInvalidPeriod(string $completedSince): void
    {
        $this->expectException(InvalidConfigurationException::class);

        $this->loadOrders(['amount' => 1, 'completed_since' => $completedSince]);
    }

    /** @return iterable<string, array{string}> */
    public static function invalidPeriods(): iterable
    {
        yield 'not a date' => ['a while ago, more or less'];
        yield 'in the future' => ['+1 week'];
    }

    /**
     * @param array<string, mixed> $options
     *
     * @return non-empty-list<\DateTime>
     */
    private function loadOrders(array $options): array
    {
        $dates = [];
        $orderExampleFactory = $this->createMock(OrderExampleFactory::class);
        $orderExampleFactory->method('create')->willReturnCallback(
            static function (array $options) use (&$dates): Order {
                self::assertArrayNotHasKey('completed_since', $options);
                $dates[] = $options['complete_date'];

                return new Order();
            },
        );

        $fixture = new OrderFixture($this->createMock(ObjectManager::class), $orderExampleFactory);
        $fixture->load((new Processor())->processConfiguration($fixture, [$options]));

        return $dates;
    }
}
