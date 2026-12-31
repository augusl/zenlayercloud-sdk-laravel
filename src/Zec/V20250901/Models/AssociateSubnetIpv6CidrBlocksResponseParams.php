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
 * AssociateSubnetIpv6CidrBlocksResponseParams
 */
class AssociateSubnetIpv6CidrBlocksResponseParams extends AbstractModel
{
    public ?string $requestId = null;

    /**
     * Ipv6CidrBlocks 本次添加的IPv6网段列表。
     *
     * @var list<SubnetIpv6CidrBlockInfo>|null
     */
    public ?array $ipv6CidrBlocks = null;

    /** @var array<string,class-string<AbstractModel>> */
    protected static array $_typeMap = [
        'ipv6CidrBlocks' => SubnetIpv6CidrBlockInfo::class,
    ];
}
