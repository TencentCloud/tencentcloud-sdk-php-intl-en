<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCloudNativeAPIGatewayLLMTokenUsageList request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method integer getStartTime() Obtain <p>Query start timestamp.</p><p>Unit: seconds</p>
 * @method void setStartTime(integer $StartTime) Set <p>Query start timestamp.</p><p>Unit: seconds</p>
 * @method integer getEndTime() Obtain <p>Query end timestamp.</p><p>Unit: seconds</p>
 * @method void setEndTime(integer $EndTime) Set <p>Query end timestamp.</p><p>Unit: seconds</p>
 * @method string getDimension() Obtain <p>Aggregation dimension. Valid values:</p><ul><li>SecretKey: Secret key</li><li>Model: Model</li><li>ModelAPI: Model API</li><li>ModelService: Model service</li><li>Consumer: Consumer</li><li>ConsumerGroup: Consumer group (organization node)</li></ul><p>When the gateway version is 3.9.8 or later, ConsumerGroup indicates the consumer group (organization node), and the query is performed based on the organization to which the consumer belonged at the time of the request, including the node itself and all its descendants. Only CLS is supported. In earlier versions, ConsumerGroup retains the original consumer group query. OrganizationNode has been removed, and InvalidParameterValue is returned if it is passed in.</p><p>Optional. If not specified, aggregation is performed by the two dimensions of consumer and model service.</p>
 * @method void setDimension(string $Dimension) Set <p>Aggregation dimension. Valid values:</p><ul><li>SecretKey: Secret key</li><li>Model: Model</li><li>ModelAPI: Model API</li><li>ModelService: Model service</li><li>Consumer: Consumer</li><li>ConsumerGroup: Consumer group (organization node)</li></ul><p>When the gateway version is 3.9.8 or later, ConsumerGroup indicates the consumer group (organization node), and the query is performed based on the organization to which the consumer belonged at the time of the request, including the node itself and all its descendants. Only CLS is supported. In earlier versions, ConsumerGroup retains the original consumer group query. OrganizationNode has been removed, and InvalidParameterValue is returned if it is passed in.</p><p>Optional. If not specified, aggregation is performed by the two dimensions of consumer and model service.</p>
 * @method array getFilters() Obtain <p>Query filter conditions. Name can be ConsumerId or ConsumerGroupId.</p>
 * @method void setFilters(array $Filters) Set <p>Query filter conditions. Name can be ConsumerId or ConsumerGroupId.</p>
 * @method integer getLimit() Obtain <p>Pagination condition. Number of entries per page.</p>
 * @method void setLimit(integer $Limit) Set <p>Pagination condition. Number of entries per page.</p>
 * @method integer getOffset() Obtain <p>Pagination condition. Pagination offset.</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination condition. Pagination offset.</p>
 */
class DescribeCloudNativeAPIGatewayLLMTokenUsageListRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>Query start timestamp.</p><p>Unit: seconds</p>
     */
    public $StartTime;

    /**
     * @var integer <p>Query end timestamp.</p><p>Unit: seconds</p>
     */
    public $EndTime;

    /**
     * @var string <p>Aggregation dimension. Valid values:</p><ul><li>SecretKey: Secret key</li><li>Model: Model</li><li>ModelAPI: Model API</li><li>ModelService: Model service</li><li>Consumer: Consumer</li><li>ConsumerGroup: Consumer group (organization node)</li></ul><p>When the gateway version is 3.9.8 or later, ConsumerGroup indicates the consumer group (organization node), and the query is performed based on the organization to which the consumer belonged at the time of the request, including the node itself and all its descendants. Only CLS is supported. In earlier versions, ConsumerGroup retains the original consumer group query. OrganizationNode has been removed, and InvalidParameterValue is returned if it is passed in.</p><p>Optional. If not specified, aggregation is performed by the two dimensions of consumer and model service.</p>
     */
    public $Dimension;

    /**
     * @var array <p>Query filter conditions. Name can be ConsumerId or ConsumerGroupId.</p>
     */
    public $Filters;

    /**
     * @var integer <p>Pagination condition. Number of entries per page.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Pagination condition. Pagination offset.</p>
     */
    public $Offset;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param integer $StartTime <p>Query start timestamp.</p><p>Unit: seconds</p>
     * @param integer $EndTime <p>Query end timestamp.</p><p>Unit: seconds</p>
     * @param string $Dimension <p>Aggregation dimension. Valid values:</p><ul><li>SecretKey: Secret key</li><li>Model: Model</li><li>ModelAPI: Model API</li><li>ModelService: Model service</li><li>Consumer: Consumer</li><li>ConsumerGroup: Consumer group (organization node)</li></ul><p>When the gateway version is 3.9.8 or later, ConsumerGroup indicates the consumer group (organization node), and the query is performed based on the organization to which the consumer belonged at the time of the request, including the node itself and all its descendants. Only CLS is supported. In earlier versions, ConsumerGroup retains the original consumer group query. OrganizationNode has been removed, and InvalidParameterValue is returned if it is passed in.</p><p>Optional. If not specified, aggregation is performed by the two dimensions of consumer and model service.</p>
     * @param array $Filters <p>Query filter conditions. Name can be ConsumerId or ConsumerGroupId.</p>
     * @param integer $Limit <p>Pagination condition. Number of entries per page.</p>
     * @param integer $Offset <p>Pagination condition. Pagination offset.</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Dimension",$param) and $param["Dimension"] !== null) {
            $this->Dimension = $param["Dimension"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }
    }
}
