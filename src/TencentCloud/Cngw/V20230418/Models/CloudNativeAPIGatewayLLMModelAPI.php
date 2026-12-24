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
 * LLM ModelAPI.
 *
 * @method string getId() Obtain <p>ModelAPI ID.</p>
 * @method void setId(string $Id) Set <p>ModelAPI ID.</p>
 * @method string getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p>
 * @method string getModifyTime() Obtain <p>Modification time.</p>
 * @method void setModifyTime(string $ModifyTime) Set <p>Modification time.</p>
 * @method string getName() Obtain <p>Unique identifier name of the AI gateway LLM model API. Format: 2 to 50 characters, supporting letters, digits, and underscores.</p>
 * @method void setName(string $Name) Set <p>Unique identifier name of the AI gateway LLM model API. Format: 2 to 50 characters, supporting letters, digits, and underscores.</p>
 * @method string getSceneType() Obtain <p>Specifies the business scenario to be selected. Valid value: Chat.</p>
 * @method void setSceneType(string $SceneType) Set <p>Specifies the business scenario to be selected. Valid value: Chat.</p>
 * @method string getRequestProtocol() Obtain <p>Request protocol corresponding to the business scenario. Valid value: OpenAI (Currently, only OpenAI is supported).</p>
 * @method void setRequestProtocol(string $RequestProtocol) Set <p>Request protocol corresponding to the business scenario. Valid value: OpenAI (Currently, only OpenAI is supported).</p>
 * @method array getRouteList() Obtain <p>List of routes.</p>
 * @method void setRouteList(array $RouteList) Set <p>List of routes.</p>
 * @method string getBasePath() Obtain <p>Specifies the unified prefix for the API. Format: It starts with a slash (/) and can contain letters, digits, and hyphens.</p>
 * @method void setBasePath(string $BasePath) Set <p>Specifies the unified prefix for the API. Format: It starts with a slash (/) and can contain letters, digits, and hyphens.</p>
 * @method boolean getStripPath() Obtain <p>Path simplification.<br>When enabled: client request path -> remove Base Path -> the backend receives a simplified path.<br>When disabled: client request path -> passed to the backend in full.</p>
 * @method void setStripPath(boolean $StripPath) Set <p>Path simplification.<br>When enabled: client request path -> remove Base Path -> the backend receives a simplified path.<br>When disabled: client request path -> passed to the backend in full.</p>
 * @method string getDescription() Obtain <p>Description of the ModelAPI.</p>
 * @method void setDescription(string $Description) Set <p>Description of the ModelAPI.</p>
 * @method string getModelServiceId() Obtain <p>ModelService ID.</p>
 * @method void setModelServiceId(string $ModelServiceId) Set <p>ModelService ID.</p>
 * @method string getModelServiceName() Obtain <p>ModelService name.</p>
 * @method void setModelServiceName(string $ModelServiceName) Set <p>ModelService name.</p>
 * @method CloudNativeAPIGatewayLLMModelServiceRoute getModelServiceRoute() Obtain <p>ModelService routing policy (how to route to the ModelService).</p>
 * @method void setModelServiceRoute(CloudNativeAPIGatewayLLMModelServiceRoute $ModelServiceRoute) Set <p>ModelService routing policy (how to route to the ModelService).</p>
 * @method array getMatchHeaders() Obtain <p>HTTP request header matching rule, used to route to different ModelServices based on request headers.</p>
 * @method void setMatchHeaders(array $MatchHeaders) Set <p>HTTP request header matching rule, used to route to different ModelServices based on request headers.</p>
 * @method boolean getEnableCrossServiceFallback() Obtain <p>Whether to enable cross-service fallback.</p>
 * @method void setEnableCrossServiceFallback(boolean $EnableCrossServiceFallback) Set <p>Whether to enable cross-service fallback.</p>
 * @method AIGWCrossServiceFallbackConfig getCrossServiceFallbackConfig() Obtain <p>Cross-service fallback configuration details.</p>
 * @method void setCrossServiceFallbackConfig(AIGWCrossServiceFallbackConfig $CrossServiceFallbackConfig) Set <p>Cross-service fallback configuration details.</p>
 * @method boolean getDescribeCloudNativeAPIGatewayLLMModelAPI() Obtain <p>Whether to display the ModelAPI.</p>
 * @method void setDescribeCloudNativeAPIGatewayLLMModelAPI(boolean $DescribeCloudNativeAPIGatewayLLMModelAPI) Set <p>Whether to display the ModelAPI.</p>
 * @method AIGWTagFilter getTagFilter() Obtain <p>Tag.</p>
 * @method void setTagFilter(AIGWTagFilter $TagFilter) Set <p>Tag.</p>
 * @method AIGWLogConfig getLogConfig() Obtain <p>Log display-related switches.</p>
 * @method void setLogConfig(AIGWLogConfig $LogConfig) Set <p>Log display-related switches.</p>
 * @method AIGWLogDesensitizeConfig getLogDesensitizeConfig() Obtain <p>Log data masking rule.</p>
 * @method void setLogDesensitizeConfig(AIGWLogDesensitizeConfig $LogDesensitizeConfig) Set <p>Log data masking rule.</p>
 * @method AIGWForwardDesensitizeConfig getForwardDesensitizeConfig() Obtain <p>Forwarding data masking rule.</p>
 * @method void setForwardDesensitizeConfig(AIGWForwardDesensitizeConfig $ForwardDesensitizeConfig) Set <p>Forwarding data masking rule.</p>
 * @method AIGWRerankMaxDocumentsConfig getMaxDocumentsConfig() Obtain <p>Upper limit of rerank documents.</p>
 * @method void setMaxDocumentsConfig(AIGWRerankMaxDocumentsConfig $MaxDocumentsConfig) Set <p>Upper limit of rerank documents.</p>
 * @method AIGWSensitiveWordRoute getSensitiveWordRoute() Obtain <p>Sensitive word routing configuration.</p>
 * @method void setSensitiveWordRoute(AIGWSensitiveWordRoute $SensitiveWordRoute) Set <p>Sensitive word routing configuration.</p>
 * @method array getConsumerGroupModelScopes() Obtain <p>Consumer group model scope.</p>
 * @method void setConsumerGroupModelScopes(array $ConsumerGroupModelScopes) Set <p>Consumer group model scope.</p>
 * @method AIGWConsumerModelScope getConsumerInheritModelScope() Obtain <p>Model scope inherited by the consumer.</p>
 * @method void setConsumerInheritModelScope(AIGWConsumerModelScope $ConsumerInheritModelScope) Set <p>Model scope inherited by the consumer.</p>
 * @method array getConsumerDirectModelScopes() Obtain <p>Consumer model scope.</p>
 * @method void setConsumerDirectModelScopes(array $ConsumerDirectModelScopes) Set <p>Consumer model scope.</p>
 * @method array getSecretKeyModelScopes() Obtain <p>Consumer key model scope.</p>
 * @method void setSecretKeyModelScopes(array $SecretKeyModelScopes) Set <p>Consumer key model scope.</p>
 * @method AIGWPriorityScheduleConfig getPriorityScheduleConfig() Obtain <p>Request priority configuration.</p>
 * @method void setPriorityScheduleConfig(AIGWPriorityScheduleConfig $PriorityScheduleConfig) Set <p>Request priority configuration.</p>
 * @method boolean getPlaygroundAvailable() Obtain <p>Whether the ModelAPI supports debugging in Playground.</p>
 * @method void setPlaygroundAvailable(boolean $PlaygroundAvailable) Set <p>Whether the ModelAPI supports debugging in Playground.</p>
 * @method AIGWModelNameRoute getModelNameRoute() Obtain <p>Entry model name routing rule currently configured for the model API. It matches the name or alias in ModelNames based on the top-level model field in the request body. If not configured, this entry routing rule is not enabled.</p>
 * @method void setModelNameRoute(AIGWModelNameRoute $ModelNameRoute) Set <p>Entry model name routing rule currently configured for the model API. It matches the name or alias in ModelNames based on the top-level model field in the request body. If not configured, this entry routing rule is not enabled.</p>
 * @method string getStandardModelName() Obtain <p>Top-level standard model name currently configured for the single-model API. It applies only to the associated TIONE model service. If empty, it is not configured. In multi-model scenarios, the standard model name is returned in each route or fallback entry.</p>
 * @method void setStandardModelName(string $StandardModelName) Set <p>Top-level standard model name currently configured for the single-model API. It applies only to the associated TIONE model service. If empty, it is not configured. In multi-model scenarios, the standard model name is returned in each route or fallback entry.</p>
 */
class CloudNativeAPIGatewayLLMModelAPI extends AbstractModel
{
    /**
     * @var string <p>ModelAPI ID.</p>
     */
    public $Id;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Modification time.</p>
     */
    public $ModifyTime;

    /**
     * @var string <p>Unique identifier name of the AI gateway LLM model API. Format: 2 to 50 characters, supporting letters, digits, and underscores.</p>
     */
    public $Name;

    /**
     * @var string <p>Specifies the business scenario to be selected. Valid value: Chat.</p>
     */
    public $SceneType;

    /**
     * @var string <p>Request protocol corresponding to the business scenario. Valid value: OpenAI (Currently, only OpenAI is supported).</p>
     */
    public $RequestProtocol;

    /**
     * @var array <p>List of routes.</p>
     */
    public $RouteList;

    /**
     * @var string <p>Specifies the unified prefix for the API. Format: It starts with a slash (/) and can contain letters, digits, and hyphens.</p>
     */
    public $BasePath;

    /**
     * @var boolean <p>Path simplification.<br>When enabled: client request path -> remove Base Path -> the backend receives a simplified path.<br>When disabled: client request path -> passed to the backend in full.</p>
     */
    public $StripPath;

    /**
     * @var string <p>Description of the ModelAPI.</p>
     */
    public $Description;

    /**
     * @var string <p>ModelService ID.</p>
     */
    public $ModelServiceId;

    /**
     * @var string <p>ModelService name.</p>
     */
    public $ModelServiceName;

    /**
     * @var CloudNativeAPIGatewayLLMModelServiceRoute <p>ModelService routing policy (how to route to the ModelService).</p>
     */
    public $ModelServiceRoute;

    /**
     * @var array <p>HTTP request header matching rule, used to route to different ModelServices based on request headers.</p>
     */
    public $MatchHeaders;

    /**
     * @var boolean <p>Whether to enable cross-service fallback.</p>
     */
    public $EnableCrossServiceFallback;

    /**
     * @var AIGWCrossServiceFallbackConfig <p>Cross-service fallback configuration details.</p>
     */
    public $CrossServiceFallbackConfig;

    /**
     * @var boolean <p>Whether to display the ModelAPI.</p>
     */
    public $DescribeCloudNativeAPIGatewayLLMModelAPI;

    /**
     * @var AIGWTagFilter <p>Tag.</p>
     */
    public $TagFilter;

    /**
     * @var AIGWLogConfig <p>Log display-related switches.</p>
     */
    public $LogConfig;

    /**
     * @var AIGWLogDesensitizeConfig <p>Log data masking rule.</p>
     */
    public $LogDesensitizeConfig;

    /**
     * @var AIGWForwardDesensitizeConfig <p>Forwarding data masking rule.</p>
     */
    public $ForwardDesensitizeConfig;

    /**
     * @var AIGWRerankMaxDocumentsConfig <p>Upper limit of rerank documents.</p>
     */
    public $MaxDocumentsConfig;

    /**
     * @var AIGWSensitiveWordRoute <p>Sensitive word routing configuration.</p>
     */
    public $SensitiveWordRoute;

    /**
     * @var array <p>Consumer group model scope.</p>
     */
    public $ConsumerGroupModelScopes;

    /**
     * @var AIGWConsumerModelScope <p>Model scope inherited by the consumer.</p>
     */
    public $ConsumerInheritModelScope;

    /**
     * @var array <p>Consumer model scope.</p>
     */
    public $ConsumerDirectModelScopes;

    /**
     * @var array <p>Consumer key model scope.</p>
     */
    public $SecretKeyModelScopes;

    /**
     * @var AIGWPriorityScheduleConfig <p>Request priority configuration.</p>
     */
    public $PriorityScheduleConfig;

    /**
     * @var boolean <p>Whether the ModelAPI supports debugging in Playground.</p>
     */
    public $PlaygroundAvailable;

    /**
     * @var AIGWModelNameRoute <p>Entry model name routing rule currently configured for the model API. It matches the name or alias in ModelNames based on the top-level model field in the request body. If not configured, this entry routing rule is not enabled.</p>
     */
    public $ModelNameRoute;

    /**
     * @var string <p>Top-level standard model name currently configured for the single-model API. It applies only to the associated TIONE model service. If empty, it is not configured. In multi-model scenarios, the standard model name is returned in each route or fallback entry.</p>
     */
    public $StandardModelName;

    /**
     * @param string $Id <p>ModelAPI ID.</p>
     * @param string $CreateTime <p>Creation time.</p>
     * @param string $ModifyTime <p>Modification time.</p>
     * @param string $Name <p>Unique identifier name of the AI gateway LLM model API. Format: 2 to 50 characters, supporting letters, digits, and underscores.</p>
     * @param string $SceneType <p>Specifies the business scenario to be selected. Valid value: Chat.</p>
     * @param string $RequestProtocol <p>Request protocol corresponding to the business scenario. Valid value: OpenAI (Currently, only OpenAI is supported).</p>
     * @param array $RouteList <p>List of routes.</p>
     * @param string $BasePath <p>Specifies the unified prefix for the API. Format: It starts with a slash (/) and can contain letters, digits, and hyphens.</p>
     * @param boolean $StripPath <p>Path simplification.<br>When enabled: client request path -> remove Base Path -> the backend receives a simplified path.<br>When disabled: client request path -> passed to the backend in full.</p>
     * @param string $Description <p>Description of the ModelAPI.</p>
     * @param string $ModelServiceId <p>ModelService ID.</p>
     * @param string $ModelServiceName <p>ModelService name.</p>
     * @param CloudNativeAPIGatewayLLMModelServiceRoute $ModelServiceRoute <p>ModelService routing policy (how to route to the ModelService).</p>
     * @param array $MatchHeaders <p>HTTP request header matching rule, used to route to different ModelServices based on request headers.</p>
     * @param boolean $EnableCrossServiceFallback <p>Whether to enable cross-service fallback.</p>
     * @param AIGWCrossServiceFallbackConfig $CrossServiceFallbackConfig <p>Cross-service fallback configuration details.</p>
     * @param boolean $DescribeCloudNativeAPIGatewayLLMModelAPI <p>Whether to display the ModelAPI.</p>
     * @param AIGWTagFilter $TagFilter <p>Tag.</p>
     * @param AIGWLogConfig $LogConfig <p>Log display-related switches.</p>
     * @param AIGWLogDesensitizeConfig $LogDesensitizeConfig <p>Log data masking rule.</p>
     * @param AIGWForwardDesensitizeConfig $ForwardDesensitizeConfig <p>Forwarding data masking rule.</p>
     * @param AIGWRerankMaxDocumentsConfig $MaxDocumentsConfig <p>Upper limit of rerank documents.</p>
     * @param AIGWSensitiveWordRoute $SensitiveWordRoute <p>Sensitive word routing configuration.</p>
     * @param array $ConsumerGroupModelScopes <p>Consumer group model scope.</p>
     * @param AIGWConsumerModelScope $ConsumerInheritModelScope <p>Model scope inherited by the consumer.</p>
     * @param array $ConsumerDirectModelScopes <p>Consumer model scope.</p>
     * @param array $SecretKeyModelScopes <p>Consumer key model scope.</p>
     * @param AIGWPriorityScheduleConfig $PriorityScheduleConfig <p>Request priority configuration.</p>
     * @param boolean $PlaygroundAvailable <p>Whether the ModelAPI supports debugging in Playground.</p>
     * @param AIGWModelNameRoute $ModelNameRoute <p>Entry model name routing rule currently configured for the model API. It matches the name or alias in ModelNames based on the top-level model field in the request body. If not configured, this entry routing rule is not enabled.</p>
     * @param string $StandardModelName <p>Top-level standard model name currently configured for the single-model API. It applies only to the associated TIONE model service. If empty, it is not configured. In multi-model scenarios, the standard model name is returned in each route or fallback entry.</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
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

        if (array_key_exists("StripPath",$param) and $param["StripPath"] !== null) {
            $this->StripPath = $param["StripPath"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ModelServiceId",$param) and $param["ModelServiceId"] !== null) {
            $this->ModelServiceId = $param["ModelServiceId"];
        }

        if (array_key_exists("ModelServiceName",$param) and $param["ModelServiceName"] !== null) {
            $this->ModelServiceName = $param["ModelServiceName"];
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

        if (array_key_exists("DescribeCloudNativeAPIGatewayLLMModelAPI",$param) and $param["DescribeCloudNativeAPIGatewayLLMModelAPI"] !== null) {
            $this->DescribeCloudNativeAPIGatewayLLMModelAPI = $param["DescribeCloudNativeAPIGatewayLLMModelAPI"];
        }

        if (array_key_exists("TagFilter",$param) and $param["TagFilter"] !== null) {
            $this->TagFilter = new AIGWTagFilter();
            $this->TagFilter->deserialize($param["TagFilter"]);
        }

        if (array_key_exists("LogConfig",$param) and $param["LogConfig"] !== null) {
            $this->LogConfig = new AIGWLogConfig();
            $this->LogConfig->deserialize($param["LogConfig"]);
        }

        if (array_key_exists("LogDesensitizeConfig",$param) and $param["LogDesensitizeConfig"] !== null) {
            $this->LogDesensitizeConfig = new AIGWLogDesensitizeConfig();
            $this->LogDesensitizeConfig->deserialize($param["LogDesensitizeConfig"]);
        }

        if (array_key_exists("ForwardDesensitizeConfig",$param) and $param["ForwardDesensitizeConfig"] !== null) {
            $this->ForwardDesensitizeConfig = new AIGWForwardDesensitizeConfig();
            $this->ForwardDesensitizeConfig->deserialize($param["ForwardDesensitizeConfig"]);
        }

        if (array_key_exists("MaxDocumentsConfig",$param) and $param["MaxDocumentsConfig"] !== null) {
            $this->MaxDocumentsConfig = new AIGWRerankMaxDocumentsConfig();
            $this->MaxDocumentsConfig->deserialize($param["MaxDocumentsConfig"]);
        }

        if (array_key_exists("SensitiveWordRoute",$param) and $param["SensitiveWordRoute"] !== null) {
            $this->SensitiveWordRoute = new AIGWSensitiveWordRoute();
            $this->SensitiveWordRoute->deserialize($param["SensitiveWordRoute"]);
        }

        if (array_key_exists("ConsumerGroupModelScopes",$param) and $param["ConsumerGroupModelScopes"] !== null) {
            $this->ConsumerGroupModelScopes = [];
            foreach ($param["ConsumerGroupModelScopes"] as $key => $value){
                $obj = new AIGWAuthModelScopeItem();
                $obj->deserialize($value);
                array_push($this->ConsumerGroupModelScopes, $obj);
            }
        }

        if (array_key_exists("ConsumerInheritModelScope",$param) and $param["ConsumerInheritModelScope"] !== null) {
            $this->ConsumerInheritModelScope = new AIGWConsumerModelScope();
            $this->ConsumerInheritModelScope->deserialize($param["ConsumerInheritModelScope"]);
        }

        if (array_key_exists("ConsumerDirectModelScopes",$param) and $param["ConsumerDirectModelScopes"] !== null) {
            $this->ConsumerDirectModelScopes = [];
            foreach ($param["ConsumerDirectModelScopes"] as $key => $value){
                $obj = new AIGWAuthModelScopeItem();
                $obj->deserialize($value);
                array_push($this->ConsumerDirectModelScopes, $obj);
            }
        }

        if (array_key_exists("SecretKeyModelScopes",$param) and $param["SecretKeyModelScopes"] !== null) {
            $this->SecretKeyModelScopes = [];
            foreach ($param["SecretKeyModelScopes"] as $key => $value){
                $obj = new AIGWAuthModelScopeItem();
                $obj->deserialize($value);
                array_push($this->SecretKeyModelScopes, $obj);
            }
        }

        if (array_key_exists("PriorityScheduleConfig",$param) and $param["PriorityScheduleConfig"] !== null) {
            $this->PriorityScheduleConfig = new AIGWPriorityScheduleConfig();
            $this->PriorityScheduleConfig->deserialize($param["PriorityScheduleConfig"]);
        }

        if (array_key_exists("PlaygroundAvailable",$param) and $param["PlaygroundAvailable"] !== null) {
            $this->PlaygroundAvailable = $param["PlaygroundAvailable"];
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
