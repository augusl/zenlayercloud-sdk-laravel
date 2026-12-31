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
 * AssociateSubnetIpv6CidrBlocksRequest
 */
class AssociateSubnetIpv6CidrBlocksRequest extends AbstractModel
{
    /**
     * SubnetId 子网的ID。
     * 仅支持IPv6类型为公网(`Public`)的子网。
     * 可通过调用 **DescribeSubnets** 获取。
     */
    public ?string $subnetId = null;

    /**
     * Ipv6CidrBlocks 要添加的IPv6网段列表。
     * 单个子网的IPv6网段数量上限由配额`ZEC_CIDR_IPv6_Blocks_per_subnet`控制，默认为10个，可申请提升；该配额统计的是子网已有网段与本次添加网段的**总数**。
     *
     * @var list<Ipv6CidrBlockItem>|null
     */
    public ?array $ipv6CidrBlocks = null;

    /** @var array<string,class-string<AbstractModel>> */
    protected static array $_typeMap = [
        'ipv6CidrBlocks' => Ipv6CidrBlockItem::class,
    ];
}
