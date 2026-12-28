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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Blob storage capacity snapshot point
 *
 * @method string getSnapshotTime() Obtain <p>Snapshot time.</p>
 * @method void setSnapshotTime(string $SnapshotTime) Set <p>Snapshot time.</p>
 * @method integer getTotalSizeBytes() Obtain <p>Total storage size, in bytes.</p>
 * @method void setTotalSizeBytes(integer $TotalSizeBytes) Set <p>Total storage size, in bytes.</p>
 * @method integer getObjectCount() Obtain <p>Total number of objects.</p>
 * @method void setObjectCount(integer $ObjectCount) Set <p>Total number of objects.</p>
 */
class BlobStoragePoint extends AbstractModel
{
    /**
     * @var string <p>Snapshot time.</p>
     */
    public $SnapshotTime;

    /**
     * @var integer <p>Total storage size, in bytes.</p>
     */
    public $TotalSizeBytes;

    /**
     * @var integer <p>Total number of objects.</p>
     */
    public $ObjectCount;

    /**
     * @param string $SnapshotTime <p>Snapshot time.</p>
     * @param integer $TotalSizeBytes <p>Total storage size, in bytes.</p>
     * @param integer $ObjectCount <p>Total number of objects.</p>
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
        if (array_key_exists("SnapshotTime",$param) and $param["SnapshotTime"] !== null) {
            $this->SnapshotTime = $param["SnapshotTime"];
        }

        if (array_key_exists("TotalSizeBytes",$param) and $param["TotalSizeBytes"] !== null) {
            $this->TotalSizeBytes = $param["TotalSizeBytes"];
        }

        if (array_key_exists("ObjectCount",$param) and $param["ObjectCount"] !== null) {
            $this->ObjectCount = $param["ObjectCount"];
        }
    }
}
