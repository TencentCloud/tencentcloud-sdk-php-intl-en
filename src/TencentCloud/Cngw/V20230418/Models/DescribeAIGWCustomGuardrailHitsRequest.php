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
 * DescribeAIGWCustomGuardrailHits request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method integer getStartTime() Obtain <p>Query start time, Unix timestamp in seconds.</p>
 * @method void setStartTime(integer $StartTime) Set <p>Query start time, Unix timestamp in seconds.</p>
 * @method integer getEndTime() Obtain <p>Query end time, Unix timestamp in seconds.</p>
 * @method void setEndTime(integer $EndTime) Set <p>Query end time, Unix timestamp in seconds.</p>
 * @method integer getOffset() Obtain <p>Pagination offset. Minimum value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination offset. Minimum value: 0.</p>
 * @method integer getLimit() Obtain <p>Number of items per page. Value range: 1–100. Default value: 20.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of items per page. Value range: 1–100. Default value: 20.</p>
 * @method array getFilters() Obtain <p>Filter conditions for audit records.</p>
 * @method void setFilters(array $Filters) Set <p>Filter conditions for audit records.</p>
 */
class DescribeAIGWCustomGuardrailHitsRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>Query start time, Unix timestamp in seconds.</p>
     */
    public $StartTime;

    /**
     * @var integer <p>Query end time, Unix timestamp in seconds.</p>
     */
    public $EndTime;

    /**
     * @var integer <p>Pagination offset. Minimum value: 0.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Number of items per page. Value range: 1–100. Default value: 20.</p>
     */
    public $Limit;

    /**
     * @var array <p>Filter conditions for audit records.</p>
     */
    public $Filters;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param integer $StartTime <p>Query start time, Unix timestamp in seconds.</p>
     * @param integer $EndTime <p>Query end time, Unix timestamp in seconds.</p>
     * @param integer $Offset <p>Pagination offset. Minimum value: 0.</p>
     * @param integer $Limit <p>Number of items per page. Value range: 1–100. Default value: 20.</p>
     * @param array $Filters <p>Filter conditions for audit records.</p>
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

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new CustomGuardrailHitFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }
    }
}
