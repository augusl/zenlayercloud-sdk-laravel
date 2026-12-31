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
 * WithdrawIpv6CidrAdvertisementRequest
 */
class WithdrawIpv6CidrAdvertisementRequest extends AbstractModel
{
    /**
     * CidrId 要撤销宣告的IPv6 CIDR地址块ID。
     * 可通过调用 **DescribeIpv6Cidrs** 获取。
     */
    public ?string $cidrId = null;
}
