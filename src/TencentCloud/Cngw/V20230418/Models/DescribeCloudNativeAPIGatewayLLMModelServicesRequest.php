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
 * DescribeCloudNativeAPIGatewayLLMModelServices request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway ID.</p>
 * @method integer getLimit() Obtain <p>Number of returned items. The default value is 10, and the maximum value is 1000.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of returned items. The default value is 10, and the maximum value is 1000.</p>
 * @method integer getOffset() Obtain <p>Offset. Default value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Offset. Default value: 0.</p>
 * @method array getFilters() Obtain <p>Filtering criteria. Multiple filtering criteria are combined with an AND relationship. Supported filter: Name.</p>
 * @method void setFilters(array $Filters) Set <p>Filtering criteria. Multiple filtering criteria are combined with an AND relationship. Supported filter: Name.</p>
 * @method string getModelAPIId() Obtain <p>Filter ModelServices by ModelAPI.</p>
 * @method void setModelAPIId(string $ModelAPIId) Set <p>Filter ModelServices by ModelAPI.</p>
 * @method string getSecretKeyId() Obtain <p>Query bound ModelServices by secret key.</p>
 * @method void setSecretKeyId(string $SecretKeyId) Set <p>Query bound ModelServices by secret key.</p>
 * @method string getKeyword() Obtain <p>Keyword for searching. Fuzzy match is performed based on the name and description.</p>
 * @method void setKeyword(string $Keyword) Set <p>Keyword for searching. Fuzzy match is performed based on the name and description.</p>
 */
class DescribeCloudNativeAPIGatewayLLMModelServicesRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway ID.</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>Number of returned items. The default value is 10, and the maximum value is 1000.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Offset. Default value: 0.</p>
     */
    public $Offset;

    /**
     * @var array <p>Filtering criteria. Multiple filtering criteria are combined with an AND relationship. Supported filter: Name.</p>
     */
    public $Filters;

    /**
     * @var string <p>Filter ModelServices by ModelAPI.</p>
     */
    public $ModelAPIId;

    /**
     * @var string <p>Query bound ModelServices by secret key.</p>
     */
    public $SecretKeyId;

    /**
     * @var string <p>Keyword for searching. Fuzzy match is performed based on the name and description.</p>
     */
    public $Keyword;

    /**
     * @param string $GatewayId <p>Gateway ID.</p>
     * @param integer $Limit <p>Number of returned items. The default value is 10, and the maximum value is 1000.</p>
     * @param integer $Offset <p>Offset. Default value: 0.</p>
     * @param array $Filters <p>Filtering criteria. Multiple filtering criteria are combined with an AND relationship. Supported filter: Name.</p>
     * @param string $ModelAPIId <p>Filter ModelServices by ModelAPI.</p>
     * @param string $SecretKeyId <p>Query bound ModelServices by secret key.</p>
     * @param string $Keyword <p>Keyword for searching. Fuzzy match is performed based on the name and description.</p>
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

        if (array_key_exists("ModelAPIId",$param) and $param["ModelAPIId"] !== null) {
            $this->ModelAPIId = $param["ModelAPIId"];
        }

        if (array_key_exists("SecretKeyId",$param) and $param["SecretKeyId"] !== null) {
            $this->SecretKeyId = $param["SecretKeyId"];
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }
    }
}
