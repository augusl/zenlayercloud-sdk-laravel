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
 * CidrInfo CIDR信息详情。
 */
class CidrInfo extends AbstractModel
{
    /**
     * CidrId CIDR ID。
     */
    public ?string $cidrId = null;

    /**
     * RegionId CIDR所属的区域节点ID。
     */
    public ?string $regionId = null;

    /**
     * Name CIDR的名称。
     */
    public ?string $name = null;

    /**
     * CidrBlock CIDR地址块，例如：10.0.0.0/16。
     */
    public ?string $cidrBlock = null;

    /**
     * TotalCount CIDR中IP地址的总数量。
     */
    public ?int $totalCount = null;

    /**
     * Deprecated: UsedCount 已废弃，请不要使用。
     * UsedCount CIDR中已被使用的IP地址数量。
     * 已废弃，请参考`availableCount`。
     *
     * @deprecated
     */
    public ?int $usedCount = null;

    /**
     * Source CIDR的来源。
     * 如CONSOLE（属于zenlayer）或BYOIP（客户自带IP）。
     */
    public ?string $source = null;

    /**
     * Deprecated: EipV4Type 已废弃，请不要使用。
     * EipV4Type EIP网络类型。
     * 表示该CIDR支持的公网IP线路类型。
     * 已废弃，请参考`networkLineType`。
     *
     * @deprecated
     */
    public ?string $eipV4Type = null;

    /**
     * NetworkLineType EIP网络类型。
     * 表示该CIDR支持的公网IP线路类型。
     */
    public ?string $networkLineType = null;

    /**
     * Netmask 子网掩码。
     * 表示CIDR的网络位长度。
     */
    public ?int $netmask = null;

    /**
     * PoolId Pool的ID。
     * 表示该CIDR所属的公网IP池。
     */
    public ?string $poolId = null;

    /**
     * CreateTime CIDR的创建时间。
     */
    public ?string $createTime = null;

    /**
     * ExpiredTime CIDR的到期时间。
     */
    public ?string $expiredTime = null;

    /**
     * ResourceGroupId 该CIDR所属的资源组。
     */
    public ?string $resourceGroupId = null;

    /**
     * ResourceGroupName 该CIDR所属资源组的名称。
     */
    public ?string $resourceGroupName = null;

    /**
     * Status CIDR的状态。
     */
    public ?string $status = null;

    /**
     * Asn ASN编号。
     * 仅当CIDR来源为BYOIP时存在。
     */
    public ?int $asn = null;

    /**
     * Anycast 是否为Anycast IP。
     */
    public ?bool $anycast = null;

    /**
     * AdvertiseStatus 地址块在所在地域的宣告状态。
     * 仅当CIDR来源为BYOIP且已创建成功时存在，创建中或创建失败时不返回。
     */
    public ?string $advertiseStatus = null;

    /**
     * Tags 该CIDR地址段关联的标签。
     */
    public ?Tags $tags = null;

    /**
     * AsnObservation ASN观测结果。
     * 仅当CIDR来源为BYOIP时存在。
     */
    public ?AsnObservationDetail $asnObservation = null;

    /**
     * AvailableCidr 该CIDR当前可创建的网段清单，按掩码长度分组统计数量。
     * 用于创建网段EIP前确认某个掩码长度是否还有可用网段。
     * 无可用网段时为空列表。
     *
     * @var list<AvailableCidrInfo>|null
     */
    public ?array $availableCidr = null;

    /**
     * AvailableCount CIDR中当前可用的IP地址数量（段内非`.0`/`.255`地址中未被占用的数量）。
     */
    public ?int $availableCount = null;

    /** @var array<string,class-string<AbstractModel>> */
    protected static array $_typeMap = [
        'availableCidr' => AvailableCidrInfo::class,
    ];
}
