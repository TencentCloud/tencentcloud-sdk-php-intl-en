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
 * SQL script storage information
 *
 * @method string getContent() Obtain <p>SQL script content. Content must be passed in base64.</p>
 * @method void setContent(string $Content) Set <p>SQL script content. Content must be passed in base64.</p>
 * @method string getStoragePath() Obtain <p>Storage path</p>
 * @method void setStoragePath(string $StoragePath) Set <p>Storage path</p>
 * @method integer getStorageType() Obtain <p>Storage type. For details, see platform_business.Workspace.StorageType.</p>
 * @method void setStorageType(integer $StorageType) Set <p>Storage type. For details, see platform_business.Workspace.StorageType.</p>
 */
class QueryStorage extends AbstractModel
{
    /**
     * @var string <p>SQL script content. Content must be passed in base64.</p>
     */
    public $Content;

    /**
     * @var string <p>Storage path</p>
     */
    public $StoragePath;

    /**
     * @var integer <p>Storage type. For details, see platform_business.Workspace.StorageType.</p>
     */
    public $StorageType;

    /**
     * @param string $Content <p>SQL script content. Content must be passed in base64.</p>
     * @param string $StoragePath <p>Storage path</p>
     * @param integer $StorageType <p>Storage type. For details, see platform_business.Workspace.StorageType.</p>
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
        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("StoragePath",$param) and $param["StoragePath"] !== null) {
            $this->StoragePath = $param["StoragePath"];
        }

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }
    }
}
