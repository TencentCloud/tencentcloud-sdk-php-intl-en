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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateAutoSnapshotPolicy request structure.
 *
 * @method string getHour() Obtain Snapshot repeat time point, 0-23, in hours.
 * @method void setHour(string $Hour) Set Snapshot repeat time point, 0-23, in hours.
 * @method string getPolicyName() Obtain Policy name. It supports up to 64 characters and can only include Chinese characters, letters, digits, underscores (_), or hyphens (-).
 * @method void setPolicyName(string $PolicyName) Set Policy name. It supports up to 64 characters and can only include Chinese characters, letters, digits, underscores (_), or hyphens (-).
 * @method string getDayOfWeek() Obtain Snapshot repeat day, from Monday to Sunday. 1 indicates Monday and 7 indicates Sunday. Choose one among this parameter, DayOfMonth, and IntervalDays.
 * @method void setDayOfWeek(string $DayOfWeek) Set Snapshot repeat day, from Monday to Sunday. 1 indicates Monday and 7 indicates Sunday. Choose one among this parameter, DayOfMonth, and IntervalDays.
 * @method integer getAliveDays() Obtain Snapshot retention period in days. Default value: 0, which indicates permanent retention.
 * @method void setAliveDays(integer $AliveDays) Set Snapshot retention period in days. Default value: 0, which indicates permanent retention.
 * @method string getDayOfMonth() Obtain Snapshot repeats monthly. Select a day from 1 to 31, and a snapshot will be automatically created on that day each month. For example, 1 indicates the 1st day. Choose one among this parameter, DayOfWeek, and IntervalDays.
 * @method void setDayOfMonth(string $DayOfMonth) Set Snapshot repeats monthly. Select a day from 1 to 31, and a snapshot will be automatically created on that day each month. For example, 1 indicates the 1st day. Choose one among this parameter, DayOfWeek, and IntervalDays.
 * @method integer getIntervalDays() Obtain Interval in days. Choose one among this parameter, DayOfWeek, and DayOfMonth.
 * @method void setIntervalDays(integer $IntervalDays) Set Interval in days. Choose one among this parameter, DayOfWeek, and DayOfMonth.
 * @method array getResourceTags() Obtain Snapshot policy tag
 * @method void setResourceTags(array $ResourceTags) Set Snapshot policy tag
 */
class CreateAutoSnapshotPolicyRequest extends AbstractModel
{
    /**
     * @var string Snapshot repeat time point, 0-23, in hours.
     */
    public $Hour;

    /**
     * @var string Policy name. It supports up to 64 characters and can only include Chinese characters, letters, digits, underscores (_), or hyphens (-).
     */
    public $PolicyName;

    /**
     * @var string Snapshot repeat day, from Monday to Sunday. 1 indicates Monday and 7 indicates Sunday. Choose one among this parameter, DayOfMonth, and IntervalDays.
     */
    public $DayOfWeek;

    /**
     * @var integer Snapshot retention period in days. Default value: 0, which indicates permanent retention.
     */
    public $AliveDays;

    /**
     * @var string Snapshot repeats monthly. Select a day from 1 to 31, and a snapshot will be automatically created on that day each month. For example, 1 indicates the 1st day. Choose one among this parameter, DayOfWeek, and IntervalDays.
     */
    public $DayOfMonth;

    /**
     * @var integer Interval in days. Choose one among this parameter, DayOfWeek, and DayOfMonth.
     */
    public $IntervalDays;

    /**
     * @var array Snapshot policy tag
     */
    public $ResourceTags;

    /**
     * @param string $Hour Snapshot repeat time point, 0-23, in hours.
     * @param string $PolicyName Policy name. It supports up to 64 characters and can only include Chinese characters, letters, digits, underscores (_), or hyphens (-).
     * @param string $DayOfWeek Snapshot repeat day, from Monday to Sunday. 1 indicates Monday and 7 indicates Sunday. Choose one among this parameter, DayOfMonth, and IntervalDays.
     * @param integer $AliveDays Snapshot retention period in days. Default value: 0, which indicates permanent retention.
     * @param string $DayOfMonth Snapshot repeats monthly. Select a day from 1 to 31, and a snapshot will be automatically created on that day each month. For example, 1 indicates the 1st day. Choose one among this parameter, DayOfWeek, and IntervalDays.
     * @param integer $IntervalDays Interval in days. Choose one among this parameter, DayOfWeek, and DayOfMonth.
     * @param array $ResourceTags Snapshot policy tag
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
        if (array_key_exists("Hour",$param) and $param["Hour"] !== null) {
            $this->Hour = $param["Hour"];
        }

        if (array_key_exists("PolicyName",$param) and $param["PolicyName"] !== null) {
            $this->PolicyName = $param["PolicyName"];
        }

        if (array_key_exists("DayOfWeek",$param) and $param["DayOfWeek"] !== null) {
            $this->DayOfWeek = $param["DayOfWeek"];
        }

        if (array_key_exists("AliveDays",$param) and $param["AliveDays"] !== null) {
            $this->AliveDays = $param["AliveDays"];
        }

        if (array_key_exists("DayOfMonth",$param) and $param["DayOfMonth"] !== null) {
            $this->DayOfMonth = $param["DayOfMonth"];
        }

        if (array_key_exists("IntervalDays",$param) and $param["IntervalDays"] !== null) {
            $this->IntervalDays = $param["IntervalDays"];
        }

        if (array_key_exists("ResourceTags",$param) and $param["ResourceTags"] !== null) {
            $this->ResourceTags = [];
            foreach ($param["ResourceTags"] as $key => $value){
                $obj = new TagInfo();
                $obj->deserialize($value);
                array_push($this->ResourceTags, $obj);
            }
        }
    }
}
