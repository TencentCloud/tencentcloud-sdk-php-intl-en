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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Information of a single AI Agent on the host
 *
 * @method string getAgentName() Obtain <p>AI Agent name, such as OpenClaw, ClaudeCode, and Hermes</p>
 * @method void setAgentName(string $AgentName) Set <p>AI Agent name, such as OpenClaw, ClaudeCode, and Hermes</p>
 * @method array getAgentModel() Obtain <p>List of models used by the AI Agent</p>
 * @method void setAgentModel(array $AgentModel) Set <p>List of models used by the AI Agent</p>
 * @method string getIdentityTimeFirst() Obtain <p>Time when the Agent was discovered (first identified)</p>
 * @method void setIdentityTimeFirst(string $IdentityTimeFirst) Set <p>Time when the Agent was discovered (first identified)</p>
 */
class AIAgentAgentInfo extends AbstractModel
{
    /**
     * @var string <p>AI Agent name, such as OpenClaw, ClaudeCode, and Hermes</p>
     */
    public $AgentName;

    /**
     * @var array <p>List of models used by the AI Agent</p>
     */
    public $AgentModel;

    /**
     * @var string <p>Time when the Agent was discovered (first identified)</p>
     */
    public $IdentityTimeFirst;

    /**
     * @param string $AgentName <p>AI Agent name, such as OpenClaw, ClaudeCode, and Hermes</p>
     * @param array $AgentModel <p>List of models used by the AI Agent</p>
     * @param string $IdentityTimeFirst <p>Time when the Agent was discovered (first identified)</p>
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
        if (array_key_exists("AgentName",$param) and $param["AgentName"] !== null) {
            $this->AgentName = $param["AgentName"];
        }

        if (array_key_exists("AgentModel",$param) and $param["AgentModel"] !== null) {
            $this->AgentModel = $param["AgentModel"];
        }

        if (array_key_exists("IdentityTimeFirst",$param) and $param["IdentityTimeFirst"] !== null) {
            $this->IdentityTimeFirst = $param["IdentityTimeFirst"];
        }
    }
}
