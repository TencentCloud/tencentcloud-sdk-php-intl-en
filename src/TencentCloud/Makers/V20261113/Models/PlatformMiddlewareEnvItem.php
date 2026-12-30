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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Saved item of the platform request middleware environment variable
 *
 * @method string getKey() Obtain <p>Variable name, consisting of 1–63 letters, digits, and underscores, and cannot start with a digit.</p>
 * @method void setKey(string $Key) Set <p>Variable name, consisting of 1–63 letters, digits, and underscores, and cannot start with a digit.</p>
 * @method string getValue() Obtain <p>Variable value. Required and non-empty for plaintext; required for creating encrypted variables, and can be omitted or left empty when updating to keep the original ciphertext. A single value can be up to 5 KB (UTF-8 bytes).</p>
 * @method void setValue(string $Value) Set <p>Variable value. Required and non-empty for plaintext; required for creating encrypted variables, and can be omitted or left empty when updating to keep the original ciphertext. A single value can be up to 5 KB (UTF-8 bytes).</p>
 * @method boolean getIsSecret() Obtain <p>Indicates whether to store the variable in encrypted form. This cannot be modified after creation. To change it, delete the variable and create it again with the new type.</p>
 * @method void setIsSecret(boolean $IsSecret) Set <p>Indicates whether to store the variable in encrypted form. This cannot be modified after creation. To change it, delete the variable and create it again with the new type.</p>
 * @method string getSourceKey() Obtain <p>When renaming an encrypted variable, enter the original variable name to keep the original ciphertext.</p>
 * @method void setSourceKey(string $SourceKey) Set <p>When renaming an encrypted variable, enter the original variable name to keep the original ciphertext.</p>
 */
class PlatformMiddlewareEnvItem extends AbstractModel
{
    /**
     * @var string <p>Variable name, consisting of 1–63 letters, digits, and underscores, and cannot start with a digit.</p>
     */
    public $Key;

    /**
     * @var string <p>Variable value. Required and non-empty for plaintext; required for creating encrypted variables, and can be omitted or left empty when updating to keep the original ciphertext. A single value can be up to 5 KB (UTF-8 bytes).</p>
     */
    public $Value;

    /**
     * @var boolean <p>Indicates whether to store the variable in encrypted form. This cannot be modified after creation. To change it, delete the variable and create it again with the new type.</p>
     */
    public $IsSecret;

    /**
     * @var string <p>When renaming an encrypted variable, enter the original variable name to keep the original ciphertext.</p>
     */
    public $SourceKey;

    /**
     * @param string $Key <p>Variable name, consisting of 1–63 letters, digits, and underscores, and cannot start with a digit.</p>
     * @param string $Value <p>Variable value. Required and non-empty for plaintext; required for creating encrypted variables, and can be omitted or left empty when updating to keep the original ciphertext. A single value can be up to 5 KB (UTF-8 bytes).</p>
     * @param boolean $IsSecret <p>Indicates whether to store the variable in encrypted form. This cannot be modified after creation. To change it, delete the variable and create it again with the new type.</p>
     * @param string $SourceKey <p>When renaming an encrypted variable, enter the original variable name to keep the original ciphertext.</p>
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("IsSecret",$param) and $param["IsSecret"] !== null) {
            $this->IsSecret = $param["IsSecret"];
        }

        if (array_key_exists("SourceKey",$param) and $param["SourceKey"] !== null) {
            $this->SourceKey = $param["SourceKey"];
        }
    }
}
