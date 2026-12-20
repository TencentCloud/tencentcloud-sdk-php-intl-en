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
 * ModifyApiKeyInfo request structure.
 *
 * @method string getApiKeyId() Obtain <p>API Key ID.</p>
 * @method void setApiKeyId(string $ApiKeyId) Set <p>API Key ID.</p>
 * @method string getPlatform() Obtain <p>Platform type. Value: maas.</p>
 * @method void setPlatform(string $Platform) Set <p>Platform type. Value: maas.</p>
 * @method string getApiKeyName() Obtain <p>API key name. Maximum 128 characters. Not passing it means no modification.</p>
 * @method void setApiKeyName(string $ApiKeyName) Set <p>API key name. Maximum 128 characters. Not passing it means no modification.</p>
 * @method string getRemark() Obtain <p>Remarks.</p>
 * @method void setRemark(string $Remark) Set <p>Remarks.</p>
 * @method array getIpWhitelist() Obtain <p>IP allowlist. Supports IPv4 (for example, 1.2.3.4) and CIDR (for example, 10.0.0.0/24) formats. IPv6 is not currently supported. Up to 50 entries, duplicates not supported. Pass an empty array to clear the allowlist (no IP limit). If not passed, no modification is made.</p>
 * @method void setIpWhitelist(array $IpWhitelist) Set <p>IP allowlist. Supports IPv4 (for example, 1.2.3.4) and CIDR (for example, 10.0.0.0/24) formats. IPv6 is not currently supported. Up to 50 entries, duplicates not supported. Pass an empty array to clear the allowlist (no IP limit). If not passed, no modification is made.</p>
 * @method array getQuotasDesired() Obtain <p>[To modify the quota, the QuotaDesired parameter is recommended] Desired state of Token quota. Optional. If not passed, no modification is made. Passing an empty array means clearing. It is mutually exclusive with the Quotas (Token quota configuration) field and cannot be passed at the same time.</p>
 * @method void setQuotasDesired(array $QuotasDesired) Set <p>[To modify the quota, the QuotaDesired parameter is recommended] Desired state of Token quota. Optional. If not passed, no modification is made. Passing an empty array means clearing. It is mutually exclusive with the Quotas (Token quota configuration) field and cannot be passed at the same time.</p>
 */
class ModifyApiKeyInfoRequest extends AbstractModel
{
    /**
     * @var string <p>API Key ID.</p>
     */
    public $ApiKeyId;

    /**
     * @var string <p>Platform type. Value: maas.</p>
     */
    public $Platform;

    /**
     * @var string <p>API key name. Maximum 128 characters. Not passing it means no modification.</p>
     */
    public $ApiKeyName;

    /**
     * @var string <p>Remarks.</p>
     */
    public $Remark;

    /**
     * @var array <p>IP allowlist. Supports IPv4 (for example, 1.2.3.4) and CIDR (for example, 10.0.0.0/24) formats. IPv6 is not currently supported. Up to 50 entries, duplicates not supported. Pass an empty array to clear the allowlist (no IP limit). If not passed, no modification is made.</p>
     */
    public $IpWhitelist;

    /**
     * @var array <p>[To modify the quota, the QuotaDesired parameter is recommended] Desired state of Token quota. Optional. If not passed, no modification is made. Passing an empty array means clearing. It is mutually exclusive with the Quotas (Token quota configuration) field and cannot be passed at the same time.</p>
     */
    public $QuotasDesired;

    /**
     * @param string $ApiKeyId <p>API Key ID.</p>
     * @param string $Platform <p>Platform type. Value: maas.</p>
     * @param string $ApiKeyName <p>API key name. Maximum 128 characters. Not passing it means no modification.</p>
     * @param string $Remark <p>Remarks.</p>
     * @param array $IpWhitelist <p>IP allowlist. Supports IPv4 (for example, 1.2.3.4) and CIDR (for example, 10.0.0.0/24) formats. IPv6 is not currently supported. Up to 50 entries, duplicates not supported. Pass an empty array to clear the allowlist (no IP limit). If not passed, no modification is made.</p>
     * @param array $QuotasDesired <p>[To modify the quota, the QuotaDesired parameter is recommended] Desired state of Token quota. Optional. If not passed, no modification is made. Passing an empty array means clearing. It is mutually exclusive with the Quotas (Token quota configuration) field and cannot be passed at the same time.</p>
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

        if (array_key_exists("Platform",$param) and $param["Platform"] !== null) {
            $this->Platform = $param["Platform"];
        }

        if (array_key_exists("ApiKeyName",$param) and $param["ApiKeyName"] !== null) {
            $this->ApiKeyName = $param["ApiKeyName"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("IpWhitelist",$param) and $param["IpWhitelist"] !== null) {
            $this->IpWhitelist = $param["IpWhitelist"];
        }

        if (array_key_exists("QuotasDesired",$param) and $param["QuotasDesired"] !== null) {
            $this->QuotasDesired = [];
            foreach ($param["QuotasDesired"] as $key => $value){
                $obj = new QuotasDesired();
                $obj->deserialize($value);
                array_push($this->QuotasDesired, $obj);
            }
        }
    }
}
