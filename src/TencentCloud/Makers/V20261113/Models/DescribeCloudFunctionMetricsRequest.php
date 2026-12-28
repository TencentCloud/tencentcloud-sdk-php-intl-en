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
 * DescribeCloudFunctionMetrics request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID.</p>
 * @method string getStartTime() Obtain <p>Start time in strict ISO 8601 format with an explicit time zone (Z or ±HH:mm).</p>
 * @method void setStartTime(string $StartTime) Set <p>Start time in strict ISO 8601 format with an explicit time zone (Z or ±HH:mm).</p>
 * @method string getEndTime() Obtain <p>End time in the same format as StartTime.</p>
 * @method void setEndTime(string $EndTime) Set <p>End time in the same format as StartTime.</p>
 * @method string getInterval() Obtain <p>Aggregation granularity: 5min (span ≤ 3 days), hour (≤ 8 days), day (≤ 32 days).</p>
 * @method void setInterval(string $Interval) Set <p>Aggregation granularity: 5min (span ≤ 3 days), hour (≤ 8 days), day (≤ 32 days).</p>
 * @method array getMetrics() Obtain <p>Non-empty metric list: request_count, duration, mem_usage, mem_duration, status_code, path_top, error_rate.</p>
 * @method void setMetrics(array $Metrics) Set <p>Non-empty metric list: request_count, duration, mem_usage, mem_duration, status_code, path_top, error_rate.</p>
 * @method string getProjectId() Obtain <p>Project ID. Filters by a single project.</p>
 * @method void setProjectId(string $ProjectId) Set <p>Project ID. Filters by a single project.</p>
 * @method string getProjectType() Obtain <p>Project type: cloud_function, agent.</p>
 * @method void setProjectType(string $ProjectType) Set <p>Project type: cloud_function, agent.</p>
 * @method string getEnv() Obtain <p>Deployment environment slug (case-sensitive): Production, Preview.</p>
 * @method void setEnv(string $Env) Set <p>Deployment environment slug (case-sensitive): Production, Preview.</p>
 */
class DescribeCloudFunctionMetricsRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Start time in strict ISO 8601 format with an explicit time zone (Z or ±HH:mm).</p>
     */
    public $StartTime;

    /**
     * @var string <p>End time in the same format as StartTime.</p>
     */
    public $EndTime;

    /**
     * @var string <p>Aggregation granularity: 5min (span ≤ 3 days), hour (≤ 8 days), day (≤ 32 days).</p>
     */
    public $Interval;

    /**
     * @var array <p>Non-empty metric list: request_count, duration, mem_usage, mem_duration, status_code, path_top, error_rate.</p>
     */
    public $Metrics;

    /**
     * @var string <p>Project ID. Filters by a single project.</p>
     */
    public $ProjectId;

    /**
     * @var string <p>Project type: cloud_function, agent.</p>
     */
    public $ProjectType;

    /**
     * @var string <p>Deployment environment slug (case-sensitive): Production, Preview.</p>
     */
    public $Env;

    /**
     * @param string $ZoneId <p>Makers site ID.</p>
     * @param string $StartTime <p>Start time in strict ISO 8601 format with an explicit time zone (Z or ±HH:mm).</p>
     * @param string $EndTime <p>End time in the same format as StartTime.</p>
     * @param string $Interval <p>Aggregation granularity: 5min (span ≤ 3 days), hour (≤ 8 days), day (≤ 32 days).</p>
     * @param array $Metrics <p>Non-empty metric list: request_count, duration, mem_usage, mem_duration, status_code, path_top, error_rate.</p>
     * @param string $ProjectId <p>Project ID. Filters by a single project.</p>
     * @param string $ProjectType <p>Project type: cloud_function, agent.</p>
     * @param string $Env <p>Deployment environment slug (case-sensitive): Production, Preview.</p>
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

        if (array_key_exists("Metrics",$param) and $param["Metrics"] !== null) {
            $this->Metrics = $param["Metrics"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("ProjectType",$param) and $param["ProjectType"] !== null) {
            $this->ProjectType = $param["ProjectType"];
        }

        if (array_key_exists("Env",$param) and $param["Env"] !== null) {
            $this->Env = $param["Env"];
        }
    }
}
