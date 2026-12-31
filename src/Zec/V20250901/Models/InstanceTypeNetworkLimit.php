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
 * InstanceTypeNetworkLimit 描述一个实例规格的网络限制。
 */
class InstanceTypeNetworkLimit extends AbstractModel
{
    /**
     * InstanceType 实例规格。
     * 例如：z2a.cpu.1。
     */
    public ?string $instanceType = null;

    /**
     * MaxNicCount 该规格的实例最多可绑定的网卡数量，包含主网卡。
     */
    public ?int $maxNicCount = null;

    /**
     * MaxIpv4PerNic 每块网卡最多可分配的内网 IPv4 地址数量，包含网卡的主 IPv4 地址。
     */
    public ?int $maxIpv4PerNic = null;
}
