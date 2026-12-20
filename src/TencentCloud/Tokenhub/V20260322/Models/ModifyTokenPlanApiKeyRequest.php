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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyTokenPlanApiKey request structure.
 *
 * @method string getApiKeyId() Obtain <p>API Key ID.</p>
 * @method void setApiKeyId(string $ApiKeyId) Set <p>API Key ID.</p>
 * @method array getAllowedModels() Obtain <p>List of available models. If not provided, no modification is made.</p><ul><li><p>If the package type is the enterprise edition professional package:<br>1) Pass in "all": use all models supported by the package.<br>2) Pass in a Model ID: specify a specific model. "all" and specific Model IDs cannot be specified at the same time.</p></li><li><p>If the package type is the enterprise edition lite package, this parameter is not allowed.</p></li></ul>
 * @method void setAllowedModels(array $AllowedModels) Set <p>List of available models. If not provided, no modification is made.</p><ul><li><p>If the package type is the enterprise edition professional package:<br>1) Pass in "all": use all models supported by the package.<br>2) Pass in a Model ID: specify a specific model. "all" and specific Model IDs cannot be specified at the same time.</p></li><li><p>If the package type is the enterprise edition lite package, this parameter is not allowed.</p></li></ul>
 * @method integer getExclusiveQuota() Obtain <p>Exclusive limit. If not passed, no modification will be made. Measurement units:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
 * @method void setExclusiveQuota(integer $ExclusiveQuota) Set <p>Exclusive limit. If not passed, no modification will be made. Measurement units:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
 * @method integer getTotalQuota() Obtain <p>Total credit limit. -1 means unlimited. It must be -1 or greater than or equal to the current ExclusiveQuota of the API Key. If not passed, no modification is made. Measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
 * @method void setTotalQuota(integer $TotalQuota) Set <p>Total credit limit. -1 means unlimited. It must be -1 or greater than or equal to the current ExclusiveQuota of the API Key. If not passed, no modification is made. Measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
 * @method string getUseStatus() Obtain <p>Whether to enable the API Key. Values: enable (enable), disable (disable). If not passed, no modification is made.</p>
 * @method void setUseStatus(string $UseStatus) Set <p>Whether to enable the API Key. Values: enable (enable), disable (disable). If not passed, no modification is made.</p>
 * @method integer getTPM() Obtain <p>TPM (Tokens Per Minute) limit. If not passed, no modification will be made. Must be >= 0 and <= the package TPM.</p>
 * @method void setTPM(integer $TPM) Set <p>TPM (Tokens Per Minute) limit. If not passed, no modification will be made. Must be >= 0 and <= the package TPM.</p>
 * @method array getIpWhitelist() Obtain <p>IP allowlist. If not passed, no modification is made. An empty array means clearing (no IP restriction). A non-empty array means overwriting. IPv4 single addresses (for example, 1.2.3.4) and IPv4 CIDR (for example, 10.0.0.0/24) formats are supported, with up to 50 entries. The name must be unique. IPv6 and IP ranges are not supported.</p>
 * @method void setIpWhitelist(array $IpWhitelist) Set <p>IP allowlist. If not passed, no modification is made. An empty array means clearing (no IP restriction). A non-empty array means overwriting. IPv4 single addresses (for example, 1.2.3.4) and IPv4 CIDR (for example, 10.0.0.0/24) formats are supported, with up to 50 entries. The name must be unique. IPv6 and IP ranges are not supported.</p>
 */
class ModifyTokenPlanApiKeyRequest extends AbstractModel
{
    /**
     * @var string <p>API Key ID.</p>
     */
    public $ApiKeyId;

    /**
     * @var array <p>List of available models. If not provided, no modification is made.</p><ul><li><p>If the package type is the enterprise edition professional package:<br>1) Pass in "all": use all models supported by the package.<br>2) Pass in a Model ID: specify a specific model. "all" and specific Model IDs cannot be specified at the same time.</p></li><li><p>If the package type is the enterprise edition lite package, this parameter is not allowed.</p></li></ul>
     */
    public $AllowedModels;

    /**
     * @var integer <p>Exclusive limit. If not passed, no modification will be made. Measurement units:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
     */
    public $ExclusiveQuota;

    /**
     * @var integer <p>Total credit limit. -1 means unlimited. It must be -1 or greater than or equal to the current ExclusiveQuota of the API Key. If not passed, no modification is made. Measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
     */
    public $TotalQuota;

    /**
     * @var string <p>Whether to enable the API Key. Values: enable (enable), disable (disable). If not passed, no modification is made.</p>
     */
    public $UseStatus;

    /**
     * @var integer <p>TPM (Tokens Per Minute) limit. If not passed, no modification will be made. Must be >= 0 and <= the package TPM.</p>
     */
    public $TPM;

    /**
     * @var array <p>IP allowlist. If not passed, no modification is made. An empty array means clearing (no IP restriction). A non-empty array means overwriting. IPv4 single addresses (for example, 1.2.3.4) and IPv4 CIDR (for example, 10.0.0.0/24) formats are supported, with up to 50 entries. The name must be unique. IPv6 and IP ranges are not supported.</p>
     */
    public $IpWhitelist;

    /**
     * @param string $ApiKeyId <p>API Key ID.</p>
     * @param array $AllowedModels <p>List of available models. If not provided, no modification is made.</p><ul><li><p>If the package type is the enterprise edition professional package:<br>1) Pass in "all": use all models supported by the package.<br>2) Pass in a Model ID: specify a specific model. "all" and specific Model IDs cannot be specified at the same time.</p></li><li><p>If the package type is the enterprise edition lite package, this parameter is not allowed.</p></li></ul>
     * @param integer $ExclusiveQuota <p>Exclusive limit. If not passed, no modification will be made. Measurement units:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
     * @param integer $TotalQuota <p>Total credit limit. -1 means unlimited. It must be -1 or greater than or equal to the current ExclusiveQuota of the API Key. If not passed, no modification is made. Measurement units are as follows:</p><ul><li>If the package type is professional, the measurement unit is point;</li><li>If the package type is enterprise-auto, the measurement unit is token.</li></ul>
     * @param string $UseStatus <p>Whether to enable the API Key. Values: enable (enable), disable (disable). If not passed, no modification is made.</p>
     * @param integer $TPM <p>TPM (Tokens Per Minute) limit. If not passed, no modification will be made. Must be >= 0 and <= the package TPM.</p>
     * @param array $IpWhitelist <p>IP allowlist. If not passed, no modification is made. An empty array means clearing (no IP restriction). A non-empty array means overwriting. IPv4 single addresses (for example, 1.2.3.4) and IPv4 CIDR (for example, 10.0.0.0/24) formats are supported, with up to 50 entries. The name must be unique. IPv6 and IP ranges are not supported.</p>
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
        if (array_key_exists("ApiKeyId",$param) and $param["ApiKeyId"] !== null) {
            $this->ApiKeyId = $param["ApiKeyId"];
        }

        if (array_key_exists("AllowedModels",$param) and $param["AllowedModels"] !== null) {
            $this->AllowedModels = $param["AllowedModels"];
        }

        if (array_key_exists("ExclusiveQuota",$param) and $param["ExclusiveQuota"] !== null) {
            $this->ExclusiveQuota = $param["ExclusiveQuota"];
        }

        if (array_key_exists("TotalQuota",$param) and $param["TotalQuota"] !== null) {
            $this->TotalQuota = $param["TotalQuota"];
        }

        if (array_key_exists("UseStatus",$param) and $param["UseStatus"] !== null) {
            $this->UseStatus = $param["UseStatus"];
        }

        if (array_key_exists("TPM",$param) and $param["TPM"] !== null) {
            $this->TPM = $param["TPM"];
        }

        if (array_key_exists("IpWhitelist",$param) and $param["IpWhitelist"] !== null) {
            $this->IpWhitelist = $param["IpWhitelist"];
        }
    }
}
