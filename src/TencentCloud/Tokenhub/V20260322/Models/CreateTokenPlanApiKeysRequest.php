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
 * CreateTokenPlanApiKeys request structure.
 *
 * @method string getTeamId() Obtain <p>Package ID. You can obtain it through the DescribeTokenPlanList API.</p>
 * @method void setTeamId(string $TeamId) Set <p>Package ID. You can obtain it through the DescribeTokenPlanList API.</p>
 * @method string getApiKeyName() Obtain <p>API key name, up to 128 characters. If the number of API keys created exceeds 1, the actual name format is {ApiKeyName}-{serial number} (for example, mykey-1, mykey-2).</p>
 * @method void setApiKeyName(string $ApiKeyName) Set <p>API key name, up to 128 characters. If the number of API keys created exceeds 1, the actual name format is {ApiKeyName}-{serial number} (for example, mykey-1, mykey-2).</p>
 * @method integer getCount() Obtain <p>Number of creations. Value range: 1–10.</p>
 * @method void setCount(integer $Count) Set <p>Number of creations. Value range: 1–10.</p>
 * @method array getAllowedModels() Obtain <p>List of available models. If the package type is the enterprise edition professional package, this field is required. You can specify a Model or pass in "all". "all" means all models supported by the package are available for use. To specify specific models, pass in Model IDs. "all" and specific Model IDs cannot be specified at the same time. If the package type is the enterprise edition lite package, this field will be force overwritten to ["auto"] regardless of whether it is provided and what value is passed in.</p>
 * @method void setAllowedModels(array $AllowedModels) Set <p>List of available models. If the package type is the enterprise edition professional package, this field is required. You can specify a Model or pass in "all". "all" means all models supported by the package are available for use. To specify specific models, pass in Model IDs. "all" and specific Model IDs cannot be specified at the same time. If the package type is the enterprise edition lite package, this field will be force overwritten to ["auto"] regardless of whether it is provided and what value is passed in.</p>
 * @method integer getExclusiveQuota() Obtain <p>Exclusive reserved quota. If not passed in, the value is `0`, which means no exclusive reserved quota is assigned to the API Key. Measurement units are as follows:</p><ul><li>If the package type is professional, the unit is point;</li><li>If the package type is lite, the unit is token.</li></ul>
 * @method void setExclusiveQuota(integer $ExclusiveQuota) Set <p>Exclusive reserved quota. If not passed in, the value is `0`, which means no exclusive reserved quota is assigned to the API Key. Measurement units are as follows:</p><ul><li>If the package type is professional, the unit is point;</li><li>If the package type is lite, the unit is token.</li></ul>
 * @method integer getTotalQuota() Obtain <p>Total credit limit. -1 means unlimited. It must be -1 or greater than or equal to the current ExclusiveQuota of the API Key. If not passed, no upper limit is set. The units are as follows:</p><ul><li>For the professional package type, the unit is points;</li><li>For the lite package type, the unit is tokens.</li></ul>
 * @method void setTotalQuota(integer $TotalQuota) Set <p>Total credit limit. -1 means unlimited. It must be -1 or greater than or equal to the current ExclusiveQuota of the API Key. If not passed, no upper limit is set. The units are as follows:</p><ul><li>For the professional package type, the unit is points;</li><li>For the lite package type, the unit is tokens.</li></ul>
 * @method integer getTPM() Obtain <p>TPM (Tokens Per Minute) limit. If not passed, the plan-level TPM is used. Must be >= 0 and <= the package TPM.</p>
 * @method void setTPM(integer $TPM) Set <p>TPM (Tokens Per Minute) limit. If not passed, the plan-level TPM is used. Must be >= 0 and <= the package TPM.</p>
 * @method array getIpWhitelist() Obtain <p>IP allowlist. Supports IPv4 single address (for example, 1.2.3.4) and IPv4 CIDR (for example, 10.0.0.0/24) formats. Up to 50 entries, duplicates not allowed; IPv6 and IP range are not supported. If not passed or an empty array is passed, no restriction is applied. During batch creation, all APIKeys share the same allowlist.</p>
 * @method void setIpWhitelist(array $IpWhitelist) Set <p>IP allowlist. Supports IPv4 single address (for example, 1.2.3.4) and IPv4 CIDR (for example, 10.0.0.0/24) formats. Up to 50 entries, duplicates not allowed; IPv6 and IP range are not supported. If not passed or an empty array is passed, no restriction is applied. During batch creation, all APIKeys share the same allowlist.</p>
 * @method boolean getOverageEnabled() Obtain <p>Whether to enable excess pay-as-you-go billing. The default value is false. Once enabled, if the APIKey usage reaches the total credit limit and the used model has pay-as-you-go billing enabled, it will automatically switch to pay-as-you-go billing mode. This part will be billed additionally based on the pay-as-you-go price of the used model. If not enabled, calls will report an error after the usage reaches the limit.</p>
 * @method void setOverageEnabled(boolean $OverageEnabled) Set <p>Whether to enable excess pay-as-you-go billing. The default value is false. Once enabled, if the APIKey usage reaches the total credit limit and the used model has pay-as-you-go billing enabled, it will automatically switch to pay-as-you-go billing mode. This part will be billed additionally based on the pay-as-you-go price of the used model. If not enabled, calls will report an error after the usage reaches the limit.</p>
 */
class CreateTokenPlanApiKeysRequest extends AbstractModel
{
    /**
     * @var string <p>Package ID. You can obtain it through the DescribeTokenPlanList API.</p>
     */
    public $TeamId;

    /**
     * @var string <p>API key name, up to 128 characters. If the number of API keys created exceeds 1, the actual name format is {ApiKeyName}-{serial number} (for example, mykey-1, mykey-2).</p>
     */
    public $ApiKeyName;

    /**
     * @var integer <p>Number of creations. Value range: 1–10.</p>
     */
    public $Count;

    /**
     * @var array <p>List of available models. If the package type is the enterprise edition professional package, this field is required. You can specify a Model or pass in "all". "all" means all models supported by the package are available for use. To specify specific models, pass in Model IDs. "all" and specific Model IDs cannot be specified at the same time. If the package type is the enterprise edition lite package, this field will be force overwritten to ["auto"] regardless of whether it is provided and what value is passed in.</p>
     */
    public $AllowedModels;

    /**
     * @var integer <p>Exclusive reserved quota. If not passed in, the value is `0`, which means no exclusive reserved quota is assigned to the API Key. Measurement units are as follows:</p><ul><li>If the package type is professional, the unit is point;</li><li>If the package type is lite, the unit is token.</li></ul>
     */
    public $ExclusiveQuota;

    /**
     * @var integer <p>Total credit limit. -1 means unlimited. It must be -1 or greater than or equal to the current ExclusiveQuota of the API Key. If not passed, no upper limit is set. The units are as follows:</p><ul><li>For the professional package type, the unit is points;</li><li>For the lite package type, the unit is tokens.</li></ul>
     */
    public $TotalQuota;

    /**
     * @var integer <p>TPM (Tokens Per Minute) limit. If not passed, the plan-level TPM is used. Must be >= 0 and <= the package TPM.</p>
     */
    public $TPM;

    /**
     * @var array <p>IP allowlist. Supports IPv4 single address (for example, 1.2.3.4) and IPv4 CIDR (for example, 10.0.0.0/24) formats. Up to 50 entries, duplicates not allowed; IPv6 and IP range are not supported. If not passed or an empty array is passed, no restriction is applied. During batch creation, all APIKeys share the same allowlist.</p>
     */
    public $IpWhitelist;

    /**
     * @var boolean <p>Whether to enable excess pay-as-you-go billing. The default value is false. Once enabled, if the APIKey usage reaches the total credit limit and the used model has pay-as-you-go billing enabled, it will automatically switch to pay-as-you-go billing mode. This part will be billed additionally based on the pay-as-you-go price of the used model. If not enabled, calls will report an error after the usage reaches the limit.</p>
     */
    public $OverageEnabled;

    /**
     * @param string $TeamId <p>Package ID. You can obtain it through the DescribeTokenPlanList API.</p>
     * @param string $ApiKeyName <p>API key name, up to 128 characters. If the number of API keys created exceeds 1, the actual name format is {ApiKeyName}-{serial number} (for example, mykey-1, mykey-2).</p>
     * @param integer $Count <p>Number of creations. Value range: 1–10.</p>
     * @param array $AllowedModels <p>List of available models. If the package type is the enterprise edition professional package, this field is required. You can specify a Model or pass in "all". "all" means all models supported by the package are available for use. To specify specific models, pass in Model IDs. "all" and specific Model IDs cannot be specified at the same time. If the package type is the enterprise edition lite package, this field will be force overwritten to ["auto"] regardless of whether it is provided and what value is passed in.</p>
     * @param integer $ExclusiveQuota <p>Exclusive reserved quota. If not passed in, the value is `0`, which means no exclusive reserved quota is assigned to the API Key. Measurement units are as follows:</p><ul><li>If the package type is professional, the unit is point;</li><li>If the package type is lite, the unit is token.</li></ul>
     * @param integer $TotalQuota <p>Total credit limit. -1 means unlimited. It must be -1 or greater than or equal to the current ExclusiveQuota of the API Key. If not passed, no upper limit is set. The units are as follows:</p><ul><li>For the professional package type, the unit is points;</li><li>For the lite package type, the unit is tokens.</li></ul>
     * @param integer $TPM <p>TPM (Tokens Per Minute) limit. If not passed, the plan-level TPM is used. Must be >= 0 and <= the package TPM.</p>
     * @param array $IpWhitelist <p>IP allowlist. Supports IPv4 single address (for example, 1.2.3.4) and IPv4 CIDR (for example, 10.0.0.0/24) formats. Up to 50 entries, duplicates not allowed; IPv6 and IP range are not supported. If not passed or an empty array is passed, no restriction is applied. During batch creation, all APIKeys share the same allowlist.</p>
     * @param boolean $OverageEnabled <p>Whether to enable excess pay-as-you-go billing. The default value is false. Once enabled, if the APIKey usage reaches the total credit limit and the used model has pay-as-you-go billing enabled, it will automatically switch to pay-as-you-go billing mode. This part will be billed additionally based on the pay-as-you-go price of the used model. If not enabled, calls will report an error after the usage reaches the limit.</p>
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
        if (array_key_exists("TeamId",$param) and $param["TeamId"] !== null) {
            $this->TeamId = $param["TeamId"];
        }

        if (array_key_exists("ApiKeyName",$param) and $param["ApiKeyName"] !== null) {
            $this->ApiKeyName = $param["ApiKeyName"];
        }

        if (array_key_exists("Count",$param) and $param["Count"] !== null) {
            $this->Count = $param["Count"];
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

        if (array_key_exists("TPM",$param) and $param["TPM"] !== null) {
            $this->TPM = $param["TPM"];
        }

        if (array_key_exists("IpWhitelist",$param) and $param["IpWhitelist"] !== null) {
            $this->IpWhitelist = $param["IpWhitelist"];
        }

        if (array_key_exists("OverageEnabled",$param) and $param["OverageEnabled"] !== null) {
            $this->OverageEnabled = $param["OverageEnabled"];
        }
    }
}
