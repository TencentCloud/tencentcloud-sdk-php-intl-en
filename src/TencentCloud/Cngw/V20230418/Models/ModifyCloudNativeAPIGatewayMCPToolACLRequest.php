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
 * ModifyCloudNativeAPIGatewayMCPToolACL request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getServerId() Obtain <p>MCP service ID.</p>
 * @method void setServerId(string $ServerId) Set <p>MCP service ID.</p>
 * @method string getToolId() Obtain <p>MCP tool ID.</p>
 * @method void setToolId(string $ToolId) Set <p>MCP tool ID.</p>
 * @method string getACLType() Obtain <p>Authentication type.</p><p>Valid values:</p><ul><li>None: Inherits the server authentication type.</li><li>Allow: Allowlist.</li><li>Deny: Blocklist.</li></ul>
 * @method void setACLType(string $ACLType) Set <p>Authentication type.</p><p>Valid values:</p><ul><li>None: Inherits the server authentication type.</li><li>Allow: Allowlist.</li><li>Deny: Blocklist.</li></ul>
 * @method array getACLConsumerIds() Obtain <p>List of consumer IDs to associate.</p>
 * @method void setACLConsumerIds(array $ACLConsumerIds) Set <p>List of consumer IDs to associate.</p>
 * @method array getACLConsumerGroupIds() Obtain <p>List of consumer group IDs to associate.</p>
 * @method void setACLConsumerGroupIds(array $ACLConsumerGroupIds) Set <p>List of consumer group IDs to associate.</p>
 */
class ModifyCloudNativeAPIGatewayMCPToolACLRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MCP service ID.</p>
     */
    public $ServerId;

    /**
     * @var string <p>MCP tool ID.</p>
     */
    public $ToolId;

    /**
     * @var string <p>Authentication type.</p><p>Valid values:</p><ul><li>None: Inherits the server authentication type.</li><li>Allow: Allowlist.</li><li>Deny: Blocklist.</li></ul>
     */
    public $ACLType;

    /**
     * @var array <p>List of consumer IDs to associate.</p>
     */
    public $ACLConsumerIds;

    /**
     * @var array <p>List of consumer group IDs to associate.</p>
     */
    public $ACLConsumerGroupIds;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $ServerId <p>MCP service ID.</p>
     * @param string $ToolId <p>MCP tool ID.</p>
     * @param string $ACLType <p>Authentication type.</p><p>Valid values:</p><ul><li>None: Inherits the server authentication type.</li><li>Allow: Allowlist.</li><li>Deny: Blocklist.</li></ul>
     * @param array $ACLConsumerIds <p>List of consumer IDs to associate.</p>
     * @param array $ACLConsumerGroupIds <p>List of consumer group IDs to associate.</p>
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

        if (array_key_exists("ACLType",$param) and $param["ACLType"] !== null) {
            $this->ACLType = $param["ACLType"];
        }

        if (array_key_exists("ACLConsumerIds",$param) and $param["ACLConsumerIds"] !== null) {
            $this->ACLConsumerIds = $param["ACLConsumerIds"];
        }

        if (array_key_exists("ACLConsumerGroupIds",$param) and $param["ACLConsumerGroupIds"] !== null) {
            $this->ACLConsumerGroupIds = $param["ACLConsumerGroupIds"];
        }
    }
}
