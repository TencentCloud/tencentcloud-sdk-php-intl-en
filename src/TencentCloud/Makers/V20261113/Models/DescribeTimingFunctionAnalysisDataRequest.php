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
 * DescribeTimingFunctionAnalysisData request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method string getStartTime() Obtain <p>Start time in ISO 8601 format with a time zone.</p>
 * @method void setStartTime(string $StartTime) Set <p>Start time in ISO 8601 format with a time zone.</p>
 * @method string getEndTime() Obtain <p>End time in ISO 8601 format with a time zone.</p>
 * @method void setEndTime(string $EndTime) Set <p>End time in ISO 8601 format with a time zone.</p>
 * @method string getInterval() Obtain <p>Time granularity: min, 5min, hour, and day.</p>
 * @method void setInterval(string $Interval) Set <p>Time granularity: min, 5min, hour, and day.</p>
 * @method array getMetricNames() Obtain <p>List of metric names: function_requestCount, function_cpuCostTime, function_wallClockTime, and p50/p90/p99 percentile metrics.</p>
 * @method void setMetricNames(array $MetricNames) Set <p>List of metric names: function_requestCount, function_cpuCostTime, function_wallClockTime, and p50/p90/p99 percentile metrics.</p>
 * @method array getFilters() Obtain <p>List of filter conditions</p>
 * @method void setFilters(array $Filters) Set <p>List of filter conditions</p>
 * @method string getArea() Obtain <p>Statistical region: global, mainland, and overseas.</p>
 * @method void setArea(string $Area) Set <p>Statistical region: global, mainland, and overseas.</p>
 * @method string getProjectId() Obtain <p>Project ID</p>
 * @method void setProjectId(string $ProjectId) Set <p>Project ID</p>
 * @method string getEnv() Obtain <p>Deployment environment slug</p>
 * @method void setEnv(string $Env) Set <p>Deployment environment slug</p>
 * @method array getHosts() Obtain <p>List of specified domain names</p>
 * @method void setHosts(array $Hosts) Set <p>List of specified domain names</p>
 */
class DescribeTimingFunctionAnalysisDataRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Start time in ISO 8601 format with a time zone.</p>
     */
    public $StartTime;

    /**
     * @var string <p>End time in ISO 8601 format with a time zone.</p>
     */
    public $EndTime;

    /**
     * @var string <p>Time granularity: min, 5min, hour, and day.</p>
     */
    public $Interval;

    /**
     * @var array <p>List of metric names: function_requestCount, function_cpuCostTime, function_wallClockTime, and p50/p90/p99 percentile metrics.</p>
     */
    public $MetricNames;

    /**
     * @var array <p>List of filter conditions</p>
     */
    public $Filters;

    /**
     * @var string <p>Statistical region: global, mainland, and overseas.</p>
     */
    public $Area;

    /**
     * @var string <p>Project ID</p>
     */
    public $ProjectId;

    /**
     * @var string <p>Deployment environment slug</p>
     */
    public $Env;

    /**
     * @var array <p>List of specified domain names</p>
     */
    public $Hosts;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param string $StartTime <p>Start time in ISO 8601 format with a time zone.</p>
     * @param string $EndTime <p>End time in ISO 8601 format with a time zone.</p>
     * @param string $Interval <p>Time granularity: min, 5min, hour, and day.</p>
     * @param array $MetricNames <p>List of metric names: function_requestCount, function_cpuCostTime, function_wallClockTime, and p50/p90/p99 percentile metrics.</p>
     * @param array $Filters <p>List of filter conditions</p>
     * @param string $Area <p>Statistical region: global, mainland, and overseas.</p>
     * @param string $ProjectId <p>Project ID</p>
     * @param string $Env <p>Deployment environment slug</p>
     * @param array $Hosts <p>List of specified domain names</p>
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

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new AnalysisFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Area",$param) and $param["Area"] !== null) {
            $this->Area = $param["Area"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("Env",$param) and $param["Env"] !== null) {
            $this->Env = $param["Env"];
        }

        if (array_key_exists("Hosts",$param) and $param["Hosts"] !== null) {
            $this->Hosts = $param["Hosts"];
        }
    }
}
