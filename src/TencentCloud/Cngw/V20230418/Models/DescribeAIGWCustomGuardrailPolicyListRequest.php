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
 * DescribeAIGWCustomGuardrailPolicyList request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method integer getLimit() Obtain <p>Number of items per page. Value range: 1–100.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of items per page. Value range: 1–100.</p>
 * @method string getKeyword() Obtain <p>Fuzzy search by policy name or description.</p>
 * @method void setKeyword(string $Keyword) Set <p>Fuzzy search by policy name or description.</p>
 * @method array getFilters() Obtain <p>Policy filter conditions.</p>
 * @method void setFilters(array $Filters) Set <p>Policy filter conditions.</p>
 * @method integer getOffset() Obtain <p>Pagination offset. Minimum value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination offset. Minimum value: 0.</p>
 */
class DescribeAIGWCustomGuardrailPolicyListRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>Number of items per page. Value range: 1–100.</p>
     */
    public $Limit;

    /**
     * @var string <p>Fuzzy search by policy name or description.</p>
     */
    public $Keyword;

    /**
     * @var array <p>Policy filter conditions.</p>
     */
    public $Filters;

    /**
     * @var integer <p>Pagination offset. Minimum value: 0.</p>
     */
    public $Offset;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param integer $Limit <p>Number of items per page. Value range: 1–100.</p>
     * @param string $Keyword <p>Fuzzy search by policy name or description.</p>
     * @param array $Filters <p>Policy filter conditions.</p>
     * @param integer $Offset <p>Pagination offset. Minimum value: 0.</p>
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

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new CustomGuardrailPolicyFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }
    }
}
