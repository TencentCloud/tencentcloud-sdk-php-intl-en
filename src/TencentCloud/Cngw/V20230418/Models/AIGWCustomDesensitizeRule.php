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
 * AI gateway custom desensitization rule
 *
 * @method string getName() Obtain <p>Rule name, which must be unique within the same configuration. The maximum length is 64 characters.</p>
 * @method void setName(string $Name) Set <p>Rule name, which must be unique within the same configuration. The maximum length is 64 characters.</p>
 * @method string getPattern() Obtain <p>RE2-compatible regular expression.</p>
 * @method void setPattern(string $Pattern) Set <p>RE2-compatible regular expression.</p>
 * @method string getMaskFormat() Obtain <p>Masking format in log scenarios and placeholder in forwarding scenarios. The maximum length is 64 characters.</p>
 * @method void setMaskFormat(string $MaskFormat) Set <p>Masking format in log scenarios and placeholder in forwarding scenarios. The maximum length is 64 characters.</p>
 * @method boolean getEnabled() Obtain <p>Whether to enable a single custom rule.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Whether to enable a single custom rule.</p>
 */
class AIGWCustomDesensitizeRule extends AbstractModel
{
    /**
     * @var string <p>Rule name, which must be unique within the same configuration. The maximum length is 64 characters.</p>
     */
    public $Name;

    /**
     * @var string <p>RE2-compatible regular expression.</p>
     */
    public $Pattern;

    /**
     * @var string <p>Masking format in log scenarios and placeholder in forwarding scenarios. The maximum length is 64 characters.</p>
     */
    public $MaskFormat;

    /**
     * @var boolean <p>Whether to enable a single custom rule.</p>
     */
    public $Enabled;

    /**
     * @param string $Name <p>Rule name, which must be unique within the same configuration. The maximum length is 64 characters.</p>
     * @param string $Pattern <p>RE2-compatible regular expression.</p>
     * @param string $MaskFormat <p>Masking format in log scenarios and placeholder in forwarding scenarios. The maximum length is 64 characters.</p>
     * @param boolean $Enabled <p>Whether to enable a single custom rule.</p>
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

        if (array_key_exists("Pattern",$param) and $param["Pattern"] !== null) {
            $this->Pattern = $param["Pattern"];
        }

        if (array_key_exists("MaskFormat",$param) and $param["MaskFormat"] !== null) {
            $this->MaskFormat = $param["MaskFormat"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }
    }
}
