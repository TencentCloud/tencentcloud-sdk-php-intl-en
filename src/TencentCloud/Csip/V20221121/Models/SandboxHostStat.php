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
 * Sandbox module statistics of a single host in the host list
 *
 * @method string getName() Obtain <p>Sandbox module name</p><p>Valid values:</p><ul><li>ACL: Access control</li><li>DLP: Data leakage prevention</li><li>LLM_AUDIT: LLM audit</li></ul>
 * @method void setName(string $Name) Set <p>Sandbox module name</p><p>Valid values:</p><ul><li>ACL: Access control</li><li>DLP: Data leakage prevention</li><li>LLM_AUDIT: LLM audit</li></ul>
 * @method string getStatus() Obtain <p>Enforcement status of the rules of this module on this host</p><p>Valid values:</p><ul><li>ON: Enabled rules cover this host.</li><li>OFF: No enabled rules cover this host.</li></ul>
 * @method void setStatus(string $Status) Set <p>Enforcement status of the rules of this module on this host</p><p>Valid values:</p><ul><li>ON: Enabled rules cover this host.</li><li>OFF: No enabled rules cover this host.</li></ul>
 * @method integer getRuleCount() Obtain <p>Number of host rules that cover this host (not deleted, including disabled ones)</p>
 * @method void setRuleCount(integer $RuleCount) Set <p>Number of host rules that cover this host (not deleted, including disabled ones)</p>
 * @method integer getAlertCount() Obtain <p>Number of unresolved alerts on this host</p>
 * @method void setAlertCount(integer $AlertCount) Set <p>Number of unresolved alerts on this host</p>
 */
class SandboxHostStat extends AbstractModel
{
    /**
     * @var string <p>Sandbox module name</p><p>Valid values:</p><ul><li>ACL: Access control</li><li>DLP: Data leakage prevention</li><li>LLM_AUDIT: LLM audit</li></ul>
     */
    public $Name;

    /**
     * @var string <p>Enforcement status of the rules of this module on this host</p><p>Valid values:</p><ul><li>ON: Enabled rules cover this host.</li><li>OFF: No enabled rules cover this host.</li></ul>
     */
    public $Status;

    /**
     * @var integer <p>Number of host rules that cover this host (not deleted, including disabled ones)</p>
     */
    public $RuleCount;

    /**
     * @var integer <p>Number of unresolved alerts on this host</p>
     */
    public $AlertCount;

    /**
     * @param string $Name <p>Sandbox module name</p><p>Valid values:</p><ul><li>ACL: Access control</li><li>DLP: Data leakage prevention</li><li>LLM_AUDIT: LLM audit</li></ul>
     * @param string $Status <p>Enforcement status of the rules of this module on this host</p><p>Valid values:</p><ul><li>ON: Enabled rules cover this host.</li><li>OFF: No enabled rules cover this host.</li></ul>
     * @param integer $RuleCount <p>Number of host rules that cover this host (not deleted, including disabled ones)</p>
     * @param integer $AlertCount <p>Number of unresolved alerts on this host</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("RuleCount",$param) and $param["RuleCount"] !== null) {
            $this->RuleCount = $param["RuleCount"];
        }

        if (array_key_exists("AlertCount",$param) and $param["AlertCount"] !== null) {
            $this->AlertCount = $param["AlertCount"];
        }
    }
}
