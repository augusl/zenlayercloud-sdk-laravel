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
 * CreateEipsRequest
 */
class CreateEipsRequest extends AbstractModel
{
    /**
     * RegionId 创建EIP所在的节点ID。
     * 可通过调用 **DescribeRegions** 获取。
     */
    public ?string $regionId = null;

    /**
     * Name EIP的名称。
     * 范围2到63个字符。
     * 仅支持输入字母、数字、-/_和英文句点(.)。
     * 且必须以数字或字母开头和结尾。
     */
    public ?string $name = null;

    /**
     * InternetChargeType 公网弹性IP的网络计费方式。
     */
    public ?string $internetChargeType = null;

    /**
     * Amount 需要创建EIP的数量。
     */
    public ?int $amount = null;

    /**
     * PrefixLength 掩码长度，取值范围20–32，默认32。
     * 指定小于32时，创建EIP Block资源，必须同时指定`cidrId`，且不能小于所选CIDR自身的掩码长度。
     */
    public ?int $prefixLength = null;

    /**
     * Deprecated: EipV4Type 已废弃，请不要使用。
     * EipV4Type 公网弹性IP的线路类型。
     * 已废弃，请使用`networkLineType`。
     *
     * @deprecated
     */
    public ?string $eipV4Type = null;

    /**
     * NetworkLineType 公网弹性IP的线路类型。
     */
    public ?string $networkLineType = null;

    /**
     * Deprecated: PrimaryIsp 已废弃，请不要使用。
     * PrimaryIsp 主公网IP的运营商。
     * 已废弃，该参数不再生效，传值将被忽略。
     * 请使用`networkLineType`指定线路类型。
     *
     * @deprecated
     */
    public ?string $primaryIsp = null;

    /**
     * Bandwidth 公网弹性IP的带宽限速。
     * 单位：Mbps。
     */
    public ?int $bandwidth = null;

    /**
     * CidrId 指定CIDR ID，使用CIDR内分配弹性IP。
     * 该字段和`eipV4Type`不能同时指定。
     * 可通过调用 **DescribeCidrs** 获取。
     */
    public ?string $cidrId = null;

    /**
     * PublicIp 指定公网起始地址开始创建弹性IP。
     * 不指定`cidrId`时，从公网IP池按此地址开始顺序分配（仅支持`prefixLength`为32）；指定`cidrId`时，从该CIDR内按此地址开始分配。
     * `prefixLength`为32时填纯IPv4地址；`prefixLength`小于32时必须同时指定`cidrId`，填带掩码的起始网段（掩码须与`prefixLength`一致，如`88.0.5.64/26`）。
     * 指定`cidrId`时，该起始地址/网段必须是所选CIDR当前可分配的候选之一。
     * 不指定`cidrId`时，创建的IP数量计入自定义地址EIP配额（`ZEC_Custom_address_EIPs_per_team`）；指定`cidrId`时不占用该配额。
     */
    public ?string $publicIp = null;

    /**
     * ResourceGroupId 弹性公网IP所放的资源组ID，如不指定则放入默认资源组。
     */
    public ?string $resourceGroupId = null;

    /**
     * FlowPackage 弹性公网IP的流量包大小。
     * 单位为TB。
     * 值要求为0或0.1的倍数。
     * 当网络计费方式为流量计费(`ByTrafficPackage`)时需要指定。
     * 仅当计费周期为月时支持设置，小时计费不支持。
     */
    public ?float $flowPackage = null;

    /**
     * ClusterId 共享带宽包ID。
     * 当网络计费方式为共享带宽包计费(`BandwidthCluster`)时需要指定，须为本账号下的共享带宽包，且其城市与线路须与弹性公网IP（`Remote EIP`为远端节点）一致。
     */
    public ?string $clusterId = null;

    /**
     * PeerRegionId 远端的节点ID。
     */
    public ?string $peerRegionId = null;

    /**
     * MarketingOptions 市场营销的相关选项。
     */
    public ?MarketingInfo $marketingOptions = null;

    /**
     * Tags 弹性公网IP绑定的标签。
     * 注意：实例关联`标签键`不能重复。
     */
    public ?TagAssociation $tags = null;

    /**
     * InstanceId 要绑定的实例ID。
     * 本批次创建的EIP全部绑定到该实例。
     * 可通过调用 **DescribeInstances** 获取。
     */
    public ?string $instanceId = null;

    /**
     * InstanceIds 要绑定的实例ID集合。
     * 数量需要与`amount`字段一致，每个EIP各绑定一个不同实例；与`instanceId`同时传递时以`instanceId`为准。
     * 可通过调用 **DescribeInstances** 获取。
     *
     * @var list<string>|null
     */
    public ?array $instanceIds = null;

    /**
     * BindType 绑定类型。
     * 当指定`instanceIds`时生效。
     * 默认为普通NAT模式。
     * `prefixLength`小于32（EIP Block）时只能为`Passthrough`。
     */
    public ?string $bindType = null;

    /**
     * RateLimitMode 限速模式。
     * `STRICT`严格模式必须同时指定`bandwidth`。
     */
    public ?string $rateLimitMode = null;

    /**
     * DryRun 是否只预检本次请求。
     * 为`true`时只做受理校验（带宽与流量包上限、共享带宽包、配额、库存等），不预占地址、不创建弹性公网IP、不产生订单；校验不通过时返回对应错误码，通过时`eipIds`为空列表、`orderNumber`为空。
     * 库存在预检之后仍可能被占用，实际创建时仍可能因库存不足失败。
     */
    public ?bool $dryRun = null;

    /** @var array<string,'string'|'int'|'float'|'bool'> */
    protected static array $_scalarArrayTypeMap = [
        'instanceIds' => 'string',
    ];
}
