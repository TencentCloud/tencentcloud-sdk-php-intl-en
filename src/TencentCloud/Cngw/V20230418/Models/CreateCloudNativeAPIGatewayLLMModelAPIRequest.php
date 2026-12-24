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
 * CreateCloudNativeAPIGatewayLLMModelAPI request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway ID.</p>
 * @method string getName() Obtain <p>Model API name, containing up to 60 characters. It must be unique within the same gateway.</p>
 * @method void setName(string $Name) Set <p>Model API name, containing up to 60 characters. It must be unique within the same gateway.</p>
 * @method string getSceneType() Obtain <p>Business scenario.</p><p>Valid values:</p><ul><li>Chat: Chat</li><li>Image: Image (requires gateway version 3.9.3 or later)</li></ul>
 * @method void setSceneType(string $SceneType) Set <p>Business scenario.</p><p>Valid values:</p><ul><li>Chat: Chat</li><li>Image: Image (requires gateway version 3.9.3 or later)</li></ul>
 * @method string getRequestProtocol() Obtain <p>Request protocol (lowercase). Currently, only the following is supported:</p><ul><li>openai</li></ul>
 * @method void setRequestProtocol(string $RequestProtocol) Set <p>Request protocol (lowercase). Currently, only the following is supported:</p><ul><li>openai</li></ul>
 * @method array getListModelServiceId() Obtain <p>List of associated ModelService IDs, 1 to 10 items.</p><p>Note: The field name is recommended to be changed to ModelServiceIds, and is currently retained for compatibility.</p>
 * @method void setListModelServiceId(array $ListModelServiceId) Set <p>List of associated ModelService IDs, 1 to 10 items.</p><p>Note: The field name is recommended to be changed to ModelServiceIds, and is currently retained for compatibility.</p>
 * @method array getRouteList() Obtain <p>Route list, containing at least 1 route. Each route includes Kong route attributes such as Methods, Paths, and Hosts.</p>
 * @method void setRouteList(array $RouteList) Set <p>Route list, containing at least 1 route. Each route includes Kong route attributes such as Methods, Paths, and Hosts.</p>
 * @method string getBasePath() Obtain <p>Unified prefix path (optional). For example, /v1/openai.</p>
 * @method void setBasePath(string $BasePath) Set <p>Unified prefix path (optional). For example, /v1/openai.</p>
 * @method string getDescription() Obtain <p>Model API description, containing up to 200 characters.</p>
 * @method void setDescription(string $Description) Set <p>Model API description, containing up to 200 characters.</p>
 * @method CloudNativeAPIGatewayLLMModelServiceRoute getModelServiceRoute() Obtain Multi-model service routing policy. AUTO intelligent compression is controlled by AutoRouteConfig.CompressionEnabled. Route modification is a full replacement, and if this switch is not passed, intelligent compression is considered disabled.
 * @method void setModelServiceRoute(CloudNativeAPIGatewayLLMModelServiceRoute $ModelServiceRoute) Set Multi-model service routing policy. AUTO intelligent compression is controlled by AutoRouteConfig.CompressionEnabled. Route modification is a full replacement, and if this switch is not passed, intelligent compression is considered disabled.
 * @method array getMatchHeaders() Obtain <p>Header route matching rule. Currently, only Operator=exact is supported.</p>
 * @method void setMatchHeaders(array $MatchHeaders) Set <p>Header route matching rule. Currently, only Operator=exact is supported.</p>
 * @method boolean getEnableCrossServiceFallback() Obtain <p>Whether to enable cross-service Fallback. If enabled, CrossServiceFallbackConfig is required.</p>
 * @method void setEnableCrossServiceFallback(boolean $EnableCrossServiceFallback) Set <p>Whether to enable cross-service Fallback. If enabled, CrossServiceFallbackConfig is required.</p>
 * @method AIGWCrossServiceFallbackConfig getCrossServiceFallbackConfig() Obtain <p>Cross-service Fallback configuration. Required when EnableCrossServiceFallback=true.</p>
 * @method void setCrossServiceFallbackConfig(AIGWCrossServiceFallbackConfig $CrossServiceFallbackConfig) Set <p>Cross-service Fallback configuration. Required when EnableCrossServiceFallback=true.</p>
 * @method AIGWTagFilter getTagFilter() Obtain <p>Tag filtering policy. Requires gateway version 3.9.4 or later.</p>
 * @method void setTagFilter(AIGWTagFilter $TagFilter) Set <p>Tag filtering policy. Requires gateway version 3.9.4 or later.</p>
 * @method AIGWLogConfig getLogConfig() Obtain <p>Log output configuration (request/response payloads are written to LLM Log). Requires gateway version 3.9.4 or later.</p>
 * @method void setLogConfig(AIGWLogConfig $LogConfig) Set <p>Log output configuration (request/response payloads are written to LLM Log). Requires gateway version 3.9.4 or later.</p>
 * @method AIGWRerankMaxDocumentsConfig getMaxDocumentsConfig() Obtain <p>Advanced configuration for the maximum document count in the Rerank scenario.</p>
 * @method void setMaxDocumentsConfig(AIGWRerankMaxDocumentsConfig $MaxDocumentsConfig) Set <p>Advanced configuration for the maximum document count in the Rerank scenario.</p>
 * @method AIGWSensitiveWordRoute getSensitiveWordRoute() Obtain Sensitive information routing configuration. PolicyIds can select up to 10 unique content security policies that are enabled and whose effective scope covers this model API.
 * @method void setSensitiveWordRoute(AIGWSensitiveWordRoute $SensitiveWordRoute) Set Sensitive information routing configuration. PolicyIds can select up to 10 unique content security policies that are enabled and whose effective scope covers this model API.
 * @method AIGWPriorityScheduleConfig getPriorityScheduleConfig() Obtain <p>Request priority scheduling configuration.</p>
 * @method void setPriorityScheduleConfig(AIGWPriorityScheduleConfig $PriorityScheduleConfig) Set <p>Request priority scheduling configuration.</p>
 * @method AIGWModelNameRoute getModelNameRoute() Obtain <p>Entry routing configuration for selecting a model API based on the top-level model field in the request body. Passing an object enables this feature, and ModelNames must be a non-empty list. If not passed, this feature is disabled. It is used only for supported POST routes in the Chat scenario: /v1/chat/completions and /v1/responses of the openai protocol, or /v1/messages of the anthropic protocol. For public cloud, gateway version 3.9.8 or later is required. For TCS, version 3.9.6 or later is required.</p>
 * @method void setModelNameRoute(AIGWModelNameRoute $ModelNameRoute) Set <p>Entry routing configuration for selecting a model API based on the top-level model field in the request body. Passing an object enables this feature, and ModelNames must be a non-empty list. If not passed, this feature is disabled. It is used only for supported POST routes in the Chat scenario: /v1/chat/completions and /v1/responses of the openai protocol, or /v1/messages of the anthropic protocol. For public cloud, gateway version 3.9.8 or later is required. For TCS, version 3.9.6 or later is required.</p>
 * @method string getStandardModelName() Obtain <p>Top-level standard model name of a single-model API. It can be set only when ListModelServiceId contains one model service and ModelServiceRoute is not configured. In multi-model scenarios, configure it in the corresponding route or fallback entry. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 * @method void setStandardModelName(string $StandardModelName) Set <p>Top-level standard model name of a single-model API. It can be set only when ListModelServiceId contains one model service and ModelServiceRoute is not configured. In multi-model scenarios, configure it in the corresponding route or fallback entry. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 */
class CreateCloudNativeAPIGatewayLLMModelAPIRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Model API name, containing up to 60 characters. It must be unique within the same gateway.</p>
     */
    public $Name;

    /**
     * @var string <p>Business scenario.</p><p>Valid values:</p><ul><li>Chat: Chat</li><li>Image: Image (requires gateway version 3.9.3 or later)</li></ul>
     */
    public $SceneType;

    /**
     * @var string <p>Request protocol (lowercase). Currently, only the following is supported:</p><ul><li>openai</li></ul>
     */
    public $RequestProtocol;

    /**
     * @var array <p>List of associated ModelService IDs, 1 to 10 items.</p><p>Note: The field name is recommended to be changed to ModelServiceIds, and is currently retained for compatibility.</p>
     */
    public $ListModelServiceId;

    /**
     * @var array <p>Route list, containing at least 1 route. Each route includes Kong route attributes such as Methods, Paths, and Hosts.</p>
     */
    public $RouteList;

    /**
     * @var string <p>Unified prefix path (optional). For example, /v1/openai.</p>
     */
    public $BasePath;

    /**
     * @var string <p>Model API description, containing up to 200 characters.</p>
     */
    public $Description;

    /**
     * @var CloudNativeAPIGatewayLLMModelServiceRoute Multi-model service routing policy. AUTO intelligent compression is controlled by AutoRouteConfig.CompressionEnabled. Route modification is a full replacement, and if this switch is not passed, intelligent compression is considered disabled.
     */
    public $ModelServiceRoute;

    /**
     * @var array <p>Header route matching rule. Currently, only Operator=exact is supported.</p>
     */
    public $MatchHeaders;

    /**
     * @var boolean <p>Whether to enable cross-service Fallback. If enabled, CrossServiceFallbackConfig is required.</p>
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
     * @var AIGWLogConfig <p>Log output configuration (request/response payloads are written to LLM Log). Requires gateway version 3.9.4 or later.</p>
     */
    public $LogConfig;

    /**
     * @var AIGWRerankMaxDocumentsConfig <p>Advanced configuration for the maximum document count in the Rerank scenario.</p>
     */
    public $MaxDocumentsConfig;

    /**
     * @var AIGWSensitiveWordRoute Sensitive information routing configuration. PolicyIds can select up to 10 unique content security policies that are enabled and whose effective scope covers this model API.
     */
    public $SensitiveWordRoute;

    /**
     * @var AIGWPriorityScheduleConfig <p>Request priority scheduling configuration.</p>
     */
    public $PriorityScheduleConfig;

    /**
     * @var AIGWModelNameRoute <p>Entry routing configuration for selecting a model API based on the top-level model field in the request body. Passing an object enables this feature, and ModelNames must be a non-empty list. If not passed, this feature is disabled. It is used only for supported POST routes in the Chat scenario: /v1/chat/completions and /v1/responses of the openai protocol, or /v1/messages of the anthropic protocol. For public cloud, gateway version 3.9.8 or later is required. For TCS, version 3.9.6 or later is required.</p>
     */
    public $ModelNameRoute;

    /**
     * @var string <p>Top-level standard model name of a single-model API. It can be set only when ListModelServiceId contains one model service and ModelServiceRoute is not configured. In multi-model scenarios, configure it in the corresponding route or fallback entry. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
     */
    public $StandardModelName;

    /**
     * @param string $GatewayId <p>Gateway ID.</p>
     * @param string $Name <p>Model API name, containing up to 60 characters. It must be unique within the same gateway.</p>
     * @param string $SceneType <p>Business scenario.</p><p>Valid values:</p><ul><li>Chat: Chat</li><li>Image: Image (requires gateway version 3.9.3 or later)</li></ul>
     * @param string $RequestProtocol <p>Request protocol (lowercase). Currently, only the following is supported:</p><ul><li>openai</li></ul>
     * @param array $ListModelServiceId <p>List of associated ModelService IDs, 1 to 10 items.</p><p>Note: The field name is recommended to be changed to ModelServiceIds, and is currently retained for compatibility.</p>
     * @param array $RouteList <p>Route list, containing at least 1 route. Each route includes Kong route attributes such as Methods, Paths, and Hosts.</p>
     * @param string $BasePath <p>Unified prefix path (optional). For example, /v1/openai.</p>
     * @param string $Description <p>Model API description, containing up to 200 characters.</p>
     * @param CloudNativeAPIGatewayLLMModelServiceRoute $ModelServiceRoute Multi-model service routing policy. AUTO intelligent compression is controlled by AutoRouteConfig.CompressionEnabled. Route modification is a full replacement, and if this switch is not passed, intelligent compression is considered disabled.
     * @param array $MatchHeaders <p>Header route matching rule. Currently, only Operator=exact is supported.</p>
     * @param boolean $EnableCrossServiceFallback <p>Whether to enable cross-service Fallback. If enabled, CrossServiceFallbackConfig is required.</p>
     * @param AIGWCrossServiceFallbackConfig $CrossServiceFallbackConfig <p>Cross-service Fallback configuration. Required when EnableCrossServiceFallback=true.</p>
     * @param AIGWTagFilter $TagFilter <p>Tag filtering policy. Requires gateway version 3.9.4 or later.</p>
     * @param AIGWLogConfig $LogConfig <p>Log output configuration (request/response payloads are written to LLM Log). Requires gateway version 3.9.4 or later.</p>
     * @param AIGWRerankMaxDocumentsConfig $MaxDocumentsConfig <p>Advanced configuration for the maximum document count in the Rerank scenario.</p>
     * @param AIGWSensitiveWordRoute $SensitiveWordRoute Sensitive information routing configuration. PolicyIds can select up to 10 unique content security policies that are enabled and whose effective scope covers this model API.
     * @param AIGWPriorityScheduleConfig $PriorityScheduleConfig <p>Request priority scheduling configuration.</p>
     * @param AIGWModelNameRoute $ModelNameRoute <p>Entry routing configuration for selecting a model API based on the top-level model field in the request body. Passing an object enables this feature, and ModelNames must be a non-empty list. If not passed, this feature is disabled. It is used only for supported POST routes in the Chat scenario: /v1/chat/completions and /v1/responses of the openai protocol, or /v1/messages of the anthropic protocol. For public cloud, gateway version 3.9.8 or later is required. For TCS, version 3.9.6 or later is required.</p>
     * @param string $StandardModelName <p>Top-level standard model name of a single-model API. It can be set only when ListModelServiceId contains one model service and ModelServiceRoute is not configured. In multi-model scenarios, configure it in the corresponding route or fallback entry. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("SceneType",$param) and $param["SceneType"] !== null) {
            $this->SceneType = $param["SceneType"];
        }

        if (array_key_exists("RequestProtocol",$param) and $param["RequestProtocol"] !== null) {
            $this->RequestProtocol = $param["RequestProtocol"];
        }

        if (array_key_exists("ListModelServiceId",$param) and $param["ListModelServiceId"] !== null) {
            $this->ListModelServiceId = $param["ListModelServiceId"];
        }

        if (array_key_exists("RouteList",$param) and $param["RouteList"] !== null) {
            $this->RouteList = [];
            foreach ($param["RouteList"] as $key => $value){
                $obj = new DefaultKongRoute();
                $obj->deserialize($value);
                array_push($this->RouteList, $obj);
            }
        }

        if (array_key_exists("BasePath",$param) and $param["BasePath"] !== null) {
            $this->BasePath = $param["BasePath"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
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

        if (array_key_exists("ModelNameRoute",$param) and $param["ModelNameRoute"] !== null) {
            $this->ModelNameRoute = new AIGWModelNameRoute();
            $this->ModelNameRoute->deserialize($param["ModelNameRoute"]);
        }

        if (array_key_exists("StandardModelName",$param) and $param["StandardModelName"] !== null) {
            $this->StandardModelName = $param["StandardModelName"];
        }
    }
}
