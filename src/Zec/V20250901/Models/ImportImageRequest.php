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
 * ImportImageRequest
 */
class ImportImageRequest extends AbstractModel
{
    /**
     * SourceUrl 镜像文件的下载链接，需为公开可访问的第三方存储链接。
     */
    public ?string $sourceUrl = null;

    /**
     * ImageName 名称。
     * 范围2到63个字符。
     * 仅支持输入字母、数字、-/_和英文句点(.)。
     * 且必须以数字或字母开头和结尾。
     */
    public ?string $imageName = null;

    /**
     * RegionId 镜像导入成功后分发到的节点ID。
     * 可通过调用 **DescribeRegions** 获取。
     */
    public ?string $regionId = null;

    /**
     * OsDistro 镜像的操作系统，例如 Ubuntu、CentOS、Other Linux、Windows。
     * 仅用于控制台展示镜像名称，不影响导入。
     */
    public ?string $osDistro = null;

    /**
     * ResourceGroupId 镜像所放的资源组ID，如不指定则放入默认资源组。
     */
    public ?string $resourceGroupId = null;

    /**
     * Tags 导入镜像时关联的标签。
     * 注意：·关联`标签键`不能重复。
     */
    public ?TagAssociation $tags = null;
}
