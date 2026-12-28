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
 * Time series data points of resource usage for cloud functions and agents.
 *
 * @method integer getTs() Obtain <p>Bucket start time in UTC milliseconds timestamp.</p>
 * @method void setTs(integer $Ts) Set <p>Bucket start time in UTC milliseconds timestamp.</p>
 * @method float getSum() Obtain <p>Resource usage (MB·ms).</p>
 * @method void setSum(float $Sum) Set <p>Resource usage (MB·ms).</p>
 * @method float getGbSeconds() Obtain <p>Billing unit: GB·s.</p>
 * @method void setGbSeconds(float $GbSeconds) Set <p>Billing unit: GB·s.</p>
 */
class CloudFunctionMemDurationPoint extends AbstractModel
{
    /**
     * @var integer <p>Bucket start time in UTC milliseconds timestamp.</p>
     */
    public $Ts;

    /**
     * @var float <p>Resource usage (MB·ms).</p>
     */
    public $Sum;

    /**
     * @var float <p>Billing unit: GB·s.</p>
     */
    public $GbSeconds;

    /**
     * @param integer $Ts <p>Bucket start time in UTC milliseconds timestamp.</p>
     * @param float $Sum <p>Resource usage (MB·ms).</p>
     * @param float $GbSeconds <p>Billing unit: GB·s.</p>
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

        if (array_key_exists("Sum",$param) and $param["Sum"] !== null) {
            $this->Sum = $param["Sum"];
        }

        if (array_key_exists("GbSeconds",$param) and $param["GbSeconds"] !== null) {
            $this->GbSeconds = $param["GbSeconds"];
        }
    }
}
