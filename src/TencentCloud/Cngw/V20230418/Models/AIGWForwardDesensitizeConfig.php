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
 * AI gateway forwarding desensitization configuration
 *
 * @method boolean getEnabled() Obtain <p>Master switch for forwarding data masking configuration.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Master switch for forwarding data masking configuration.</p>
 * @method array getPredefinedRuleTypes() Obtain <p>Built-in rule types: Phone, IdCard, BankCard, Email, IP, and Name.</p>
 * @method void setPredefinedRuleTypes(array $PredefinedRuleTypes) Set <p>Built-in rule types: Phone, IdCard, BankCard, Email, IP, and Name.</p>
 * @method array getCustomRules() Obtain <p>Custom rules. A maximum of 20 rules is allowed.</p>
 * @method void setCustomRules(array $CustomRules) Set <p>Custom rules. A maximum of 20 rules is allowed.</p>
 * @method string getPlaceholderFormat() Obtain <p>Placeholder format for built-in rules. The maximum length is 32 characters. If this parameter is left empty, the default value is [{type}].</p>
 * @method void setPlaceholderFormat(string $PlaceholderFormat) Set <p>Placeholder format for built-in rules. The maximum length is 32 characters. If this parameter is left empty, the default value is [{type}].</p>
 * @method string getOnFailure() Obtain <p>Handling of data masking failures: Reject (reject the request) or Skip (skip data masking and forward the request).</p>
 * @method void setOnFailure(string $OnFailure) Set <p>Handling of data masking failures: Reject (reject the request) or Skip (skip data masking and forward the request).</p>
 */
class AIGWForwardDesensitizeConfig extends AbstractModel
{
    /**
     * @var boolean <p>Master switch for forwarding data masking configuration.</p>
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
     * @var string <p>Placeholder format for built-in rules. The maximum length is 32 characters. If this parameter is left empty, the default value is [{type}].</p>
     */
    public $PlaceholderFormat;

    /**
     * @var string <p>Handling of data masking failures: Reject (reject the request) or Skip (skip data masking and forward the request).</p>
     */
    public $OnFailure;

    /**
     * @param boolean $Enabled <p>Master switch for forwarding data masking configuration.</p>
     * @param array $PredefinedRuleTypes <p>Built-in rule types: Phone, IdCard, BankCard, Email, IP, and Name.</p>
     * @param array $CustomRules <p>Custom rules. A maximum of 20 rules is allowed.</p>
     * @param string $PlaceholderFormat <p>Placeholder format for built-in rules. The maximum length is 32 characters. If this parameter is left empty, the default value is [{type}].</p>
     * @param string $OnFailure <p>Handling of data masking failures: Reject (reject the request) or Skip (skip data masking and forward the request).</p>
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

        if (array_key_exists("PlaceholderFormat",$param) and $param["PlaceholderFormat"] !== null) {
            $this->PlaceholderFormat = $param["PlaceholderFormat"];
        }

        if (array_key_exists("OnFailure",$param) and $param["OnFailure"] !== null) {
            $this->OnFailure = $param["OnFailure"];
        }
    }
}
