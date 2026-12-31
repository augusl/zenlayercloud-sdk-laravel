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
 * DiskWithInstance 随机器创建的数据盘信息。
 */
class DiskWithInstance extends AbstractModel
{
    /**
     * InstanceId 实例ID。
     */
    public ?string $instanceId = null;

    /**
     * DiskIdSet 随机器创建的数据盘ID集合。
     * 不包含本地盘。
     *
     * @var list<string>|null
     */
    public ?array $diskIdSet = null;

    /**
     * LocalDiskIdSet 随机器创建的本地盘ID集合。
     * 如果请求中没有指定本地盘，返回空数组。
     *
     * @var list<string>|null
     */
    public ?array $localDiskIdSet = null;

    /** @var array<string,'string'|'int'|'float'|'bool'> */
    protected static array $_scalarArrayTypeMap = [
        'diskIdSet' => 'string',
        'localDiskIdSet' => 'string',
    ];
}
