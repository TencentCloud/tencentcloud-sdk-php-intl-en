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
 * AI GW Sensitive Word Route
 *
 * @method boolean getEnabled() Obtain <p>Whether to enable the feature.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Whether to enable the feature.</p>
 * @method array getModelServiceRefs() Obtain <p>List of model API IDs.</p>
 * @method void setModelServiceRefs(array $ModelServiceRefs) Set <p>List of model API IDs.</p>
 * @method array getModelServiceNames() Obtain <p>The query API returns a list of model API names.</p>
 * @method void setModelServiceNames(array $ModelServiceNames) Set <p>The query API returns a list of model API names.</p>
 * @method array getSelectedTypes() Obtain <p>Routing method.</p><p>Valid values:</p><ul><li>Weighted: weighted routing</li><li>ModelName: routing by model name</li></ul>
 * @method void setSelectedTypes(array $SelectedTypes) Set <p>Routing method.</p><p>Valid values:</p><ul><li>Weighted: weighted routing</li><li>ModelName: routing by model name</li></ul>
 * @method array getWeightedConfig() Obtain <p>Weighted routing configuration.</p>
 * @method void setWeightedConfig(array $WeightedConfig) Set <p>Weighted routing configuration.</p>
 * @method array getModelNameConfig() Obtain <p>Route configuration by route name.</p>
 * @method void setModelNameConfig(array $ModelNameConfig) Set <p>Route configuration by route name.</p>
 * @method string getStandardModelName() Obtain <p>Standard model name for direct selection of a single model in sensitive word routing. It can be set only when Enabled=true, SelectedTypes is empty, and ModelServiceRefs contains only one model service. When the Weighted or ModelName policy is used, enter the name in the corresponding configuration entry. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 * @method void setStandardModelName(string $StandardModelName) Set <p>Standard model name for direct selection of a single model in sensitive word routing. It can be set only when Enabled=true, SelectedTypes is empty, and ModelServiceRefs contains only one model service. When the Weighted or ModelName policy is used, enter the name in the corresponding configuration entry. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 */
class AIGWSensitiveWordRoute extends AbstractModel
{
    /**
     * @var boolean <p>Whether to enable the feature.</p>
     */
    public $Enabled;

    /**
     * @var array <p>List of model API IDs.</p>
     */
    public $ModelServiceRefs;

    /**
     * @var array <p>The query API returns a list of model API names.</p>
     */
    public $ModelServiceNames;

    /**
     * @var array <p>Routing method.</p><p>Valid values:</p><ul><li>Weighted: weighted routing</li><li>ModelName: routing by model name</li></ul>
     */
    public $SelectedTypes;

    /**
     * @var array <p>Weighted routing configuration.</p>
     */
    public $WeightedConfig;

    /**
     * @var array <p>Route configuration by route name.</p>
     */
    public $ModelNameConfig;

    /**
     * @var string <p>Standard model name for direct selection of a single model in sensitive word routing. It can be set only when Enabled=true, SelectedTypes is empty, and ModelServiceRefs contains only one model service. When the Weighted or ModelName policy is used, enter the name in the corresponding configuration entry. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
     */
    public $StandardModelName;

    /**
     * @param boolean $Enabled <p>Whether to enable the feature.</p>
     * @param array $ModelServiceRefs <p>List of model API IDs.</p>
     * @param array $ModelServiceNames <p>The query API returns a list of model API names.</p>
     * @param array $SelectedTypes <p>Routing method.</p><p>Valid values:</p><ul><li>Weighted: weighted routing</li><li>ModelName: routing by model name</li></ul>
     * @param array $WeightedConfig <p>Weighted routing configuration.</p>
     * @param array $ModelNameConfig <p>Route configuration by route name.</p>
     * @param string $StandardModelName <p>Standard model name for direct selection of a single model in sensitive word routing. It can be set only when Enabled=true, SelectedTypes is empty, and ModelServiceRefs contains only one model service. When the Weighted or ModelName policy is used, enter the name in the corresponding configuration entry. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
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

        if (array_key_exists("ModelServiceRefs",$param) and $param["ModelServiceRefs"] !== null) {
            $this->ModelServiceRefs = $param["ModelServiceRefs"];
        }

        if (array_key_exists("ModelServiceNames",$param) and $param["ModelServiceNames"] !== null) {
            $this->ModelServiceNames = $param["ModelServiceNames"];
        }

        if (array_key_exists("SelectedTypes",$param) and $param["SelectedTypes"] !== null) {
            $this->SelectedTypes = $param["SelectedTypes"];
        }

        if (array_key_exists("WeightedConfig",$param) and $param["WeightedConfig"] !== null) {
            $this->WeightedConfig = [];
            foreach ($param["WeightedConfig"] as $key => $value){
                $obj = new CloudNativeAPIGatewayLLMModelServiceRouteWeightedStrategy();
                $obj->deserialize($value);
                array_push($this->WeightedConfig, $obj);
            }
        }

        if (array_key_exists("ModelNameConfig",$param) and $param["ModelNameConfig"] !== null) {
            $this->ModelNameConfig = [];
            foreach ($param["ModelNameConfig"] as $key => $value){
                $obj = new CloudNativeAPIGatewayLLMModelServiceRouteModelNameStrategy();
                $obj->deserialize($value);
                array_push($this->ModelNameConfig, $obj);
            }
        }

        if (array_key_exists("StandardModelName",$param) and $param["StandardModelName"] !== null) {
            $this->StandardModelName = $param["StandardModelName"];
        }
    }
}
