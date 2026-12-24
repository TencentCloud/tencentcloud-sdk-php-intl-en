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
 * ModifyCloudNativeAPIGatewayMCPServerStatus request structure.
 *
 * @method string getGatewayId() Obtain <p>Instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Instance ID.</p>
 * @method string getServerId() Obtain <p>mcp server id</p>
 * @method void setServerId(string $ServerId) Set <p>mcp server id</p>
 * @method string getStatus() Obtain <p>mcp server status.</p><p>Enumeration values:</p><ul><li>Online: Online</li><li>Offline: Offline</li></ul>
 * @method void setStatus(string $Status) Set <p>mcp server status.</p><p>Enumeration values:</p><ul><li>Online: Online</li><li>Offline: Offline</li></ul>
 */
class ModifyCloudNativeAPIGatewayMCPServerStatusRequest extends AbstractModel
{
    /**
     * @var string <p>Instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>mcp server id</p>
     */
    public $ServerId;

    /**
     * @var string <p>mcp server status.</p><p>Enumeration values:</p><ul><li>Online: Online</li><li>Offline: Offline</li></ul>
     */
    public $Status;

    /**
     * @param string $GatewayId <p>Instance ID.</p>
     * @param string $ServerId <p>mcp server id</p>
     * @param string $Status <p>mcp server status.</p><p>Enumeration values:</p><ul><li>Online: Online</li><li>Offline: Offline</li></ul>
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

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
