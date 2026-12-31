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
 * InstanceOptions 实例选项配置。
 */
class InstanceOptions extends AbstractModel
{
    /**
     * Deprecated: NestedVirtualization 已废弃，请不要使用。
     * NestedVirtualization 是否启用嵌套虚拟化。
     * 该功能已下线。
     *
     * @deprecated
     */
    public ?bool $nestedVirtualization = null;
}
