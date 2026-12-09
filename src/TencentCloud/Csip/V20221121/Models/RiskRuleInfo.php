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
 * Risk rule
 *
 * @method string getRuleID() Obtain <p>Risk check item ID</p>
 * @method void setRuleID(string $RuleID) Set <p>Risk check item ID</p>
 * @method string getProvider() Obtain <p>Cloud vendor name</p>
 * @method void setProvider(string $Provider) Set <p>Cloud vendor name</p>
 * @method string getInstanceType() Obtain <p>Instance type</p>
 * @method void setInstanceType(string $InstanceType) Set <p>Instance type</p>
 * @method string getRiskTitle() Obtain <p>Risk name</p>
 * @method void setRiskTitle(string $RiskTitle) Set <p>Risk name</p>
 * @method string getCheckType() Obtain <p>Check type.</p><p>Valid values:</p><ul><li>network_security: Network security</li><li>data_security: Data security</li><li>account_security: Account security</li><li>basic_security: Basic security</li><li>security_audit: Security audit</li><li>config_security: Configuration security</li><li>auth_control: Authentication control</li><li>permission_control: Permission control</li></ul>
 * @method void setCheckType(string $CheckType) Set <p>Check type.</p><p>Valid values:</p><ul><li>network_security: Network security</li><li>data_security: Data security</li><li>account_security: Account security</li><li>basic_security: Basic security</li><li>security_audit: Security audit</li><li>config_security: Configuration security</li><li>auth_control: Authentication control</li><li>permission_control: Permission control</li></ul>
 * @method string getRiskLevel() Obtain <p>Risk level.</p><p>Valid values:</p><ul><li>critical: Critical</li><li>high: High</li><li>medium: Medium</li><li>low: Low</li></ul>
 * @method void setRiskLevel(string $RiskLevel) Set <p>Risk level.</p><p>Valid values:</p><ul><li>critical: Critical</li><li>high: High</li><li>medium: Medium</li><li>low: Low</li></ul>
 * @method string getRiskInfluence() Obtain <p>Risk impact</p>
 * @method void setRiskInfluence(string $RiskInfluence) Set <p>Risk impact</p>
 * @method string getRiskFixAdvance() Obtain <p>Link to the risk remediation guide report</p>
 * @method void setRiskFixAdvance(string $RiskFixAdvance) Set <p>Link to the risk remediation guide report</p>
 * @method string getDispositionType() Obtain <p>Boundary control.</p><p>Valid values:</p><ul><li>emergency: Emergency risk governance</li><li>expose: Boundary control</li><li>asset_weakness: Cloud asset hardening</li><li>safety_protection: Security protection improvement</li><li>optimize: Deep optimization</li></ul>
 * @method void setDispositionType(string $DispositionType) Set <p>Boundary control.</p><p>Valid values:</p><ul><li>emergency: Emergency risk governance</li><li>expose: Boundary control</li><li>asset_weakness: Cloud asset hardening</li><li>safety_protection: Security protection improvement</li><li>optimize: Deep optimization</li></ul>
 */
class RiskRuleInfo extends AbstractModel
{
    /**
     * @var string <p>Risk check item ID</p>
     */
    public $RuleID;

    /**
     * @var string <p>Cloud vendor name</p>
     */
    public $Provider;

    /**
     * @var string <p>Instance type</p>
     */
    public $InstanceType;

    /**
     * @var string <p>Risk name</p>
     */
    public $RiskTitle;

    /**
     * @var string <p>Check type.</p><p>Valid values:</p><ul><li>network_security: Network security</li><li>data_security: Data security</li><li>account_security: Account security</li><li>basic_security: Basic security</li><li>security_audit: Security audit</li><li>config_security: Configuration security</li><li>auth_control: Authentication control</li><li>permission_control: Permission control</li></ul>
     */
    public $CheckType;

    /**
     * @var string <p>Risk level.</p><p>Valid values:</p><ul><li>critical: Critical</li><li>high: High</li><li>medium: Medium</li><li>low: Low</li></ul>
     */
    public $RiskLevel;

    /**
     * @var string <p>Risk impact</p>
     */
    public $RiskInfluence;

    /**
     * @var string <p>Link to the risk remediation guide report</p>
     */
    public $RiskFixAdvance;

    /**
     * @var string <p>Boundary control.</p><p>Valid values:</p><ul><li>emergency: Emergency risk governance</li><li>expose: Boundary control</li><li>asset_weakness: Cloud asset hardening</li><li>safety_protection: Security protection improvement</li><li>optimize: Deep optimization</li></ul>
     */
    public $DispositionType;

    /**
     * @param string $RuleID <p>Risk check item ID</p>
     * @param string $Provider <p>Cloud vendor name</p>
     * @param string $InstanceType <p>Instance type</p>
     * @param string $RiskTitle <p>Risk name</p>
     * @param string $CheckType <p>Check type.</p><p>Valid values:</p><ul><li>network_security: Network security</li><li>data_security: Data security</li><li>account_security: Account security</li><li>basic_security: Basic security</li><li>security_audit: Security audit</li><li>config_security: Configuration security</li><li>auth_control: Authentication control</li><li>permission_control: Permission control</li></ul>
     * @param string $RiskLevel <p>Risk level.</p><p>Valid values:</p><ul><li>critical: Critical</li><li>high: High</li><li>medium: Medium</li><li>low: Low</li></ul>
     * @param string $RiskInfluence <p>Risk impact</p>
     * @param string $RiskFixAdvance <p>Link to the risk remediation guide report</p>
     * @param string $DispositionType <p>Boundary control.</p><p>Valid values:</p><ul><li>emergency: Emergency risk governance</li><li>expose: Boundary control</li><li>asset_weakness: Cloud asset hardening</li><li>safety_protection: Security protection improvement</li><li>optimize: Deep optimization</li></ul>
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
        if (array_key_exists("RuleID",$param) and $param["RuleID"] !== null) {
            $this->RuleID = $param["RuleID"];
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("RiskTitle",$param) and $param["RiskTitle"] !== null) {
            $this->RiskTitle = $param["RiskTitle"];
        }

        if (array_key_exists("CheckType",$param) and $param["CheckType"] !== null) {
            $this->CheckType = $param["CheckType"];
        }

        if (array_key_exists("RiskLevel",$param) and $param["RiskLevel"] !== null) {
            $this->RiskLevel = $param["RiskLevel"];
        }

        if (array_key_exists("RiskInfluence",$param) and $param["RiskInfluence"] !== null) {
            $this->RiskInfluence = $param["RiskInfluence"];
        }

        if (array_key_exists("RiskFixAdvance",$param) and $param["RiskFixAdvance"] !== null) {
            $this->RiskFixAdvance = $param["RiskFixAdvance"];
        }

        if (array_key_exists("DispositionType",$param) and $param["DispositionType"] !== null) {
            $this->DispositionType = $param["DispositionType"];
        }
    }
}
