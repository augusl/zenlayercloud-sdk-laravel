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
 * LocalDisk 描述了本地盘的信息。
 */
class LocalDisk extends AbstractModel
{
    /**
     * DiskId 本地盘ID。
     * 该参数仅作为 **DescribeInstances** 等查询类接口的返回参数，不可用于 **CreateZecInstances** 等写接口的入参。
     */
    public ?string $diskId = null;

    /**
     * DiskName 本地盘的名称。
     * 该参数仅作为 **DescribeInstances** 等查询类接口的返回参数。
     */
    public ?string $diskName = null;

    /**
     * DiskSize 本地盘大小。
     * 单位：GiB。
     * 只能取可用区支持的固定容量档位，可通过调用 **DescribeLocalDiskSpecs** 获取。
     */
    public ?int $diskSize = null;

    /**
     * DiskAmount 本地盘数量。
     * 该参数仅用于 **CreateZecInstances**、**InquiryPriceCreateInstance** 等接口的入参。
     */
    public ?int $diskAmount = null;

    /**
     * DiskCategory 本地盘种类。
     * 可通过调用 **DescribeLocalDiskSpecs** 获取可用区支持的种类。
     */
    public ?string $diskCategory = null;

    /**
     * HostFailurePolicy 本地盘的灾难处理策略，即宿主机发生灾难时本地盘数据与实例的处理方式。
     * 该参数仅用于 **CreateZecInstances** 的入参。
     * 同一实例的所有本地盘必须取相同的值。
     * 默认值：`DISCARD_DATA_AND_RECOVER`。
     */
    public ?string $hostFailurePolicy = null;
}
