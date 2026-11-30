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
 * Information About File System Bound with Snapshot Policy
 *
 * @method string getCreationToken() Obtain File System Name
 * @method void setCreationToken(string $CreationToken) Set File System Name
 * @method string getFileSystemId() Obtain File system ID.
 * @method void setFileSystemId(string $FileSystemId) Set File system ID.
 * @method integer getSizeByte() Obtain File system size, in bytes.
 * @method void setSizeByte(integer $SizeByte) Set File system size, in bytes.
 * @method string getStorageType() Obtain Storage type. HP: high-performance; SD: standard; TP: high-performance Turbo; TB: standard Turbo; THP: throughput.
 * @method void setStorageType(string $StorageType) Set Storage type. HP: high-performance; SD: standard; TP: high-performance Turbo; TB: standard Turbo; THP: throughput.
 * @method integer getTotalSnapshotSize() Obtain Total snapshot size, in GiB.
 * @method void setTotalSnapshotSize(integer $TotalSnapshotSize) Set Total snapshot size, in GiB.
 * @method string getCreationTime() Obtain File System Creation Time
 * @method void setCreationTime(string $CreationTime) Set File System Creation Time
 * @method integer getZoneId() Obtain ID of the Zone Where the File System Resides
 * @method void setZoneId(integer $ZoneId) Set ID of the Zone Where the File System Resides
 */
class FileSystemByPolicy extends AbstractModel
{
    /**
     * @var string File System Name
     */
    public $CreationToken;

    /**
     * @var string File system ID.
     */
    public $FileSystemId;

    /**
     * @var integer File system size, in bytes.
     */
    public $SizeByte;

    /**
     * @var string Storage type. HP: high-performance; SD: standard; TP: high-performance Turbo; TB: standard Turbo; THP: throughput.
     */
    public $StorageType;

    /**
     * @var integer Total snapshot size, in GiB.
     */
    public $TotalSnapshotSize;

    /**
     * @var string File System Creation Time
     */
    public $CreationTime;

    /**
     * @var integer ID of the Zone Where the File System Resides
     */
    public $ZoneId;

    /**
     * @param string $CreationToken File System Name
     * @param string $FileSystemId File system ID.
     * @param integer $SizeByte File system size, in bytes.
     * @param string $StorageType Storage type. HP: high-performance; SD: standard; TP: high-performance Turbo; TB: standard Turbo; THP: throughput.
     * @param integer $TotalSnapshotSize Total snapshot size, in GiB.
     * @param string $CreationTime File System Creation Time
     * @param integer $ZoneId ID of the Zone Where the File System Resides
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
        if (array_key_exists("CreationToken",$param) and $param["CreationToken"] !== null) {
            $this->CreationToken = $param["CreationToken"];
        }

        if (array_key_exists("FileSystemId",$param) and $param["FileSystemId"] !== null) {
            $this->FileSystemId = $param["FileSystemId"];
        }

        if (array_key_exists("SizeByte",$param) and $param["SizeByte"] !== null) {
            $this->SizeByte = $param["SizeByte"];
        }

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }

        if (array_key_exists("TotalSnapshotSize",$param) and $param["TotalSnapshotSize"] !== null) {
            $this->TotalSnapshotSize = $param["TotalSnapshotSize"];
        }

        if (array_key_exists("CreationTime",$param) and $param["CreationTime"] !== null) {
            $this->CreationTime = $param["CreationTime"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }
    }
}
