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
 * Single time window rule.
 *
 * @method string getName() Obtain <p>Time window rule name.</p>
 * @method void setName(string $Name) Set <p>Time window rule name.</p>
 * @method integer getPriority() Obtain <p>Time window rule priority. If not specified, the default value 100 is used.</p>
 * @method void setPriority(integer $Priority) Set <p>Time window rule priority. If not specified, the default value 100 is used.</p>
 * @method array getWeekdays() Obtain <p>List of days when the rule takes effect. 1 indicates Monday and 7 indicates Sunday.</p>
 * @method void setWeekdays(array $Weekdays) Set <p>List of days when the rule takes effect. 1 indicates Monday and 7 indicates Sunday.</p>
 * @method string getStartTime() Obtain <p>Rule start time, in the format of HH:mm.</p>
 * @method void setStartTime(string $StartTime) Set <p>Rule start time, in the format of HH:mm.</p>
 * @method string getEndTime() Obtain <p>Rule end time, in the format of HH:mm.</p>
 * @method void setEndTime(string $EndTime) Set <p>Rule end time, in the format of HH:mm.</p>
 * @method boolean getCurrentHit() Obtain <p>Read-only. Indicates whether the current time in the gateway time zone matches the rule. This field is ignored when passed in a request.</p>
 * @method void setCurrentHit(boolean $CurrentHit) Set <p>Read-only. Indicates whether the current time in the gateway time zone matches the rule. This field is ignored when passed in a request.</p>
 */
class AIGWTimeWindowRule extends AbstractModel
{
    /**
     * @var string <p>Time window rule name.</p>
     */
    public $Name;

    /**
     * @var integer <p>Time window rule priority. If not specified, the default value 100 is used.</p>
     */
    public $Priority;

    /**
     * @var array <p>List of days when the rule takes effect. 1 indicates Monday and 7 indicates Sunday.</p>
     */
    public $Weekdays;

    /**
     * @var string <p>Rule start time, in the format of HH:mm.</p>
     */
    public $StartTime;

    /**
     * @var string <p>Rule end time, in the format of HH:mm.</p>
     */
    public $EndTime;

    /**
     * @var boolean <p>Read-only. Indicates whether the current time in the gateway time zone matches the rule. This field is ignored when passed in a request.</p>
     */
    public $CurrentHit;

    /**
     * @param string $Name <p>Time window rule name.</p>
     * @param integer $Priority <p>Time window rule priority. If not specified, the default value 100 is used.</p>
     * @param array $Weekdays <p>List of days when the rule takes effect. 1 indicates Monday and 7 indicates Sunday.</p>
     * @param string $StartTime <p>Rule start time, in the format of HH:mm.</p>
     * @param string $EndTime <p>Rule end time, in the format of HH:mm.</p>
     * @param boolean $CurrentHit <p>Read-only. Indicates whether the current time in the gateway time zone matches the rule. This field is ignored when passed in a request.</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Priority",$param) and $param["Priority"] !== null) {
            $this->Priority = $param["Priority"];
        }

        if (array_key_exists("Weekdays",$param) and $param["Weekdays"] !== null) {
            $this->Weekdays = $param["Weekdays"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("CurrentHit",$param) and $param["CurrentHit"] !== null) {
            $this->CurrentHit = $param["CurrentHit"];
        }
    }
}
