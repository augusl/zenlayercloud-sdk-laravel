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
 * DescribeLocalDiskSpecsResponseParams
 */
class DescribeLocalDiskSpecsResponseParams extends AbstractModel
{
    public ?string $requestId = null;

    /**
     * LocalDiskSpecs 可用区可售的本地盘规格列表。
     * 返回空列表表示该可用区不售卖本地盘。
     *
     * @var list<LocalDiskSpec>|null
     */
    public ?array $localDiskSpecs = null;

    /** @var array<string,class-string<AbstractModel>> */
    protected static array $_typeMap = [
        'localDiskSpecs' => LocalDiskSpec::class,
    ];
}
