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
 * @method string getItemId() Obtain <p>Risk check item ID</p>
 * @method void setItemId(string $ItemId) Set <p>Risk check item ID</p>
 * @method string getProvider() Obtain <p>Cloud vendor name</p>
 * @method void setProvider(string $Provider) Set <p>Cloud vendor name</p>
 * @method string getInstanceType() Obtain <p>Instance type</p>
 * @method void setInstanceType(string $InstanceType) Set <p>Instance type</p>
 * @method string getInstanceName() Obtain <p>Instance type name</p>
 * @method void setInstanceName(string $InstanceName) Set <p>Instance type name</p>
 * @method string getRiskTitle() Obtain <p>Risk name</p>
 * @method void setRiskTitle(string $RiskTitle) Set <p>Risk name</p>
 * @method string getCheckType() Obtain <p>Check type.</p><p>Valid values:</p><ul><li>network_security: Network security</li><li>data_security: Data security</li><li>account_security: Account security</li><li>basic_security: Basic security</li><li>security_audit: Security audit</li><li>config_security: Configuration security</li><li>auth_control: Authentication control</li><li>permission_control: Authentication control</li></ul>
 * @method void setCheckType(string $CheckType) Set <p>Check type.</p><p>Valid values:</p><ul><li>network_security: Network security</li><li>data_security: Data security</li><li>account_security: Account security</li><li>basic_security: Basic security</li><li>security_audit: Security audit</li><li>config_security: Configuration security</li><li>auth_control: Authentication control</li><li>permission_control: Authentication control</li></ul>
 * @method string getSeverity() Obtain <p>Risk level.</p><p>Valid values:</p><ul><li>critical: Critical</li><li>high: High</li><li>medium: Medium</li><li>low: Low</li></ul>
 * @method void setSeverity(string $Severity) Set <p>Risk level.</p><p>Valid values:</p><ul><li>critical: Critical</li><li>high: High</li><li>medium: Medium</li><li>low: Low</li></ul>
 * @method string getRiskInfluence() Obtain <p>Risk impact</p>
 * @method void setRiskInfluence(string $RiskInfluence) Set <p>Risk impact</p>
 */
class RiskRuleItem extends AbstractModel
{
    /**
     * @var string <p>Risk check item ID</p>
     */
    public $ItemId;

    /**
     * @var string <p>Cloud vendor name</p>
     */
    public $Provider;

    /**
     * @var string <p>Instance type</p>
     */
    public $InstanceType;

    /**
     * @var string <p>Instance type name</p>
     */
    public $InstanceName;

    /**
     * @var string <p>Risk name</p>
     */
    public $RiskTitle;

    /**
     * @var string <p>Check type.</p><p>Valid values:</p><ul><li>network_security: Network security</li><li>data_security: Data security</li><li>account_security: Account security</li><li>basic_security: Basic security</li><li>security_audit: Security audit</li><li>config_security: Configuration security</li><li>auth_control: Authentication control</li><li>permission_control: Authentication control</li></ul>
     */
    public $CheckType;

    /**
     * @var string <p>Risk level.</p><p>Valid values:</p><ul><li>critical: Critical</li><li>high: High</li><li>medium: Medium</li><li>low: Low</li></ul>
     */
    public $Severity;

    /**
     * @var string <p>Risk impact</p>
     */
    public $RiskInfluence;

    /**
     * @param string $ItemId <p>Risk check item ID</p>
     * @param string $Provider <p>Cloud vendor name</p>
     * @param string $InstanceType <p>Instance type</p>
     * @param string $InstanceName <p>Instance type name</p>
     * @param string $RiskTitle <p>Risk name</p>
     * @param string $CheckType <p>Check type.</p><p>Valid values:</p><ul><li>network_security: Network security</li><li>data_security: Data security</li><li>account_security: Account security</li><li>basic_security: Basic security</li><li>security_audit: Security audit</li><li>config_security: Configuration security</li><li>auth_control: Authentication control</li><li>permission_control: Authentication control</li></ul>
     * @param string $Severity <p>Risk level.</p><p>Valid values:</p><ul><li>critical: Critical</li><li>high: High</li><li>medium: Medium</li><li>low: Low</li></ul>
     * @param string $RiskInfluence <p>Risk impact</p>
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
        if (array_key_exists("ItemId",$param) and $param["ItemId"] !== null) {
            $this->ItemId = $param["ItemId"];
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("RiskTitle",$param) and $param["RiskTitle"] !== null) {
            $this->RiskTitle = $param["RiskTitle"];
        }

        if (array_key_exists("CheckType",$param) and $param["CheckType"] !== null) {
            $this->CheckType = $param["CheckType"];
        }

        if (array_key_exists("Severity",$param) and $param["Severity"] !== null) {
            $this->Severity = $param["Severity"];
        }

        if (array_key_exists("RiskInfluence",$param) and $param["RiskInfluence"] !== null) {
            $this->RiskInfluence = $param["RiskInfluence"];
        }
    }
}
