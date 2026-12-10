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
 * DescribeZoneL7AnalysisData request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method string getStartTime() Obtain <p>Start time in ISO 8601 format with a time zone, for example, 2026-12-08T15:00:00+08:00. The maximum span is 32 days.</p>
 * @method void setStartTime(string $StartTime) Set <p>Start time in ISO 8601 format with a time zone, for example, 2026-12-08T15:00:00+08:00. The maximum span is 32 days.</p>
 * @method string getEndTime() Obtain <p>End time in ISO 8601 format with a time zone</p>
 * @method void setEndTime(string $EndTime) Set <p>End time in ISO 8601 format with a time zone</p>
 * @method string getInterval() Obtain <p>Time granularity: min, 5min, hour, and day</p>
 * @method void setInterval(string $Interval) Set <p>Time granularity: min, 5min, hour, and day</p>
 * @method array getMetricNames() Obtain <p>List of metric names, such as l7Flow_flux, l7Flow_request, and l7Flow_bandwidth</p>
 * @method void setMetricNames(array $MetricNames) Set <p>List of metric names, such as l7Flow_flux, l7Flow_request, and l7Flow_bandwidth</p>
 */
class DescribeZoneL7AnalysisDataRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Start time in ISO 8601 format with a time zone, for example, 2026-12-08T15:00:00+08:00. The maximum span is 32 days.</p>
     */
    public $StartTime;

    /**
     * @var string <p>End time in ISO 8601 format with a time zone</p>
     */
    public $EndTime;

    /**
     * @var string <p>Time granularity: min, 5min, hour, and day</p>
     */
    public $Interval;

    /**
     * @var array <p>List of metric names, such as l7Flow_flux, l7Flow_request, and l7Flow_bandwidth</p>
     */
    public $MetricNames;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param string $StartTime <p>Start time in ISO 8601 format with a time zone, for example, 2026-12-08T15:00:00+08:00. The maximum span is 32 days.</p>
     * @param string $EndTime <p>End time in ISO 8601 format with a time zone</p>
     * @param string $Interval <p>Time granularity: min, 5min, hour, and day</p>
     * @param array $MetricNames <p>List of metric names, such as l7Flow_flux, l7Flow_request, and l7Flow_bandwidth</p>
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

        if (array_key_exists("Interval",$param) and $param["Interval"] !== null) {
            $this->Interval = $param["Interval"];
        }

        if (array_key_exists("MetricNames",$param) and $param["MetricNames"] !== null) {
            $this->MetricNames = $param["MetricNames"];
        }
    }
}
