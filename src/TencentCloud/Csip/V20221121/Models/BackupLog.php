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
 * Log backup
 *
 * @method integer getId() Obtain <p>Index</p>
 * @method void setId(integer $Id) Set <p>Index</p>
 * @method integer getIndexStartTime() Obtain <p>Index start time</p>
 * @method void setIndexStartTime(integer $IndexStartTime) Set <p>Index start time</p>
 * @method integer getIndexEndTime() Obtain <p>Index end time</p>
 * @method void setIndexEndTime(integer $IndexEndTime) Set <p>Index end time</p>
 * @method integer getBackupSize() Obtain <p>Compressed size after backup. Unit: M</p>
 * @method void setBackupSize(integer $BackupSize) Set <p>Compressed size after backup. Unit: M</p>
 * @method integer getStatus() Obtain <p>Log status: 0 - backup not completed, 1 - backup file, 2 - recovering, 3 - restored, 4 - deleted</p>
 * @method void setStatus(integer $Status) Set <p>Log status: 0 - backup not completed, 1 - backup file, 2 - recovering, 3 - restored, 4 - deleted</p>
 * @method integer getRestoreProcessRemindTime() Obtain <p>Number of minutes remaining for recovery, minutes, frontend switch is required</p>
 * @method void setRestoreProcessRemindTime(integer $RestoreProcessRemindTime) Set <p>Number of minutes remaining for recovery, minutes, frontend switch is required</p>
 * @method integer getRestoreRemindTime() Obtain <p>Time retained for restore logs</p>
 * @method void setRestoreRemindTime(integer $RestoreRemindTime) Set <p>Time retained for restore logs</p>
 * @method integer getRestoreIndexSize() Obtain <p>Index size for recovery</p>
 * @method void setRestoreIndexSize(integer $RestoreIndexSize) Set <p>Index size for recovery</p>
 * @method integer getRestoreEndTime() Obtain <p>Restore log execution end time</p>
 * @method void setRestoreEndTime(integer $RestoreEndTime) Set <p>Restore log execution end time</p>
 * @method integer getAppId() Obtain <p>appId of the backup</p>
 * @method void setAppId(integer $AppId) Set <p>appId of the backup</p>
 * @method integer getAssetId() Obtain <p>Asset ID to which the backup belongs</p>
 * @method void setAssetId(integer $AssetId) Set <p>Asset ID to which the backup belongs</p>
 * @method string getNickName() Obtain <p>Account nickname.</p>
 * @method void setNickName(string $NickName) Set <p>Account nickname.</p>
 * @method string getUin() Obtain <p>uin of the account associated with the asset</p>
 * @method void setUin(string $Uin) Set <p>uin of the account associated with the asset</p>
 * @method string getInstanceId() Obtain <p>Instance ID.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Instance ID.</p>
 * @method string getInstanceName() Obtain <p>Instance name.</p>
 * @method void setInstanceName(string $InstanceName) Set <p>Instance name.</p>
 * @method string getAssetType() Obtain <p>Instance type</p><p>Enumeration values:</p><ul><li>cdb: cdb</li><li>mariadb: mariadb</li></ul>
 * @method void setAssetType(string $AssetType) Set <p>Instance type</p><p>Enumeration values:</p><ul><li>cdb: cdb</li><li>mariadb: mariadb</li></ul>
 */
class BackupLog extends AbstractModel
{
    /**
     * @var integer <p>Index</p>
     */
    public $Id;

    /**
     * @var integer <p>Index start time</p>
     */
    public $IndexStartTime;

    /**
     * @var integer <p>Index end time</p>
     */
    public $IndexEndTime;

    /**
     * @var integer <p>Compressed size after backup. Unit: M</p>
     */
    public $BackupSize;

    /**
     * @var integer <p>Log status: 0 - backup not completed, 1 - backup file, 2 - recovering, 3 - restored, 4 - deleted</p>
     */
    public $Status;

    /**
     * @var integer <p>Number of minutes remaining for recovery, minutes, frontend switch is required</p>
     */
    public $RestoreProcessRemindTime;

    /**
     * @var integer <p>Time retained for restore logs</p>
     */
    public $RestoreRemindTime;

    /**
     * @var integer <p>Index size for recovery</p>
     */
    public $RestoreIndexSize;

    /**
     * @var integer <p>Restore log execution end time</p>
     */
    public $RestoreEndTime;

    /**
     * @var integer <p>appId of the backup</p>
     */
    public $AppId;

    /**
     * @var integer <p>Asset ID to which the backup belongs</p>
     */
    public $AssetId;

    /**
     * @var string <p>Account nickname.</p>
     */
    public $NickName;

    /**
     * @var string <p>uin of the account associated with the asset</p>
     */
    public $Uin;

    /**
     * @var string <p>Instance ID.</p>
     */
    public $InstanceId;

    /**
     * @var string <p>Instance name.</p>
     */
    public $InstanceName;

    /**
     * @var string <p>Instance type</p><p>Enumeration values:</p><ul><li>cdb: cdb</li><li>mariadb: mariadb</li></ul>
     */
    public $AssetType;

    /**
     * @param integer $Id <p>Index</p>
     * @param integer $IndexStartTime <p>Index start time</p>
     * @param integer $IndexEndTime <p>Index end time</p>
     * @param integer $BackupSize <p>Compressed size after backup. Unit: M</p>
     * @param integer $Status <p>Log status: 0 - backup not completed, 1 - backup file, 2 - recovering, 3 - restored, 4 - deleted</p>
     * @param integer $RestoreProcessRemindTime <p>Number of minutes remaining for recovery, minutes, frontend switch is required</p>
     * @param integer $RestoreRemindTime <p>Time retained for restore logs</p>
     * @param integer $RestoreIndexSize <p>Index size for recovery</p>
     * @param integer $RestoreEndTime <p>Restore log execution end time</p>
     * @param integer $AppId <p>appId of the backup</p>
     * @param integer $AssetId <p>Asset ID to which the backup belongs</p>
     * @param string $NickName <p>Account nickname.</p>
     * @param string $Uin <p>uin of the account associated with the asset</p>
     * @param string $InstanceId <p>Instance ID.</p>
     * @param string $InstanceName <p>Instance name.</p>
     * @param string $AssetType <p>Instance type</p><p>Enumeration values:</p><ul><li>cdb: cdb</li><li>mariadb: mariadb</li></ul>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("IndexStartTime",$param) and $param["IndexStartTime"] !== null) {
            $this->IndexStartTime = $param["IndexStartTime"];
        }

        if (array_key_exists("IndexEndTime",$param) and $param["IndexEndTime"] !== null) {
            $this->IndexEndTime = $param["IndexEndTime"];
        }

        if (array_key_exists("BackupSize",$param) and $param["BackupSize"] !== null) {
            $this->BackupSize = $param["BackupSize"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("RestoreProcessRemindTime",$param) and $param["RestoreProcessRemindTime"] !== null) {
            $this->RestoreProcessRemindTime = $param["RestoreProcessRemindTime"];
        }

        if (array_key_exists("RestoreRemindTime",$param) and $param["RestoreRemindTime"] !== null) {
            $this->RestoreRemindTime = $param["RestoreRemindTime"];
        }

        if (array_key_exists("RestoreIndexSize",$param) and $param["RestoreIndexSize"] !== null) {
            $this->RestoreIndexSize = $param["RestoreIndexSize"];
        }

        if (array_key_exists("RestoreEndTime",$param) and $param["RestoreEndTime"] !== null) {
            $this->RestoreEndTime = $param["RestoreEndTime"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("AssetId",$param) and $param["AssetId"] !== null) {
            $this->AssetId = $param["AssetId"];
        }

        if (array_key_exists("NickName",$param) and $param["NickName"] !== null) {
            $this->NickName = $param["NickName"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("AssetType",$param) and $param["AssetType"] !== null) {
            $this->AssetType = $param["AssetType"];
        }
    }
}
