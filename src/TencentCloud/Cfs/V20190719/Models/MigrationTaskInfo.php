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
 * CFS data migration task information
 *
 * @method string getTaskName() Obtain <p>Migration task name.</p>
 * @method void setTaskName(string $TaskName) Set <p>Migration task name.</p>
 * @method string getTaskId() Obtain <p>Migration task ID.</p>
 * @method void setTaskId(string $TaskId) Set <p>Migration task ID.</p>
 * @method integer getMigrationType() Obtain <p>Migration mode flag. Default value: 0. 0: Bucket migration; 1: Inventory migration.</p>
 * @method void setMigrationType(integer $MigrationType) Set <p>Migration mode flag. Default value: 0. 0: Bucket migration; 1: Inventory migration.</p>
 * @method integer getMigrationMode() Obtain <p>Migration mode. Default value: 0. 0: Full migration.</p>
 * @method void setMigrationMode(integer $MigrationMode) Set <p>Migration mode. Default value: 0. 0: Full migration.</p>
 * @method string getBucketName() Obtain <p>Data source bucket name.</p>
 * @method void setBucketName(string $BucketName) Set <p>Data source bucket name.</p>
 * @method string getBucketRegion() Obtain <p>Region of the data source bucket.</p>
 * @method void setBucketRegion(string $BucketRegion) Set <p>Region of the data source bucket.</p>
 * @method string getBucketAddress() Obtain <p>Data source bucket address.</p>
 * @method void setBucketAddress(string $BucketAddress) Set <p>Data source bucket address.</p>
 * @method string getListAddress() Obtain <p>Inventory address.</p>
 * @method void setListAddress(string $ListAddress) Set <p>Inventory address.</p>
 * @method string getFsName() Obtain <p>File system instance name</p>
 * @method void setFsName(string $FsName) Set <p>File system instance name</p>
 * @method string getFileSystemId() Obtain <p>File system instance Id</p>
 * @method void setFileSystemId(string $FileSystemId) Set <p>File system instance Id</p>
 * @method string getFsPath() Obtain <p>Directory path in the file system. It does not involve the actual mounted subdirectory or root directory, and does not need to be prefixed with /cfs/.</p>
 * @method void setFsPath(string $FsPath) Set <p>Directory path in the file system. It does not involve the actual mounted subdirectory or root directory, and does not need to be prefixed with /cfs/.</p>
 * @method integer getCoverType() Obtain <p>Overwrite policy for files with the same name during migration. Default value: 0. 0: The file with the latest modification time takes precedence; 1: Full overwrite; 2: No overwrite.</p>
 * @method void setCoverType(integer $CoverType) Set <p>Overwrite policy for files with the same name during migration. Default value: 0. 0: The file with the latest modification time takes precedence; 1: Full overwrite; 2: No overwrite.</p>
 * @method integer getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(integer $CreateTime) Set <p>Creation time.</p>
 * @method integer getEndTime() Obtain <p>Completion/termination time.</p>
 * @method void setEndTime(integer $EndTime) Set <p>Completion/termination time.</p>
 * @method integer getStatus() Obtain <p>Migration status. 0: Completed; 1: Creating; 2: Running; 3: Terminating; 4: Terminated; 5: Failed to create; 6: Failed to run; 7: Ending; 8: Deleting; 9: Pending.</p>
 * @method void setStatus(integer $Status) Set <p>Migration status. 0: Completed; 1: Creating; 2: Running; 3: Terminating; 4: Terminated; 5: Failed to create; 6: Failed to run; 7: Ending; 8: Deleting; 9: Pending.</p>
 * @method integer getFileTotalCount() Obtain <p>Number of files</p>
 * @method void setFileTotalCount(integer $FileTotalCount) Set <p>Number of files</p>
 * @method integer getFileMigratedCount() Obtain <p>Number of migrated files</p>
 * @method void setFileMigratedCount(integer $FileMigratedCount) Set <p>Number of migrated files</p>
 * @method integer getFileFailedCount() Obtain <p>Number of files that failed to migrate</p>
 * @method void setFileFailedCount(integer $FileFailedCount) Set <p>Number of files that failed to migrate</p>
 * @method integer getFileTotalSize() Obtain <p>File size, in bytes</p>
 * @method void setFileTotalSize(integer $FileTotalSize) Set <p>File size, in bytes</p>
 * @method integer getFileMigratedSize() Obtain <p>Capacity of migrated files, in bytes</p>
 * @method void setFileMigratedSize(integer $FileMigratedSize) Set <p>Capacity of migrated files, in bytes</p>
 * @method integer getFileFailedSize() Obtain <p>Capacity of files that failed to migrate, in bytes</p>
 * @method void setFileFailedSize(integer $FileFailedSize) Set <p>Capacity of files that failed to migrate, in bytes</p>
 * @method string getFileTotalList() Obtain <p>Full inventory.</p>
 * @method void setFileTotalList(string $FileTotalList) Set <p>Full inventory.</p>
 * @method string getFileCompletedList() Obtain <p>List of completed files.</p>
 * @method void setFileCompletedList(string $FileCompletedList) Set <p>List of completed files.</p>
 * @method string getFileFailedList() Obtain <p>List of failed files.</p>
 * @method void setFileFailedList(string $FileFailedList) Set <p>List of failed files.</p>
 * @method string getBucketPath() Obtain <p>Source bucket path</p>
 * @method void setBucketPath(string $BucketPath) Set <p>Source bucket path</p>
 * @method integer getDirection() Obtain <p>Migration direction. 0: From COS to a file system; 1: From a file system to COS. Default value: 0.</p>
 * @method void setDirection(integer $Direction) Set <p>Migration direction. 0: From COS to a file system; 1: From a file system to COS. Default value: 0.</p>
 * @method string getSrcService() Obtain <p>Data source service provider.</p><p>Valid values:</p><ul><li>COS: Tencent Cloud COS</li><li>OSS: Alibaba Cloud OSS</li><li>OBS: Huawei Cloud OBS</li><li>BOS: Baidu Cloud BOS</li><li>TOS: Volcano Engine TOS</li></ul>
 * @method void setSrcService(string $SrcService) Set <p>Data source service provider.</p><p>Valid values:</p><ul><li>COS: Tencent Cloud COS</li><li>OSS: Alibaba Cloud OSS</li><li>OBS: Huawei Cloud OBS</li><li>BOS: Baidu Cloud BOS</li><li>TOS: Volcano Engine TOS</li></ul>
 */
class MigrationTaskInfo extends AbstractModel
{
    /**
     * @var string <p>Migration task name.</p>
     */
    public $TaskName;

    /**
     * @var string <p>Migration task ID.</p>
     */
    public $TaskId;

    /**
     * @var integer <p>Migration mode flag. Default value: 0. 0: Bucket migration; 1: Inventory migration.</p>
     */
    public $MigrationType;

    /**
     * @var integer <p>Migration mode. Default value: 0. 0: Full migration.</p>
     */
    public $MigrationMode;

    /**
     * @var string <p>Data source bucket name.</p>
     */
    public $BucketName;

    /**
     * @var string <p>Region of the data source bucket.</p>
     */
    public $BucketRegion;

    /**
     * @var string <p>Data source bucket address.</p>
     */
    public $BucketAddress;

    /**
     * @var string <p>Inventory address.</p>
     */
    public $ListAddress;

    /**
     * @var string <p>File system instance name</p>
     */
    public $FsName;

    /**
     * @var string <p>File system instance Id</p>
     */
    public $FileSystemId;

    /**
     * @var string <p>Directory path in the file system. It does not involve the actual mounted subdirectory or root directory, and does not need to be prefixed with /cfs/.</p>
     */
    public $FsPath;

    /**
     * @var integer <p>Overwrite policy for files with the same name during migration. Default value: 0. 0: The file with the latest modification time takes precedence; 1: Full overwrite; 2: No overwrite.</p>
     */
    public $CoverType;

    /**
     * @var integer <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @var integer <p>Completion/termination time.</p>
     */
    public $EndTime;

    /**
     * @var integer <p>Migration status. 0: Completed; 1: Creating; 2: Running; 3: Terminating; 4: Terminated; 5: Failed to create; 6: Failed to run; 7: Ending; 8: Deleting; 9: Pending.</p>
     */
    public $Status;

    /**
     * @var integer <p>Number of files</p>
     */
    public $FileTotalCount;

    /**
     * @var integer <p>Number of migrated files</p>
     */
    public $FileMigratedCount;

    /**
     * @var integer <p>Number of files that failed to migrate</p>
     */
    public $FileFailedCount;

    /**
     * @var integer <p>File size, in bytes</p>
     */
    public $FileTotalSize;

    /**
     * @var integer <p>Capacity of migrated files, in bytes</p>
     */
    public $FileMigratedSize;

    /**
     * @var integer <p>Capacity of files that failed to migrate, in bytes</p>
     */
    public $FileFailedSize;

    /**
     * @var string <p>Full inventory.</p>
     */
    public $FileTotalList;

    /**
     * @var string <p>List of completed files.</p>
     */
    public $FileCompletedList;

    /**
     * @var string <p>List of failed files.</p>
     */
    public $FileFailedList;

    /**
     * @var string <p>Source bucket path</p>
     */
    public $BucketPath;

    /**
     * @var integer <p>Migration direction. 0: From COS to a file system; 1: From a file system to COS. Default value: 0.</p>
     */
    public $Direction;

    /**
     * @var string <p>Data source service provider.</p><p>Valid values:</p><ul><li>COS: Tencent Cloud COS</li><li>OSS: Alibaba Cloud OSS</li><li>OBS: Huawei Cloud OBS</li><li>BOS: Baidu Cloud BOS</li><li>TOS: Volcano Engine TOS</li></ul>
     */
    public $SrcService;

    /**
     * @param string $TaskName <p>Migration task name.</p>
     * @param string $TaskId <p>Migration task ID.</p>
     * @param integer $MigrationType <p>Migration mode flag. Default value: 0. 0: Bucket migration; 1: Inventory migration.</p>
     * @param integer $MigrationMode <p>Migration mode. Default value: 0. 0: Full migration.</p>
     * @param string $BucketName <p>Data source bucket name.</p>
     * @param string $BucketRegion <p>Region of the data source bucket.</p>
     * @param string $BucketAddress <p>Data source bucket address.</p>
     * @param string $ListAddress <p>Inventory address.</p>
     * @param string $FsName <p>File system instance name</p>
     * @param string $FileSystemId <p>File system instance Id</p>
     * @param string $FsPath <p>Directory path in the file system. It does not involve the actual mounted subdirectory or root directory, and does not need to be prefixed with /cfs/.</p>
     * @param integer $CoverType <p>Overwrite policy for files with the same name during migration. Default value: 0. 0: The file with the latest modification time takes precedence; 1: Full overwrite; 2: No overwrite.</p>
     * @param integer $CreateTime <p>Creation time.</p>
     * @param integer $EndTime <p>Completion/termination time.</p>
     * @param integer $Status <p>Migration status. 0: Completed; 1: Creating; 2: Running; 3: Terminating; 4: Terminated; 5: Failed to create; 6: Failed to run; 7: Ending; 8: Deleting; 9: Pending.</p>
     * @param integer $FileTotalCount <p>Number of files</p>
     * @param integer $FileMigratedCount <p>Number of migrated files</p>
     * @param integer $FileFailedCount <p>Number of files that failed to migrate</p>
     * @param integer $FileTotalSize <p>File size, in bytes</p>
     * @param integer $FileMigratedSize <p>Capacity of migrated files, in bytes</p>
     * @param integer $FileFailedSize <p>Capacity of files that failed to migrate, in bytes</p>
     * @param string $FileTotalList <p>Full inventory.</p>
     * @param string $FileCompletedList <p>List of completed files.</p>
     * @param string $FileFailedList <p>List of failed files.</p>
     * @param string $BucketPath <p>Source bucket path</p>
     * @param integer $Direction <p>Migration direction. 0: From COS to a file system; 1: From a file system to COS. Default value: 0.</p>
     * @param string $SrcService <p>Data source service provider.</p><p>Valid values:</p><ul><li>COS: Tencent Cloud COS</li><li>OSS: Alibaba Cloud OSS</li><li>OBS: Huawei Cloud OBS</li><li>BOS: Baidu Cloud BOS</li><li>TOS: Volcano Engine TOS</li></ul>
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
        if (array_key_exists("TaskName",$param) and $param["TaskName"] !== null) {
            $this->TaskName = $param["TaskName"];
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("MigrationType",$param) and $param["MigrationType"] !== null) {
            $this->MigrationType = $param["MigrationType"];
        }

        if (array_key_exists("MigrationMode",$param) and $param["MigrationMode"] !== null) {
            $this->MigrationMode = $param["MigrationMode"];
        }

        if (array_key_exists("BucketName",$param) and $param["BucketName"] !== null) {
            $this->BucketName = $param["BucketName"];
        }

        if (array_key_exists("BucketRegion",$param) and $param["BucketRegion"] !== null) {
            $this->BucketRegion = $param["BucketRegion"];
        }

        if (array_key_exists("BucketAddress",$param) and $param["BucketAddress"] !== null) {
            $this->BucketAddress = $param["BucketAddress"];
        }

        if (array_key_exists("ListAddress",$param) and $param["ListAddress"] !== null) {
            $this->ListAddress = $param["ListAddress"];
        }

        if (array_key_exists("FsName",$param) and $param["FsName"] !== null) {
            $this->FsName = $param["FsName"];
        }

        if (array_key_exists("FileSystemId",$param) and $param["FileSystemId"] !== null) {
            $this->FileSystemId = $param["FileSystemId"];
        }

        if (array_key_exists("FsPath",$param) and $param["FsPath"] !== null) {
            $this->FsPath = $param["FsPath"];
        }

        if (array_key_exists("CoverType",$param) and $param["CoverType"] !== null) {
            $this->CoverType = $param["CoverType"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("FileTotalCount",$param) and $param["FileTotalCount"] !== null) {
            $this->FileTotalCount = $param["FileTotalCount"];
        }

        if (array_key_exists("FileMigratedCount",$param) and $param["FileMigratedCount"] !== null) {
            $this->FileMigratedCount = $param["FileMigratedCount"];
        }

        if (array_key_exists("FileFailedCount",$param) and $param["FileFailedCount"] !== null) {
            $this->FileFailedCount = $param["FileFailedCount"];
        }

        if (array_key_exists("FileTotalSize",$param) and $param["FileTotalSize"] !== null) {
            $this->FileTotalSize = $param["FileTotalSize"];
        }

        if (array_key_exists("FileMigratedSize",$param) and $param["FileMigratedSize"] !== null) {
            $this->FileMigratedSize = $param["FileMigratedSize"];
        }

        if (array_key_exists("FileFailedSize",$param) and $param["FileFailedSize"] !== null) {
            $this->FileFailedSize = $param["FileFailedSize"];
        }

        if (array_key_exists("FileTotalList",$param) and $param["FileTotalList"] !== null) {
            $this->FileTotalList = $param["FileTotalList"];
        }

        if (array_key_exists("FileCompletedList",$param) and $param["FileCompletedList"] !== null) {
            $this->FileCompletedList = $param["FileCompletedList"];
        }

        if (array_key_exists("FileFailedList",$param) and $param["FileFailedList"] !== null) {
            $this->FileFailedList = $param["FileFailedList"];
        }

        if (array_key_exists("BucketPath",$param) and $param["BucketPath"] !== null) {
            $this->BucketPath = $param["BucketPath"];
        }

        if (array_key_exists("Direction",$param) and $param["Direction"] !== null) {
            $this->Direction = $param["Direction"];
        }

        if (array_key_exists("SrcService",$param) and $param["SrcService"] !== null) {
            $this->SrcService = $param["SrcService"];
        }
    }
}
