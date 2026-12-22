<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Webgriffe\SyliusFixturesPlugin\Fixture\ExchangeRateFixture;
use Webgriffe\SyliusFixturesPlugin\Fixture\Factory\AdminUserExampleFactory;
use Webgriffe\SyliusFixturesPlugin\Fixture\Factory\CatalogPromotionExampleFactory;
use Webgriffe\SyliusFixturesPlugin\Fixture\Factory\PaymentMethodExampleFactory;
use Webgriffe\SyliusFixturesPlugin\Fixture\Factory\ProductAssociationTypeExampleFactory;
use Webgriffe\SyliusFixturesPlugin\Fixture\Factory\ProductExampleFactory;
use Webgriffe\SyliusFixturesPlugin\Fixture\Factory\PromotionExampleFactory;
use Webgriffe\SyliusFixturesPlugin\Fixture\Factory\ShopUserExampleFactory;
use Webgriffe\SyliusFixturesPlugin\Fixture\Factory\TaxonExampleFactory;
use Webgriffe\SyliusFixturesPlugin\Fixture\PriceHistoryFixture;
use Webgriffe\SyliusFixturesPlugin\Fixture\ProvinceFixture;

return static function (ContainerConfigurator $container): void {
    $container->import('services/**');

    $services = $container->services();

    $services
        ->set('webgriffe_sylius_fixtures.fixture.example_factory.product', ProductExampleFactory::class)
        ->decorate('sylius.fixture.example_factory.product')
        ->args([
            service('.inner'),
            service('sylius.repository.shipping_category'),
            service('sylius.repository.locale'),
            service('sylius.generator.slug'),
        ])
    ;

    $services
        ->set('webgriffe_sylius_fixtures.fixture.example_factory.admin_user', AdminUserExampleFactory::class)
        ->decorate('sylius.fixture.example_factory.admin_user')
        ->args([
            service('.inner'),
        ])
    ;

    $services
        ->set('webgriffe_sylius_fixtures.fixture.example_factory.payment_method', PaymentMethodExampleFactory::class)
        ->decorate('sylius.fixture.example_factory.payment_method')
        ->args([
            service('.inner'),
        ])
    ;

    $services
        ->set('webgriffe_sylius_fixtures.fixture.example_factory.product_association_type', ProductAssociationTypeExampleFactory::class)
        ->decorate('sylius.fixture.example_factory.product_association_type')
        ->args([
            service('.inner'),
        ])
    ;

    $services
        ->set('webgriffe_sylius_fixtures.fixture.example_factory.shop_user', ShopUserExampleFactory::class)
        ->decorate('sylius.fixture.example_factory.shop_user')
        ->args([
            service('.inner'),
        ])
    ;

    $services
        ->set('webgriffe_sylius_fixtures.fixture.example_factory.catalog_promotion', CatalogPromotionExampleFactory::class)
        ->decorate('sylius.fixture.example_factory.catalog_promotion')
        ->args([
            service('.inner'),
        ])
    ;

    $services
        ->set('webgriffe_sylius_fixtures.fixture.example_factory.promotion', PromotionExampleFactory::class)
        ->decorate('sylius.fixture.example_factory.promotion')
        ->args([
            service('.inner'),
        ])
    ;

    $services
        ->set('webgriffe_sylius_fixtures.fixture.example_factory.taxon', TaxonExampleFactory::class)
        ->decorate('sylius.fixture.example_factory.taxon')
        ->args([
            service('.inner'),
            service('sylius.factory.taxon_image'),
            service('sylius.uploader.image'),
            service('file_locator'),
        ])
    ;

    $services
        ->set('webgriffe_sylius_fixtures.fixture.province', ProvinceFixture::class)
        ->args([
            service('sylius.manager.province'),
            service('sylius.repository.country'),
            service('sylius.factory.province'),
        ])
        ->tag('sylius_fixtures.fixture')
    ;

    $services
        ->set('webgriffe_sylius_fixtures.fixture.exchange_rate', ExchangeRateFixture::class)
        ->args([
            service('sylius.manager.exchange_rate'),
            service('sylius.repository.currency'),
            service('sylius.factory.exchange_rate'),
        ])
        ->tag('sylius_fixtures.fixture')
    ;

    $services
        ->set('webgriffe_sylius_fixtures.fixture.price_history', PriceHistoryFixture::class)
        ->args([
            service('sylius.manager.channel_pricing_log_entry'),
            service('sylius.repository.product'),
            service('sylius.repository.channel_pricing_log_entry'),
            service('sylius.factory.channel_pricing_log_entry'),
            service('sylius.processor.price_history.product_lowest_price_before_discount'),
        ])
        ->tag('sylius_fixtures.fixture')
    ;
};
