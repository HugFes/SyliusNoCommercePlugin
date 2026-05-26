<?php

/*
 * This file is part of Monsieur Biz' No Commerce plugin for Sylius.
 *
 * (c) Monsieur Biz <sylius@monsieurbiz.com>
 *
 * For the full copyright and license information, please view the LICENSE.txt
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace MonsieurBiz\SyliusNoCommercePlugin\Registry;

use MonsieurBiz\SyliusNoCommercePlugin\Provider\FeaturesProviderInterface;
use Sylius\TwigHooks\Hookable\AbstractHookable;
use Sylius\TwigHooks\Hookable\Merger\HookableMergerInterface;
use Sylius\TwigHooks\Registry\HookablesRegistry;

class HookablesRegistryDecorator extends HookablesRegistry
{
    private HookablesRegistry $decorated;

    private FeaturesProviderInterface $featuresProvider;

    public function __construct(
        HookablesRegistry $decorated,
        iterable $hookables,
        HookableMergerInterface $hookableMerger,
        FeaturesProviderInterface $featuresProvider
    ) {
        parent::__construct($hookables, $hookableMerger);
        $this->decorated = $decorated;
        $this->featuresProvider = $featuresProvider;
    }

    protected const DISABLED_HOOKS = [
        'sylius_admin.channel.update.content.form.sections.shop_billing_data',
        'sylius_admin.dashboard.index.content.statistics',
    ];

    protected const DISABLED_HOOKABLES = [
        // ADMIN
        'sylius_admin.dashboard.index.content' => [
            'statistics',
            'latest_statistics',
        ],
        'sylius_admin.channel.update.content.form.sections' => [
            'shop_billing_data',
            'omnibus',
            'money',
        ],
        'sylius_admin.channel.update.content.form.sections.look_and_feel' => [
            'menu_taxon',
        ],
        'sylius_admin.channel.update.content.form.sections.general' => [
            'skip_shipping_step',
            'skip_payment_step',
        ],
        'sylius_admin.channel.update.content.form.sections.money' => [
            'base_currency',
            'currencies',
            'base_currency',
            'tax_calculation_strategy',
            'default_tax_zone',
        ],
        'sylius_admin.customer.show.content.sections' => [
            'order_statistics',
        ],
        'sylius_admin.customer.show.content.sections.general' => [
            'default_address',
        ],
        'sylius_admin.common.component.navbar.menu' => [
            'search',
        ],

        // SHOP
        'sylius_shop.base.header.content' => [
            'cart',
        ],
        'sylius_shop.base.header.navbar' => [
            'menu',
        ],
        'sylius_shop.homepage.index' => [
            'latest_deals',
            'new_collection',
            'latest_products',
        ],
        'sylius_shop.base.footer.content' => [
            'payment_methods',
        ],
        'sylius_shop.base.header.content.security' => [
            'visitor',
        ],
    ];

    public function getEnabledFor(string|array $hooksNames): array
    {
        $data = $this->decorated->getEnabledFor($hooksNames);

        if ($this->featuresProvider->isNoCommerceEnabledForChannel()) {
            $data = $this->filterEnabledForNoCommerce($data);
        }

        return $data;
    }

    private function filterEnabledForNoCommerce(array $data): array
    {
        return array_filter(
            $data,
            static fn (AbstractHookable $hookable) => (
                !\in_array($hookable->hookName, self::DISABLED_HOOKS, true)
                && (!\in_array($hookable->name, self::DISABLED_HOOKABLES[$hookable->hookName] ?? [], true))
            )
        );
    }
}
