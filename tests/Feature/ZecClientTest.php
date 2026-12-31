<?php

declare(strict_types=1);

namespace ZenlayerCloud\Laravel\Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use ZenlayerCloud\Laravel\Common\Exception\ZenlayerCloudSdkException;
use ZenlayerCloud\Laravel\Facades\ZenlayerCloud;
use ZenlayerCloud\Laravel\Tests\TestCase;
use ZenlayerCloud\Laravel\Zec\V20250901\Models;
use ZenlayerCloud\Laravel\Zec\V20250901\ZecClient;

final class ZecClientTest extends TestCase
{
    public function test_describe_zones_via_zec_client(): void
    {
        Http::fake([
            'console.zenlayer.com/*' => Http::response([
                'requestId' => 'req-zec-1',
                'response' => [
                    'requestId' => 'req-zec-1',
                    'zoneSet' => [['zoneId' => 'SEL-A']],
                ],
            ], 200),
        ]);

        $resp = ZenlayerCloud::zec()->DescribeZones(new Models\DescribeZonesRequest);

        self::assertSame('req-zec-1', $resp->requestId);
        self::assertSame('SEL-A', $resp->response->zoneSet[0]->zoneId);

        Http::assertSent(function (Request $r) {
            return $r->method() === 'POST'
                && $r->url() === 'https://console.zenlayer.com/api/v2/zec'
                && $r->header('x-zc-action')[0] === 'DescribeZones'
                && $r->header('x-zc-service')[0] === 'zec'
                && $r->header('x-zc-version')[0] === '2025-09-01';
        });
    }

    public function test_zec_client_via_type_hint(): void
    {
        Http::fake([
            'console.zenlayer.com/*' => Http::response(['requestId' => 'r', 'response' => ['requestId' => 'r']], 200),
        ]);

        $zec = $this->app->make(ZecClient::class);
        self::assertInstanceOf(ZecClient::class, $zec);

        $zec->DescribeVpcs(new Models\DescribeVpcsRequest);
        Http::assertSentCount(1);
    }

    public function test_instance_type_filters_are_preserved(): void
    {
        Http::fake(['*' => Http::response(['response' => ['dataSet' => [], 'totalCount' => 0]], 200)]);
        $payload = ['instanceType' => 'z2a.cpu.1', 'instanceTypeSeries' => 'z2a'];

        ZenlayerCloud::zec()->DescribeInstances((new Models\DescribeInstancesRequest)->fromArray($payload));

        Http::assertSent(fn (Request $request): bool => $request->data() === $payload);
        self::assertSame('{}', (new Models\DescribeInstancesRequest)->toJson());
    }

    #[DataProvider('ipv6QuantityProvider')]
    public function test_ipv6_price_quantity_is_preserved_without_overriding_server_default(?int $amount): void
    {
        Http::fake(['*' => Http::response(['response' => ['bandwidthPrice' => ['unitPrice' => 1.5]]], 200)]);

        $response = ZenlayerCloud::zec()->InquiryPricePublicIpv6(
            (new Models\InquiryPricePublicIpv6Request)->fromArray(['regionId' => 'asia-east-1', 'amount' => $amount]),
        );

        $expected = ['regionId' => 'asia-east-1'];
        if ($amount !== null) {
            $expected['amount'] = $amount;
        }
        Http::assertSent(fn (Request $request): bool => $request->data() === $expected);
        self::assertSame(1.5, $response->response->bandwidthPrice->unitPrice);
    }

    /** @return array<string,array{?int}> */
    public static function ipv6QuantityProvider(): array
    {
        return ['server default' => [null], 'one address' => [1], 'multiple addresses' => [3]];
    }

    public function test_create_byo_asn_preserves_four_byte_asn_and_verification_details(): void
    {
        $payload = [
            'byoAsnId' => 'byoasn-test',
            'asn' => 4294967295,
            'status' => 'VERIFYING',
            'verifyCode' => '62610:831522',
            'exportDeclaration' => 'export: to AS62610 action community .= {62610:831522}; announce AS4294967295',
        ];
        Http::fake(['*' => Http::response(['requestId' => 'byo-request', 'response' => $payload], 200)]);

        $response = ZenlayerCloud::zec()->CreateByoAsn(
            (new Models\CreateByoAsnRequest)->fromArray(['asn' => 4294967295]),
        );

        self::assertSame('byo-request', $response->requestId);
        self::assertSame($payload, $response->response->toArray());
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://console.zenlayer.com/api/v2/zec'
            && $request->header('x-zc-action')[0] === 'CreateByoAsn'
            && $request->header('x-zc-service')[0] === 'zec'
            && $request->header('x-zc-version')[0] === '2025-09-01'
            && $request->body() === '{"asn":4294967295}');
    }

    public function test_describe_byo_asns_hydrates_nested_resources(): void
    {
        Http::fake(['*' => Http::response(['response' => [
            'totalCount' => 1,
            'dataSet' => [[
                'byoAsnId' => 'byoasn-test',
                'asn' => 4294967295,
                'status' => 'AVAILABLE',
                'ipv4CidrCount' => 0,
                'ipv6CidrCount' => 1,
                'resourceGroup' => ['resourceGroupId' => 'rg-test'],
            ]],
        ]], 200)]);

        $response = ZenlayerCloud::zec()->DescribeByoAsns(new Models\DescribeByoAsnsRequest);
        $item = $response->response->dataSet[0];

        self::assertSame(1, $response->response->totalCount);
        self::assertInstanceOf(Models\ByoAsnInfo::class, $item);
        self::assertSame(4294967295, $item->asn);
        self::assertSame(0, $item->ipv4CidrCount);
        self::assertInstanceOf(Models\ResourceGroupInfo::class, $item->resourceGroup);
        self::assertSame('rg-test', $item->resourceGroup->resourceGroupId);
    }

    public function test_usable_asns_hydrates_integer_list_including_four_byte_values(): void
    {
        Http::fake(['*' => Http::response(['response' => ['asns' => [12340, 4294967295]]], 200)]);

        $response = ZenlayerCloud::zec()->DescribeUsableByoAsns(new Models\DescribeUsableByoAsnsRequest);

        self::assertSame([12340, 4294967295], $response->response->asns);
        Http::assertSent(fn (Request $request): bool => $request->body() === '{}');
    }

    public function test_usable_asns_rejects_string_values_in_integer_list(): void
    {
        Http::fake(['*' => Http::response(['response' => ['asns' => ['4294967295']]], 200)]);
        $this->expectException(ZenlayerCloudSdkException::class);
        $this->expectExceptionMessage(ZenlayerCloudSdkException::ERR_JSON_PARSE);

        ZenlayerCloud::zec()->DescribeUsableByoAsns(new Models\DescribeUsableByoAsnsRequest);
    }

    public function test_public_ipv6_list_hydrates_addresses_and_nested_metadata(): void
    {
        Http::fake(['*' => Http::response(['response' => [
            'totalCount' => 1,
            'dataSet' => [[
                'ipv6Id' => 'ipv6-test',
                'ipv6Cidr' => '2001:db8::/96',
                'associatedType' => 'LB',
                'associatedId' => 'lb-test',
                'nicId' => null,
                'trafficPackageSize' => 1.5,
                'bandwidthCluster' => ['bandwidthClusterId' => 'bc-test'],
                'operationInfo' => ['operation' => 'ModifyBandwidth', 'status' => 'OPERATING'],
            ]],
        ]], 200)]);

        $response = ZenlayerCloud::zec()->DescribeIpv6Addresses(
            (new Models\DescribeIpv6AddressesRequest)->fromArray(['associatedIds' => ['lb-test']]),
        );
        $item = $response->response->dataSet[0];

        self::assertInstanceOf(Models\Ipv6AddressInfo::class, $item);
        self::assertSame('2001:db8::/96', $item->ipv6Cidr);
        self::assertNull($item->nicId);
        self::assertSame(1.5, $item->trafficPackageSize);
        self::assertInstanceOf(Models\BandwidthClusterInfo::class, $item->bandwidthCluster);
        self::assertInstanceOf(Models\OperationInfo::class, $item->operationInfo);
        Http::assertSent(fn (Request $request): bool => $request->data() === ['associatedIds' => ['lb-test']]);
    }

    /** @param list<array{ipv6Id:string,errorCode:string,errorMsg:string}> $failures */
    #[DataProvider('ipv6DeletionProvider')]
    public function test_delete_ipv6_preserves_partial_failures_without_throwing_or_retrying(array $failures): void
    {
        Http::fake(['*' => Http::response(['response' => [
            'requestId' => 'ipv6-delete',
            'failedIpv6Addresses' => $failures,
        ]], 200)]);

        $response = ZenlayerCloud::zec()->DeleteIpv6Addresses(
            (new Models\DeleteIpv6AddressesRequest)->fromArray(['ipv6Ids' => ['ipv6-a', 'ipv6-b']]),
        );

        self::assertSame($failures, $response->response->toArray()['failedIpv6Addresses']);
        foreach ($response->response->failedIpv6Addresses as $failure) {
            self::assertInstanceOf(Models\DeleteIpv6AddressesFailedItem::class, $failure);
        }
        Http::assertSent(fn (Request $request): bool => $request->header('x-zc-action')[0] === 'DeleteIpv6Addresses'
            && $request->data() === ['ipv6Ids' => ['ipv6-a', 'ipv6-b']]);
        Http::assertSentCount(1);
    }

    /** @return array<string,array{list<array{ipv6Id:string,errorCode:string,errorMsg:string}>}> */
    public static function ipv6DeletionProvider(): array
    {
        return [
            'all succeeded' => [[]],
            'partial failure' => [[[
                'ipv6Id' => 'ipv6-b',
                'errorCode' => 'INVALID_NIC_STACK_TYPE_NOT_SUPPORT',
                'errorMsg' => 'The specified NIC stack type does not support this operation.',
            ]]],
        ];
    }

    /** @param array<string,string> $payload */
    #[DataProvider('networkMutationProvider')]
    public function test_new_network_actions_preserve_official_payload_and_response(string $action, array $payload): void
    {
        Http::fake(['*' => Http::response(['requestId' => 'outer-test', 'response' => ['requestId' => 'inner-test']], 200)]);
        $class = 'ZenlayerCloud\\Laravel\\Zec\\V20250901\\Models\\'.$action.'Request';

        $response = ZenlayerCloud::zec()->{$action}((new $class)->fromArray($payload));

        self::assertSame('outer-test', $response->requestId);
        self::assertSame('inner-test', $response->response->requestId);
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://console.zenlayer.com/api/v2/zec'
            && $request->header('x-zc-action')[0] === $action
            && $request->header('x-zc-service')[0] === 'zec'
            && $request->header('x-zc-version')[0] === '2025-09-01'
            && $request->data() === $payload);
        Http::assertSentCount(1);
    }

    /** @return array<string,array{string,array<string,string>}> */
    public static function networkMutationProvider(): array
    {
        return [
            'associate secondary CIDR' => ['AssociateVpcCidrBlock', ['vpcId' => 'vpc-test', 'cidrBlock' => '10.1.0.0/16']],
            'unassociate secondary CIDR' => ['UnassociateVpcCidrBlock', ['vpcId' => 'vpc-test', 'cidrBlock' => '10.1.0.0/16']],
            'modify interconnect CIDR' => ['ModifyBorderGatewayInterconnectCidr', ['zbgId' => 'zbg-test', 'interConnectCidr' => '169.254.0.0/27']],
        ];
    }

    public function test_vpcs_preserve_primary_and_secondary_cidrs_separately(): void
    {
        Http::fake(['*' => Http::response(['response' => ['totalCount' => 2, 'dataSet' => [
            ['vpcId' => 'vpc-secondary', 'cidrBlock' => '10.0.0.0/16', 'secondaryCidrBlocks' => ['10.1.0.0/16', '10.2.0.0/16']],
            ['vpcId' => 'vpc-primary', 'cidrBlock' => '10.3.0.0/16', 'secondaryCidrBlocks' => []],
        ]]], 200)]);

        $response = ZenlayerCloud::zec()->DescribeVpcs(new Models\DescribeVpcsRequest);

        self::assertInstanceOf(Models\VpcInfo::class, $response->response->dataSet[0]);
        self::assertSame('10.0.0.0/16', $response->response->dataSet[0]->cidrBlock);
        self::assertSame(['10.1.0.0/16', '10.2.0.0/16'], $response->response->dataSet[0]->secondaryCidrBlocks);
        self::assertSame([], $response->response->dataSet[1]->secondaryCidrBlocks);
    }

    public function test_instance_placement_group_and_border_gateway_fields_are_preserved(): void
    {
        Http::fake(['*' => Http::response(['response' => ['requestId' => 'create-test']], 200)]);
        $instance = ['zoneId' => 'SEL-A', 'placementGroupId' => 'pg-test'];
        $gateway = ['regionId' => 'asia-east-1', 'interConnectCidr' => '169.254.0.0/27'];

        ZenlayerCloud::zec()->CreateZecInstances((new Models\CreateZecInstancesRequest)->fromArray($instance));
        ZenlayerCloud::zec()->CreateBorderGateway((new Models\CreateBorderGatewayRequest)->fromArray($gateway));

        Http::assertSent(fn (Request $request): bool => $request->header('x-zc-action')[0] === 'CreateZecInstances'
            && $request->data() == $instance);
        Http::assertSent(fn (Request $request): bool => $request->header('x-zc-action')[0] === 'CreateBorderGateway'
            && $request->data() == $gateway);
        self::assertSame('{}', (new Models\CreateZecInstancesRequest)->toJson());
        self::assertSame('{}', (new Models\CreateBorderGatewayRequest)->toJson());
        Http::assertSentCount(2);
    }

    public function test_border_gateway_editable_flag_preserves_false(): void
    {
        Http::fake(['*' => Http::response(['response' => ['dataSet' => [[
            'zbgId' => 'zbg-test', 'interConnectCidr' => '169.254.0.0/27', 'interconnectCidrEditable' => false,
        ]]]], 200)]);

        $response = ZenlayerCloud::zec()->DescribeBorderGateways(new Models\DescribeBorderGatewaysRequest);
        $gateway = $response->response->dataSet[0];

        self::assertInstanceOf(Models\ZbgInfo::class, $gateway);
        self::assertFalse($gateway->interconnectCidrEditable);
        self::assertSame('169.254.0.0/27', $gateway->interConnectCidr);
    }

    public function test_eip_concurrent_connections_hydrate_float_and_null_metrics(): void
    {
        Http::fake(['*' => Http::response(['response' => [
            'maxValue' => 1.5, 'minValue' => 0, 'avgValue' => 0.5,
            'dataList' => [['time' => '2026-10-17T00:00:00Z', 'value' => 0], ['time' => '2026-10-17T00:01:00Z', 'value' => null]],
        ]], 200)]);
        $payload = ['instanceId' => 'instance-test', 'metricType' => 'CONCURRENT_CONNECTIONS', 'step' => 1];

        $response = ZenlayerCloud::zec()->DescribeEipConcurrentConnsMonitorData(
            (new Models\DescribeEipConcurrentConnsMonitorDataRequest)->fromArray($payload),
        );

        self::assertSame(1.5, $response->response->maxValue);
        self::assertSame(0.0, $response->response->minValue);
        self::assertInstanceOf(Models\MetricValue::class, $response->response->dataList[0]);
        self::assertSame(0.0, $response->response->dataList[0]->value);
        self::assertNull($response->response->dataList[1]->value);
        Http::assertSent(fn (Request $request): bool => $request->header('x-zc-action')[0] === 'DescribeEipConcurrentConnsMonitorData'
            && $request->data() === $payload);
    }

    public function test_eip_new_connections_hydrate_typed_directional_metrics(): void
    {
        Http::fake(['*' => Http::response(['response' => [
            'allMaxValue' => 1.5, 'allMinValue' => 0, 'inAvgValue' => 0.5, 'outAvgValue' => null,
            'dataList' => [['time' => '2026-10-17T00:00:00Z', 'allValue' => 1.5, 'inValue' => 0, 'outValue' => null]],
        ]], 200)]);
        $payload = ['eipId' => 'eip-test', 'metricType' => 'NEW_CONNECTIONS', 'step' => 5];

        $response = ZenlayerCloud::zec()->DescribeEipNewConnsMonitorData(
            (new Models\DescribeEipNewConnsMonitorDataRequest)->fromArray($payload),
        );

        self::assertSame(1.5, $response->response->allMaxValue);
        self::assertSame(0.0, $response->response->allMinValue);
        self::assertInstanceOf(Models\NewConnsValue::class, $response->response->dataList[0]);
        self::assertSame(0.0, $response->response->dataList[0]->inValue);
        self::assertNull($response->response->dataList[0]->outValue);
        Http::assertSent(fn (Request $request): bool => $request->header('x-zc-action')[0] === 'DescribeEipNewConnsMonitorData'
            && $request->data() === $payload);
    }

    /**
     * @param  array<string,mixed>  $payload
     * @param  array<string,mixed>  $result
     */
    #[DataProvider('addedActionProvider')]
    public function test_added_actions_preserve_the_official_contract(string $action, array $payload, array $result): void
    {
        Http::fake(['*' => Http::response(['requestId' => 'outer', 'response' => $result + ['requestId' => 'inner']], 200)]);
        $class = 'ZenlayerCloud\\Laravel\\Zec\\V20250901\\Models\\'.$action.'Request';
        $request = (new $class)->fromArray($payload);

        $response = ZenlayerCloud::zec()->{$action}($request);

        self::assertSame('outer', $response->requestId);
        self::assertEquals($result + ['requestId' => 'inner'], $response->response->toArray());
        Http::assertSent(fn (Request $sent): bool => $sent->url() === 'https://console.zenlayer.com/api/v2/zec'
            && $sent->header('x-zc-action') === [$action]
            && $sent->header('x-zc-version') === ['2025-09-01']
            && $sent->header('x-zc-service') === ['zec']
            && $sent->data() === $payload);
        Http::assertSentCount(1);
        if ($payload === []) {
            self::assertSame('{}', $request->toJson());
        }
        if (isset($payload['netmask'])) {
            self::assertInstanceOf(Models\Ipv6NetmaskInfo::class, $request->netmask);
        }
    }

    /** @return array<string,array{string,array<string,mixed>,array<string,mixed>}> */
    public static function addedActionProvider(): array
    {
        return [
            'grant NIC permission' => ['CreateNetworkInterfacePermission',
                ['nicId' => 'nic-test', 'granteeCid' => '12345', 'permission' => 'INSTANCE_ATTACH'],
                ['permissionId' => 'permission-test']],
            'list NIC permissions' => ['DescribeNetworkInterfacePermissions',
                ['nicIds' => ['nic-test'], 'permissionIds' => ['permission-test'], 'pageSize' => 10, 'pageNum' => 1],
                ['totalCount' => 1, 'dataSet' => [['permissionId' => 'permission-test', 'nicId' => 'nic-test', 'granteeCid' => '12345', 'permission' => 'INSTANCE_ATTACH']]]],
            'delete NIC permission' => ['DeleteNetworkInterfacePermission', ['permissionId' => 'permission-test', 'force' => false], []],
            'IPv6 CIDR price' => ['DescribeIpv6CidrPrice',
                ['regionId' => 'asia-east-1', 'networkLineType' => 'PremiumBGP', 'netmask' => ['netmask' => 64, 'amount' => 2],
                    'instanceChargePostpaid' => ['period' => 1], 'marketingOptions' => ['usePocVoucher' => false]],
                ['cidrPrice' => ['unitPrice' => 1.25]]],
            'rename IPv6 CIDR' => ['ModifyIpv6CidrAttribute', ['cidrId' => 'cidr-test', 'name' => 'test-cidr'], []],
            'purchase IPv6 CIDRs' => ['CreateIpv6Cidr',
                ['regionId' => 'asia-east-1', 'networkLineType' => 'PremiumBGP', 'netmask' => ['netmask' => 64, 'amount' => 2],
                    'subnetMaskLength' => 72, 'instanceChargePostpaid' => ['period' => 1], 'marketingOptions' => ['usePocVoucher' => false]],
                ['cidrIds' => ['cidr-a', 'cidr-b'], 'orderNumber' => 'order-test']],
            'available IPv6 netmasks' => ['DescribeIpv6CidrNetmasks', ['regionId' => 'asia-east-1', 'instanceChargePostpaid' => ['period' => 1]],
                ['netmaskSet' => [['netmask' => 64, 'networkLineTypes' => [['networkLineType' => 'PremiumBGP', 'stock' => 0, 'price' => ['unitPrice' => 1.25]]]]]]],
            'IPv6 CIDR regions' => ['DescribeIpv6CidrRegions', [],
                ['regionSet' => [['discount' => 0.5, 'regionId' => 'asia-east-1', 'location' => 'Shanghai', 'wideRegionName' => 'APAC', 'wideRegionTitle' => 'Asia Pacific']]]],
            'BYOIP region availability' => ['DescribeByoipRegionAvailability', [],
                ['regions' => [['regionId' => 'asia-east-1', 'location' => 'Shanghai', 'lineAvailabilities' => [['network' => 'PremiumBGP', 'status' => 'SUPPORTED']]]]]],
            'batch EIP thresholds' => ['ModifyEipsBlockThreshold',
                ['eipIds' => ['eip-a', 'eip-b'], 'enable' => false, 'bps' => 4294967296, 'pps' => 0, 'inCps' => 0, 'outCps' => 0],
                ['failedEips' => []]],
            'NAT new connections' => ['DescribeNatGatewayNewConnsMonitorData',
                ['natGatewayId' => 'nat-test', 'metricType' => 'NEW_CONNECTIONS', 'startTime' => '2026-11-13T00:00:00Z', 'endTime' => '2026-11-13T00:05:00Z', 'step' => 1],
                ['allMaxValue' => 1.5, 'allMinValue' => 0, 'dataList' => [['time' => '2026-11-13T00:00:00Z', 'allValue' => 1.5, 'inValue' => 0]]]],
        ];
    }

    public function test_new_nested_network_models_are_hydrated(): void
    {
        Http::fakeSequence()
            ->push(['response' => ['netmaskSet' => [['netmask' => 64, 'networkLineTypes' => [['networkLineType' => 'PremiumBGP', 'stock' => 0, 'price' => ['unitPrice' => 1.25]]]]]]])
            ->push(['response' => ['regions' => [['regionId' => 'asia-east-1', 'lineAvailabilities' => [['network' => 'PremiumBGP', 'status' => 'SUPPORTED']]]]]])
            ->push(['response' => ['dataList' => [['time' => '2026-11-13T00:00:00Z', 'allValue' => 1.5, 'inValue' => 0, 'outValue' => null]]]]);

        $netmasks = ZenlayerCloud::zec()->DescribeIpv6CidrNetmasks(new Models\DescribeIpv6CidrNetmasksRequest)->response->netmaskSet;
        self::assertInstanceOf(Models\Ipv6CidrNetmaskInfo::class, $netmasks[0]);
        self::assertInstanceOf(Models\Ipv6CidrLineTypeInfo::class, $netmasks[0]->networkLineTypes[0]);
        self::assertInstanceOf(Models\PriceItem::class, $netmasks[0]->networkLineTypes[0]->price);
        self::assertSame(0, $netmasks[0]->networkLineTypes[0]->stock);
        self::assertSame(1.25, $netmasks[0]->networkLineTypes[0]->price->unitPrice);

        $regions = ZenlayerCloud::zec()->DescribeByoipRegionAvailability(new Models\DescribeByoipRegionAvailabilityRequest)->response->regions;
        self::assertInstanceOf(Models\ByoipRegionAvailability::class, $regions[0]);
        self::assertInstanceOf(Models\ByoipLineAvailability::class, $regions[0]->lineAvailabilities[0]);

        $values = ZenlayerCloud::zec()->DescribeNatGatewayNewConnsMonitorData(new Models\DescribeNatGatewayNewConnsMonitorDataRequest)->response->dataList;
        self::assertInstanceOf(Models\NatNewConnsValue::class, $values[0]);
        self::assertSame(1.5, $values[0]->allValue);
        self::assertSame(0.0, $values[0]->inValue);
        self::assertNull($values[0]->outValue);
    }

    public function test_batch_eip_threshold_failures_are_returned_without_retrying_writes(): void
    {
        Http::fake(['*' => Http::response(['response' => ['failedEips' => [[
            'eipId' => 'eip-b', 'errorCode' => 'INVALID_PARAMETER', 'errorMsg' => 'Cannot modify this EIP.',
        ]]]], 200)]);

        $response = ZenlayerCloud::zec()->ModifyEipsBlockThreshold(
            (new Models\ModifyEipsBlockThresholdRequest)->fromArray(['eipIds' => ['eip-a', 'eip-b'], 'enable' => false]),
        );

        self::assertCount(1, $response->response->failedEips);
        self::assertInstanceOf(Models\ModifyEipsBlockThresholdFailedItem::class, $response->response->failedEips[0]);
        self::assertSame('eip-b', $response->response->failedEips[0]->eipId);
        self::assertSame('INVALID_PARAMETER', $response->response->failedEips[0]->errorCode);
        Http::assertSentCount(1);
    }

    /** @param array<string,bool|string> $payload */
    #[DataProvider('newFilterProvider')]
    public function test_new_filters_are_sent_without_overriding_server_defaults(string $action, array $payload): void
    {
        Http::fake(['*' => Http::response(['response' => (object) []], 200)]);
        $class = 'ZenlayerCloud\\Laravel\\Zec\\V20250901\\Models\\'.$action.'Request';

        ZenlayerCloud::zec()->{$action}((new $class)->fromArray($payload));

        Http::assertSent(fn (Request $sent): bool => $sent->data() === $payload);
        self::assertSame('{}', (new $class)->toJson());
    }

    /** @return array<string,array{string,array<string,bool|string>}> */
    public static function newFilterProvider(): array
    {
        return [
            'customized EIPs false' => ['DescribeEips', ['isCustomized' => false]],
            'default security groups false' => ['DescribeSecurityGroups', ['isDefault' => false]],
            'purchased IPv6 CIDRs' => ['DescribeIpv6Cidrs', ['source' => 'CONSOLE']],
            'BYO IPv6 CIDRs' => ['DescribeIpv6Cidrs', ['source' => 'BYOIP']],
        ];
    }

    public function test_added_existing_model_fields_are_preserved(): void
    {
        Http::fakeSequence()
            ->push(['response' => ['dataSet' => [['isCustomized' => false]]]])
            ->push(['response' => ['dataSet' => [['cidrId' => 'cidr-test', 'subnetMaskLength' => 72]]]])
            ->push(['response' => ['regionSet' => [['regionId' => 'asia-east-1', 'location' => 'Shanghai', 'wideRegionName' => 'APAC', 'wideRegionTitle' => 'Asia Pacific']]]]);

        self::assertFalse(ZenlayerCloud::zec()->DescribeEips(new Models\DescribeEipsRequest)->response->dataSet[0]->isCustomized);
        self::assertSame(72, ZenlayerCloud::zec()->DescribeIpv6Cidrs(new Models\DescribeIpv6CidrsRequest)->response->dataSet[0]->subnetMaskLength);
        $region = ZenlayerCloud::zec()->DescribeRegions(new Models\DescribeRegionsRequest)->response->regionSet[0];
        self::assertSame('Shanghai', $region->location);
        self::assertSame('APAC', $region->wideRegionName);
        self::assertSame('Asia Pacific', $region->wideRegionTitle);
    }

    /**
     * @param  array<string,mixed>  $payload
     * @param  array<string,mixed>  $result
     */
    #[DataProvider('v0265AddedActionProvider')]
    public function test_v0265_added_actions_preserve_the_official_contract(string $action, array $payload, array $result): void
    {
        Http::fake(['*' => Http::response(['requestId' => 'outer', 'response' => $result + ['requestId' => 'inner']], 200)]);
        $class = 'ZenlayerCloud\\Laravel\\Zec\\V20250901\\Models\\'.$action.'Request';
        $request = (new $class)->fromArray($payload);

        $response = ZenlayerCloud::zec()->{$action}($request);

        self::assertSame('outer', $response->requestId);
        self::assertEquals($result + ['requestId' => 'inner'], $response->response->toArray());
        Http::assertSent(fn (Request $sent): bool => $sent->url() === 'https://console.zenlayer.com/api/v2/zec'
            && $sent->header('x-zc-action') === [$action]
            && $sent->header('x-zc-version') === ['2025-09-01']
            && $sent->header('x-zc-service') === ['zec']
            && $sent->data() === $payload);
        Http::assertSentCount(1);
    }

    /** @return array<string,array{string,array<string,mixed>,array<string,mixed>}> */
    public static function v0265AddedActionProvider(): array
    {
        return [
            'instance type network limits' => ['DescribeInstanceTypeNetworkLimits',
                ['instanceTypes' => ['z2a.cpu.1']],
                ['networkLimitSet' => [['instanceType' => 'z2a.cpu.1', 'maxNicCount' => 4, 'maxIpv4PerNic' => 10]]]],
            'import custom image' => ['ImportImage',
                ['sourceUrl' => 'https://example.com/ubuntu.qcow2', 'imageName' => 'ubuntu-custom', 'regionId' => 'asia-east-1',
                    'osDistro' => 'Ubuntu', 'resourceGroupId' => 'rg-test', 'tags' => ['tags' => [['key' => 'env', 'value' => 'prod']]]],
                ['imageId' => 'img-imported']],
            'local disk specs' => ['DescribeLocalDiskSpecs',
                ['zoneId' => 'SEL-A'],
                ['localDiskSpecs' => [['diskCategory' => 'LOCAL_NVME_SSD', 'diskSize' => 1600, 'instanceTypes' => ['z2a']]]]],
            'withdraw IPv4 CIDR advertisement' => ['WithdrawCidrAdvertisement', ['cidrId' => 'cidr-v4'], []],
            'resume IPv4 CIDR advertisement' => ['ResumeCidrAdvertisement', ['cidrId' => 'cidr-v4'], []],
            'withdraw IPv6 CIDR advertisement' => ['WithdrawIpv6CidrAdvertisement', ['cidrId' => 'cidr-v6'], []],
            'resume IPv6 CIDR advertisement' => ['ResumeIpv6CidrAdvertisement', ['cidrId' => 'cidr-v6'], []],
            'associate subnet IPv6 CIDRs' => ['AssociateSubnetIpv6CidrBlocks',
                ['subnetId' => 'subnet-test', 'ipv6CidrBlocks' => [['ipv6CidrBlockId' => 'cidr-v6', 'amount' => 2, 'ipv6MaskLength' => 96]]],
                ['ipv6CidrBlocks' => [[
                    'cidrBlock' => '2001:db8::/64', 'ipv6Type' => 'Public', 'isPrimary' => false,
                    'ipv6MaskLength' => 96, 'gatewayIpAddress' => '2001:db8::1', 'isp' => 'BGP',
                    'poolId' => 'pool-1', 'isDefaultPool' => false, 'ipv6CidrBlockId' => 'cidr-v6', 'usedIpv6Count' => 0,
                ]]]],
            'unassociate subnet IPv6 CIDR' => ['UnassociateSubnetIpv6CidrBlock',
                ['subnetId' => 'subnet-test', 'ipv6CidrBlock' => '2001:db8::/64'], []],
        ];
    }

    public function test_v0265_new_nested_models_are_hydrated(): void
    {
        Http::fakeSequence()
            ->push(['response' => ['networkLimitSet' => [['instanceType' => 'z2a.cpu.1', 'maxNicCount' => 4, 'maxIpv4PerNic' => 10]]]])
            ->push(['response' => ['localDiskSpecs' => [['diskCategory' => 'LOCAL_NVME_SSD', 'diskSize' => 1600, 'instanceTypes' => ['z2a']]]]])
            ->push(['response' => ['ipv6CidrBlocks' => [['cidrBlock' => '2001:db8::/64', 'isPrimary' => false, 'isDefaultPool' => false, 'usedIpv6Count' => 0]]]])
            ->push(['response' => ['dataSet' => [['nicId' => 'nic-test', 'ipv6CidrBlocks' => [[
                'ipv6Id' => 'ipv6-1', 'cidrBlock' => '2001:db8::/96', 'primaryIpv6' => '2001:db8::2',
                'ipv6Type' => 'Public', 'subnetIpv6CidrBlock' => '2001:db8::/64',
            ]]]]]])
            ->push(['response' => ['dataSet' => [[
                'subnetId' => 'subnet-test',
                'ipv6CidrBlocks' => [[
                    'cidrBlock' => '2001:db8::/64',
                    'isPrimary' => true,
                    'isDefaultPool' => false,
                    'usedIpv6Count' => 1,
                ]],
                'tags' => ['tags' => [['key' => 'tier', 'value' => 'web']]],
            ]]]]);

        $limits = ZenlayerCloud::zec()->DescribeInstanceTypeNetworkLimits(new Models\DescribeInstanceTypeNetworkLimitsRequest)->response->networkLimitSet;
        self::assertInstanceOf(Models\InstanceTypeNetworkLimit::class, $limits[0]);
        self::assertSame(4, $limits[0]->maxNicCount);
        self::assertSame(10, $limits[0]->maxIpv4PerNic);

        $specs = ZenlayerCloud::zec()->DescribeLocalDiskSpecs(new Models\DescribeLocalDiskSpecsRequest)->response->localDiskSpecs;
        self::assertInstanceOf(Models\LocalDiskSpec::class, $specs[0]);
        self::assertSame(['z2a'], $specs[0]->instanceTypes);

        $assocRequest = (new Models\AssociateSubnetIpv6CidrBlocksRequest)->fromArray([
            'subnetId' => 'subnet-test',
            'ipv6CidrBlocks' => [['ipv6CidrBlockId' => 'cidr-v6', 'amount' => 1, 'ipv6MaskLength' => 96]],
        ]);
        self::assertInstanceOf(Models\Ipv6CidrBlockItem::class, $assocRequest->ipv6CidrBlocks[0]);
        $addedBlocks = ZenlayerCloud::zec()->AssociateSubnetIpv6CidrBlocks($assocRequest)->response->ipv6CidrBlocks;
        self::assertInstanceOf(Models\SubnetIpv6CidrBlockInfo::class, $addedBlocks[0]);
        self::assertFalse($addedBlocks[0]->isPrimary);
        self::assertFalse($addedBlocks[0]->isDefaultPool);
        self::assertSame(0, $addedBlocks[0]->usedIpv6Count);

        $nic = ZenlayerCloud::zec()->DescribeNetworkInterfaces(new Models\DescribeNetworkInterfacesRequest)->response->dataSet[0];
        self::assertInstanceOf(Models\NicIpv6CidrBlockInfo::class, $nic->ipv6CidrBlocks[0]);
        self::assertSame('2001:db8::/96', $nic->ipv6CidrBlocks[0]->cidrBlock);
        self::assertSame('2001:db8::/64', $nic->ipv6CidrBlocks[0]->subnetIpv6CidrBlock);

        $subnet = ZenlayerCloud::zec()->DescribeSubnets(new Models\DescribeSubnetsRequest)->response->dataSet[0];
        self::assertInstanceOf(Models\SubnetIpv6CidrBlockInfo::class, $subnet->ipv6CidrBlocks[0]);
        self::assertTrue($subnet->ipv6CidrBlocks[0]->isPrimary);
        self::assertInstanceOf(Models\Tags::class, $subnet->tags);
        self::assertSame('web', $subnet->tags->tags[0]->value);
    }

    public function test_local_disk_fields_are_preserved_across_pricing_create_and_describe(): void
    {
        Http::fakeSequence()
            ->push(['response' => ['localDiskPrices' => [['unitPrice' => 9.5]]]])
            ->push(['response' => ['instances' => [['instanceId' => 'inst-1', 'diskIdSet' => ['disk-1'], 'localDiskIdSet' => ['ldisk-1']]]]])
            ->push(['response' => ['dataSet' => [['instanceId' => 'inst-1', 'localDisks' => [[
                'diskId' => 'ldisk-1', 'diskName' => 'nvme-0', 'diskSize' => 1600,
                'diskCategory' => 'LOCAL_NVME_SSD', 'hostFailurePolicy' => 'DISCARD_DATA_AND_RECOVER',
            ]]]]]])
            ->push(['response' => ['dataSet' => [[
                'diskId' => 'ldisk-1', 'diskType' => 'LOCAL',
                'localDiskCategory' => 'LOCAL_NVME_SSD', 'hostFailurePolicy' => 'WAIT_FOR_DATA_RECOVERY',
            ]]]]);

        $localDiskPayload = [['diskSize' => 1600, 'diskAmount' => 2, 'diskCategory' => 'LOCAL_NVME_SSD', 'hostFailurePolicy' => 'DISCARD_DATA_AND_RECOVER']];

        $priceReq = (new Models\InquiryPriceCreateInstanceRequest)->fromArray(['localDisks' => $localDiskPayload]);
        self::assertInstanceOf(Models\LocalDisk::class, $priceReq->localDisks[0]);
        $priceResp = ZenlayerCloud::zec()->InquiryPriceCreateInstance($priceReq);
        self::assertInstanceOf(Models\PriceItem::class, $priceResp->response->localDiskPrices[0]);
        self::assertSame(9.5, $priceResp->response->localDiskPrices[0]->unitPrice);

        $createReq = (new Models\CreateZecInstancesRequest)->fromArray(['localDisks' => $localDiskPayload, 'dryRun' => false]);
        $createResp = ZenlayerCloud::zec()->CreateZecInstances($createReq);
        self::assertSame(['ldisk-1'], $createResp->response->instances[0]->localDiskIdSet);

        $instance = ZenlayerCloud::zec()->DescribeInstances(new Models\DescribeInstancesRequest)->response->dataSet[0];
        self::assertInstanceOf(Models\LocalDisk::class, $instance->localDisks[0]);
        self::assertSame('ldisk-1', $instance->localDisks[0]->diskId);
        self::assertSame(1600, $instance->localDisks[0]->diskSize);

        $disk = ZenlayerCloud::zec()->DescribeDisks(new Models\DescribeDisksRequest)->response->dataSet[0];
        self::assertSame('LOCAL_NVME_SSD', $disk->localDiskCategory);
        self::assertSame('WAIT_FOR_DATA_RECOVERY', $disk->hostFailurePolicy);
    }

    /** @param array<string,mixed> $payload */
    #[DataProvider('v0265RequestFieldProvider')]
    public function test_v0265_added_request_fields_are_sent_without_overriding_server_defaults(string $action, array $payload): void
    {
        Http::fake(['*' => Http::response(['response' => (object) []], 200)]);
        $class = 'ZenlayerCloud\\Laravel\\Zec\\V20250901\\Models\\'.$action.'Request';

        ZenlayerCloud::zec()->{$action}((new $class)->fromArray($payload));

        Http::assertSent(fn (Request $sent): bool => $sent->header('x-zc-action') === [$action]
            && $sent->data() === $payload);
        self::assertSame('{}', (new $class)->toJson());
    }

    /** @return array<string,array{string,array<string,mixed>}> */
    public static function v0265RequestFieldProvider(): array
    {
        return [
            'instance dryRun false' => ['CreateZecInstances', ['dryRun' => false]],
            'EIP dryRun true' => ['CreateEips', ['dryRun' => true]],
            'NAT gateway dryRun false' => ['CreateNatGateway', ['dryRun' => false]],
            'IPv4 CIDRs anycast false' => ['DescribeCidrs', ['anycast' => false]],
            'IPv6 CIDRs anycast true' => ['DescribeIpv6Cidrs', ['anycast' => true]],
            'EIPs anycast false' => ['DescribeEips', ['anycast' => false]],
            'BYOIP anycast item' => ['CreateByoip', ['byoipList' => [['cidrBlock' => '198.51.100.0/24', 'anycast' => true]]]],
            'BYO ASN type filter' => ['DescribeByoAsns', ['type' => 'AUTHORIZED']],
            'NIC IPv6 subnet and amount' => ['AssignNetworkInterfaceIpv6', ['nicId' => 'nic-1', 'subnetIpv6CidrBlock' => '2001:db8::/64', 'amount' => 3]],
            'NIC IPv6 unassign single CIDR' => ['UnassignNetworkInterfaceIpv6', ['nicId' => 'nic-1', 'ipv6CidrBlock' => '2001:db8::/96']],
            'cross-region bandwidth create tags' => ['CreateCrossRegionBandwidth', ['tags' => ['tags' => [['key' => 'env', 'value' => 'prod']]]]],
            'cross-region bandwidth filter tags' => ['DescribeCrossRegionBandwidth', ['tagKeys' => ['env'], 'tags' => [['key' => 'env', 'value' => 'prod']]]],
            'unmanaged egress IP filter tags' => ['DescribeUnmanagedEgressIps', ['tagKeys' => ['env'], 'tags' => [['key' => 'env', 'value' => 'prod']]]],
            'subnet filter tags' => ['DescribeSubnets', ['tagKeys' => ['env'], 'tags' => [['key' => 'env', 'value' => 'prod']]]],
            'create subnet tags' => ['CreateSubnet', ['tags' => ['tags' => [['key' => 'env', 'value' => 'prod']]]]],
            'create subnets item tags' => ['CreateSubnets', ['subnets' => [['name' => 'sub-1', 'tags' => ['tags' => [['key' => 'env', 'value' => 'prod']]]]]]],
            'DDoS fingerprint rule priority zero' => ['CreatePolicy', ['finger' => [['matchBytes' => '*', 'priority' => 0]]]],
        ];
    }

    public function test_v0265_added_response_fields_are_preserved(): void
    {
        Http::fakeSequence()
            ->push(['response' => ['dataSet' => [['cidrId' => 'cidr-v4', 'anycast' => false, 'advertiseStatus' => 'ADVERTISED']]]])
            ->push(['response' => ['dataSet' => [['cidrId' => 'cidr-v6', 'anycast' => true, 'advertiseStatus' => 'WITHDRAWN']]]])
            ->push(['response' => ['dataSet' => [['eipId' => 'eip-1', 'anycast' => false]]]])
            ->push(['response' => ['dataSet' => [['crossRegionBandwidthId' => 'crb-1', 'tags' => ['tags' => [['key' => 'env', 'value' => 'prod']]]]]]])
            ->push(['response' => ['dataSet' => [['unmanagedEgressIpId' => 'ueip-1', 'tags' => ['tags' => [['key' => 'env', 'value' => 'prod']]]]]]])
            ->push(['response' => ['policyId' => 'pol-1', 'fingerPrintRules' => [['matchBytes' => '*', 'priority' => 0]], 'tags' => ['tags' => [['key' => 'env', 'value' => 'prod']]]]]);

        $cidrV4 = ZenlayerCloud::zec()->DescribeCidrs(new Models\DescribeCidrsRequest)->response->dataSet[0];
        self::assertFalse($cidrV4->anycast);
        self::assertSame('ADVERTISED', $cidrV4->advertiseStatus);

        $cidrV6 = ZenlayerCloud::zec()->DescribeIpv6Cidrs(new Models\DescribeIpv6CidrsRequest)->response->dataSet[0];
        self::assertTrue($cidrV6->anycast);
        self::assertSame('WITHDRAWN', $cidrV6->advertiseStatus);

        $eip = ZenlayerCloud::zec()->DescribeEips(new Models\DescribeEipsRequest)->response->dataSet[0];
        self::assertFalse($eip->anycast);

        $crb = ZenlayerCloud::zec()->DescribeCrossRegionBandwidth(new Models\DescribeCrossRegionBandwidthRequest)->response->dataSet[0];
        self::assertInstanceOf(Models\Tags::class, $crb->tags);
        self::assertSame('prod', $crb->tags->tags[0]->value);

        $ueip = ZenlayerCloud::zec()->DescribeUnmanagedEgressIps(new Models\DescribeUnmanagedEgressIpsRequest)->response->dataSet[0];
        self::assertInstanceOf(Models\Tags::class, $ueip->tags);
        self::assertSame('prod', $ueip->tags->tags[0]->value);

        $policy = ZenlayerCloud::zec()->DescribePolicyDetail(new Models\DescribePolicyDetailRequest)->response;
        self::assertSame(0, $policy->fingerPrintRules[0]->priority);
        self::assertInstanceOf(Models\Tags::class, $policy->tags);
        self::assertSame('prod', $policy->tags->tags[0]->value);
    }

    public function test_dry_run_empty_order_responses_and_deprecated_instance_options_preserve_wire_contract(): void
    {
        Http::fakeSequence()
            ->push(['response' => ['requestId' => 'r-inst', 'instanceIdSet' => [], 'instances' => []]])
            ->push(['response' => ['requestId' => 'r-eip', 'eipIds' => []]])
            ->push(['response' => ['requestId' => 'r-nat']]);

        $instReq = (new Models\CreateZecInstancesRequest)->fromArray([
            'dryRun' => true,
            'instanceOptions' => ['nestedVirtualization' => false],
        ]);
        self::assertInstanceOf(Models\InstanceOptions::class, $instReq->instanceOptions);
        self::assertFalse($instReq->instanceOptions->nestedVirtualization);
        $instResp = ZenlayerCloud::zec()->CreateZecInstances($instReq);
        self::assertNull($instResp->response->orderNumber);
        self::assertSame([], $instResp->response->instanceIdSet);
        self::assertSame([], $instResp->response->instances);

        $eipResp = ZenlayerCloud::zec()->CreateEips((new Models\CreateEipsRequest)->fromArray(['dryRun' => true]));
        self::assertNull($eipResp->response->orderNumber);
        self::assertSame([], $eipResp->response->eipIds);

        $natResp = ZenlayerCloud::zec()->CreateNatGateway((new Models\CreateNatGatewayRequest)->fromArray(['dryRun' => true]));
        self::assertNull($natResp->response->orderNumber);
        self::assertNull($natResp->response->natGatewayId);

        Http::assertSent(fn (Request $sent): bool => $sent->header('x-zc-action') === ['CreateZecInstances']
            && $sent->data() === ['instanceOptions' => ['nestedVirtualization' => false], 'dryRun' => true]);
    }

    public function test_v0265_list_fields_reject_malformed_element_types(): void
    {
        Http::fake();

        $invalidScalar = new Models\DescribeInstanceTypeNetworkLimitsRequest;
        $invalidScalar->instanceTypes = [123]; // @phpstan-ignore assign.propertyType
        try {
            ZenlayerCloud::zec()->DescribeInstanceTypeNetworkLimits($invalidScalar);
            self::fail('Expected invalid scalar list element to throw.');
        } catch (ZenlayerCloudSdkException $e) {
            self::assertSame(ZenlayerCloudSdkException::ERR_INVALID_REQUEST, $e->errorCode);
        }

        $invalidModel = new Models\AssociateSubnetIpv6CidrBlocksRequest;
        $invalidModel->ipv6CidrBlocks = ['not-a-model']; // @phpstan-ignore assign.propertyType
        try {
            ZenlayerCloud::zec()->AssociateSubnetIpv6CidrBlocks($invalidModel);
            self::fail('Expected invalid nested model list element to throw.');
        } catch (ZenlayerCloudSdkException $e) {
            self::assertSame(ZenlayerCloudSdkException::ERR_INVALID_REQUEST, $e->errorCode);
        }

        Http::assertNothingSent();
    }
}
