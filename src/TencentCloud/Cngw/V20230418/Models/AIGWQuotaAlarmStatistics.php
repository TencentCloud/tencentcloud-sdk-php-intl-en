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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Number of consumer quota rules in warning state under the gateway.
 *
 * @method integer getExceededCount() Obtain <p>Number of overages.</p>
 * @method void setExceededCount(integer $ExceededCount) Set <p>Number of overages.</p>
 * @method integer getNearLimitCount() Obtain <p>Number of near-limit items.</p>
 * @method void setNearLimitCount(integer $NearLimitCount) Set <p>Number of near-limit items.</p>
 * @method integer getWarningCount() Obtain <p>Number of warnings.</p>
 * @method void setWarningCount(integer $WarningCount) Set <p>Number of warnings.</p>
 * @method integer getTotalAlarmCount() Obtain <p>Total number of warnings.</p>
 * @method void setTotalAlarmCount(integer $TotalAlarmCount) Set <p>Total number of warnings.</p>
 */
class AIGWQuotaAlarmStatistics extends AbstractModel
{
    /**
     * @var integer <p>Number of overages.</p>
     */
    public $ExceededCount;

    /**
     * @var integer <p>Number of near-limit items.</p>
     */
    public $NearLimitCount;

    /**
     * @var integer <p>Number of warnings.</p>
     */
    public $WarningCount;

    /**
     * @var integer <p>Total number of warnings.</p>
     */
    public $TotalAlarmCount;

    /**
     * @param integer $ExceededCount <p>Number of overages.</p>
     * @param integer $NearLimitCount <p>Number of near-limit items.</p>
     * @param integer $WarningCount <p>Number of warnings.</p>
     * @param integer $TotalAlarmCount <p>Total number of warnings.</p>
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
        if (array_key_exists("ExceededCount",$param) and $param["ExceededCount"] !== null) {
            $this->ExceededCount = $param["ExceededCount"];
        }

        if (array_key_exists("NearLimitCount",$param) and $param["NearLimitCount"] !== null) {
            $this->NearLimitCount = $param["NearLimitCount"];
        }

        if (array_key_exists("WarningCount",$param) and $param["WarningCount"] !== null) {
            $this->WarningCount = $param["WarningCount"];
        }

        if (array_key_exists("TotalAlarmCount",$param) and $param["TotalAlarmCount"] !== null) {
            $this->TotalAlarmCount = $param["TotalAlarmCount"];
        }
    }
}
