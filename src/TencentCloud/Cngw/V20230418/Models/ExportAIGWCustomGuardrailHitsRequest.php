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
 * ExportAIGWCustomGuardrailHits request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method integer getStartTime() Obtain <p>Export start time, Unix timestamp in seconds.</p>
 * @method void setStartTime(integer $StartTime) Set <p>Export start time, Unix timestamp in seconds.</p>
 * @method integer getEndTime() Obtain <p>Export end time, Unix timestamp in seconds.</p>
 * @method void setEndTime(integer $EndTime) Set <p>Export end time, Unix timestamp in seconds.</p>
 * @method array getFilters() Obtain <p>Filter conditions for audit records.</p>
 * @method void setFilters(array $Filters) Set <p>Filter conditions for audit records.</p>
 * @method string getFormat() Obtain <p>Export format: csv or json. Default value: csv.</p>
 * @method void setFormat(string $Format) Set <p>Export format: csv or json. Default value: csv.</p>
 */
class ExportAIGWCustomGuardrailHitsRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>Export start time, Unix timestamp in seconds.</p>
     */
    public $StartTime;

    /**
     * @var integer <p>Export end time, Unix timestamp in seconds.</p>
     */
    public $EndTime;

    /**
     * @var array <p>Filter conditions for audit records.</p>
     */
    public $Filters;

    /**
     * @var string <p>Export format: csv or json. Default value: csv.</p>
     */
    public $Format;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param integer $StartTime <p>Export start time, Unix timestamp in seconds.</p>
     * @param integer $EndTime <p>Export end time, Unix timestamp in seconds.</p>
     * @param array $Filters <p>Filter conditions for audit records.</p>
     * @param string $Format <p>Export format: csv or json. Default value: csv.</p>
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

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new CustomGuardrailHitFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Format",$param) and $param["Format"] !== null) {
            $this->Format = $param["Format"];
        }
    }
}
