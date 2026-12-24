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
 * Dropdown options for cloud resource configuration detection rule parameter configuration.
 *
 * @method string getValue() Obtain <p>Value.</p>
 * @method void setValue(string $Value) Set <p>Value.</p>
 * @method string getLabel() Obtain <p>Name.</p>
 * @method void setLabel(string $Label) Set <p>Name.</p>
 */
class RiskRuleParamOption extends AbstractModel
{
    /**
     * @var string <p>Value.</p>
     */
    public $Value;

    /**
     * @var string <p>Name.</p>
     */
    public $Label;

    /**
     * @param string $Value <p>Value.</p>
     * @param string $Label <p>Name.</p>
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
        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }
    }
}
