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
 * Snapshot information
 *
 * @method string getCreationTime() Obtain <p>Snapshot creation time.</p>
 * @method void setCreationTime(string $CreationTime) Set <p>Snapshot creation time.</p>
 * @method string getSnapshotName() Obtain <p>Snapshot name.</p>
 * @method void setSnapshotName(string $SnapshotName) Set <p>Snapshot name.</p>
 * @method string getSnapshotId() Obtain <p>Snapshot ID.</p>
 * @method void setSnapshotId(string $SnapshotId) Set <p>Snapshot ID.</p>
 * @method string getStatus() Obtain <p>Snapshot status. creating: Creating; available: Running; deleting: Deleting; rollbacking-new: Creating a new file system; create-failed: Failed to create.</p>
 * @method void setStatus(string $Status) Set <p>Snapshot status. creating: Creating; available: Running; deleting: Deleting; rollbacking-new: Creating a new file system; create-failed: Failed to create.</p>
 * @method string getRegionName() Obtain <p>Region name.</p>
 * @method void setRegionName(string $RegionName) Set <p>Region name.</p>
 * @method string getFileSystemId() Obtain <p>File system ID</p>
 * @method void setFileSystemId(string $FileSystemId) Set <p>File system ID</p>
 * @method integer getSize() Obtain <p>Snapshot size</p><p>Unit: MiB</p>
 * @method void setSize(integer $Size) Set <p>Snapshot size</p><p>Unit: MiB</p>
 * @method integer getAliveDay() Obtain <p>Retention period in days</p>
 * @method void setAliveDay(integer $AliveDay) Set <p>Retention period in days</p>
 * @method integer getPercent() Obtain <p>Snapshot progress in percentage. 1 indicates 1%. Value range: 1-100.</p>
 * @method void setPercent(integer $Percent) Set <p>Snapshot progress in percentage. 1 indicates 1%. Value range: 1-100.</p>
 * @method integer getAppId() Obtain <p>Account ID</p>
 * @method void setAppId(integer $AppId) Set <p>Account ID</p>
 * @method string getDeleteTime() Obtain <p>Snapshot deletion time.</p>
 * @method void setDeleteTime(string $DeleteTime) Set <p>Snapshot deletion time.</p>
 * @method string getFsName() Obtain <p>File system name</p>
 * @method void setFsName(string $FsName) Set <p>File system name</p>
 * @method array getTags() Obtain <p>Snapshot tag</p>
 * @method void setTags(array $Tags) Set <p>Snapshot tag</p>
 * @method string getSnapshotType() Obtain <p>Snapshot type. General: General series snapshot; Turbo: Turbo series snapshot.</p>
 * @method void setSnapshotType(string $SnapshotType) Set <p>Snapshot type. General: General series snapshot; Turbo: Turbo series snapshot.</p>
 * @method string getSnapshotTime() Obtain <p>Actual snapshot time, which reflects the data of the file system at a specific point in time.</p>
 * @method void setSnapshotTime(string $SnapshotTime) Set <p>Actual snapshot time, which reflects the data of the file system at a specific point in time.</p>
 * @method string getFinishTime() Obtain <p>Snapshot completion time.</p>
 * @method void setFinishTime(string $FinishTime) Set <p>Snapshot completion time.</p>
 */
class SnapshotInfo extends AbstractModel
{
    /**
     * @var string <p>Snapshot creation time.</p>
     */
    public $CreationTime;

    /**
     * @var string <p>Snapshot name.</p>
     */
    public $SnapshotName;

    /**
     * @var string <p>Snapshot ID.</p>
     */
    public $SnapshotId;

    /**
     * @var string <p>Snapshot status. creating: Creating; available: Running; deleting: Deleting; rollbacking-new: Creating a new file system; create-failed: Failed to create.</p>
     */
    public $Status;

    /**
     * @var string <p>Region name.</p>
     */
    public $RegionName;

    /**
     * @var string <p>File system ID</p>
     */
    public $FileSystemId;

    /**
     * @var integer <p>Snapshot size</p><p>Unit: MiB</p>
     */
    public $Size;

    /**
     * @var integer <p>Retention period in days</p>
     */
    public $AliveDay;

    /**
     * @var integer <p>Snapshot progress in percentage. 1 indicates 1%. Value range: 1-100.</p>
     */
    public $Percent;

    /**
     * @var integer <p>Account ID</p>
     */
    public $AppId;

    /**
     * @var string <p>Snapshot deletion time.</p>
     */
    public $DeleteTime;

    /**
     * @var string <p>File system name</p>
     */
    public $FsName;

    /**
     * @var array <p>Snapshot tag</p>
     */
    public $Tags;

    /**
     * @var string <p>Snapshot type. General: General series snapshot; Turbo: Turbo series snapshot.</p>
     */
    public $SnapshotType;

    /**
     * @var string <p>Actual snapshot time, which reflects the data of the file system at a specific point in time.</p>
     */
    public $SnapshotTime;

    /**
     * @var string <p>Snapshot completion time.</p>
     */
    public $FinishTime;

    /**
     * @param string $CreationTime <p>Snapshot creation time.</p>
     * @param string $SnapshotName <p>Snapshot name.</p>
     * @param string $SnapshotId <p>Snapshot ID.</p>
     * @param string $Status <p>Snapshot status. creating: Creating; available: Running; deleting: Deleting; rollbacking-new: Creating a new file system; create-failed: Failed to create.</p>
     * @param string $RegionName <p>Region name.</p>
     * @param string $FileSystemId <p>File system ID</p>
     * @param integer $Size <p>Snapshot size</p><p>Unit: MiB</p>
     * @param integer $AliveDay <p>Retention period in days</p>
     * @param integer $Percent <p>Snapshot progress in percentage. 1 indicates 1%. Value range: 1-100.</p>
     * @param integer $AppId <p>Account ID</p>
     * @param string $DeleteTime <p>Snapshot deletion time.</p>
     * @param string $FsName <p>File system name</p>
     * @param array $Tags <p>Snapshot tag</p>
     * @param string $SnapshotType <p>Snapshot type. General: General series snapshot; Turbo: Turbo series snapshot.</p>
     * @param string $SnapshotTime <p>Actual snapshot time, which reflects the data of the file system at a specific point in time.</p>
     * @param string $FinishTime <p>Snapshot completion time.</p>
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
        if (array_key_exists("CreationTime",$param) and $param["CreationTime"] !== null) {
            $this->CreationTime = $param["CreationTime"];
        }

        if (array_key_exists("SnapshotName",$param) and $param["SnapshotName"] !== null) {
            $this->SnapshotName = $param["SnapshotName"];
        }

        if (array_key_exists("SnapshotId",$param) and $param["SnapshotId"] !== null) {
            $this->SnapshotId = $param["SnapshotId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("RegionName",$param) and $param["RegionName"] !== null) {
            $this->RegionName = $param["RegionName"];
        }

        if (array_key_exists("FileSystemId",$param) and $param["FileSystemId"] !== null) {
            $this->FileSystemId = $param["FileSystemId"];
        }

        if (array_key_exists("Size",$param) and $param["Size"] !== null) {
            $this->Size = $param["Size"];
        }

        if (array_key_exists("AliveDay",$param) and $param["AliveDay"] !== null) {
            $this->AliveDay = $param["AliveDay"];
        }

        if (array_key_exists("Percent",$param) and $param["Percent"] !== null) {
            $this->Percent = $param["Percent"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("DeleteTime",$param) and $param["DeleteTime"] !== null) {
            $this->DeleteTime = $param["DeleteTime"];
        }

        if (array_key_exists("FsName",$param) and $param["FsName"] !== null) {
            $this->FsName = $param["FsName"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("SnapshotType",$param) and $param["SnapshotType"] !== null) {
            $this->SnapshotType = $param["SnapshotType"];
        }

        if (array_key_exists("SnapshotTime",$param) and $param["SnapshotTime"] !== null) {
            $this->SnapshotTime = $param["SnapshotTime"];
        }

        if (array_key_exists("FinishTime",$param) and $param["FinishTime"] !== null) {
            $this->FinishTime = $param["FinishTime"];
        }
    }
}
