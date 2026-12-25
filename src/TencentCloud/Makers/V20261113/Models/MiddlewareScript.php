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
 * Platform middleware
 *
 * @method string getZoneId() Obtain <p>Workspace ID.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Workspace ID.</p>
 * @method string getFileName() Obtain <p>Middleware file name.</p>
 * @method void setFileName(string $FileName) Set <p>Middleware file name.</p>
 * @method integer getFileSize() Obtain <p>Middleware file size.</p>
 * @method void setFileSize(integer $FileSize) Set <p>Middleware file size.</p>
 * @method string getModifiedOn() Obtain <p>Last upload time.</p>
 * @method void setModifiedOn(string $ModifiedOn) Set <p>Last upload time.</p>
 * @method boolean getPublished() Obtain <p>Middleware activation status.</p>
 * @method void setPublished(boolean $Published) Set <p>Middleware activation status.</p>
 */
class MiddlewareScript extends AbstractModel
{
    /**
     * @var string <p>Workspace ID.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Middleware file name.</p>
     */
    public $FileName;

    /**
     * @var integer <p>Middleware file size.</p>
     */
    public $FileSize;

    /**
     * @var string <p>Last upload time.</p>
     */
    public $ModifiedOn;

    /**
     * @var boolean <p>Middleware activation status.</p>
     */
    public $Published;

    /**
     * @param string $ZoneId <p>Workspace ID.</p>
     * @param string $FileName <p>Middleware file name.</p>
     * @param integer $FileSize <p>Middleware file size.</p>
     * @param string $ModifiedOn <p>Last upload time.</p>
     * @param boolean $Published <p>Middleware activation status.</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }

        if (array_key_exists("FileSize",$param) and $param["FileSize"] !== null) {
            $this->FileSize = $param["FileSize"];
        }

        if (array_key_exists("ModifiedOn",$param) and $param["ModifiedOn"] !== null) {
            $this->ModifiedOn = $param["ModifiedOn"];
        }

        if (array_key_exists("Published",$param) and $param["Published"] !== null) {
            $this->Published = $param["Published"];
        }
    }
}
