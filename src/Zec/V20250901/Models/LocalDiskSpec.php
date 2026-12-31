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
 * LocalDiskSpec 描述了一种可售的本地盘规格。
 */
class LocalDiskSpec extends AbstractModel
{
    /**
     * DiskCategory 本地盘种类。
     * 创建实例或询价时作为`localDisks.diskCategory`传入。
     */
    public ?string $diskCategory = null;

    /**
     * DiskSize 本地盘大小。
     * 单位：GiB。
     * 本地盘只能按固定容量档位购买，创建实例或询价时作为`localDisks.diskSize`传入。
     */
    public ?int $diskSize = null;

    /**
     * InstanceTypes 可配置该规格本地盘的实例类型族列表，如`z2a`。
     * 只有实例规格（如`z2a.cpu.1`）的第一段（实例类型族）在列表中的实例才能配置该规格。
     *
     * @var list<string>|null
     */
    public ?array $instanceTypes = null;

    /** @var array<string,'string'|'int'|'float'|'bool'> */
    protected static array $_scalarArrayTypeMap = [
        'instanceTypes' => 'string',
    ];
}
