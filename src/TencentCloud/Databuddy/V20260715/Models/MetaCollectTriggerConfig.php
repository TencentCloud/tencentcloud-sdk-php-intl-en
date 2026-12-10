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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Metadata collection scheduling configuration.
 *
 * @method string getCycleType() Obtain <p>Cycle type. Required. Valid values:</p><ul><li>ONE_TIME_CYCLE: one-time (not triggered periodically; it runs once immediately upon creation, and CrontabExpression is not specified)</li><li>HOUR_CYCLE: hourly, with CrontabExpression in the format of 0 30 * * * ?</li><li>DAY_CYCLE: daily, with CrontabExpression in the format of 0 0 2 * * ?</li><li>WEEK_CYCLE: weekly, with CrontabExpression in the format of 0 0 2 ? * MON,THU</li><li>MONTH_CYCLE: monthly, with CrontabExpression in the format of 0 0 2 1,15,L * ?</li></ul><p>Minute-level and year-level cycles are not supported. The minimum trigger interval is 1 hour.</p>
 * @method void setCycleType(string $CycleType) Set <p>Cycle type. Required. Valid values:</p><ul><li>ONE_TIME_CYCLE: one-time (not triggered periodically; it runs once immediately upon creation, and CrontabExpression is not specified)</li><li>HOUR_CYCLE: hourly, with CrontabExpression in the format of 0 30 * * * ?</li><li>DAY_CYCLE: daily, with CrontabExpression in the format of 0 0 2 * * ?</li><li>WEEK_CYCLE: weekly, with CrontabExpression in the format of 0 0 2 ? * MON,THU</li><li>MONTH_CYCLE: monthly, with CrontabExpression in the format of 0 0 2 1,15,L * ?</li></ul><p>Minute-level and year-level cycles are not supported. The minimum trigger interval is 1 hour.</p>
 * @method string getConfigMode() Obtain <p>Configuration method. Optional. Only COMMON (regular, with the cycle configured by CycleType) is supported. If not specified, COMMON is used by default.</p>
 * @method void setConfigMode(string $ConfigMode) Set <p>Configuration method. Optional. Only COMMON (regular, with the cycle configured by CycleType) is supported. If not specified, COMMON is used by default.</p>
 * @method string getCrontabExpression() Obtain <p>Cron expression (Quartz 6 fields: second minute hour day month week). Required when CycleType is not ONE_TIME_CYCLE. It must be consistent with CycleType and the details of Minute / Hour / WeekDays / MonthDays.</p>
 * @method void setCrontabExpression(string $CrontabExpression) Set <p>Cron expression (Quartz 6 fields: second minute hour day month week). Required when CycleType is not ONE_TIME_CYCLE. It must be consistent with CycleType and the details of Minute / Hour / WeekDays / MonthDays.</p>
 * @method string getSchedulerTimeZone() Obtain <p>Scheduling time zone (IANA time zone name). Optional, for example, Asia/Shanghai or UTC. If not specified, Asia/Shanghai is used by default.</p>
 * @method void setSchedulerTimeZone(string $SchedulerTimeZone) Set <p>Scheduling time zone (IANA time zone name). Optional, for example, Asia/Shanghai or UTC. If not specified, Asia/Shanghai is used by default.</p>
 * @method string getStartTime() Obtain <p>Start time when the schedule takes effect (timestamp in milliseconds). Optional. 0 indicates no limit.</p>
 * @method void setStartTime(string $StartTime) Set <p>Start time when the schedule takes effect (timestamp in milliseconds). Optional. 0 indicates no limit.</p>
 * @method string getEndTime() Obtain <p>End time when the schedule takes effect (timestamp in milliseconds). Optional. 0 indicates no limit. If not 0, it must be greater than StartTime.</p>
 * @method void setEndTime(string $EndTime) Set <p>End time when the schedule takes effect (timestamp in milliseconds). Optional. 0 indicates no limit. If not 0, it must be greater than StartTime.</p>
 * @method integer getMinute() Obtain <p>Cycle details - minute (0-59). Optional. Used for frontend display when CycleType is HOUR_CYCLE. It must be consistent with the minute field of CrontabExpression.</p>
 * @method void setMinute(integer $Minute) Set <p>Cycle details - minute (0-59). Optional. Used for frontend display when CycleType is HOUR_CYCLE. It must be consistent with the minute field of CrontabExpression.</p>
 * @method integer getHour() Obtain <p>Cycle details - hour (0-23). Optional. Used for frontend display when CycleType is DAY_CYCLE / WEEK_CYCLE / MONTH_CYCLE. It must be consistent with the hour field of CrontabExpression.</p>
 * @method void setHour(integer $Hour) Set <p>Cycle details - hour (0-23). Optional. Used for frontend display when CycleType is DAY_CYCLE / WEEK_CYCLE / MONTH_CYCLE. It must be consistent with the hour field of CrontabExpression.</p>
 * @method array getWeekDays() Obtain <p>Cycle details - day of week. Optional. Used for frontend display when CycleType is WEEK_CYCLE. Valid values: 1-7 (1=Monday ... 7=Sunday). It must be consistent with the week field of CrontabExpression.</p>
 * @method void setWeekDays(array $WeekDays) Set <p>Cycle details - day of week. Optional. Used for frontend display when CycleType is WEEK_CYCLE. Valid values: 1-7 (1=Monday ... 7=Sunday). It must be consistent with the week field of CrontabExpression.</p>
 * @method array getMonthDays() Obtain <p>Cycle details - day of month. Optional. Used for frontend display when CycleType is MONTH_CYCLE. Valid values: 1-31. -1 indicates the end of the month (L in Cron). It must be consistent with the day field of CrontabExpression.</p>
 * @method void setMonthDays(array $MonthDays) Set <p>Cycle details - day of month. Optional. Used for frontend display when CycleType is MONTH_CYCLE. Valid values: 1-31. -1 indicates the end of the month (L in Cron). It must be consistent with the day field of CrontabExpression.</p>
 */
class MetaCollectTriggerConfig extends AbstractModel
{
    /**
     * @var string <p>Cycle type. Required. Valid values:</p><ul><li>ONE_TIME_CYCLE: one-time (not triggered periodically; it runs once immediately upon creation, and CrontabExpression is not specified)</li><li>HOUR_CYCLE: hourly, with CrontabExpression in the format of 0 30 * * * ?</li><li>DAY_CYCLE: daily, with CrontabExpression in the format of 0 0 2 * * ?</li><li>WEEK_CYCLE: weekly, with CrontabExpression in the format of 0 0 2 ? * MON,THU</li><li>MONTH_CYCLE: monthly, with CrontabExpression in the format of 0 0 2 1,15,L * ?</li></ul><p>Minute-level and year-level cycles are not supported. The minimum trigger interval is 1 hour.</p>
     */
    public $CycleType;

    /**
     * @var string <p>Configuration method. Optional. Only COMMON (regular, with the cycle configured by CycleType) is supported. If not specified, COMMON is used by default.</p>
     */
    public $ConfigMode;

    /**
     * @var string <p>Cron expression (Quartz 6 fields: second minute hour day month week). Required when CycleType is not ONE_TIME_CYCLE. It must be consistent with CycleType and the details of Minute / Hour / WeekDays / MonthDays.</p>
     */
    public $CrontabExpression;

    /**
     * @var string <p>Scheduling time zone (IANA time zone name). Optional, for example, Asia/Shanghai or UTC. If not specified, Asia/Shanghai is used by default.</p>
     */
    public $SchedulerTimeZone;

    /**
     * @var string <p>Start time when the schedule takes effect (timestamp in milliseconds). Optional. 0 indicates no limit.</p>
     */
    public $StartTime;

    /**
     * @var string <p>End time when the schedule takes effect (timestamp in milliseconds). Optional. 0 indicates no limit. If not 0, it must be greater than StartTime.</p>
     */
    public $EndTime;

    /**
     * @var integer <p>Cycle details - minute (0-59). Optional. Used for frontend display when CycleType is HOUR_CYCLE. It must be consistent with the minute field of CrontabExpression.</p>
     */
    public $Minute;

    /**
     * @var integer <p>Cycle details - hour (0-23). Optional. Used for frontend display when CycleType is DAY_CYCLE / WEEK_CYCLE / MONTH_CYCLE. It must be consistent with the hour field of CrontabExpression.</p>
     */
    public $Hour;

    /**
     * @var array <p>Cycle details - day of week. Optional. Used for frontend display when CycleType is WEEK_CYCLE. Valid values: 1-7 (1=Monday ... 7=Sunday). It must be consistent with the week field of CrontabExpression.</p>
     */
    public $WeekDays;

    /**
     * @var array <p>Cycle details - day of month. Optional. Used for frontend display when CycleType is MONTH_CYCLE. Valid values: 1-31. -1 indicates the end of the month (L in Cron). It must be consistent with the day field of CrontabExpression.</p>
     */
    public $MonthDays;

    /**
     * @param string $CycleType <p>Cycle type. Required. Valid values:</p><ul><li>ONE_TIME_CYCLE: one-time (not triggered periodically; it runs once immediately upon creation, and CrontabExpression is not specified)</li><li>HOUR_CYCLE: hourly, with CrontabExpression in the format of 0 30 * * * ?</li><li>DAY_CYCLE: daily, with CrontabExpression in the format of 0 0 2 * * ?</li><li>WEEK_CYCLE: weekly, with CrontabExpression in the format of 0 0 2 ? * MON,THU</li><li>MONTH_CYCLE: monthly, with CrontabExpression in the format of 0 0 2 1,15,L * ?</li></ul><p>Minute-level and year-level cycles are not supported. The minimum trigger interval is 1 hour.</p>
     * @param string $ConfigMode <p>Configuration method. Optional. Only COMMON (regular, with the cycle configured by CycleType) is supported. If not specified, COMMON is used by default.</p>
     * @param string $CrontabExpression <p>Cron expression (Quartz 6 fields: second minute hour day month week). Required when CycleType is not ONE_TIME_CYCLE. It must be consistent with CycleType and the details of Minute / Hour / WeekDays / MonthDays.</p>
     * @param string $SchedulerTimeZone <p>Scheduling time zone (IANA time zone name). Optional, for example, Asia/Shanghai or UTC. If not specified, Asia/Shanghai is used by default.</p>
     * @param string $StartTime <p>Start time when the schedule takes effect (timestamp in milliseconds). Optional. 0 indicates no limit.</p>
     * @param string $EndTime <p>End time when the schedule takes effect (timestamp in milliseconds). Optional. 0 indicates no limit. If not 0, it must be greater than StartTime.</p>
     * @param integer $Minute <p>Cycle details - minute (0-59). Optional. Used for frontend display when CycleType is HOUR_CYCLE. It must be consistent with the minute field of CrontabExpression.</p>
     * @param integer $Hour <p>Cycle details - hour (0-23). Optional. Used for frontend display when CycleType is DAY_CYCLE / WEEK_CYCLE / MONTH_CYCLE. It must be consistent with the hour field of CrontabExpression.</p>
     * @param array $WeekDays <p>Cycle details - day of week. Optional. Used for frontend display when CycleType is WEEK_CYCLE. Valid values: 1-7 (1=Monday ... 7=Sunday). It must be consistent with the week field of CrontabExpression.</p>
     * @param array $MonthDays <p>Cycle details - day of month. Optional. Used for frontend display when CycleType is MONTH_CYCLE. Valid values: 1-31. -1 indicates the end of the month (L in Cron). It must be consistent with the day field of CrontabExpression.</p>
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
        if (array_key_exists("CycleType",$param) and $param["CycleType"] !== null) {
            $this->CycleType = $param["CycleType"];
        }

        if (array_key_exists("ConfigMode",$param) and $param["ConfigMode"] !== null) {
            $this->ConfigMode = $param["ConfigMode"];
        }

        if (array_key_exists("CrontabExpression",$param) and $param["CrontabExpression"] !== null) {
            $this->CrontabExpression = $param["CrontabExpression"];
        }

        if (array_key_exists("SchedulerTimeZone",$param) and $param["SchedulerTimeZone"] !== null) {
            $this->SchedulerTimeZone = $param["SchedulerTimeZone"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Minute",$param) and $param["Minute"] !== null) {
            $this->Minute = $param["Minute"];
        }

        if (array_key_exists("Hour",$param) and $param["Hour"] !== null) {
            $this->Hour = $param["Hour"];
        }

        if (array_key_exists("WeekDays",$param) and $param["WeekDays"] !== null) {
            $this->WeekDays = $param["WeekDays"];
        }

        if (array_key_exists("MonthDays",$param) and $param["MonthDays"] !== null) {
            $this->MonthDays = $param["MonthDays"];
        }
    }
}
