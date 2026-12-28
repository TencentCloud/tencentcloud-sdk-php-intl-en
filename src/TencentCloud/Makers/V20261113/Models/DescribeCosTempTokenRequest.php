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
 * DescribeCosTempToken request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID.</p>
 * @method string getProjectName() Obtain <p>Project name. Temporary paths are concatenated based on it.</p>
 * @method void setProjectName(string $ProjectName) Set <p>Project name. Temporary paths are concatenated based on it.</p>
 * @method string getProjectId() Obtain <p>Project ID. If ProjectName is not passed, it is used to look up the project name.</p>
 * @method void setProjectId(string $ProjectId) Set <p>Project ID. If ProjectName is not passed, it is used to look up the project name.</p>
 */
class DescribeCosTempTokenRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Project name. Temporary paths are concatenated based on it.</p>
     */
    public $ProjectName;

    /**
     * @var string <p>Project ID. If ProjectName is not passed, it is used to look up the project name.</p>
     */
    public $ProjectId;

    /**
     * @param string $ZoneId <p>Makers site ID.</p>
     * @param string $ProjectName <p>Project name. Temporary paths are concatenated based on it.</p>
     * @param string $ProjectId <p>Project ID. If ProjectName is not passed, it is used to look up the project name.</p>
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

        if (array_key_exists("ProjectName",$param) and $param["ProjectName"] !== null) {
            $this->ProjectName = $param["ProjectName"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }
    }
}
