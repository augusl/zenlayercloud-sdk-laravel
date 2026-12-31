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
 * Ipv6CidrBlockItem 要添加的IPv6网段。
 */
class Ipv6CidrBlockItem extends AbstractModel
{
    /**
     * Ipv6CidrBlockId 公网IPv6 CIDR ID，将从该CIDR中切分网段。
     * 必须与子网在同一节点。
     * 如果不指定，将从系统默认IP池里分配，且每个子网最多只能有1个来自系统默认IP池的网段。
     * 可通过调用 **DescribeIpv6Cidrs** 获取。
     */
    public ?string $ipv6CidrBlockId = null;

    /**
     * Amount 要添加的网段数量。
     * 默认为1。
     * 指定`ipv6CidrBlockId`时，不能超过该CIDR剩余可切分的网段数；未指定`ipv6CidrBlockId`时只能为1。
     */
    public ?int $amount = null;

    /**
     * Ipv6MaskLength 分配给虚拟机（VM）的IPv6前缀长度。
     * 未传时默认为96。
     * 最小必须大于或等于网段的前缀长度（指定`ipv6CidrBlockId`时为该CIDR的子网前缀；从系统默认IP池分配时为64），最大不能超过96。
     */
    public ?int $ipv6MaskLength = null;
}
