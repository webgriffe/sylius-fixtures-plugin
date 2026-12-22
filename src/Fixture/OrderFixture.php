<?php

declare(strict_types=1);

namespace Webgriffe\SyliusFixturesPlugin\Fixture;

use Sylius\Bundle\CoreBundle\Fixture\OrderFixture as BaseOrderFixture;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Webmozart\Assert\Assert;

/**
 * Allows the state of the generated orders, so a demo store can show cancelled orders as well, and the period
 * they are spread over, which Sylius fixes to the last year.
 *
 * @see \Webgriffe\SyliusFixturesPlugin\Fixture\Factory\OrderExampleFactory
 */
final class OrderFixture extends BaseOrderFixture
{
    private const DEFAULT_COMPLETED_SINCE = '-1 year';

    private string $completedSince = self::DEFAULT_COMPLETED_SINCE;

    /** @param array<string, mixed> $options */
    #[\Override]
    public function load(array $options): void
    {
        $completedSince = $options['completed_since'] ?? self::DEFAULT_COMPLETED_SINCE;
        Assert::string($completedSince);
        unset($options['completed_since']);

        $this->completedSince = $completedSince;

        parent::load($options);
    }

    #[\Override]
    protected function configureOptionsNode(ArrayNodeDefinition $optionsNode): void
    {
        parent::configureOptionsNode($optionsNode);

        $optionsNode
            ->children()
                ->enumNode('state')->values(['completed', 'cancelled'])->defaultValue('completed')->end()
                ->scalarNode('completed_since')
                    ->defaultValue(self::DEFAULT_COMPLETED_SINCE)
                    ->cannotBeEmpty()
                    ->validate()
                        ->ifTrue(static fn (mixed $value): bool => !is_string($value) || !self::isPastDate($value))
                        ->thenInvalid('The value %s is not a date in the past, such as "-4 weeks".')
                    ->end()
                ->end()
            ->end()
        ;
    }

    /** @return \DateTimeInterface[] */
    #[\Override]
    protected function generateDates(int $amount): array
    {
        $now = time();
        $since = (new \DateTime($this->completedSince))->getTimestamp();

        $timestamps = [];
        for ($i = 0; $i < $amount; ++$i) {
            $timestamps[] = random_int($since, $now);
        }
        sort($timestamps);

        return array_map(
            static fn (int $timestamp): \DateTimeInterface => (new \DateTime())->setTimestamp($timestamp),
            $timestamps,
        );
    }

    private static function isPastDate(string $date): bool
    {
        $timestamp = strtotime($date);

        return false !== $timestamp && $timestamp < time();
    }
}
