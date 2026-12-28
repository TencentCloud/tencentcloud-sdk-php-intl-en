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
 * Scope for querying the number of cloud function and Agent requests aggregated by project
 *
 * @method string getAppId() Obtain <p>Account AppId</p>
 * @method void setAppId(string $AppId) Set <p>Account AppId</p>
 * @method string getZoneId() Obtain <p>Site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Site ID</p>
 * @method string getProjectType() Obtain <p>Project type: cloud_function or agent</p>
 * @method void setProjectType(string $ProjectType) Set <p>Project type: cloud_function or agent</p>
 */
class CloudFunctionProjectRequestCountScope extends AbstractModel
{
    /**
     * @var string <p>Account AppId</p>
     */
    public $AppId;

    /**
     * @var string <p>Site ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Project type: cloud_function or agent</p>
     */
    public $ProjectType;

    /**
     * @param string $AppId <p>Account AppId</p>
     * @param string $ZoneId <p>Site ID</p>
     * @param string $ProjectType <p>Project type: cloud_function or agent</p>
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
        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("ProjectType",$param) and $param["ProjectType"] !== null) {
            $this->ProjectType = $param["ProjectType"];
        }
    }
}
