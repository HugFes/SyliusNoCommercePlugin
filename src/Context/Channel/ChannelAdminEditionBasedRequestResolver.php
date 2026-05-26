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

namespace MonsieurBiz\SyliusNoCommercePlugin\Context\Channel;

use Sylius\Component\Channel\Context\RequestBased\RequestResolverInterface;
use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\Channel\Repository\ChannelRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;

/**
 * Channel request-based resolver to provide the current edited channel on the admin edition.
 */
final class ChannelAdminEditionBasedRequestResolver implements RequestResolverInterface
{
    private const CHANNEL_UPDATE_ROUTE = 'sylius_admin_channel_update';

    /**
     * @param ChannelRepositoryInterface<ChannelInterface> $channelRepository
     */
    public function __construct(
        private readonly ChannelRepositoryInterface $channelRepository
    ) {
    }

    public function findChannel(Request $request): ?ChannelInterface
    {
        if (self::CHANNEL_UPDATE_ROUTE !== $request->attributes->get('_route')) {
            return null;
        }

        $channel = $this->channelRepository->find($request->attributes->get('id'));

        return $channel instanceof ChannelInterface ? $channel : null;
    }
}
