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
 * UpdateAutoSnapshotPolicy request structure.
 *
 * @method string getAutoSnapshotPolicyId() Obtain ID of the snapshot policy to unbind, which can be obtained through [DescribeAutoSnapshotPolicies](https://www.tencentcloud.com/document/api/582/80208?from_cn_redirect=1).
 * @method void setAutoSnapshotPolicyId(string $AutoSnapshotPolicyId) Set ID of the snapshot policy to unbind, which can be obtained through [DescribeAutoSnapshotPolicies](https://www.tencentcloud.com/document/api/582/80208?from_cn_redirect=1).
 * @method string getPolicyName() Obtain Snapshot policy name, up to 64 characters.
 * @method void setPolicyName(string $PolicyName) Set Snapshot policy name, up to 64 characters.
 * @method string getDayOfWeek() Obtain Scheduled snapshot backup by day of the week. 1 indicates Monday and 7 indicates Sunday. Choose one among this parameter, DayOfMonth, and IntervalDays.
 * @method void setDayOfWeek(string $DayOfWeek) Set Scheduled snapshot backup by day of the week. 1 indicates Monday and 7 indicates Sunday. Choose one among this parameter, DayOfMonth, and IntervalDays.
 * @method string getHour() Obtain Hour for scheduled snapshot backups
 * @method void setHour(string $Hour) Set Hour for scheduled snapshot backups
 * @method integer getAliveDays() Obtain Snapshot retention period in days.
 * @method void setAliveDays(integer $AliveDays) Set Snapshot retention period in days.
 * @method integer getIsActivated() Obtain Whether the scheduled snapshot feature is activated. 1 indicates activated; 0 indicates not activated.
 * @method void setIsActivated(integer $IsActivated) Set Whether the scheduled snapshot feature is activated. 1 indicates activated; 0 indicates not activated.
 * @method string getDayOfMonth() Obtain Day of the month for scheduled snapshot creation. Choose one among this parameter, DayOfWeek, and IntervalDays.
 * @method void setDayOfMonth(string $DayOfMonth) Set Day of the month for scheduled snapshot creation. Choose one among this parameter, DayOfWeek, and IntervalDays.
 * @method integer getIntervalDays() Obtain Interval in days for scheduled snapshots. Choose one among this parameter, DayOfWeek, and DayOfMonth.
 * @method void setIntervalDays(integer $IntervalDays) Set Interval in days for scheduled snapshots. Choose one among this parameter, DayOfWeek, and DayOfMonth.
 */
class UpdateAutoSnapshotPolicyRequest extends AbstractModel
{
    /**
     * @var string ID of the snapshot policy to unbind, which can be obtained through [DescribeAutoSnapshotPolicies](https://www.tencentcloud.com/document/api/582/80208?from_cn_redirect=1).
     */
    public $AutoSnapshotPolicyId;

    /**
     * @var string Snapshot policy name, up to 64 characters.
     */
    public $PolicyName;

    /**
     * @var string Scheduled snapshot backup by day of the week. 1 indicates Monday and 7 indicates Sunday. Choose one among this parameter, DayOfMonth, and IntervalDays.
     */
    public $DayOfWeek;

    /**
     * @var string Hour for scheduled snapshot backups
     */
    public $Hour;

    /**
     * @var integer Snapshot retention period in days.
     */
    public $AliveDays;

    /**
     * @var integer Whether the scheduled snapshot feature is activated. 1 indicates activated; 0 indicates not activated.
     */
    public $IsActivated;

    /**
     * @var string Day of the month for scheduled snapshot creation. Choose one among this parameter, DayOfWeek, and IntervalDays.
     */
    public $DayOfMonth;

    /**
     * @var integer Interval in days for scheduled snapshots. Choose one among this parameter, DayOfWeek, and DayOfMonth.
     */
    public $IntervalDays;

    /**
     * @param string $AutoSnapshotPolicyId ID of the snapshot policy to unbind, which can be obtained through [DescribeAutoSnapshotPolicies](https://www.tencentcloud.com/document/api/582/80208?from_cn_redirect=1).
     * @param string $PolicyName Snapshot policy name, up to 64 characters.
     * @param string $DayOfWeek Scheduled snapshot backup by day of the week. 1 indicates Monday and 7 indicates Sunday. Choose one among this parameter, DayOfMonth, and IntervalDays.
     * @param string $Hour Hour for scheduled snapshot backups
     * @param integer $AliveDays Snapshot retention period in days.
     * @param integer $IsActivated Whether the scheduled snapshot feature is activated. 1 indicates activated; 0 indicates not activated.
     * @param string $DayOfMonth Day of the month for scheduled snapshot creation. Choose one among this parameter, DayOfWeek, and IntervalDays.
     * @param integer $IntervalDays Interval in days for scheduled snapshots. Choose one among this parameter, DayOfWeek, and DayOfMonth.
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
        if (array_key_exists("AutoSnapshotPolicyId",$param) and $param["AutoSnapshotPolicyId"] !== null) {
            $this->AutoSnapshotPolicyId = $param["AutoSnapshotPolicyId"];
        }

        if (array_key_exists("PolicyName",$param) and $param["PolicyName"] !== null) {
            $this->PolicyName = $param["PolicyName"];
        }

        if (array_key_exists("DayOfWeek",$param) and $param["DayOfWeek"] !== null) {
            $this->DayOfWeek = $param["DayOfWeek"];
        }

        if (array_key_exists("Hour",$param) and $param["Hour"] !== null) {
            $this->Hour = $param["Hour"];
        }

        if (array_key_exists("AliveDays",$param) and $param["AliveDays"] !== null) {
            $this->AliveDays = $param["AliveDays"];
        }

        if (array_key_exists("IsActivated",$param) and $param["IsActivated"] !== null) {
            $this->IsActivated = $param["IsActivated"];
        }

        if (array_key_exists("DayOfMonth",$param) and $param["DayOfMonth"] !== null) {
            $this->DayOfMonth = $param["DayOfMonth"];
        }

        if (array_key_exists("IntervalDays",$param) and $param["IntervalDays"] !== null) {
            $this->IntervalDays = $param["IntervalDays"];
        }
    }
}
