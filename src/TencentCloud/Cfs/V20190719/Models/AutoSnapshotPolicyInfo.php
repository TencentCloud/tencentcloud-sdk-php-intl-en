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
 * Snapshot policy information
 *
 * @method string getAutoSnapshotPolicyId() Obtain Snapshot policy ID
 * @method void setAutoSnapshotPolicyId(string $AutoSnapshotPolicyId) Set Snapshot policy ID
 * @method string getPolicyName() Obtain Snapshot policy name
 * @method void setPolicyName(string $PolicyName) Set Snapshot policy name
 * @method string getCreationTime() Obtain Snapshot policy creation time
 * @method void setCreationTime(string $CreationTime) Set Snapshot policy creation time
 * @method integer getFileSystemNums() Obtain Number of Associated File Systems
 * @method void setFileSystemNums(integer $FileSystemNums) Set Number of Associated File Systems
 * @method string getDayOfWeek() Obtain Day of the week for scheduled snapshot backups. This parameter is mutually exclusive with DayOfMonth and IntervalDays.
 * @method void setDayOfWeek(string $DayOfWeek) Set Day of the week for scheduled snapshot backups. This parameter is mutually exclusive with DayOfMonth and IntervalDays.
 * @method string getHour() Obtain Hour for scheduled snapshot backups
 * @method void setHour(string $Hour) Set Hour for scheduled snapshot backups
 * @method integer getIsActivated() Obtain Whether the scheduled snapshot feature is activated. 1 indicates activated; 0 indicates not activated.
 * @method void setIsActivated(integer $IsActivated) Set Whether the scheduled snapshot feature is activated. 1 indicates activated; 0 indicates not activated.
 * @method string getNextActiveTime() Obtain Next snapshot trigger time
 * @method void setNextActiveTime(string $NextActiveTime) Set Next snapshot trigger time
 * @method string getStatus() Obtain Snapshot policy status. available indicates that the snapshot policy is in a normal state. This is the only status.
 * @method void setStatus(string $Status) Set Snapshot policy status. available indicates that the snapshot policy is in a normal state. This is the only status.
 * @method integer getAppId() Obtain Account ID.
 * @method void setAppId(integer $AppId) Set Account ID.
 * @method integer getAliveDays() Obtain Retention period.
 * @method void setAliveDays(integer $AliveDays) Set Retention period.
 * @method string getRegionName() Obtain Region.
 * @method void setRegionName(string $RegionName) Set Region.
 * @method array getFileSystems() Obtain File System Information
 * @method void setFileSystems(array $FileSystems) Set File System Information
 * @method string getDayOfMonth() Obtain Day of the month for scheduled snapshot backups. This parameter is mutually exclusive with DayOfWeek and IntervalDays.
 * @method void setDayOfMonth(string $DayOfMonth) Set Day of the month for scheduled snapshot backups. This parameter is mutually exclusive with DayOfWeek and IntervalDays.
 * @method integer getIntervalDays() Obtain Interval in days for scheduled snapshots. The parameter range is 1-365 days. This parameter is mutually exclusive with DayOfMonth and DayOfWeek.
 * @method void setIntervalDays(integer $IntervalDays) Set Interval in days for scheduled snapshots. The parameter range is 1-365 days. This parameter is mutually exclusive with DayOfMonth and DayOfWeek.
 * @method integer getCrossRegionsAliveDays() Obtain Retention period of cross-region snapshot replication, in days.
 * @method void setCrossRegionsAliveDays(integer $CrossRegionsAliveDays) Set Retention period of cross-region snapshot replication, in days.
 * @method array getTags() Obtain Snapshot policy tag
 * @method void setTags(array $Tags) Set Snapshot policy tag
 */
class AutoSnapshotPolicyInfo extends AbstractModel
{
    /**
     * @var string Snapshot policy ID
     */
    public $AutoSnapshotPolicyId;

    /**
     * @var string Snapshot policy name
     */
    public $PolicyName;

    /**
     * @var string Snapshot policy creation time
     */
    public $CreationTime;

    /**
     * @var integer Number of Associated File Systems
     */
    public $FileSystemNums;

    /**
     * @var string Day of the week for scheduled snapshot backups. This parameter is mutually exclusive with DayOfMonth and IntervalDays.
     */
    public $DayOfWeek;

    /**
     * @var string Hour for scheduled snapshot backups
     */
    public $Hour;

    /**
     * @var integer Whether the scheduled snapshot feature is activated. 1 indicates activated; 0 indicates not activated.
     */
    public $IsActivated;

    /**
     * @var string Next snapshot trigger time
     */
    public $NextActiveTime;

    /**
     * @var string Snapshot policy status. available indicates that the snapshot policy is in a normal state. This is the only status.
     */
    public $Status;

    /**
     * @var integer Account ID.
     */
    public $AppId;

    /**
     * @var integer Retention period.
     */
    public $AliveDays;

    /**
     * @var string Region.
     */
    public $RegionName;

    /**
     * @var array File System Information
     */
    public $FileSystems;

    /**
     * @var string Day of the month for scheduled snapshot backups. This parameter is mutually exclusive with DayOfWeek and IntervalDays.
     */
    public $DayOfMonth;

    /**
     * @var integer Interval in days for scheduled snapshots. The parameter range is 1-365 days. This parameter is mutually exclusive with DayOfMonth and DayOfWeek.
     */
    public $IntervalDays;

    /**
     * @var integer Retention period of cross-region snapshot replication, in days.
     */
    public $CrossRegionsAliveDays;

    /**
     * @var array Snapshot policy tag
     */
    public $Tags;

    /**
     * @param string $AutoSnapshotPolicyId Snapshot policy ID
     * @param string $PolicyName Snapshot policy name
     * @param string $CreationTime Snapshot policy creation time
     * @param integer $FileSystemNums Number of Associated File Systems
     * @param string $DayOfWeek Day of the week for scheduled snapshot backups. This parameter is mutually exclusive with DayOfMonth and IntervalDays.
     * @param string $Hour Hour for scheduled snapshot backups
     * @param integer $IsActivated Whether the scheduled snapshot feature is activated. 1 indicates activated; 0 indicates not activated.
     * @param string $NextActiveTime Next snapshot trigger time
     * @param string $Status Snapshot policy status. available indicates that the snapshot policy is in a normal state. This is the only status.
     * @param integer $AppId Account ID.
     * @param integer $AliveDays Retention period.
     * @param string $RegionName Region.
     * @param array $FileSystems File System Information
     * @param string $DayOfMonth Day of the month for scheduled snapshot backups. This parameter is mutually exclusive with DayOfWeek and IntervalDays.
     * @param integer $IntervalDays Interval in days for scheduled snapshots. The parameter range is 1-365 days. This parameter is mutually exclusive with DayOfMonth and DayOfWeek.
     * @param integer $CrossRegionsAliveDays Retention period of cross-region snapshot replication, in days.
     * @param array $Tags Snapshot policy tag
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

        if (array_key_exists("CreationTime",$param) and $param["CreationTime"] !== null) {
            $this->CreationTime = $param["CreationTime"];
        }

        if (array_key_exists("FileSystemNums",$param) and $param["FileSystemNums"] !== null) {
            $this->FileSystemNums = $param["FileSystemNums"];
        }

        if (array_key_exists("DayOfWeek",$param) and $param["DayOfWeek"] !== null) {
            $this->DayOfWeek = $param["DayOfWeek"];
        }

        if (array_key_exists("Hour",$param) and $param["Hour"] !== null) {
            $this->Hour = $param["Hour"];
        }

        if (array_key_exists("IsActivated",$param) and $param["IsActivated"] !== null) {
            $this->IsActivated = $param["IsActivated"];
        }

        if (array_key_exists("NextActiveTime",$param) and $param["NextActiveTime"] !== null) {
            $this->NextActiveTime = $param["NextActiveTime"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("AliveDays",$param) and $param["AliveDays"] !== null) {
            $this->AliveDays = $param["AliveDays"];
        }

        if (array_key_exists("RegionName",$param) and $param["RegionName"] !== null) {
            $this->RegionName = $param["RegionName"];
        }

        if (array_key_exists("FileSystems",$param) and $param["FileSystems"] !== null) {
            $this->FileSystems = [];
            foreach ($param["FileSystems"] as $key => $value){
                $obj = new FileSystemByPolicy();
                $obj->deserialize($value);
                array_push($this->FileSystems, $obj);
            }
        }

        if (array_key_exists("DayOfMonth",$param) and $param["DayOfMonth"] !== null) {
            $this->DayOfMonth = $param["DayOfMonth"];
        }

        if (array_key_exists("IntervalDays",$param) and $param["IntervalDays"] !== null) {
            $this->IntervalDays = $param["IntervalDays"];
        }

        if (array_key_exists("CrossRegionsAliveDays",$param) and $param["CrossRegionsAliveDays"] !== null) {
            $this->CrossRegionsAliveDays = $param["CrossRegionsAliveDays"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
