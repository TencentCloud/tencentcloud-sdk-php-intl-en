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
 * ModelService routing configuration.
 *
 * @method array getSelectedTypes() Obtain <p>Effective routing policy. The array must contain exactly one item. Top-level supports Weighted, ModelName, IntentRoute, LatencyPriority, TokenLengthRoute, CacheAwareRoute, and Auto. Secondary targets of TokenLengthRoute support ModelService, Weighted, and LatencyPriority. If Auto is selected, AutoRouteConfig must be filled in, and the gateway version must be 3.9.9 or later and support intelligent routing. When AUTO intelligent compression is enabled, the scenario must be text generation (Chat).</p>
 * @method void setSelectedTypes(array $SelectedTypes) Set <p>Effective routing policy. The array must contain exactly one item. Top-level supports Weighted, ModelName, IntentRoute, LatencyPriority, TokenLengthRoute, CacheAwareRoute, and Auto. Secondary targets of TokenLengthRoute support ModelService, Weighted, and LatencyPriority. If Auto is selected, AutoRouteConfig must be filled in, and the gateway version must be 3.9.9 or later and support intelligent routing. When AUTO intelligent compression is enabled, the scenario must be text generation (Chat).</p>
 * @method array getWeightedConfig() Obtain <p>Weighted routing configuration, up to 10 entries.</p>
 * @method void setWeightedConfig(array $WeightedConfig) Set <p>Weighted routing configuration, up to 10 entries.</p>
 * @method array getModelNameConfig() Obtain <p>Model name routing configuration, up to 10 entries.</p>
 * @method void setModelNameConfig(array $ModelNameConfig) Set <p>Model name routing configuration, up to 10 entries.</p>
 * @method AIGWIntentRoute getIntentRouteConfig() Obtain <p>Intent recognition.</p>
 * @method void setIntentRouteConfig(AIGWIntentRoute $IntentRouteConfig) Set <p>Intent recognition.</p>
 * @method AIGWLatencyPriorityConfig getLatencyPriorityConfig() Obtain <p>Delayed routing.</p>
 * @method void setLatencyPriorityConfig(AIGWLatencyPriorityConfig $LatencyPriorityConfig) Set <p>Delayed routing.</p>
 * @method AIGWCacheAwareRouteConfig getCacheAwareRouteConfig() Obtain <p>Prefix cache-aware routing.</p>
 * @method void setCacheAwareRouteConfig(AIGWCacheAwareRouteConfig $CacheAwareRouteConfig) Set <p>Prefix cache-aware routing.</p>
 * @method AIGWTokenLengthRoute getTokenLengthRouteConfig() Obtain <p>token length route.</p>
 * @method void setTokenLengthRouteConfig(AIGWTokenLengthRoute $TokenLengthRouteConfig) Set <p>token length route.</p>
 * @method AIGWRouteSessionAffinityConfig getRouteSessionAffinityConfig() Obtain <p>Route session affinity configuration.</p>
 * @method void setRouteSessionAffinityConfig(AIGWRouteSessionAffinityConfig $RouteSessionAffinityConfig) Set <p>Route session affinity configuration.</p>
 * @method AIGWAutoRouteConfig getAutoRouteConfig() Obtain <p>AUTO intelligent routing configuration. Required when SelectedTypes is Auto.</p>
 * @method void setAutoRouteConfig(AIGWAutoRouteConfig $AutoRouteConfig) Set <p>AUTO intelligent routing configuration. Required when SelectedTypes is Auto.</p>
 * @method boolean getCaseInsensitive() Obtain <p>Whether model name matching is case-insensitive. When enabled, the request model name is compared with the MatchModelName rule without case sensitivity during ModelName routing. This is supported only when the gateway version &gt;= 3.9.9. For earlier versions, this field is returned as null.</p>
 * @method void setCaseInsensitive(boolean $CaseInsensitive) Set <p>Whether model name matching is case-insensitive. When enabled, the request model name is compared with the MatchModelName rule without case sensitivity during ModelName routing. This is supported only when the gateway version &gt;= 3.9.9. For earlier versions, this field is returned as null.</p>
 */
class CloudNativeAPIGatewayLLMModelServiceRoute extends AbstractModel
{
    /**
     * @var array <p>Effective routing policy. The array must contain exactly one item. Top-level supports Weighted, ModelName, IntentRoute, LatencyPriority, TokenLengthRoute, CacheAwareRoute, and Auto. Secondary targets of TokenLengthRoute support ModelService, Weighted, and LatencyPriority. If Auto is selected, AutoRouteConfig must be filled in, and the gateway version must be 3.9.9 or later and support intelligent routing. When AUTO intelligent compression is enabled, the scenario must be text generation (Chat).</p>
     */
    public $SelectedTypes;

    /**
     * @var array <p>Weighted routing configuration, up to 10 entries.</p>
     */
    public $WeightedConfig;

    /**
     * @var array <p>Model name routing configuration, up to 10 entries.</p>
     */
    public $ModelNameConfig;

    /**
     * @var AIGWIntentRoute <p>Intent recognition.</p>
     */
    public $IntentRouteConfig;

    /**
     * @var AIGWLatencyPriorityConfig <p>Delayed routing.</p>
     */
    public $LatencyPriorityConfig;

    /**
     * @var AIGWCacheAwareRouteConfig <p>Prefix cache-aware routing.</p>
     */
    public $CacheAwareRouteConfig;

    /**
     * @var AIGWTokenLengthRoute <p>token length route.</p>
     */
    public $TokenLengthRouteConfig;

    /**
     * @var AIGWRouteSessionAffinityConfig <p>Route session affinity configuration.</p>
     */
    public $RouteSessionAffinityConfig;

    /**
     * @var AIGWAutoRouteConfig <p>AUTO intelligent routing configuration. Required when SelectedTypes is Auto.</p>
     */
    public $AutoRouteConfig;

    /**
     * @var boolean <p>Whether model name matching is case-insensitive. When enabled, the request model name is compared with the MatchModelName rule without case sensitivity during ModelName routing. This is supported only when the gateway version &gt;= 3.9.9. For earlier versions, this field is returned as null.</p>
     */
    public $CaseInsensitive;

    /**
     * @param array $SelectedTypes <p>Effective routing policy. The array must contain exactly one item. Top-level supports Weighted, ModelName, IntentRoute, LatencyPriority, TokenLengthRoute, CacheAwareRoute, and Auto. Secondary targets of TokenLengthRoute support ModelService, Weighted, and LatencyPriority. If Auto is selected, AutoRouteConfig must be filled in, and the gateway version must be 3.9.9 or later and support intelligent routing. When AUTO intelligent compression is enabled, the scenario must be text generation (Chat).</p>
     * @param array $WeightedConfig <p>Weighted routing configuration, up to 10 entries.</p>
     * @param array $ModelNameConfig <p>Model name routing configuration, up to 10 entries.</p>
     * @param AIGWIntentRoute $IntentRouteConfig <p>Intent recognition.</p>
     * @param AIGWLatencyPriorityConfig $LatencyPriorityConfig <p>Delayed routing.</p>
     * @param AIGWCacheAwareRouteConfig $CacheAwareRouteConfig <p>Prefix cache-aware routing.</p>
     * @param AIGWTokenLengthRoute $TokenLengthRouteConfig <p>token length route.</p>
     * @param AIGWRouteSessionAffinityConfig $RouteSessionAffinityConfig <p>Route session affinity configuration.</p>
     * @param AIGWAutoRouteConfig $AutoRouteConfig <p>AUTO intelligent routing configuration. Required when SelectedTypes is Auto.</p>
     * @param boolean $CaseInsensitive <p>Whether model name matching is case-insensitive. When enabled, the request model name is compared with the MatchModelName rule without case sensitivity during ModelName routing. This is supported only when the gateway version &gt;= 3.9.9. For earlier versions, this field is returned as null.</p>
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

        if (array_key_exists("IntentRouteConfig",$param) and $param["IntentRouteConfig"] !== null) {
            $this->IntentRouteConfig = new AIGWIntentRoute();
            $this->IntentRouteConfig->deserialize($param["IntentRouteConfig"]);
        }

        if (array_key_exists("LatencyPriorityConfig",$param) and $param["LatencyPriorityConfig"] !== null) {
            $this->LatencyPriorityConfig = new AIGWLatencyPriorityConfig();
            $this->LatencyPriorityConfig->deserialize($param["LatencyPriorityConfig"]);
        }

        if (array_key_exists("CacheAwareRouteConfig",$param) and $param["CacheAwareRouteConfig"] !== null) {
            $this->CacheAwareRouteConfig = new AIGWCacheAwareRouteConfig();
            $this->CacheAwareRouteConfig->deserialize($param["CacheAwareRouteConfig"]);
        }

        if (array_key_exists("TokenLengthRouteConfig",$param) and $param["TokenLengthRouteConfig"] !== null) {
            $this->TokenLengthRouteConfig = new AIGWTokenLengthRoute();
            $this->TokenLengthRouteConfig->deserialize($param["TokenLengthRouteConfig"]);
        }

        if (array_key_exists("RouteSessionAffinityConfig",$param) and $param["RouteSessionAffinityConfig"] !== null) {
            $this->RouteSessionAffinityConfig = new AIGWRouteSessionAffinityConfig();
            $this->RouteSessionAffinityConfig->deserialize($param["RouteSessionAffinityConfig"]);
        }

        if (array_key_exists("AutoRouteConfig",$param) and $param["AutoRouteConfig"] !== null) {
            $this->AutoRouteConfig = new AIGWAutoRouteConfig();
            $this->AutoRouteConfig->deserialize($param["AutoRouteConfig"]);
        }

        if (array_key_exists("CaseInsensitive",$param) and $param["CaseInsensitive"] !== null) {
            $this->CaseInsensitive = $param["CaseInsensitive"];
        }
    }
}
