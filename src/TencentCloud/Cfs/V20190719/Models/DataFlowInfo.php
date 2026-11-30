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
 * Data flow information
 *
 * @method string getDataFlowId() Obtain <p>Data flow management ID</p>
 * @method void setDataFlowId(string $DataFlowId) Set <p>Data flow management ID</p>
 * @method string getDataFlowName() Obtain <p>Data flow name</p>
 * @method void setDataFlowName(string $DataFlowName) Set <p>Data flow name</p>
 * @method string getSourceStorageType() Obtain <p>Source data type</p>
 * @method void setSourceStorageType(string $SourceStorageType) Set <p>Source data type</p>
 * @method string getSourceStorageAddress() Obtain <p>Source storage address</p>
 * @method void setSourceStorageAddress(string $SourceStorageAddress) Set <p>Source storage address</p>
 * @method string getSourcePath() Obtain <p>Source path</p>
 * @method void setSourcePath(string $SourcePath) Set <p>Source path</p>
 * @method string getTargetPath() Obtain <p>Target path in the file system specified when setting data flow. It must start with /cfs/ and represents a logical path inside the file storage instance, not a local mount point path.<br>Example:</p><ul><li>If the CFS root directory / is mounted, and you need to map the source directory on object storage to test1/test2 under the mount path, the value of this parameter is /cfs/test1/test2.</li><li>If the CFS subdirectory /subdir is mounted, and you need to map the source directory on object storage to test1/test2 under the mount path, the value of this parameter is /cfs/subdir/test1/test2.</li></ul>
 * @method void setTargetPath(string $TargetPath) Set <p>Target path in the file system specified when setting data flow. It must start with /cfs/ and represents a logical path inside the file storage instance, not a local mount point path.<br>Example:</p><ul><li>If the CFS root directory / is mounted, and you need to map the source directory on object storage to test1/test2 under the mount path, the value of this parameter is /cfs/test1/test2.</li><li>If the CFS subdirectory /subdir is mounted, and you need to map the source directory on object storage to test1/test2 under the mount path, the value of this parameter is /cfs/subdir/test1/test2.</li></ul>
 * @method string getStatus() Obtain <p>available: effective<br>pending: configuring<br>unavailable: ineffective<br>deleting: deleting</p>
 * @method void setStatus(string $Status) Set <p>available: effective<br>pending: configuring<br>unavailable: ineffective<br>deleting: deleting</p>
 * @method string getCreationTime() Obtain <p>Creation time.</p>
 * @method void setCreationTime(string $CreationTime) Set <p>Creation time.</p>
 * @method string getFileSystemId() Obtain <p>File system ID</p>
 * @method void setFileSystemId(string $FileSystemId) Set <p>File system ID</p>
 * @method integer getAutoRefresh() Obtain <p>0: Disable automatic update.</p><p>1: Enable automatic update.</p>
 * @method void setAutoRefresh(integer $AutoRefresh) Set <p>0: Disable automatic update.</p><p>1: Enable automatic update.</p>
 * @method string getUserKafkaTopic() Obtain <p>Topic parameter used by KafkaConsumer for consumption</p>
 * @method void setUserKafkaTopic(string $UserKafkaTopic) Set <p>Topic parameter used by KafkaConsumer for consumption</p>
 * @method string getServerAddr() Obtain <p>Service address</p>
 * @method void setServerAddr(string $ServerAddr) Set <p>Service address</p>
 * @method string getUserName() Obtain <p>Kafka consumer username</p>
 * @method void setUserName(string $UserName) Set <p>Kafka consumer username</p>
 * @method string getAutoRefreshStatus() Obtain <p>Status of automatic refresh. available: effective<br>pending: configuring<br>unavailable: ineffective</p>
 * @method void setAutoRefreshStatus(string $AutoRefreshStatus) Set <p>Status of automatic refresh. available: effective<br>pending: configuring<br>unavailable: ineffective</p>
 * @method string getAutoRefreshTime() Obtain <p>Time when automatic refresh is enabled</p>
 * @method void setAutoRefreshTime(string $AutoRefreshTime) Set <p>Time when automatic refresh is enabled</p>
 */
class DataFlowInfo extends AbstractModel
{
    /**
     * @var string <p>Data flow management ID</p>
     */
    public $DataFlowId;

    /**
     * @var string <p>Data flow name</p>
     */
    public $DataFlowName;

    /**
     * @var string <p>Source data type</p>
     */
    public $SourceStorageType;

    /**
     * @var string <p>Source storage address</p>
     */
    public $SourceStorageAddress;

    /**
     * @var string <p>Source path</p>
     */
    public $SourcePath;

    /**
     * @var string <p>Target path in the file system specified when setting data flow. It must start with /cfs/ and represents a logical path inside the file storage instance, not a local mount point path.<br>Example:</p><ul><li>If the CFS root directory / is mounted, and you need to map the source directory on object storage to test1/test2 under the mount path, the value of this parameter is /cfs/test1/test2.</li><li>If the CFS subdirectory /subdir is mounted, and you need to map the source directory on object storage to test1/test2 under the mount path, the value of this parameter is /cfs/subdir/test1/test2.</li></ul>
     */
    public $TargetPath;

    /**
     * @var string <p>available: effective<br>pending: configuring<br>unavailable: ineffective<br>deleting: deleting</p>
     */
    public $Status;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreationTime;

    /**
     * @var string <p>File system ID</p>
     */
    public $FileSystemId;

    /**
     * @var integer <p>0: Disable automatic update.</p><p>1: Enable automatic update.</p>
     */
    public $AutoRefresh;

    /**
     * @var string <p>Topic parameter used by KafkaConsumer for consumption</p>
     */
    public $UserKafkaTopic;

    /**
     * @var string <p>Service address</p>
     */
    public $ServerAddr;

    /**
     * @var string <p>Kafka consumer username</p>
     */
    public $UserName;

    /**
     * @var string <p>Status of automatic refresh. available: effective<br>pending: configuring<br>unavailable: ineffective</p>
     */
    public $AutoRefreshStatus;

    /**
     * @var string <p>Time when automatic refresh is enabled</p>
     */
    public $AutoRefreshTime;

    /**
     * @param string $DataFlowId <p>Data flow management ID</p>
     * @param string $DataFlowName <p>Data flow name</p>
     * @param string $SourceStorageType <p>Source data type</p>
     * @param string $SourceStorageAddress <p>Source storage address</p>
     * @param string $SourcePath <p>Source path</p>
     * @param string $TargetPath <p>Target path in the file system specified when setting data flow. It must start with /cfs/ and represents a logical path inside the file storage instance, not a local mount point path.<br>Example:</p><ul><li>If the CFS root directory / is mounted, and you need to map the source directory on object storage to test1/test2 under the mount path, the value of this parameter is /cfs/test1/test2.</li><li>If the CFS subdirectory /subdir is mounted, and you need to map the source directory on object storage to test1/test2 under the mount path, the value of this parameter is /cfs/subdir/test1/test2.</li></ul>
     * @param string $Status <p>available: effective<br>pending: configuring<br>unavailable: ineffective<br>deleting: deleting</p>
     * @param string $CreationTime <p>Creation time.</p>
     * @param string $FileSystemId <p>File system ID</p>
     * @param integer $AutoRefresh <p>0: Disable automatic update.</p><p>1: Enable automatic update.</p>
     * @param string $UserKafkaTopic <p>Topic parameter used by KafkaConsumer for consumption</p>
     * @param string $ServerAddr <p>Service address</p>
     * @param string $UserName <p>Kafka consumer username</p>
     * @param string $AutoRefreshStatus <p>Status of automatic refresh. available: effective<br>pending: configuring<br>unavailable: ineffective</p>
     * @param string $AutoRefreshTime <p>Time when automatic refresh is enabled</p>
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
        if (array_key_exists("DataFlowId",$param) and $param["DataFlowId"] !== null) {
            $this->DataFlowId = $param["DataFlowId"];
        }

        if (array_key_exists("DataFlowName",$param) and $param["DataFlowName"] !== null) {
            $this->DataFlowName = $param["DataFlowName"];
        }

        if (array_key_exists("SourceStorageType",$param) and $param["SourceStorageType"] !== null) {
            $this->SourceStorageType = $param["SourceStorageType"];
        }

        if (array_key_exists("SourceStorageAddress",$param) and $param["SourceStorageAddress"] !== null) {
            $this->SourceStorageAddress = $param["SourceStorageAddress"];
        }

        if (array_key_exists("SourcePath",$param) and $param["SourcePath"] !== null) {
            $this->SourcePath = $param["SourcePath"];
        }

        if (array_key_exists("TargetPath",$param) and $param["TargetPath"] !== null) {
            $this->TargetPath = $param["TargetPath"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("CreationTime",$param) and $param["CreationTime"] !== null) {
            $this->CreationTime = $param["CreationTime"];
        }

        if (array_key_exists("FileSystemId",$param) and $param["FileSystemId"] !== null) {
            $this->FileSystemId = $param["FileSystemId"];
        }

        if (array_key_exists("AutoRefresh",$param) and $param["AutoRefresh"] !== null) {
            $this->AutoRefresh = $param["AutoRefresh"];
        }

        if (array_key_exists("UserKafkaTopic",$param) and $param["UserKafkaTopic"] !== null) {
            $this->UserKafkaTopic = $param["UserKafkaTopic"];
        }

        if (array_key_exists("ServerAddr",$param) and $param["ServerAddr"] !== null) {
            $this->ServerAddr = $param["ServerAddr"];
        }

        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("AutoRefreshStatus",$param) and $param["AutoRefreshStatus"] !== null) {
            $this->AutoRefreshStatus = $param["AutoRefreshStatus"];
        }

        if (array_key_exists("AutoRefreshTime",$param) and $param["AutoRefreshTime"] !== null) {
            $this->AutoRefreshTime = $param["AutoRefreshTime"];
        }
    }
}
