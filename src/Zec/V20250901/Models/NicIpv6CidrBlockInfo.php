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
 * NicIpv6CidrBlockInfo 网卡上的一个IPv6 CIDR。
 */
class NicIpv6CidrBlockInfo extends AbstractModel
{
    /**
     * Ipv6Id IPv6的ID。
     * 仅公网IPv6有值。
     */
    public ?string $ipv6Id = null;

    /**
     * CidrBlock 网卡上的IPv6 CIDR，例如`2001:db8::/96`。
     */
    public ?string $cidrBlock = null;

    /**
     * PrimaryIpv6 该IPv6 CIDR的主IPv6地址。
     */
    public ?string $primaryIpv6 = null;

    /**
     * Ipv6Type IPv6的类型。
     */
    public ?string $ipv6Type = null;

    /**
     * SubnetIpv6CidrBlock 该IPv6 CIDR所属的子网IPv6网段。
     */
    public ?string $subnetIpv6CidrBlock = null;
}
