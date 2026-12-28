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
 * Single-metric time series and summary statistics
 *
 * @method string getMetricName() Obtain <p>Metric name.</p>
 * @method void setMetricName(string $MetricName) Set <p>Metric name.</p>
 * @method float getSum() Obtain <p>Cumulative value over the interval.</p>
 * @method void setSum(float $Sum) Set <p>Cumulative value over the interval.</p>
 * @method float getMax() Obtain <p>Maximum value over the interval.</p>
 * @method void setMax(float $Max) Set <p>Maximum value over the interval.</p>
 * @method float getAvg() Obtain <p>Average value over the interval.</p>
 * @method void setAvg(float $Avg) Set <p>Average value over the interval.</p>
 * @method array getDetail() Obtain <p>Time series data points.</p>
 * @method void setDetail(array $Detail) Set <p>Time series data points.</p>
 */
class MetricTypeValue extends AbstractModel
{
    /**
     * @var string <p>Metric name.</p>
     */
    public $MetricName;

    /**
     * @var float <p>Cumulative value over the interval.</p>
     */
    public $Sum;

    /**
     * @var float <p>Maximum value over the interval.</p>
     */
    public $Max;

    /**
     * @var float <p>Average value over the interval.</p>
     */
    public $Avg;

    /**
     * @var array <p>Time series data points.</p>
     */
    public $Detail;

    /**
     * @param string $MetricName <p>Metric name.</p>
     * @param float $Sum <p>Cumulative value over the interval.</p>
     * @param float $Max <p>Maximum value over the interval.</p>
     * @param float $Avg <p>Average value over the interval.</p>
     * @param array $Detail <p>Time series data points.</p>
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
        if (array_key_exists("MetricName",$param) and $param["MetricName"] !== null) {
            $this->MetricName = $param["MetricName"];
        }

        if (array_key_exists("Sum",$param) and $param["Sum"] !== null) {
            $this->Sum = $param["Sum"];
        }

        if (array_key_exists("Max",$param) and $param["Max"] !== null) {
            $this->Max = $param["Max"];
        }

        if (array_key_exists("Avg",$param) and $param["Avg"] !== null) {
            $this->Avg = $param["Avg"];
        }

        if (array_key_exists("Detail",$param) and $param["Detail"] !== null) {
            $this->Detail = [];
            foreach ($param["Detail"] as $key => $value){
                $obj = new TimingDetail();
                $obj->deserialize($value);
                array_push($this->Detail, $obj);
            }
        }
    }
}
