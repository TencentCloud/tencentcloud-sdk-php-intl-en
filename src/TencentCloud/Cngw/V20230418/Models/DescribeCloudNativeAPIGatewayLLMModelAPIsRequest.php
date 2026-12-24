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
 * DescribeCloudNativeAPIGatewayLLMModelAPIs request structure.
 *
 * @method string getGatewayId() Obtain Gateway ID.
 * @method void setGatewayId(string $GatewayId) Set Gateway ID.
 * @method integer getLimit() Obtain <p>Number of items per page. Value range: [1, 1000]. Default value: 10.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of items per page. Value range: [1, 1000]. Default value: 10.</p>
 * @method integer getOffset() Obtain <p>Start position, starting from 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Start position, starting from 0.</p>
 * @method array getFilters() Obtain <p>Filter conditions. No specific fields are enabled currently.</p>
 * @method void setFilters(array $Filters) Set <p>Filter conditions. No specific fields are enabled currently.</p>
 * @method string getKeyword() Obtain <p>Fuzzy match by modelAPI name.</p>
 * @method void setKeyword(string $Keyword) Set <p>Fuzzy match by modelAPI name.</p>
 * @method string getConsumerGroupId() Obtain <p>Consumer group ID (starting with cg-), used together with UseToBind.</p>
 * @method void setConsumerGroupId(string $ConsumerGroupId) Set <p>Consumer group ID (starting with cg-), used together with UseToBind.</p>
 * @method boolean getUseToBind() Obtain <p>Indicates whether the model API is used for binding scenarios. If true, only model APIs that can be bound to the specified consumer group are returned.</p>
 * @method void setUseToBind(boolean $UseToBind) Set <p>Indicates whether the model API is used for binding scenarios. If true, only model APIs that can be bound to the specified consumer group are returned.</p>
 * @method string getConsumerId() Obtain <p>Consumer ID (starting with consumer-).</p>
 * @method void setConsumerId(string $ConsumerId) Set <p>Consumer ID (starting with consumer-).</p>
 * @method string getSecretKeyId() Obtain <p>Secret key ID.</p>
 * @method void setSecretKeyId(string $SecretKeyId) Set <p>Secret key ID.</p>
 */
class DescribeCloudNativeAPIGatewayLLMModelAPIsRequest extends AbstractModel
{
    /**
     * @var string Gateway ID.
     */
    public $GatewayId;

    /**
     * @var integer <p>Number of items per page. Value range: [1, 1000]. Default value: 10.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Start position, starting from 0.</p>
     */
    public $Offset;

    /**
     * @var array <p>Filter conditions. No specific fields are enabled currently.</p>
     */
    public $Filters;

    /**
     * @var string <p>Fuzzy match by modelAPI name.</p>
     */
    public $Keyword;

    /**
     * @var string <p>Consumer group ID (starting with cg-), used together with UseToBind.</p>
     */
    public $ConsumerGroupId;

    /**
     * @var boolean <p>Indicates whether the model API is used for binding scenarios. If true, only model APIs that can be bound to the specified consumer group are returned.</p>
     */
    public $UseToBind;

    /**
     * @var string <p>Consumer ID (starting with consumer-).</p>
     */
    public $ConsumerId;

    /**
     * @var string <p>Secret key ID.</p>
     */
    public $SecretKeyId;

    /**
     * @param string $GatewayId Gateway ID.
     * @param integer $Limit <p>Number of items per page. Value range: [1, 1000]. Default value: 10.</p>
     * @param integer $Offset <p>Start position, starting from 0.</p>
     * @param array $Filters <p>Filter conditions. No specific fields are enabled currently.</p>
     * @param string $Keyword <p>Fuzzy match by modelAPI name.</p>
     * @param string $ConsumerGroupId <p>Consumer group ID (starting with cg-), used together with UseToBind.</p>
     * @param boolean $UseToBind <p>Indicates whether the model API is used for binding scenarios. If true, only model APIs that can be bound to the specified consumer group are returned.</p>
     * @param string $ConsumerId <p>Consumer ID (starting with consumer-).</p>
     * @param string $SecretKeyId <p>Secret key ID.</p>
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

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("ConsumerGroupId",$param) and $param["ConsumerGroupId"] !== null) {
            $this->ConsumerGroupId = $param["ConsumerGroupId"];
        }

        if (array_key_exists("UseToBind",$param) and $param["UseToBind"] !== null) {
            $this->UseToBind = $param["UseToBind"];
        }

        if (array_key_exists("ConsumerId",$param) and $param["ConsumerId"] !== null) {
            $this->ConsumerId = $param["ConsumerId"];
        }

        if (array_key_exists("SecretKeyId",$param) and $param["SecretKeyId"] !== null) {
            $this->SecretKeyId = $param["SecretKeyId"];
        }
    }
}
