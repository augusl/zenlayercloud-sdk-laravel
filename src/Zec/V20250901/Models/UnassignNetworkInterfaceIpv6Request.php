<?php

/*
 * SPDX-License-Identifier: Apache-2.0
 * Derived from the official Zenlayer Cloud SDK schema and modified for
 * PHP/Laravel. See NOTICE and UPSTREAM.md for attribution and revisions.
 */

declare(strict_types=1);

namespace ZenlayerCloud\Laravel\Zec\V20250901\Models;

use ZenlayerCloud\Laravel\Common\AbstractModel;

/**
 * UnassignNetworkInterfaceIpv6Request
 */
class UnassignNetworkInterfaceIpv6Request extends AbstractModel
{
    /**
     * NicId 要删除IPv6的网卡ID。
     * 可通过调用 **DescribeNetworkInterfaces** 获取。
     */
    public ?string $nicId = null;

    /**
     * Ipv6CidrBlock 要删除的网卡IPv6 CIDR。
     * 不指定时删除网卡全部IPv6（堆栈类型为`IPv4_IPv6`的网卡随之降级为`IPv4`）；堆栈类型为`IPv6`的网卡必须指定，且不支持删除最后一个IPv6。
     * 可通过调用 **DescribeNetworkInterfaces** 的`ipv6CidrBlocks`获取。
     */
    public ?string $ipv6CidrBlock = null;
}
