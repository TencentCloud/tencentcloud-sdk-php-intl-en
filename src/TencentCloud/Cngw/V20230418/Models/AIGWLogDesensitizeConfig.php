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
 * AI gateway log desensitization configuration
 *
 * @method boolean getEnabled() Obtain <p>Master switch for log masking configuration.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Master switch for log masking configuration.</p>
 * @method array getPredefinedRuleTypes() Obtain <p>Built-in rule types: Phone, IdCard, BankCard, Email, IP, and Name.</p>
 * @method void setPredefinedRuleTypes(array $PredefinedRuleTypes) Set <p>Built-in rule types: Phone, IdCard, BankCard, Email, IP, and Name.</p>
 * @method array getCustomRules() Obtain <p>Custom rules. A maximum of 20 rules is allowed.</p>
 * @method void setCustomRules(array $CustomRules) Set <p>Custom rules. A maximum of 20 rules is allowed.</p>
 * @method array getScope() Obtain <p>Data masking direction: Request or Response. If this parameter is left empty, both directions are masked by default.</p>
 * @method void setScope(array $Scope) Set <p>Data masking direction: Request or Response. If this parameter is left empty, both directions are masked by default.</p>
 */
class AIGWLogDesensitizeConfig extends AbstractModel
{
    /**
     * @var boolean <p>Master switch for log masking configuration.</p>
     */
    public $Enabled;

    /**
     * @var array <p>Built-in rule types: Phone, IdCard, BankCard, Email, IP, and Name.</p>
     */
    public $PredefinedRuleTypes;

    /**
     * @var array <p>Custom rules. A maximum of 20 rules is allowed.</p>
     */
    public $CustomRules;

    /**
     * @var array <p>Data masking direction: Request or Response. If this parameter is left empty, both directions are masked by default.</p>
     */
    public $Scope;

    /**
     * @param boolean $Enabled <p>Master switch for log masking configuration.</p>
     * @param array $PredefinedRuleTypes <p>Built-in rule types: Phone, IdCard, BankCard, Email, IP, and Name.</p>
     * @param array $CustomRules <p>Custom rules. A maximum of 20 rules is allowed.</p>
     * @param array $Scope <p>Data masking direction: Request or Response. If this parameter is left empty, both directions are masked by default.</p>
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("PredefinedRuleTypes",$param) and $param["PredefinedRuleTypes"] !== null) {
            $this->PredefinedRuleTypes = $param["PredefinedRuleTypes"];
        }

        if (array_key_exists("CustomRules",$param) and $param["CustomRules"] !== null) {
            $this->CustomRules = [];
            foreach ($param["CustomRules"] as $key => $value){
                $obj = new AIGWCustomDesensitizeRule();
                $obj->deserialize($value);
                array_push($this->CustomRules, $obj);
            }
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }
    }
}
