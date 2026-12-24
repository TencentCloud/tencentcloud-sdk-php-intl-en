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
 * UpdateCloudNativeAPIGatewayMCPTools request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getMCPServerId() Obtain <p>MCP Server ID</p>
 * @method void setMCPServerId(string $MCPServerId) Set <p>MCP Server ID</p>
 * @method array getTools() Obtain <p>List of MCP Tools to import.</p>
 * @method void setTools(array $Tools) Set <p>List of MCP Tools to import.</p>
 */
class UpdateCloudNativeAPIGatewayMCPToolsRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MCP Server ID</p>
     */
    public $MCPServerId;

    /**
     * @var array <p>List of MCP Tools to import.</p>
     */
    public $Tools;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $MCPServerId <p>MCP Server ID</p>
     * @param array $Tools <p>List of MCP Tools to import.</p>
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

        if (array_key_exists("MCPServerId",$param) and $param["MCPServerId"] !== null) {
            $this->MCPServerId = $param["MCPServerId"];
        }

        if (array_key_exists("Tools",$param) and $param["Tools"] !== null) {
            $this->Tools = [];
            foreach ($param["Tools"] as $key => $value){
                $obj = new CNAPIGwMCPTool();
                $obj->deserialize($value);
                array_push($this->Tools, $obj);
            }
        }
    }
}
