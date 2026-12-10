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
 * Time series point of maximum and average values for cloud functions and Agent
 *
 * @method integer getTs() Obtain <p>Bucket start UTC timestamp in milliseconds</p>
 * @method void setTs(integer $Ts) Set <p>Bucket start UTC timestamp in milliseconds</p>
 * @method float getMax() Obtain <p>Peak value in the interval</p>
 * @method void setMax(float $Max) Set <p>Peak value in the interval</p>
 * @method float getAvg() Obtain <p>Average value in the interval. If there is no invocation, the value is null.</p>
 * @method void setAvg(float $Avg) Set <p>Average value in the interval. If there is no invocation, the value is null.</p>
 */
class CloudFunctionMaxAvgPoint extends AbstractModel
{
    /**
     * @var integer <p>Bucket start UTC timestamp in milliseconds</p>
     */
    public $Ts;

    /**
     * @var float <p>Peak value in the interval</p>
     */
    public $Max;

    /**
     * @var float <p>Average value in the interval. If there is no invocation, the value is null.</p>
     */
    public $Avg;

    /**
     * @param integer $Ts <p>Bucket start UTC timestamp in milliseconds</p>
     * @param float $Max <p>Peak value in the interval</p>
     * @param float $Avg <p>Average value in the interval. If there is no invocation, the value is null.</p>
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

        if (array_key_exists("Max",$param) and $param["Max"] !== null) {
            $this->Max = $param["Max"];
        }

        if (array_key_exists("Avg",$param) and $param["Avg"] !== null) {
            $this->Avg = $param["Avg"];
        }
    }
}
