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
 * SubnetInfo 描述子网的基本信息。
 */
class SubnetInfo extends AbstractModel
{
    /**
     * SubnetId 子网的ID。
     */
    public ?string $subnetId = null;

    /**
     * RegionId 子网所在节点的ID。
     */
    public ?string $regionId = null;

    /**
     * Name 子网的名称。
     */
    public ?string $name = null;

    /**
     * CidrBlock 子网的IPv4 CIDR地址段。
     */
    public ?string $cidrBlock = null;

    /**
     * GatewayIpAddress 网关地址。
     */
    public ?string $gatewayIpAddress = null;

    /**
     * Ipv6CidrBlock 子网主IPv6网段。
     * 全部网段见`ipv6CidrBlocks`。
     * 当IP堆栈类型不包含IPv6时为null。
     */
    public ?string $ipv6CidrBlock = null;

    /**
     * Ipv6GatewayIpAddress IPv6的网关地址。
     */
    public ?string $ipv6GatewayIpAddress = null;

    /**
     * StackType 子网的IP堆栈类型。
     */
    public ?string $stackType = null;

    /**
     * Ipv6Type 子网的IPv6类型。可选值：Private（内网）、Public（公网）。当IP堆栈类型不包含IPv6时为null。
     */
    public ?string $ipv6Type = null;

    /**
     * VpcId 子网所属VPC的ID。
     */
    public ?string $vpcId = null;

    /**
     * VpcName 子网所属VPC的名称。
     */
    public ?string $vpcName = null;

    /**
     * UsageIpv4Count 子网已使用IPv4数量。
     */
    public ?int $usageIpv4Count = null;

    /**
     * UsageIpv6Count 子网已使用IPv6数量。
     */
    public ?int $usageIpv6Count = null;

    /**
     * CreateTime 子网的创建时间。
     */
    public ?string $createTime = null;

    /**
     * IsDefault 是否为默认子网。
     */
    public ?bool $isDefault = null;

    /**
     * DhcpOptionsSetId DHCP选项集ID。
     */
    public ?string $dhcpOptionsSetId = null;

    /**
     * Ipv6MaskLength 分配给虚拟机的IPv6前缀长度。当IP堆栈类型不包含IPv6时为null。
     */
    public ?int $ipv6MaskLength = null;

    /**
     * Ipv6CidrBlocks 子网的全部IPv6网段。
     * `ipv6CidrBlock`、`ipv6GatewayIpAddress`、`ipv6MaskLength`取其中主网段的值。
     * 当IP堆栈类型不包含IPv6时为空列表。
     *
     * @var list<SubnetIpv6CidrBlockInfo>|null
     */
    public ?array $ipv6CidrBlocks = null;

    /**
     * Tags 子网关联的标签。
     */
    public ?Tags $tags = null;

    /** @var array<string,class-string<AbstractModel>> */
    protected static array $_typeMap = [
        'ipv6CidrBlocks' => SubnetIpv6CidrBlockInfo::class,
    ];
}
