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
 * Cloud boundary rule information
 *
 * @method string getRuleType() Obtain <p>Rule type.</p><p>Valid values:</p><ul><li>backendhost_high_baseline_risk: The backend host has weak passwords or unauthorized access.</li><li>all_port_open: All ports are open to the public.</li><li>use_high_risk_port: High-risk port numbers are used.</li><li>port_range_open: A range of ports is open to the public.</li><li>waf_access_no_acl: Waf is connected but no origin-pull ACL is configured.</li><li>use_unstandard_port: Non-standard port numbers are used.</li><li>unknown_asset: Shadow assets are detected.</li><li>unaccess_asset: The asset is currently inaccessible.</li></ul>
 * @method void setRuleType(string $RuleType) Set <p>Rule type.</p><p>Valid values:</p><ul><li>backendhost_high_baseline_risk: The backend host has weak passwords or unauthorized access.</li><li>all_port_open: All ports are open to the public.</li><li>use_high_risk_port: High-risk port numbers are used.</li><li>port_range_open: A range of ports is open to the public.</li><li>waf_access_no_acl: Waf is connected but no origin-pull ACL is configured.</li><li>use_unstandard_port: Non-standard port numbers are used.</li><li>unknown_asset: Shadow assets are detected.</li><li>unaccess_asset: The asset is currently inaccessible.</li></ul>
 * @method string getSeverity() Obtain <p>Risk level.</p><p>Valid values:</p><ul><li>emergency: Emergency</li><li>high: High</li><li>medium: Medium</li><li>low: Low</li></ul>
 * @method void setSeverity(string $Severity) Set <p>Risk level.</p><p>Valid values:</p><ul><li>emergency: Emergency</li><li>high: High</li><li>medium: Medium</li><li>low: Low</li></ul>
 * @method string getTitle() Obtain <p>rule name</p>
 * @method void setTitle(string $Title) Set <p>rule name</p>
 * @method string getFixAdvice() Obtain <p>Fix suggestion.</p>
 * @method void setFixAdvice(string $FixAdvice) Set <p>Fix suggestion.</p>
 */
class ExposeRuleItem extends AbstractModel
{
    /**
     * @var string <p>Rule type.</p><p>Valid values:</p><ul><li>backendhost_high_baseline_risk: The backend host has weak passwords or unauthorized access.</li><li>all_port_open: All ports are open to the public.</li><li>use_high_risk_port: High-risk port numbers are used.</li><li>port_range_open: A range of ports is open to the public.</li><li>waf_access_no_acl: Waf is connected but no origin-pull ACL is configured.</li><li>use_unstandard_port: Non-standard port numbers are used.</li><li>unknown_asset: Shadow assets are detected.</li><li>unaccess_asset: The asset is currently inaccessible.</li></ul>
     */
    public $RuleType;

    /**
     * @var string <p>Risk level.</p><p>Valid values:</p><ul><li>emergency: Emergency</li><li>high: High</li><li>medium: Medium</li><li>low: Low</li></ul>
     */
    public $Severity;

    /**
     * @var string <p>rule name</p>
     */
    public $Title;

    /**
     * @var string <p>Fix suggestion.</p>
     */
    public $FixAdvice;

    /**
     * @param string $RuleType <p>Rule type.</p><p>Valid values:</p><ul><li>backendhost_high_baseline_risk: The backend host has weak passwords or unauthorized access.</li><li>all_port_open: All ports are open to the public.</li><li>use_high_risk_port: High-risk port numbers are used.</li><li>port_range_open: A range of ports is open to the public.</li><li>waf_access_no_acl: Waf is connected but no origin-pull ACL is configured.</li><li>use_unstandard_port: Non-standard port numbers are used.</li><li>unknown_asset: Shadow assets are detected.</li><li>unaccess_asset: The asset is currently inaccessible.</li></ul>
     * @param string $Severity <p>Risk level.</p><p>Valid values:</p><ul><li>emergency: Emergency</li><li>high: High</li><li>medium: Medium</li><li>low: Low</li></ul>
     * @param string $Title <p>rule name</p>
     * @param string $FixAdvice <p>Fix suggestion.</p>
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
        if (array_key_exists("RuleType",$param) and $param["RuleType"] !== null) {
            $this->RuleType = $param["RuleType"];
        }

        if (array_key_exists("Severity",$param) and $param["Severity"] !== null) {
            $this->Severity = $param["Severity"];
        }

        if (array_key_exists("Title",$param) and $param["Title"] !== null) {
            $this->Title = $param["Title"];
        }

        if (array_key_exists("FixAdvice",$param) and $param["FixAdvice"] !== null) {
            $this->FixAdvice = $param["FixAdvice"];
        }
    }
}
