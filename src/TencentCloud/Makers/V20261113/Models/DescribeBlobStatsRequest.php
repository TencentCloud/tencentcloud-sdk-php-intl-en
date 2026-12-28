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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeBlobStats request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method string getGranularity() Obtain <p>Aggregation granularity. Valid values: 5min, 1hour, and 1day.</p>
 * @method void setGranularity(string $Granularity) Set <p>Aggregation granularity. Valid values: 5min, 1hour, and 1day.</p>
 * @method string getStartTime() Obtain <p>UTC start time in the format of YYYY-MM-DD HH:mm:ss</p>
 * @method void setStartTime(string $StartTime) Set <p>UTC start time in the format of YYYY-MM-DD HH:mm:ss</p>
 * @method string getEndTime() Obtain <p>UTC end time in the format of YYYY-MM-DD HH:mm:ss</p>
 * @method void setEndTime(string $EndTime) Set <p>UTC end time in the format of YYYY-MM-DD HH:mm:ss</p>
 * @method string getProjectId() Obtain <p>Project ID. If not specified, data is aggregated by site.</p>
 * @method void setProjectId(string $ProjectId) Set <p>Project ID. If not specified, data is aggregated by site.</p>
 * @method integer getTimezoneOffset() Obtain <p>Timezone offset in minutes. Positive values indicate east of UTC. For example, the offset for UTC+8 is 480.</p>
 * @method void setTimezoneOffset(integer $TimezoneOffset) Set <p>Timezone offset in minutes. Positive values indicate east of UTC. For example, the offset for UTC+8 is 480.</p>
 */
class DescribeBlobStatsRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Aggregation granularity. Valid values: 5min, 1hour, and 1day.</p>
     */
    public $Granularity;

    /**
     * @var string <p>UTC start time in the format of YYYY-MM-DD HH:mm:ss</p>
     */
    public $StartTime;

    /**
     * @var string <p>UTC end time in the format of YYYY-MM-DD HH:mm:ss</p>
     */
    public $EndTime;

    /**
     * @var string <p>Project ID. If not specified, data is aggregated by site.</p>
     */
    public $ProjectId;

    /**
     * @var integer <p>Timezone offset in minutes. Positive values indicate east of UTC. For example, the offset for UTC+8 is 480.</p>
     */
    public $TimezoneOffset;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param string $Granularity <p>Aggregation granularity. Valid values: 5min, 1hour, and 1day.</p>
     * @param string $StartTime <p>UTC start time in the format of YYYY-MM-DD HH:mm:ss</p>
     * @param string $EndTime <p>UTC end time in the format of YYYY-MM-DD HH:mm:ss</p>
     * @param string $ProjectId <p>Project ID. If not specified, data is aggregated by site.</p>
     * @param integer $TimezoneOffset <p>Timezone offset in minutes. Positive values indicate east of UTC. For example, the offset for UTC+8 is 480.</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("Granularity",$param) and $param["Granularity"] !== null) {
            $this->Granularity = $param["Granularity"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("TimezoneOffset",$param) and $param["TimezoneOffset"] !== null) {
            $this->TimezoneOffset = $param["TimezoneOffset"];
        }
    }
}
