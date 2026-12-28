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
 * HSTS configuration
 *
 * @method string getSwitch() Obtain on or off
 * @method void setSwitch(string $Switch) Set on or off
 * @method integer getMaxAge() Obtain Validity period, in seconds
 * @method void setMaxAge(integer $MaxAge) Set Validity period, in seconds
 * @method string getIncludeSubDomains() Obtain on or off
 * @method void setIncludeSubDomains(string $IncludeSubDomains) Set on or off
 * @method string getPreload() Obtain on or off
 * @method void setPreload(string $Preload) Set on or off
 */
class HstsConfig extends AbstractModel
{
    /**
     * @var string on or off
     */
    public $Switch;

    /**
     * @var integer Validity period, in seconds
     */
    public $MaxAge;

    /**
     * @var string on or off
     */
    public $IncludeSubDomains;

    /**
     * @var string on or off
     */
    public $Preload;

    /**
     * @param string $Switch on or off
     * @param integer $MaxAge Validity period, in seconds
     * @param string $IncludeSubDomains on or off
     * @param string $Preload on or off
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
        if (array_key_exists("Switch",$param) and $param["Switch"] !== null) {
            $this->Switch = $param["Switch"];
        }

        if (array_key_exists("MaxAge",$param) and $param["MaxAge"] !== null) {
            $this->MaxAge = $param["MaxAge"];
        }

        if (array_key_exists("IncludeSubDomains",$param) and $param["IncludeSubDomains"] !== null) {
            $this->IncludeSubDomains = $param["IncludeSubDomains"];
        }

        if (array_key_exists("Preload",$param) and $param["Preload"] !== null) {
            $this->Preload = $param["Preload"];
        }
    }
}
