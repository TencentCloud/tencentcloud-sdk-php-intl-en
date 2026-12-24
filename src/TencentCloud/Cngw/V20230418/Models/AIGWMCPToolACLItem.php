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
 * AI Gateway Tool ACL single record (element of the DescribeMCPToolACLList array)
 *
 * @method string getToolId() Obtain <p>MCP tool ID.</p>
 * @method void setToolId(string $ToolId) Set <p>MCP tool ID.</p>
 * @method string getToolName() Obtain <p>MCP tool name.</p>
 * @method void setToolName(string $ToolName) Set <p>MCP tool name.</p>
 * @method string getACLType() Obtain <p>MCP tool authentication type.</p><p>Valid values:</p><ul><li>None: inherits the server authentication type.</li><li>Allow: allowlist.</li><li>Deny: blocklist.</li></ul>
 * @method void setACLType(string $ACLType) Set <p>MCP tool authentication type.</p><p>Valid values:</p><ul><li>None: inherits the server authentication type.</li><li>Allow: allowlist.</li><li>Deny: blocklist.</li></ul>
 * @method array getACLConsumers() Obtain <p>List of associated consumer IDs.</p>
 * @method void setACLConsumers(array $ACLConsumers) Set <p>List of associated consumer IDs.</p>
 * @method array getACLConsumerGroups() Obtain <p>List of associated consumer group IDs.</p>
 * @method void setACLConsumerGroups(array $ACLConsumerGroups) Set <p>List of associated consumer group IDs.</p>
 */
class AIGWMCPToolACLItem extends AbstractModel
{
    /**
     * @var string <p>MCP tool ID.</p>
     */
    public $ToolId;

    /**
     * @var string <p>MCP tool name.</p>
     */
    public $ToolName;

    /**
     * @var string <p>MCP tool authentication type.</p><p>Valid values:</p><ul><li>None: inherits the server authentication type.</li><li>Allow: allowlist.</li><li>Deny: blocklist.</li></ul>
     */
    public $ACLType;

    /**
     * @var array <p>List of associated consumer IDs.</p>
     */
    public $ACLConsumers;

    /**
     * @var array <p>List of associated consumer group IDs.</p>
     */
    public $ACLConsumerGroups;

    /**
     * @param string $ToolId <p>MCP tool ID.</p>
     * @param string $ToolName <p>MCP tool name.</p>
     * @param string $ACLType <p>MCP tool authentication type.</p><p>Valid values:</p><ul><li>None: inherits the server authentication type.</li><li>Allow: allowlist.</li><li>Deny: blocklist.</li></ul>
     * @param array $ACLConsumers <p>List of associated consumer IDs.</p>
     * @param array $ACLConsumerGroups <p>List of associated consumer group IDs.</p>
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
        if (array_key_exists("ToolId",$param) and $param["ToolId"] !== null) {
            $this->ToolId = $param["ToolId"];
        }

        if (array_key_exists("ToolName",$param) and $param["ToolName"] !== null) {
            $this->ToolName = $param["ToolName"];
        }

        if (array_key_exists("ACLType",$param) and $param["ACLType"] !== null) {
            $this->ACLType = $param["ACLType"];
        }

        if (array_key_exists("ACLConsumers",$param) and $param["ACLConsumers"] !== null) {
            $this->ACLConsumers = [];
            foreach ($param["ACLConsumers"] as $key => $value){
                $obj = new AIGWACLSubject();
                $obj->deserialize($value);
                array_push($this->ACLConsumers, $obj);
            }
        }

        if (array_key_exists("ACLConsumerGroups",$param) and $param["ACLConsumerGroups"] !== null) {
            $this->ACLConsumerGroups = [];
            foreach ($param["ACLConsumerGroups"] as $key => $value){
                $obj = new AIGWACLSubject();
                $obj->deserialize($value);
                array_push($this->ACLConsumerGroups, $obj);
            }
        }
    }
}
