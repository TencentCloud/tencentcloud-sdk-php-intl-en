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
 * ModifyApiKeyBindings request structure.
 *
 * @method string getApiKeyId() Obtain API Key ID.
 * @method void setApiKeyId(string $ApiKeyId) Set API Key ID.
 * @method string getPlatform() Obtain Platform type. Value: maas.
 * @method void setPlatform(string $Platform) Set Platform type. Value: maas.
 * @method string getBindType() Obtain Binding type. Valid values: all (all models and access points), model_all_endpoint_custom (all models + custom access points), model_custom_endpoint_all (custom models + all access points), model_custom_endpoint_custom (custom models + custom access points).
 * @method void setBindType(string $BindType) Set Binding type. Valid values: all (all models and access points), model_all_endpoint_custom (all models + custom access points), model_custom_endpoint_all (custom models + all access points), model_custom_endpoint_custom (custom models + custom access points).
 * @method array getBindings() Obtain List of models or service bindings of the API key after modification
 * @method void setBindings(array $Bindings) Set List of models or service bindings of the API key after modification
 */
class ModifyApiKeyBindingsRequest extends AbstractModel
{
    /**
     * @var string API Key ID.
     */
    public $ApiKeyId;

    /**
     * @var string Platform type. Value: maas.
     */
    public $Platform;

    /**
     * @var string Binding type. Valid values: all (all models and access points), model_all_endpoint_custom (all models + custom access points), model_custom_endpoint_all (custom models + all access points), model_custom_endpoint_custom (custom models + custom access points).
     */
    public $BindType;

    /**
     * @var array List of models or service bindings of the API key after modification
     */
    public $Bindings;

    /**
     * @param string $ApiKeyId API Key ID.
     * @param string $Platform Platform type. Value: maas.
     * @param string $BindType Binding type. Valid values: all (all models and access points), model_all_endpoint_custom (all models + custom access points), model_custom_endpoint_all (custom models + all access points), model_custom_endpoint_custom (custom models + custom access points).
     * @param array $Bindings List of models or service bindings of the API key after modification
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

        if (array_key_exists("BindType",$param) and $param["BindType"] !== null) {
            $this->BindType = $param["BindType"];
        }

        if (array_key_exists("Bindings",$param) and $param["Bindings"] !== null) {
            $this->Bindings = [];
            foreach ($param["Bindings"] as $key => $value){
                $obj = new BindingItem();
                $obj->deserialize($value);
                array_push($this->Bindings, $obj);
            }
        }
    }
}
