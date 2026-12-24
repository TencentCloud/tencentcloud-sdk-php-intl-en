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
 * DescribeCloudNativeAPIGatewaySecretKeyList request structure.
 *
 * @method string getGatewayId() Obtain <p>Instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Instance ID.</p>
 * @method integer getLimit() Obtain <p>Number of items per page. Value range: [1, 100]. Default value: 10.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of items per page. Value range: [1, 100]. Default value: 10.</p>
 * @method integer getOffset() Obtain <p>Start position, starting from 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Start position, starting from 0.</p>
 * @method array getFilters() Obtain <p>Filter conditions. Supports Status, GenerateType, SecretType, CredentialGenerateType, CreationSource, and ExpirationStatus. ExpirationStatus values: Permanent, Valid, ExpiringSoon, and Expired. Values cannot be empty. NotApplicable is not accepted. Only supported when ResourceType=Consumer or omitted. Different fields are combined with AND, and multiple values for the same field are combined with OR.</p>
 * @method void setFilters(array $Filters) Set <p>Filter conditions. Supports Status, GenerateType, SecretType, CredentialGenerateType, CreationSource, and ExpirationStatus. ExpirationStatus values: Permanent, Valid, ExpiringSoon, and Expired. Values cannot be empty. NotApplicable is not accepted. Only supported when ResourceType=Consumer or omitted. Different fields are combined with AND, and multiple values for the same field are combined with OR.</p>
 * @method string getKeyword() Obtain <p>Fuzzy match by secret key name.</p>
 * @method void setKeyword(string $Keyword) Set <p>Fuzzy match by secret key name.</p>
 * @method string getResourceId() Obtain <p>ID of the corresponding resource (consumer ID or model service ID).</p>
 * @method void setResourceId(string $ResourceId) Set <p>ID of the corresponding resource (consumer ID or model service ID).</p>
 * @method string getResourceType() Obtain <p>Resource type to which the key belongs. Required when UseToBind=true.</p><p>Enumeration values:</p><ul><li>Consumer: Consumer</li><li>ModelService: Model service</li></ul>
 * @method void setResourceType(string $ResourceType) Set <p>Resource type to which the key belongs. Required when UseToBind=true.</p><p>Enumeration values:</p><ul><li>Consumer: Consumer</li><li>ModelService: Model service</li></ul>
 * @method boolean getUseToBind() Obtain <p>Indicates whether the key is used for binding scenarios. If true, returns keys that can be bound to the specified resource.</p>
 * @method void setUseToBind(boolean $UseToBind) Set <p>Indicates whether the key is used for binding scenarios. If true, returns keys that can be bound to the specified resource.</p>
 * @method boolean getIncludeCreationInfo() Obtain <p>Optional Boolean. Default value: false. Only when true is passed and the returned record has ResourceType=Consumer, CredentialGenerateType, CreationSource, and BatchId are additionally returned. If omitted or false, these three fields are not returned, and the original fields and response structure remain unchanged. This parameter only controls the displayed fields and does not control whether Filters take effect.</p>
 * @method void setIncludeCreationInfo(boolean $IncludeCreationInfo) Set <p>Optional Boolean. Default value: false. Only when true is passed and the returned record has ResourceType=Consumer, CredentialGenerateType, CreationSource, and BatchId are additionally returned. If omitted or false, these three fields are not returned, and the original fields and response structure remain unchanged. This parameter only controls the displayed fields and does not control whether Filters take effect.</p>
 */
class DescribeCloudNativeAPIGatewaySecretKeyListRequest extends AbstractModel
{
    /**
     * @var string <p>Instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>Number of items per page. Value range: [1, 100]. Default value: 10.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Start position, starting from 0.</p>
     */
    public $Offset;

    /**
     * @var array <p>Filter conditions. Supports Status, GenerateType, SecretType, CredentialGenerateType, CreationSource, and ExpirationStatus. ExpirationStatus values: Permanent, Valid, ExpiringSoon, and Expired. Values cannot be empty. NotApplicable is not accepted. Only supported when ResourceType=Consumer or omitted. Different fields are combined with AND, and multiple values for the same field are combined with OR.</p>
     */
    public $Filters;

    /**
     * @var string <p>Fuzzy match by secret key name.</p>
     */
    public $Keyword;

    /**
     * @var string <p>ID of the corresponding resource (consumer ID or model service ID).</p>
     */
    public $ResourceId;

    /**
     * @var string <p>Resource type to which the key belongs. Required when UseToBind=true.</p><p>Enumeration values:</p><ul><li>Consumer: Consumer</li><li>ModelService: Model service</li></ul>
     */
    public $ResourceType;

    /**
     * @var boolean <p>Indicates whether the key is used for binding scenarios. If true, returns keys that can be bound to the specified resource.</p>
     */
    public $UseToBind;

    /**
     * @var boolean <p>Optional Boolean. Default value: false. Only when true is passed and the returned record has ResourceType=Consumer, CredentialGenerateType, CreationSource, and BatchId are additionally returned. If omitted or false, these three fields are not returned, and the original fields and response structure remain unchanged. This parameter only controls the displayed fields and does not control whether Filters take effect.</p>
     */
    public $IncludeCreationInfo;

    /**
     * @param string $GatewayId <p>Instance ID.</p>
     * @param integer $Limit <p>Number of items per page. Value range: [1, 100]. Default value: 10.</p>
     * @param integer $Offset <p>Start position, starting from 0.</p>
     * @param array $Filters <p>Filter conditions. Supports Status, GenerateType, SecretType, CredentialGenerateType, CreationSource, and ExpirationStatus. ExpirationStatus values: Permanent, Valid, ExpiringSoon, and Expired. Values cannot be empty. NotApplicable is not accepted. Only supported when ResourceType=Consumer or omitted. Different fields are combined with AND, and multiple values for the same field are combined with OR.</p>
     * @param string $Keyword <p>Fuzzy match by secret key name.</p>
     * @param string $ResourceId <p>ID of the corresponding resource (consumer ID or model service ID).</p>
     * @param string $ResourceType <p>Resource type to which the key belongs. Required when UseToBind=true.</p><p>Enumeration values:</p><ul><li>Consumer: Consumer</li><li>ModelService: Model service</li></ul>
     * @param boolean $UseToBind <p>Indicates whether the key is used for binding scenarios. If true, returns keys that can be bound to the specified resource.</p>
     * @param boolean $IncludeCreationInfo <p>Optional Boolean. Default value: false. Only when true is passed and the returned record has ResourceType=Consumer, CredentialGenerateType, CreationSource, and BatchId are additionally returned. If omitted or false, these three fields are not returned, and the original fields and response structure remain unchanged. This parameter only controls the displayed fields and does not control whether Filters take effect.</p>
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

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("UseToBind",$param) and $param["UseToBind"] !== null) {
            $this->UseToBind = $param["UseToBind"];
        }

        if (array_key_exists("IncludeCreationInfo",$param) and $param["IncludeCreationInfo"] !== null) {
            $this->IncludeCreationInfo = $param["IncludeCreationInfo"];
        }
    }
}
