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
 * ModifyCloudNativeAPIGatewayLLMModelAPI request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway ID.</p>
 * @method string getModelAPIId() Obtain <p>ModelAPI ID, which is a globally unique identifier.</p>
 * @method void setModelAPIId(string $ModelAPIId) Set <p>ModelAPI ID, which is a globally unique identifier.</p>
 * @method string getName() Obtain <p>Model API name, containing up to 60 characters.</p>
 * @method void setName(string $Name) Set <p>Model API name, containing up to 60 characters.</p>
 * @method string getBasePath() Obtain <p>Unified prefix path (optional). For example, /v1/openai.</p>
 * @method void setBasePath(string $BasePath) Set <p>Unified prefix path (optional). For example, /v1/openai.</p>
 * @method string getDescription() Obtain <p>Model API description, containing up to 200 characters.</p>
 * @method void setDescription(string $Description) Set <p>Model API description, containing up to 200 characters.</p>
 * @method array getListModelServiceId() Obtain <p>List of associated ModelService IDs, 1 to 10 items. When modifying ModelService routes, you must pass in both non-empty ListModelServiceId and ModelServiceRoute, or omit both fields at the same time.</p>
 * @method void setListModelServiceId(array $ListModelServiceId) Set <p>List of associated ModelService IDs, 1 to 10 items. When modifying ModelService routes, you must pass in both non-empty ListModelServiceId and ModelServiceRoute, or omit both fields at the same time.</p>
 * @method CloudNativeAPIGatewayLLMModelServiceRoute getModelServiceRoute() Obtain <p>Multi-model service routing policy. AUTO intelligent compression is controlled by AutoRouteConfig.CompressionEnabled. Route modification is a full replacement, and if this switch is not passed, intelligent compression is considered disabled. When modifying ModelService routes, you must pass in both ModelServiceRoute and non-empty ListModelServiceId, or omit both fields at the same time.</p>
 * @method void setModelServiceRoute(CloudNativeAPIGatewayLLMModelServiceRoute $ModelServiceRoute) Set <p>Multi-model service routing policy. AUTO intelligent compression is controlled by AutoRouteConfig.CompressionEnabled. Route modification is a full replacement, and if this switch is not passed, intelligent compression is considered disabled. When modifying ModelService routes, you must pass in both ModelServiceRoute and non-empty ListModelServiceId, or omit both fields at the same time.</p>
 * @method array getMatchHeaders() Obtain <p>Header route matching rule. Currently, only Operator=exact is supported.</p>
 * @method void setMatchHeaders(array $MatchHeaders) Set <p>Header route matching rule. Currently, only Operator=exact is supported.</p>
 * @method AIGWModelNameRoute getModelNameRoute() Obtain <p>Full final state configuration for matching the model API by the top-level model field in the request body. To retain the current value, you must submit the complete object. Omission or null indicates clearing.</p>
 * @method void setModelNameRoute(AIGWModelNameRoute $ModelNameRoute) Set <p>Full final state configuration for matching the model API by the top-level model field in the request body. To retain the current value, you must submit the complete object. Omission or null indicates clearing.</p>
 * @method boolean getEnableCrossServiceFallback() Obtain <p>Whether to enable cross-service Fallback.</p>
 * @method void setEnableCrossServiceFallback(boolean $EnableCrossServiceFallback) Set <p>Whether to enable cross-service Fallback.</p>
 * @method AIGWCrossServiceFallbackConfig getCrossServiceFallbackConfig() Obtain <p>Cross-service Fallback configuration. Required when EnableCrossServiceFallback=true.</p>
 * @method void setCrossServiceFallbackConfig(AIGWCrossServiceFallbackConfig $CrossServiceFallbackConfig) Set <p>Cross-service Fallback configuration. Required when EnableCrossServiceFallback=true.</p>
 * @method AIGWTagFilter getTagFilter() Obtain <p>Tag filtering policy. Requires gateway version 3.9.4 or later.</p>
 * @method void setTagFilter(AIGWTagFilter $TagFilter) Set <p>Tag filtering policy. Requires gateway version 3.9.4 or later.</p>
 * @method AIGWLogConfig getLogConfig() Obtain <p>Log output configuration. Requires gateway version 3.9.4 or later.</p>
 * @method void setLogConfig(AIGWLogConfig $LogConfig) Set <p>Log output configuration. Requires gateway version 3.9.4 or later.</p>
 * @method AIGWRerankMaxDocumentsConfig getMaxDocumentsConfig() Obtain <p>Configuration for the maximum document count limit in the AI Gateway Rerank scenario.</p>
 * @method void setMaxDocumentsConfig(AIGWRerankMaxDocumentsConfig $MaxDocumentsConfig) Set <p>Configuration for the maximum document count limit in the AI Gateway Rerank scenario.</p>
 * @method AIGWSensitiveWordRoute getSensitiveWordRoute() Obtain Sensitive information routing configuration. PolicyIds can select up to 10 unique content security policies that are enabled and whose effective scope covers this model API.
 * @method void setSensitiveWordRoute(AIGWSensitiveWordRoute $SensitiveWordRoute) Set Sensitive information routing configuration. PolicyIds can select up to 10 unique content security policies that are enabled and whose effective scope covers this model API.
 * @method AIGWPriorityScheduleConfig getPriorityScheduleConfig() Obtain <p>Request priority configuration.</p>
 * @method void setPriorityScheduleConfig(AIGWPriorityScheduleConfig $PriorityScheduleConfig) Set <p>Request priority configuration.</p>
 * @method string getStandardModelName() Obtain <p>Top-level standard model name of a single-model API. If not passed, the original value is retained. Pass an empty string to clear it, or pass a non-empty string to set a new value. It can be set only in single-model scenarios. If a top-level standard model name is already configured, clear this field before switching to multi-model routing. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 * @method void setStandardModelName(string $StandardModelName) Set <p>Top-level standard model name of a single-model API. If not passed, the original value is retained. Pass an empty string to clear it, or pass a non-empty string to set a new value. It can be set only in single-model scenarios. If a top-level standard model name is already configured, clear this field before switching to multi-model routing. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 */
class ModifyCloudNativeAPIGatewayLLMModelAPIRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>ModelAPI ID, which is a globally unique identifier.</p>
     */
    public $ModelAPIId;

    /**
     * @var string <p>Model API name, containing up to 60 characters.</p>
     */
    public $Name;

    /**
     * @var string <p>Unified prefix path (optional). For example, /v1/openai.</p>
     */
    public $BasePath;

    /**
     * @var string <p>Model API description, containing up to 200 characters.</p>
     */
    public $Description;

    /**
     * @var array <p>List of associated ModelService IDs, 1 to 10 items. When modifying ModelService routes, you must pass in both non-empty ListModelServiceId and ModelServiceRoute, or omit both fields at the same time.</p>
     */
    public $ListModelServiceId;

    /**
     * @var CloudNativeAPIGatewayLLMModelServiceRoute <p>Multi-model service routing policy. AUTO intelligent compression is controlled by AutoRouteConfig.CompressionEnabled. Route modification is a full replacement, and if this switch is not passed, intelligent compression is considered disabled. When modifying ModelService routes, you must pass in both ModelServiceRoute and non-empty ListModelServiceId, or omit both fields at the same time.</p>
     */
    public $ModelServiceRoute;

    /**
     * @var array <p>Header route matching rule. Currently, only Operator=exact is supported.</p>
     */
    public $MatchHeaders;

    /**
     * @var AIGWModelNameRoute <p>Full final state configuration for matching the model API by the top-level model field in the request body. To retain the current value, you must submit the complete object. Omission or null indicates clearing.</p>
     */
    public $ModelNameRoute;

    /**
     * @var boolean <p>Whether to enable cross-service Fallback.</p>
     */
    public $EnableCrossServiceFallback;

    /**
     * @var AIGWCrossServiceFallbackConfig <p>Cross-service Fallback configuration. Required when EnableCrossServiceFallback=true.</p>
     */
    public $CrossServiceFallbackConfig;

    /**
     * @var AIGWTagFilter <p>Tag filtering policy. Requires gateway version 3.9.4 or later.</p>
     */
    public $TagFilter;

    /**
     * @var AIGWLogConfig <p>Log output configuration. Requires gateway version 3.9.4 or later.</p>
     */
    public $LogConfig;

    /**
     * @var AIGWRerankMaxDocumentsConfig <p>Configuration for the maximum document count limit in the AI Gateway Rerank scenario.</p>
     */
    public $MaxDocumentsConfig;

    /**
     * @var AIGWSensitiveWordRoute Sensitive information routing configuration. PolicyIds can select up to 10 unique content security policies that are enabled and whose effective scope covers this model API.
     */
    public $SensitiveWordRoute;

    /**
     * @var AIGWPriorityScheduleConfig <p>Request priority configuration.</p>
     */
    public $PriorityScheduleConfig;

    /**
     * @var string <p>Top-level standard model name of a single-model API. If not passed, the original value is retained. Pass an empty string to clear it, or pass a non-empty string to set a new value. It can be set only in single-model scenarios. If a top-level standard model name is already configured, clear this field before switching to multi-model routing. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
     */
    public $StandardModelName;

    /**
     * @param string $GatewayId <p>Gateway ID.</p>
     * @param string $ModelAPIId <p>ModelAPI ID, which is a globally unique identifier.</p>
     * @param string $Name <p>Model API name, containing up to 60 characters.</p>
     * @param string $BasePath <p>Unified prefix path (optional). For example, /v1/openai.</p>
     * @param string $Description <p>Model API description, containing up to 200 characters.</p>
     * @param array $ListModelServiceId <p>List of associated ModelService IDs, 1 to 10 items. When modifying ModelService routes, you must pass in both non-empty ListModelServiceId and ModelServiceRoute, or omit both fields at the same time.</p>
     * @param CloudNativeAPIGatewayLLMModelServiceRoute $ModelServiceRoute <p>Multi-model service routing policy. AUTO intelligent compression is controlled by AutoRouteConfig.CompressionEnabled. Route modification is a full replacement, and if this switch is not passed, intelligent compression is considered disabled. When modifying ModelService routes, you must pass in both ModelServiceRoute and non-empty ListModelServiceId, or omit both fields at the same time.</p>
     * @param array $MatchHeaders <p>Header route matching rule. Currently, only Operator=exact is supported.</p>
     * @param AIGWModelNameRoute $ModelNameRoute <p>Full final state configuration for matching the model API by the top-level model field in the request body. To retain the current value, you must submit the complete object. Omission or null indicates clearing.</p>
     * @param boolean $EnableCrossServiceFallback <p>Whether to enable cross-service Fallback.</p>
     * @param AIGWCrossServiceFallbackConfig $CrossServiceFallbackConfig <p>Cross-service Fallback configuration. Required when EnableCrossServiceFallback=true.</p>
     * @param AIGWTagFilter $TagFilter <p>Tag filtering policy. Requires gateway version 3.9.4 or later.</p>
     * @param AIGWLogConfig $LogConfig <p>Log output configuration. Requires gateway version 3.9.4 or later.</p>
     * @param AIGWRerankMaxDocumentsConfig $MaxDocumentsConfig <p>Configuration for the maximum document count limit in the AI Gateway Rerank scenario.</p>
     * @param AIGWSensitiveWordRoute $SensitiveWordRoute Sensitive information routing configuration. PolicyIds can select up to 10 unique content security policies that are enabled and whose effective scope covers this model API.
     * @param AIGWPriorityScheduleConfig $PriorityScheduleConfig <p>Request priority configuration.</p>
     * @param string $StandardModelName <p>Top-level standard model name of a single-model API. If not passed, the original value is retained. Pass an empty string to clear it, or pass a non-empty string to set a new value. It can be set only in single-model scenarios. If a top-level standard model name is already configured, clear this field before switching to multi-model routing. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("ModelAPIId",$param) and $param["ModelAPIId"] !== null) {
            $this->ModelAPIId = $param["ModelAPIId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("BasePath",$param) and $param["BasePath"] !== null) {
            $this->BasePath = $param["BasePath"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ListModelServiceId",$param) and $param["ListModelServiceId"] !== null) {
            $this->ListModelServiceId = $param["ListModelServiceId"];
        }

        if (array_key_exists("ModelServiceRoute",$param) and $param["ModelServiceRoute"] !== null) {
            $this->ModelServiceRoute = new CloudNativeAPIGatewayLLMModelServiceRoute();
            $this->ModelServiceRoute->deserialize($param["ModelServiceRoute"]);
        }

        if (array_key_exists("MatchHeaders",$param) and $param["MatchHeaders"] !== null) {
            $this->MatchHeaders = [];
            foreach ($param["MatchHeaders"] as $key => $value){
                $obj = new AIGWKVMatch();
                $obj->deserialize($value);
                array_push($this->MatchHeaders, $obj);
            }
        }

        if (array_key_exists("ModelNameRoute",$param) and $param["ModelNameRoute"] !== null) {
            $this->ModelNameRoute = new AIGWModelNameRoute();
            $this->ModelNameRoute->deserialize($param["ModelNameRoute"]);
        }

        if (array_key_exists("EnableCrossServiceFallback",$param) and $param["EnableCrossServiceFallback"] !== null) {
            $this->EnableCrossServiceFallback = $param["EnableCrossServiceFallback"];
        }

        if (array_key_exists("CrossServiceFallbackConfig",$param) and $param["CrossServiceFallbackConfig"] !== null) {
            $this->CrossServiceFallbackConfig = new AIGWCrossServiceFallbackConfig();
            $this->CrossServiceFallbackConfig->deserialize($param["CrossServiceFallbackConfig"]);
        }

        if (array_key_exists("TagFilter",$param) and $param["TagFilter"] !== null) {
            $this->TagFilter = new AIGWTagFilter();
            $this->TagFilter->deserialize($param["TagFilter"]);
        }

        if (array_key_exists("LogConfig",$param) and $param["LogConfig"] !== null) {
            $this->LogConfig = new AIGWLogConfig();
            $this->LogConfig->deserialize($param["LogConfig"]);
        }

        if (array_key_exists("MaxDocumentsConfig",$param) and $param["MaxDocumentsConfig"] !== null) {
            $this->MaxDocumentsConfig = new AIGWRerankMaxDocumentsConfig();
            $this->MaxDocumentsConfig->deserialize($param["MaxDocumentsConfig"]);
        }

        if (array_key_exists("SensitiveWordRoute",$param) and $param["SensitiveWordRoute"] !== null) {
            $this->SensitiveWordRoute = new AIGWSensitiveWordRoute();
            $this->SensitiveWordRoute->deserialize($param["SensitiveWordRoute"]);
        }

        if (array_key_exists("PriorityScheduleConfig",$param) and $param["PriorityScheduleConfig"] !== null) {
            $this->PriorityScheduleConfig = new AIGWPriorityScheduleConfig();
            $this->PriorityScheduleConfig->deserialize($param["PriorityScheduleConfig"]);
        }

        if (array_key_exists("StandardModelName",$param) and $param["StandardModelName"] !== null) {
            $this->StandardModelName = $param["StandardModelName"];
        }
    }
}
