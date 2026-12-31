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
 * DescribeInstanceTypeNetworkLimitsRequest
 */
class DescribeInstanceTypeNetworkLimitsRequest extends AbstractModel
{
    /**
     * InstanceTypes 要查询的实例规格列表。
     * 例如：z2a.cpu.1。
     * 当未传递时，返回全部实例规格。
     *
     * @var list<string>|null
     */
    public ?array $instanceTypes = null;

    /** @var array<string,'string'|'int'|'float'|'bool'> */
    protected static array $_scalarArrayTypeMap = [
        'instanceTypes' => 'string',
    ];
}
