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
 * DescribeAIGWMAGList request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance id.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance id.</p>
 * @method integer getLimit() Obtain <p>Number of entries per page.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of entries per page.</p>
 * @method integer getOffset() Obtain <p>Start position.</p>
 * @method void setOffset(integer $Offset) Set <p>Start position.</p>
 * @method array getFilters() Obtain <p>Filtering criteria: Supports Name (MAG name) / ModelName (model name, such as gpt-4o) / Provider.</p>
 * @method void setFilters(array $Filters) Set <p>Filtering criteria: Supports Name (MAG name) / ModelName (model name, such as gpt-4o) / Provider.</p>
 */
class DescribeAIGWMAGListRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance id.</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>Number of entries per page.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Start position.</p>
     */
    public $Offset;

    /**
     * @var array <p>Filtering criteria: Supports Name (MAG name) / ModelName (model name, such as gpt-4o) / Provider.</p>
     */
    public $Filters;

    /**
     * @param string $GatewayId <p>Gateway instance id.</p>
     * @param integer $Limit <p>Number of entries per page.</p>
     * @param integer $Offset <p>Start position.</p>
     * @param array $Filters <p>Filtering criteria: Supports Name (MAG name) / ModelName (model name, such as gpt-4o) / Provider.</p>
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
    }
}
