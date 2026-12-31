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
 * SubnetIpv6CidrBlockInfo 子网的IPv6网段信息。
 */
class SubnetIpv6CidrBlockInfo extends AbstractModel
{
    /**
     * CidrBlock IPv6网段，例如`2001:db8::/64`。
     */
    public ?string $cidrBlock = null;

    /**
     * Ipv6Type IPv6的类型。
     */
    public ?string $ipv6Type = null;

    /**
     * IsPrimary 是否为子网的主IPv6网段。
     * 新建网卡或实例时，IPv6地址从主网段分配。
     */
    public ?bool $isPrimary = null;

    /**
     * Ipv6MaskLength 分配给虚拟机（VM）的IPv6前缀长度。
     */
    public ?int $ipv6MaskLength = null;

    /**
     * GatewayIpAddress IPv6网关地址。
     */
    public ?string $gatewayIpAddress = null;

    /**
     * Isp 公网IPv6网段的线路类型。
     * 内网IPv6网段为null。
     */
    public ?string $isp = null;

    /**
     * PoolId 网段所属的IP池ID。
     * 仅公网IPv6网段有值。
     */
    public ?string $poolId = null;

    /**
     * IsDefaultPool 是否来自系统默认IP池。
     * 内网IPv6网段恒为`false`。
     */
    public ?bool $isDefaultPool = null;

    /**
     * Ipv6CidrBlockId 网段来源的公网IPv6 CIDR ID。
     * 仅当网段从指定的公网IPv6 CIDR切分时有值。
     */
    public ?string $ipv6CidrBlockId = null;

    /**
     * UsedIpv6Count 网段内已分配的IPv6数量（包括网卡和负载均衡占用的地址）。
     */
    public ?int $usedIpv6Count = null;
}
