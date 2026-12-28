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
 * Time series points of cloud function and Agent error rates
 *
 * @method integer getTs() Obtain <p>Bucket start time, UTC timestamp in milliseconds</p>
 * @method void setTs(integer $Ts) Set <p>Bucket start time, UTC timestamp in milliseconds</p>
 * @method integer getErrorCount() Obtain <p>Number of failed requests</p>
 * @method void setErrorCount(integer $ErrorCount) Set <p>Number of failed requests</p>
 * @method integer getTotalCount() Obtain <p>Total number of requests</p>
 * @method void setTotalCount(integer $TotalCount) Set <p>Total number of requests</p>
 * @method float getErrorRate() Obtain <p>Error rate (0–1)</p>
 * @method void setErrorRate(float $ErrorRate) Set <p>Error rate (0–1)</p>
 */
class CloudFunctionErrorRatePoint extends AbstractModel
{
    /**
     * @var integer <p>Bucket start time, UTC timestamp in milliseconds</p>
     */
    public $Ts;

    /**
     * @var integer <p>Number of failed requests</p>
     */
    public $ErrorCount;

    /**
     * @var integer <p>Total number of requests</p>
     */
    public $TotalCount;

    /**
     * @var float <p>Error rate (0–1)</p>
     */
    public $ErrorRate;

    /**
     * @param integer $Ts <p>Bucket start time, UTC timestamp in milliseconds</p>
     * @param integer $ErrorCount <p>Number of failed requests</p>
     * @param integer $TotalCount <p>Total number of requests</p>
     * @param float $ErrorRate <p>Error rate (0–1)</p>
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
        if (array_key_exists("Ts",$param) and $param["Ts"] !== null) {
            $this->Ts = $param["Ts"];
        }

        if (array_key_exists("ErrorCount",$param) and $param["ErrorCount"] !== null) {
            $this->ErrorCount = $param["ErrorCount"];
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("ErrorRate",$param) and $param["ErrorRate"] !== null) {
            $this->ErrorRate = $param["ErrorRate"];
        }
    }
}
