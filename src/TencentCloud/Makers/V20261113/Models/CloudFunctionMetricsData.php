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
 * Response body of cloud function and Agent time series metrics
 *
 * @method string getInterval() Obtain <p>Aggregation granularity: 5min, hour, and day.</p>
 * @method void setInterval(string $Interval) Set <p>Aggregation granularity: 5min, hour, and day.</p>
 * @method string getSite() Obtain <p>Site region: mainland or intl.</p>
 * @method void setSite(string $Site) Set <p>Site region: mainland or intl.</p>
 * @method string getProjectType() Obtain <p>Project type echo: cloud_function or agent. If not passed, the value is null.</p>
 * @method void setProjectType(string $ProjectType) Set <p>Project type echo: cloud_function or agent. If not passed, the value is null.</p>
 * @method CloudFunctionMetricsScope getScope() Obtain <p>Query scope</p>
 * @method void setScope(CloudFunctionMetricsScope $Scope) Set <p>Query scope</p>
 * @method integer getStartTime() Obtain <p>Aligned query start UTC timestamp in milliseconds</p>
 * @method void setStartTime(integer $StartTime) Set <p>Aligned query start UTC timestamp in milliseconds</p>
 * @method integer getEndTime() Obtain <p>Aligned query end UTC timestamp in milliseconds</p>
 * @method void setEndTime(integer $EndTime) Set <p>Aligned query end UTC timestamp in milliseconds</p>
 * @method CloudFunctionMetricsSeries getSeries() Obtain <p>Time series data of each metric</p>
 * @method void setSeries(CloudFunctionMetricsSeries $Series) Set <p>Time series data of each metric</p>
 */
class CloudFunctionMetricsData extends AbstractModel
{
    /**
     * @var string <p>Aggregation granularity: 5min, hour, and day.</p>
     */
    public $Interval;

    /**
     * @var string <p>Site region: mainland or intl.</p>
     */
    public $Site;

    /**
     * @var string <p>Project type echo: cloud_function or agent. If not passed, the value is null.</p>
     */
    public $ProjectType;

    /**
     * @var CloudFunctionMetricsScope <p>Query scope</p>
     */
    public $Scope;

    /**
     * @var integer <p>Aligned query start UTC timestamp in milliseconds</p>
     */
    public $StartTime;

    /**
     * @var integer <p>Aligned query end UTC timestamp in milliseconds</p>
     */
    public $EndTime;

    /**
     * @var CloudFunctionMetricsSeries <p>Time series data of each metric</p>
     */
    public $Series;

    /**
     * @param string $Interval <p>Aggregation granularity: 5min, hour, and day.</p>
     * @param string $Site <p>Site region: mainland or intl.</p>
     * @param string $ProjectType <p>Project type echo: cloud_function or agent. If not passed, the value is null.</p>
     * @param CloudFunctionMetricsScope $Scope <p>Query scope</p>
     * @param integer $StartTime <p>Aligned query start UTC timestamp in milliseconds</p>
     * @param integer $EndTime <p>Aligned query end UTC timestamp in milliseconds</p>
     * @param CloudFunctionMetricsSeries $Series <p>Time series data of each metric</p>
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
        if (array_key_exists("Interval",$param) and $param["Interval"] !== null) {
            $this->Interval = $param["Interval"];
        }

        if (array_key_exists("Site",$param) and $param["Site"] !== null) {
            $this->Site = $param["Site"];
        }

        if (array_key_exists("ProjectType",$param) and $param["ProjectType"] !== null) {
            $this->ProjectType = $param["ProjectType"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = new CloudFunctionMetricsScope();
            $this->Scope->deserialize($param["Scope"]);
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Series",$param) and $param["Series"] !== null) {
            $this->Series = new CloudFunctionMetricsSeries();
            $this->Series->deserialize($param["Series"]);
        }
    }
}
