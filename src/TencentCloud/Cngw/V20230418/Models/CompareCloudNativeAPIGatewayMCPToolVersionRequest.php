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
 * CompareCloudNativeAPIGatewayMCPToolVersion request structure.
 *
 * @method string getBaseVersion() Obtain <p>Source version number for comparison.</p>
 * @method void setBaseVersion(string $BaseVersion) Set <p>Source version number for comparison.</p>
 * @method string getGatewayId() Obtain <p>Gateway instance id.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance id.</p>
 * @method string getServerId() Obtain <p>MCPserverId</p>
 * @method void setServerId(string $ServerId) Set <p>MCPserverId</p>
 * @method string getTargetVersion() Obtain <p>Target version number for comparison.</p>
 * @method void setTargetVersion(string $TargetVersion) Set <p>Target version number for comparison.</p>
 * @method string getToolId() Obtain <p>Tool id.</p>
 * @method void setToolId(string $ToolId) Set <p>Tool id.</p>
 */
class CompareCloudNativeAPIGatewayMCPToolVersionRequest extends AbstractModel
{
    /**
     * @var string <p>Source version number for comparison.</p>
     */
    public $BaseVersion;

    /**
     * @var string <p>Gateway instance id.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MCPserverId</p>
     */
    public $ServerId;

    /**
     * @var string <p>Target version number for comparison.</p>
     */
    public $TargetVersion;

    /**
     * @var string <p>Tool id.</p>
     */
    public $ToolId;

    /**
     * @param string $BaseVersion <p>Source version number for comparison.</p>
     * @param string $GatewayId <p>Gateway instance id.</p>
     * @param string $ServerId <p>MCPserverId</p>
     * @param string $TargetVersion <p>Target version number for comparison.</p>
     * @param string $ToolId <p>Tool id.</p>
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
        if (array_key_exists("BaseVersion",$param) and $param["BaseVersion"] !== null) {
            $this->BaseVersion = $param["BaseVersion"];
        }

        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("ServerId",$param) and $param["ServerId"] !== null) {
            $this->ServerId = $param["ServerId"];
        }

        if (array_key_exists("TargetVersion",$param) and $param["TargetVersion"] !== null) {
            $this->TargetVersion = $param["TargetVersion"];
        }

        if (array_key_exists("ToolId",$param) and $param["ToolId"] !== null) {
            $this->ToolId = $param["ToolId"];
        }
    }
}
