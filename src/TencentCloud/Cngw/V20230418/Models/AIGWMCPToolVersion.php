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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * mcp tool version information.
 *
 * @method string getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p>
 * @method string getCreator() Obtain <p>Creator.</p>
 * @method void setCreator(string $Creator) Set <p>Creator.</p>
 * @method boolean getIsActive() Obtain <p>Whether it is effective.</p>
 * @method void setIsActive(boolean $IsActive) Set <p>Whether it is effective.</p>
 * @method integer getTotalParam() Obtain <p>Total parameters.</p>
 * @method void setTotalParam(integer $TotalParam) Set <p>Total parameters.</p>
 * @method string getVersion() Obtain <p>Version number.</p>
 * @method void setVersion(string $Version) Set <p>Version number.</p>
 */
class AIGWMCPToolVersion extends AbstractModel
{
    /**
     * @var string <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Creator.</p>
     */
    public $Creator;

    /**
     * @var boolean <p>Whether it is effective.</p>
     */
    public $IsActive;

    /**
     * @var integer <p>Total parameters.</p>
     */
    public $TotalParam;

    /**
     * @var string <p>Version number.</p>
     */
    public $Version;

    /**
     * @param string $CreateTime <p>Creation time.</p>
     * @param string $Creator <p>Creator.</p>
     * @param boolean $IsActive <p>Whether it is effective.</p>
     * @param integer $TotalParam <p>Total parameters.</p>
     * @param string $Version <p>Version number.</p>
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
        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("Creator",$param) and $param["Creator"] !== null) {
            $this->Creator = $param["Creator"];
        }

        if (array_key_exists("IsActive",$param) and $param["IsActive"] !== null) {
            $this->IsActive = $param["IsActive"];
        }

        if (array_key_exists("TotalParam",$param) and $param["TotalParam"] !== null) {
            $this->TotalParam = $param["TotalParam"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }
    }
}
