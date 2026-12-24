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
 * Overview page sandbox module statistics (asset scope: hosts only)
 *
 * @method string getName() Obtain <p>Sandbox module name</p><p>Valid values:</p><ul><li>ACL: Access control</li><li>DLP: Data leakage prevention</li><li>LLM_AUDIT: LLM audit</li></ul>
 * @method void setName(string $Name) Set <p>Sandbox module name</p><p>Valid values:</p><ul><li>ACL: Access control</li><li>DLP: Data leakage prevention</li><li>LLM_AUDIT: LLM audit</li></ul>
 * @method integer getRuleEnabledCount() Obtain <p>Number of enabled rules</p>
 * @method void setRuleEnabledCount(integer $RuleEnabledCount) Set <p>Number of enabled rules</p>
 * @method integer getRuleCount() Obtain <p>Total number of rules, that is, the number of custom rules that are not deleted</p>
 * @method void setRuleCount(integer $RuleCount) Set <p>Total number of rules, that is, the number of custom rules that are not deleted</p>
 * @method integer getAssetEnabledCount() Obtain <p>Number of effective assets, that is, the number of hosts covered by at least one enabled host rule of this module</p>
 * @method void setAssetEnabledCount(integer $AssetEnabledCount) Set <p>Number of effective assets, that is, the number of hosts covered by at least one enabled host rule of this module</p>
 * @method integer getAssetCount() Obtain <p>Total number of assets, that is, the number of AI Agent hosts</p>
 * @method void setAssetCount(integer $AssetCount) Set <p>Total number of assets, that is, the number of AI Agent hosts</p>
 * @method integer getAlertCount() Obtain <p>Number of unresolved alerts</p>
 * @method void setAlertCount(integer $AlertCount) Set <p>Number of unresolved alerts</p>
 * @method integer getAlertNewCount() Obtain <p>Number of new alerts today, counted by the time when alerts are first generated</p>
 * @method void setAlertNewCount(integer $AlertNewCount) Set <p>Number of new alerts today, counted by the time when alerts are first generated</p>
 */
class SandboxStat extends AbstractModel
{
    /**
     * @var string <p>Sandbox module name</p><p>Valid values:</p><ul><li>ACL: Access control</li><li>DLP: Data leakage prevention</li><li>LLM_AUDIT: LLM audit</li></ul>
     */
    public $Name;

    /**
     * @var integer <p>Number of enabled rules</p>
     */
    public $RuleEnabledCount;

    /**
     * @var integer <p>Total number of rules, that is, the number of custom rules that are not deleted</p>
     */
    public $RuleCount;

    /**
     * @var integer <p>Number of effective assets, that is, the number of hosts covered by at least one enabled host rule of this module</p>
     */
    public $AssetEnabledCount;

    /**
     * @var integer <p>Total number of assets, that is, the number of AI Agent hosts</p>
     */
    public $AssetCount;

    /**
     * @var integer <p>Number of unresolved alerts</p>
     */
    public $AlertCount;

    /**
     * @var integer <p>Number of new alerts today, counted by the time when alerts are first generated</p>
     */
    public $AlertNewCount;

    /**
     * @param string $Name <p>Sandbox module name</p><p>Valid values:</p><ul><li>ACL: Access control</li><li>DLP: Data leakage prevention</li><li>LLM_AUDIT: LLM audit</li></ul>
     * @param integer $RuleEnabledCount <p>Number of enabled rules</p>
     * @param integer $RuleCount <p>Total number of rules, that is, the number of custom rules that are not deleted</p>
     * @param integer $AssetEnabledCount <p>Number of effective assets, that is, the number of hosts covered by at least one enabled host rule of this module</p>
     * @param integer $AssetCount <p>Total number of assets, that is, the number of AI Agent hosts</p>
     * @param integer $AlertCount <p>Number of unresolved alerts</p>
     * @param integer $AlertNewCount <p>Number of new alerts today, counted by the time when alerts are first generated</p>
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

        if (array_key_exists("RuleEnabledCount",$param) and $param["RuleEnabledCount"] !== null) {
            $this->RuleEnabledCount = $param["RuleEnabledCount"];
        }

        if (array_key_exists("RuleCount",$param) and $param["RuleCount"] !== null) {
            $this->RuleCount = $param["RuleCount"];
        }

        if (array_key_exists("AssetEnabledCount",$param) and $param["AssetEnabledCount"] !== null) {
            $this->AssetEnabledCount = $param["AssetEnabledCount"];
        }

        if (array_key_exists("AssetCount",$param) and $param["AssetCount"] !== null) {
            $this->AssetCount = $param["AssetCount"];
        }

        if (array_key_exists("AlertCount",$param) and $param["AlertCount"] !== null) {
            $this->AlertCount = $param["AlertCount"];
        }

        if (array_key_exists("AlertNewCount",$param) and $param["AlertNewCount"] !== null) {
            $this->AlertNewCount = $param["AlertNewCount"];
        }
    }
}
