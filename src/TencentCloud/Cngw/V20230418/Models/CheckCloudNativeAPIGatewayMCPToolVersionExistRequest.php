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
 * CheckCloudNativeAPIGatewayMCPToolVersionExist request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance id.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance id.</p>
 * @method string getServerId() Obtain <p>MCPserverId</p>
 * @method void setServerId(string $ServerId) Set <p>MCPserverId</p>
 * @method string getToolId() Obtain <p>Tool id.</p>
 * @method void setToolId(string $ToolId) Set <p>Tool id.</p>
 * @method string getToolVersion() Obtain <p>mcp tool version id.</p>
 * @method void setToolVersion(string $ToolVersion) Set <p>mcp tool version id.</p>
 */
class CheckCloudNativeAPIGatewayMCPToolVersionExistRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance id.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MCPserverId</p>
     */
    public $ServerId;

    /**
     * @var string <p>Tool id.</p>
     */
    public $ToolId;

    /**
     * @var string <p>mcp tool version id.</p>
     */
    public $ToolVersion;

    /**
     * @param string $GatewayId <p>Gateway instance id.</p>
     * @param string $ServerId <p>MCPserverId</p>
     * @param string $ToolId <p>Tool id.</p>
     * @param string $ToolVersion <p>mcp tool version id.</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("ServerId",$param) and $param["ServerId"] !== null) {
            $this->ServerId = $param["ServerId"];
        }

        if (array_key_exists("ToolId",$param) and $param["ToolId"] !== null) {
            $this->ToolId = $param["ToolId"];
        }

        if (array_key_exists("ToolVersion",$param) and $param["ToolVersion"] !== null) {
            $this->ToolVersion = $param["ToolVersion"];
        }
    }
}
