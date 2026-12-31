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
 * DescribeInstanceTypeNetworkLimitsResponseParams
 */
class DescribeInstanceTypeNetworkLimitsResponseParams extends AbstractModel
{
    public ?string $requestId = null;

    /**
     * NetworkLimitSet 实例规格的网络限制列表。
     *
     * @var list<InstanceTypeNetworkLimit>|null
     */
    public ?array $networkLimitSet = null;

    /** @var array<string,class-string<AbstractModel>> */
    protected static array $_typeMap = [
        'networkLimitSet' => InstanceTypeNetworkLimit::class,
    ];
}
