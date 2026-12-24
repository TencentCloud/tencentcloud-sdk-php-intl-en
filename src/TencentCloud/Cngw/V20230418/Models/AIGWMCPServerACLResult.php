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
 * AI gateway MCP Server ACL configuration details
 *
 * @method string getACLType() Obtain <p>Allowlist/blocklist authentication type.</p><p>Valid values:</p><ul><li>None: No authentication.</li><li>Allow: Allowlist.</li><li>Deny: Blocklist.</li></ul>
 * @method void setACLType(string $ACLType) Set <p>Allowlist/blocklist authentication type.</p><p>Valid values:</p><ul><li>None: No authentication.</li><li>Allow: Allowlist.</li><li>Deny: Blocklist.</li></ul>
 * @method array getACLConsumers() Obtain <p>List of associated consumer IDs.</p>
 * @method void setACLConsumers(array $ACLConsumers) Set <p>List of associated consumer IDs.</p>
 * @method array getACLConsumerGroups() Obtain <p>List of associated consumer group IDs.</p>
 * @method void setACLConsumerGroups(array $ACLConsumerGroups) Set <p>List of associated consumer group IDs.</p>
 * @method string getAuthType() Obtain <p>Authentication type.</p><p>Valid values:</p><ul><li>None: No authentication.</li><li>ApiKey: API Key authentication.</li></ul>
 * @method void setAuthType(string $AuthType) Set <p>Authentication type.</p><p>Valid values:</p><ul><li>None: No authentication.</li><li>ApiKey: API Key authentication.</li></ul>
 */
class AIGWMCPServerACLResult extends AbstractModel
{
    /**
     * @var string <p>Allowlist/blocklist authentication type.</p><p>Valid values:</p><ul><li>None: No authentication.</li><li>Allow: Allowlist.</li><li>Deny: Blocklist.</li></ul>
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
     * @var string <p>Authentication type.</p><p>Valid values:</p><ul><li>None: No authentication.</li><li>ApiKey: API Key authentication.</li></ul>
     */
    public $AuthType;

    /**
     * @param string $ACLType <p>Allowlist/blocklist authentication type.</p><p>Valid values:</p><ul><li>None: No authentication.</li><li>Allow: Allowlist.</li><li>Deny: Blocklist.</li></ul>
     * @param array $ACLConsumers <p>List of associated consumer IDs.</p>
     * @param array $ACLConsumerGroups <p>List of associated consumer group IDs.</p>
     * @param string $AuthType <p>Authentication type.</p><p>Valid values:</p><ul><li>None: No authentication.</li><li>ApiKey: API Key authentication.</li></ul>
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

        if (array_key_exists("AuthType",$param) and $param["AuthType"] !== null) {
            $this->AuthType = $param["AuthType"];
        }
    }
}
