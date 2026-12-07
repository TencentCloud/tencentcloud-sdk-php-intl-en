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
namespace TencentCloud\Vod\V20240718\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Incremental migration origin server information.
 *
 * @method IncrementalMigrationHttpEndpointInfo getEndpointInfo() Obtain Incremental migration origin server address info.
 * @method void setEndpointInfo(IncrementalMigrationHttpEndpointInfo $EndpointInfo) Set Incremental migration origin server address info.
 * @method IncrementalMigrationOriginFileInfo getFileInfo() Obtain Incremental migration origin server file info.
 * @method void setFileInfo(IncrementalMigrationOriginFileInfo $FileInfo) Set Incremental migration origin server file info.
 */
class IncrementalMigrationHttpOriginInfo extends AbstractModel
{
    /**
     * @var IncrementalMigrationHttpEndpointInfo Incremental migration origin server address info.
     */
    public $EndpointInfo;

    /**
     * @var IncrementalMigrationOriginFileInfo Incremental migration origin server file info.
     */
    public $FileInfo;

    /**
     * @param IncrementalMigrationHttpEndpointInfo $EndpointInfo Incremental migration origin server address info.
     * @param IncrementalMigrationOriginFileInfo $FileInfo Incremental migration origin server file info.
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
        if (array_key_exists("EndpointInfo",$param) and $param["EndpointInfo"] !== null) {
            $this->EndpointInfo = new IncrementalMigrationHttpEndpointInfo();
            $this->EndpointInfo->deserialize($param["EndpointInfo"]);
        }

        if (array_key_exists("FileInfo",$param) and $param["FileInfo"] !== null) {
            $this->FileInfo = new IncrementalMigrationOriginFileInfo();
            $this->FileInfo->deserialize($param["FileInfo"]);
        }
    }
}
