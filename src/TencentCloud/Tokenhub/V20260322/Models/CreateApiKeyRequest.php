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
 * CreateApiKey request structure.
 *
 * @method string getApiKeyName() Obtain <p>API key name. It cannot be modified after creation.</p>
 * @method void setApiKeyName(string $ApiKeyName) Set <p>API key name. It cannot be modified after creation.</p>
 * @method string getPlatform() Obtain <p>Platform type. Value: maas</p>
 * @method void setPlatform(string $Platform) Set <p>Platform type. Value: maas</p>
 * @method string getBindType() Obtain <p>Binding type. Value: all (all models and access points), model_custom_endpoint_custom (custom model + custom access point).</p><p>Enumeration values:</p><ul><li>all: All models and access points</li><li>model_custom_endpoint_custom: Custom model + custom access point</li></ul>
 * @method void setBindType(string $BindType) Set <p>Binding type. Value: all (all models and access points), model_custom_endpoint_custom (custom model + custom access point).</p><p>Enumeration values:</p><ul><li>all: All models and access points</li><li>model_custom_endpoint_custom: Custom model + custom access point</li></ul>
 * @method string getRemark() Obtain <p>Remark information.</p>
 * @method void setRemark(string $Remark) Set <p>Remark information.</p>
 * @method string getStatus() Obtain <p>Initial status. Valid values: enable, disable. Default if not passed: enable.</p>
 * @method void setStatus(string $Status) Set <p>Initial status. Valid values: enable, disable. Default if not passed: enable.</p>
 * @method array getBindings() Obtain <p>Resource bound list (mix of model and endpoint). Each item requires explicitly specifying ResourceType. Leave it empty when BindType is all; required when BindType is model_custom_endpoint_custom.</p>
 * @method void setBindings(array $Bindings) Set <p>Resource bound list (mix of model and endpoint). Each item requires explicitly specifying ResourceType. Leave it empty when BindType is all; required when BindType is model_custom_endpoint_custom.</p>
 * @method array getIpWhitelist() Obtain <p>IP allowlist. Supports IPv4 (for example, 1.2.3.4) and CIDR (for example, 10.0.0.0/24) formats. IPv6 is not currently supported. Up to 50 entries, duplicates not supported. Passing no value or an empty array indicates no IP restriction.</p>
 * @method void setIpWhitelist(array $IpWhitelist) Set <p>IP allowlist. Supports IPv4 (for example, 1.2.3.4) and CIDR (for example, 10.0.0.0/24) formats. IPv6 is not currently supported. Up to 50 entries, duplicates not supported. Passing no value or an empty array indicates no IP restriction.</p>
 * @method array getQuotas() Obtain <p>Token quota configuration dimension list. Optional. If not passed, quota is disabled.</p>
 * @method void setQuotas(array $Quotas) Set <p>Token quota configuration dimension list. Optional. If not passed, quota is disabled.</p>
 */
class CreateApiKeyRequest extends AbstractModel
{
    /**
     * @var string <p>API key name. It cannot be modified after creation.</p>
     */
    public $ApiKeyName;

    /**
     * @var string <p>Platform type. Value: maas</p>
     */
    public $Platform;

    /**
     * @var string <p>Binding type. Value: all (all models and access points), model_custom_endpoint_custom (custom model + custom access point).</p><p>Enumeration values:</p><ul><li>all: All models and access points</li><li>model_custom_endpoint_custom: Custom model + custom access point</li></ul>
     */
    public $BindType;

    /**
     * @var string <p>Remark information.</p>
     */
    public $Remark;

    /**
     * @var string <p>Initial status. Valid values: enable, disable. Default if not passed: enable.</p>
     */
    public $Status;

    /**
     * @var array <p>Resource bound list (mix of model and endpoint). Each item requires explicitly specifying ResourceType. Leave it empty when BindType is all; required when BindType is model_custom_endpoint_custom.</p>
     */
    public $Bindings;

    /**
     * @var array <p>IP allowlist. Supports IPv4 (for example, 1.2.3.4) and CIDR (for example, 10.0.0.0/24) formats. IPv6 is not currently supported. Up to 50 entries, duplicates not supported. Passing no value or an empty array indicates no IP restriction.</p>
     */
    public $IpWhitelist;

    /**
     * @var array <p>Token quota configuration dimension list. Optional. If not passed, quota is disabled.</p>
     */
    public $Quotas;

    /**
     * @param string $ApiKeyName <p>API key name. It cannot be modified after creation.</p>
     * @param string $Platform <p>Platform type. Value: maas</p>
     * @param string $BindType <p>Binding type. Value: all (all models and access points), model_custom_endpoint_custom (custom model + custom access point).</p><p>Enumeration values:</p><ul><li>all: All models and access points</li><li>model_custom_endpoint_custom: Custom model + custom access point</li></ul>
     * @param string $Remark <p>Remark information.</p>
     * @param string $Status <p>Initial status. Valid values: enable, disable. Default if not passed: enable.</p>
     * @param array $Bindings <p>Resource bound list (mix of model and endpoint). Each item requires explicitly specifying ResourceType. Leave it empty when BindType is all; required when BindType is model_custom_endpoint_custom.</p>
     * @param array $IpWhitelist <p>IP allowlist. Supports IPv4 (for example, 1.2.3.4) and CIDR (for example, 10.0.0.0/24) formats. IPv6 is not currently supported. Up to 50 entries, duplicates not supported. Passing no value or an empty array indicates no IP restriction.</p>
     * @param array $Quotas <p>Token quota configuration dimension list. Optional. If not passed, quota is disabled.</p>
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
        if (array_key_exists("ApiKeyName",$param) and $param["ApiKeyName"] !== null) {
            $this->ApiKeyName = $param["ApiKeyName"];
        }

        if (array_key_exists("Platform",$param) and $param["Platform"] !== null) {
            $this->Platform = $param["Platform"];
        }

        if (array_key_exists("BindType",$param) and $param["BindType"] !== null) {
            $this->BindType = $param["BindType"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Bindings",$param) and $param["Bindings"] !== null) {
            $this->Bindings = [];
            foreach ($param["Bindings"] as $key => $value){
                $obj = new BindingItem();
                $obj->deserialize($value);
                array_push($this->Bindings, $obj);
            }
        }

        if (array_key_exists("IpWhitelist",$param) and $param["IpWhitelist"] !== null) {
            $this->IpWhitelist = $param["IpWhitelist"];
        }

        if (array_key_exists("Quotas",$param) and $param["Quotas"] !== null) {
            $this->Quotas = [];
            foreach ($param["Quotas"] as $key => $value){
                $obj = new QuotaCreateItem();
                $obj->deserialize($value);
                array_push($this->Quotas, $obj);
            }
        }
    }
}
