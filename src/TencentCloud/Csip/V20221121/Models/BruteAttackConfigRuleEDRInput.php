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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Password cracking determining rule (input parameter)
 *
 * @method integer getTimeRange() Obtain <p>Judgment duration, in minutes. Value: 1, 5, 10, 15, 20, 30, 60. The value must be unique for each option.</p>
 * @method void setTimeRange(integer $TimeRange) Set <p>Judgment duration, in minutes. Value: 1, 5, 10, 15, 20, 30, 60. The value must be unique for each option.</p>
 * @method integer getLoginFailTimes() Obtain <p>Threshold, login failure (crack) count, above 0</p>
 * @method void setLoginFailTimes(integer $LoginFailTimes) Set <p>Threshold, login failure (crack) count, above 0</p>
 */
class BruteAttackConfigRuleEDRInput extends AbstractModel
{
    /**
     * @var integer <p>Judgment duration, in minutes. Value: 1, 5, 10, 15, 20, 30, 60. The value must be unique for each option.</p>
     */
    public $TimeRange;

    /**
     * @var integer <p>Threshold, login failure (crack) count, above 0</p>
     */
    public $LoginFailTimes;

    /**
     * @param integer $TimeRange <p>Judgment duration, in minutes. Value: 1, 5, 10, 15, 20, 30, 60. The value must be unique for each option.</p>
     * @param integer $LoginFailTimes <p>Threshold, login failure (crack) count, above 0</p>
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
        if (array_key_exists("TimeRange",$param) and $param["TimeRange"] !== null) {
            $this->TimeRange = $param["TimeRange"];
        }

        if (array_key_exists("LoginFailTimes",$param) and $param["LoginFailTimes"] !== null) {
            $this->LoginFailTimes = $param["LoginFailTimes"];
        }
    }
}
