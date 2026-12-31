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
 * DescribeCrossRegionBandwidthRequest
 */
class DescribeCrossRegionBandwidthRequest extends AbstractModel
{
    /**
     * CrossRegionBandwidthIds 按照唯一ID过滤。
     *
     * @var list<string>|null
     */
    public ?array $crossRegionBandwidthIds = null;

    /**
     * CrossRegionBandwidthName 按照显示名称过滤，该字段支持模糊匹配。
     */
    public ?string $crossRegionBandwidthName = null;

    /**
     * VpcId 按照所属的VPC的ID过滤。
     * 可通过调用 **DescribeVpcs** 获取。
     */
    public ?string $vpcId = null;

    /**
     * RegionA 按照其中一端的区域连接点（A）过滤。
     */
    public ?string $regionA = null;

    /**
     * RegionZ 按照另一端的区域连接点（Z）过滤。
     */
    public ?string $regionZ = null;

    /**
     * Status 按照状态过滤。
     */
    public ?string $status = null;

    /**
     * PageSize 返回的分页大小。
     * 默认为20，最大为1000。
     */
    public ?int $pageSize = null;

    /**
     * PageNum 返回的分页页码。
     */
    public ?int $pageNum = null;

    /**
     * ResourceGroupId 根据资源组ID过滤。
     */
    public ?string $resourceGroupId = null;

    /**
     * TagKeys 根据标签键进行搜索。
     * 最长不得超过20个标签键。
     *
     * @var list<string>|null
     */
    public ?array $tagKeys = null;

    /**
     * Tags 根据标签进行搜索。
     * 最长不得超过20个标签。
     *
     * @var list<Tag>|null
     */
    public ?array $tags = null;

    /** @var array<string,class-string<AbstractModel>> */
    protected static array $_typeMap = [
        'tags' => Tag::class,
    ];

    /** @var array<string,'string'|'int'|'float'|'bool'> */
    protected static array $_scalarArrayTypeMap = [
        'crossRegionBandwidthIds' => 'string',
        'tagKeys' => 'string',
    ];
}
