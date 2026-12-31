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
 * UnassociateSubnetIpv6CidrBlockRequest
 */
class UnassociateSubnetIpv6CidrBlockRequest extends AbstractModel
{
    /**
     * SubnetId 子网的ID。
     * 可通过调用 **DescribeSubnets** 获取。
     */
    public ?string $subnetId = null;

    /**
     * Ipv6CidrBlock 要释放的IPv6网段，例如`2001:db8::/64`。
     * 网段内不能有已分配的IPv6地址；子网至少需保留1个IPv6网段。
     * 可通过调用 **DescribeSubnets** 获取。
     */
    public ?string $ipv6CidrBlock = null;
}
