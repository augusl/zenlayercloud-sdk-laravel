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
 * CreateSubnetRequest
 */
class CreateSubnetRequest extends AbstractModel
{
    /**
     * VpcId 需要添加子网的VPC ID。
     * 可通过调用 **DescribeVpcs** 获取。
     */
    public ?string $vpcId = null;

    /**
     * Name 子网名称。
     * 范围2到63个字符。
     * 仅支持输入字母、数字、连字符(-)、下划线(_)、斜杠(/)、英文句点(.)和空格。
     * 且必须以数字或字母开头和结尾。
     */
    public ?string $name = null;

    /**
     * RegionId 子网所在节点的ID。
     * 必须是VPC所在节点之一。
     * 可通过调用 **DescribeRegions** 获取。
     */
    public ?string $regionId = null;

    /**
     * StackType 子网的IP堆栈类型。可选值：IPv4（仅IPv4）、IPv4_IPv6（IPv4和IPv6双栈）、IPv6（仅IPv6）。
     */
    public ?string $stackType = null;

    /**
     * CidrBlock 子网的IPv4 CIDR地址段。
     * 当`stackType`包含`IPv4`时，该字段必填。
     * 指定的CIDR地址段必须属于VPC的CIDR范围内。
     */
    public ?string $cidrBlock = null;

    /**
     * Ipv6Type IPv6的类型。
     * 当`stackType`包含`IPv6`时，该字段必填。
     */
    public ?string $ipv6Type = null;

    /**
     * DhcpOptionsSetId 要绑定的DHCP选项集ID。
     * 可通过调用 **DescribeDhcpOptionsSets** 获取。
     */
    public ?string $dhcpOptionsSetId = null;

    /**
     * Ipv6CidrBlockId 公网IPv6 CIDR ID。
     * 该字段仅当`ipv6Type`是公网(`Public`)时允许指定。
     * 如果不指定，将从系统默认IP池里分配。
     */
    public ?string $ipv6CidrBlockId = null;

    /**
     * Ipv6MaskLength 分配给虚拟机（VM）的IPv6 CIDR前缀的大小。
     * 当未显式传递时，默认值为96。
     * 最小必须大于或等于子网IPv6网段的前缀（指定`ipv6CidrBlockId`时为该CIDR的子网前缀；内网IPv6或从系统默认IP池分配时为64），最大不能超过96。
     * 设置后不支持修改。
     */
    public ?int $ipv6MaskLength = null;

    /**
     * Tags 创建子网时关联的标签。
     * 注意：·关联`标签键`不能重复。
     */
    public ?TagAssociation $tags = null;
}
