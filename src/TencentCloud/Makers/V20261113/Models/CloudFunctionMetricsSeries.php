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
 * Time series collection of cloud function and Agent metrics (returned as needed based on the Metrics parameter)
 *
 * @method array getRequestCount() Obtain <p>Invocation count time series</p>
 * @method void setRequestCount(array $RequestCount) Set <p>Invocation count time series</p>
 * @method array getDuration() Obtain <p>Execution duration (ms) time series</p>
 * @method void setDuration(array $Duration) Set <p>Execution duration (ms) time series</p>
 * @method array getMemUsage() Obtain <p>Memory usage time series</p>
 * @method void setMemUsage(array $MemUsage) Set <p>Memory usage time series</p>
 * @method array getMemDuration() Obtain <p>Resource usage time series</p>
 * @method void setMemDuration(array $MemDuration) Set <p>Resource usage time series</p>
 * @method array getStatusCode() Obtain <p>Status code distribution time series</p>
 * @method void setStatusCode(array $StatusCode) Set <p>Status code distribution time series</p>
 * @method array getPathTop() Obtain <p>Top list of request paths</p>
 * @method void setPathTop(array $PathTop) Set <p>Top list of request paths</p>
 * @method array getErrorRate() Obtain <p>Error rate time series</p>
 * @method void setErrorRate(array $ErrorRate) Set <p>Error rate time series</p>
 */
class CloudFunctionMetricsSeries extends AbstractModel
{
    /**
     * @var array <p>Invocation count time series</p>
     */
    public $RequestCount;

    /**
     * @var array <p>Execution duration (ms) time series</p>
     */
    public $Duration;

    /**
     * @var array <p>Memory usage time series</p>
     */
    public $MemUsage;

    /**
     * @var array <p>Resource usage time series</p>
     */
    public $MemDuration;

    /**
     * @var array <p>Status code distribution time series</p>
     */
    public $StatusCode;

    /**
     * @var array <p>Top list of request paths</p>
     */
    public $PathTop;

    /**
     * @var array <p>Error rate time series</p>
     */
    public $ErrorRate;

    /**
     * @param array $RequestCount <p>Invocation count time series</p>
     * @param array $Duration <p>Execution duration (ms) time series</p>
     * @param array $MemUsage <p>Memory usage time series</p>
     * @param array $MemDuration <p>Resource usage time series</p>
     * @param array $StatusCode <p>Status code distribution time series</p>
     * @param array $PathTop <p>Top list of request paths</p>
     * @param array $ErrorRate <p>Error rate time series</p>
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
        if (array_key_exists("RequestCount",$param) and $param["RequestCount"] !== null) {
            $this->RequestCount = [];
            foreach ($param["RequestCount"] as $key => $value){
                $obj = new CloudFunctionRequestCountPoint();
                $obj->deserialize($value);
                array_push($this->RequestCount, $obj);
            }
        }

        if (array_key_exists("Duration",$param) and $param["Duration"] !== null) {
            $this->Duration = [];
            foreach ($param["Duration"] as $key => $value){
                $obj = new CloudFunctionMaxAvgPoint();
                $obj->deserialize($value);
                array_push($this->Duration, $obj);
            }
        }

        if (array_key_exists("MemUsage",$param) and $param["MemUsage"] !== null) {
            $this->MemUsage = [];
            foreach ($param["MemUsage"] as $key => $value){
                $obj = new CloudFunctionMaxAvgPoint();
                $obj->deserialize($value);
                array_push($this->MemUsage, $obj);
            }
        }

        if (array_key_exists("MemDuration",$param) and $param["MemDuration"] !== null) {
            $this->MemDuration = [];
            foreach ($param["MemDuration"] as $key => $value){
                $obj = new CloudFunctionMemDurationPoint();
                $obj->deserialize($value);
                array_push($this->MemDuration, $obj);
            }
        }

        if (array_key_exists("StatusCode",$param) and $param["StatusCode"] !== null) {
            $this->StatusCode = [];
            foreach ($param["StatusCode"] as $key => $value){
                $obj = new CloudFunctionStatusCodePoint();
                $obj->deserialize($value);
                array_push($this->StatusCode, $obj);
            }
        }

        if (array_key_exists("PathTop",$param) and $param["PathTop"] !== null) {
            $this->PathTop = [];
            foreach ($param["PathTop"] as $key => $value){
                $obj = new CloudFunctionPathTopItem();
                $obj->deserialize($value);
                array_push($this->PathTop, $obj);
            }
        }

        if (array_key_exists("ErrorRate",$param) and $param["ErrorRate"] !== null) {
            $this->ErrorRate = [];
            foreach ($param["ErrorRate"] as $key => $value){
                $obj = new CloudFunctionErrorRatePoint();
                $obj->deserialize($value);
                array_push($this->ErrorRate, $obj);
            }
        }
    }
}
