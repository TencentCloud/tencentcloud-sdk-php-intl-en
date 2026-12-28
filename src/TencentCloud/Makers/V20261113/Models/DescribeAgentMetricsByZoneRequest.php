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
 * DescribeAgentMetricsByZone request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method integer getStartTime() Obtain <p>Start time in Unix seconds. It is used together with EndTime. If not specified, TimeRange takes effect.</p>
 * @method void setStartTime(integer $StartTime) Set <p>Start time in Unix seconds. It is used together with EndTime. If not specified, TimeRange takes effect.</p>
 * @method integer getEndTime() Obtain <p>End time in Unix seconds</p>
 * @method void setEndTime(integer $EndTime) Set <p>End time in Unix seconds</p>
 * @method string getTimeRange() Obtain <p>Quick time range: 15min, 30min, 1hour, 6hour, 24hour, 3day, 7day, 14day, 30day. Default value: 24hour.</p>
 * @method void setTimeRange(string $TimeRange) Set <p>Quick time range: 15min, 30min, 1hour, 6hour, 24hour, 3day, 7day, 14day, 30day. Default value: 24hour.</p>
 * @method string getEnvironment() Obtain <p>Environment filter: all, production, preview. Default value: all.</p>
 * @method void setEnvironment(string $Environment) Set <p>Environment filter: all, production, preview. Default value: all.</p>
 * @method integer getOffset() Obtain <p>Page number, starting from 0. Skipped entries = Offset × Limit. This parameter applies only to Projects details.</p>
 * @method void setOffset(integer $Offset) Set <p>Page number, starting from 0. Skipped entries = Offset × Limit. This parameter applies only to Projects details.</p>
 * @method integer getLimit() Obtain <p>Maximum number of items per page (1–100, default: 10). This parameter applies only to Projects details.</p>
 * @method void setLimit(integer $Limit) Set <p>Maximum number of items per page (1–100, default: 10). This parameter applies only to Projects details.</p>
 */
class DescribeAgentMetricsByZoneRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID</p>
     */
    public $ZoneId;

    /**
     * @var integer <p>Start time in Unix seconds. It is used together with EndTime. If not specified, TimeRange takes effect.</p>
     */
    public $StartTime;

    /**
     * @var integer <p>End time in Unix seconds</p>
     */
    public $EndTime;

    /**
     * @var string <p>Quick time range: 15min, 30min, 1hour, 6hour, 24hour, 3day, 7day, 14day, 30day. Default value: 24hour.</p>
     */
    public $TimeRange;

    /**
     * @var string <p>Environment filter: all, production, preview. Default value: all.</p>
     */
    public $Environment;

    /**
     * @var integer <p>Page number, starting from 0. Skipped entries = Offset × Limit. This parameter applies only to Projects details.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Maximum number of items per page (1–100, default: 10). This parameter applies only to Projects details.</p>
     */
    public $Limit;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param integer $StartTime <p>Start time in Unix seconds. It is used together with EndTime. If not specified, TimeRange takes effect.</p>
     * @param integer $EndTime <p>End time in Unix seconds</p>
     * @param string $TimeRange <p>Quick time range: 15min, 30min, 1hour, 6hour, 24hour, 3day, 7day, 14day, 30day. Default value: 24hour.</p>
     * @param string $Environment <p>Environment filter: all, production, preview. Default value: all.</p>
     * @param integer $Offset <p>Page number, starting from 0. Skipped entries = Offset × Limit. This parameter applies only to Projects details.</p>
     * @param integer $Limit <p>Maximum number of items per page (1–100, default: 10). This parameter applies only to Projects details.</p>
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

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("TimeRange",$param) and $param["TimeRange"] !== null) {
            $this->TimeRange = $param["TimeRange"];
        }

        if (array_key_exists("Environment",$param) and $param["Environment"] !== null) {
            $this->Environment = $param["Environment"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
