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
 * ModifySubnetStackTypeRequest
 */
class ModifySubnetStackTypeRequest extends AbstractModel
{
    /**
     * SubnetId 要操作的子网的ID。
     * 可通过调用 **DescribeSubnets** 获取。
     */
    public ?string $subnetId = null;

    /**
     * StackType 子网堆栈类型。
     * `IPv4_IPv6`: 开启公网IPv6; 公网或内网由`ipv6Type`指定。
     * `IPv4`: 将关闭IPv6，关闭前须确保子网内已无IPv6地址被占用：网卡的IPv6通过 **UnassignNetworkInterfaceIpv6** 删除，负载均衡的IPv6 VIP通过 **DeleteIpv6Addresses** 删除。
     */
    public ?string $stackType = null;

    /**
     * Ipv6Type IPv6的类型。
     * 当`stackType`为`IPv4_IPv6`时必填。
     */
    public ?string $ipv6Type = null;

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
}
