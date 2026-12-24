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
 * CreateCloudNativeAPIGatewayLLMModelService request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway ID.</p>
 * @method string getName() Obtain <p>Service name, containing up to 60 characters, including Chinese characters, uppercase and lowercase English letters, digits, and separators ("-" and "_"). It cannot start with a digit or separator, or end with a separator.</p>
 * @method void setName(string $Name) Set <p>Service name, containing up to 60 characters, including Chinese characters, uppercase and lowercase English letters, digits, and separators ("-" and "_"). It cannot start with a digit or separator, or end with a separator.</p>
 * @method string getServiceType() Obtain <p>Service type. Currently, only LLMService is supported. Enumeration values: LLMService: Large language model service.</p>
 * @method void setServiceType(string $ServiceType) Set <p>Service type. Currently, only LLMService is supported. Enumeration values: LLMService: Large language model service.</p>
 * @method string getModelProvider() Obtain <p>Specifies the model provider to be selected. Options: OpenAI, Anthropic, Azure OpenAI, and so on.</p>
 * @method void setModelProvider(string $ModelProvider) Set <p>Specifies the model provider to be selected. Options: OpenAI, Anthropic, Azure OpenAI, and so on.</p>
 * @method string getModelProtocol() Obtain <p>API protocol standard, which varies dynamically by vendor: OpenAI -> OpenAI/v1, Anthropic -> Anthropic/v1, and so on.</p>
 * @method void setModelProtocol(string $ModelProtocol) Set <p>API protocol standard, which varies dynamically by vendor: OpenAI -> OpenAI/v1, Anthropic -> Anthropic/v1, and so on.</p>
 * @method string getModelSelector() Obtain <p>Model selection method. Options: Specify (specified model), and PassThrough (pass-through request model).</p>
 * @method void setModelSelector(string $ModelSelector) Set <p>Model selection method. Options: Specify (specified model), and PassThrough (pass-through request model).</p>
 * @method array getSecretKeyIds() Obtain <p>Authentication token issued by the LLM vendor.</p>
 * @method void setSecretKeyIds(array $SecretKeyIds) Set <p>Authentication token issued by the LLM vendor.</p>
 * @method string getDefaultModel() Obtain <p>Default model. This parameter is required when the model selection method is `Specify`.</p>
 * @method void setDefaultModel(string $DefaultModel) Set <p>Default model. This parameter is required when the model selection method is `Specify`.</p>
 * @method boolean getEnableModelFallback() Obtain <p>Whether to enable model downgrade. It is required when the model selection method is Specify.</p>
 * @method void setEnableModelFallback(boolean $EnableModelFallback) Set <p>Whether to enable model downgrade. It is required when the model selection method is Specify.</p>
 * @method CloudNativeAPIGatewayLLMModelFallbackRule getModelFallbackRule() Obtain <p>Fallback model rule that can be configured. This field is required when EnableSpecifyModelFallbackxa0 is set to true.</p>
 * @method void setModelFallbackRule(CloudNativeAPIGatewayLLMModelFallbackRule $ModelFallbackRule) Set <p>Fallback model rule that can be configured. This field is required when EnableSpecifyModelFallbackxa0 is set to true.</p>
 * @method boolean getEnableModelParamCheck() Obtain <p>Whether to enable model parameter validation and validate the model parameter passed by the client. This field is required when the model selection mode is PassThrough.</p>
 * @method void setEnableModelParamCheck(boolean $EnableModelParamCheck) Set <p>Whether to enable model parameter validation and validate the model parameter passed by the client. This field is required when the model selection mode is PassThrough.</p>
 * @method CloudNativeAPIGatewayLLMModelParamCheckInfo getModelParamCheckRule() Obtain <p>Model validation information. It is required when EnableModelParamCheckxa0 is set to true.</p>
 * @method void setModelParamCheckRule(CloudNativeAPIGatewayLLMModelParamCheckInfo $ModelParamCheckRule) Set <p>Model validation information. It is required when EnableModelParamCheckxa0 is set to true.</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method string getUpstreamURL() Obtain <p>Custom url of the service provider.</p>
 * @method void setUpstreamURL(string $UpstreamURL) Set <p>Custom url of the service provider.</p>
 * @method integer getConnectTimeout() Obtain <p>Connection timeout period. Value range: [1, 3600000]. Unit: Milliseconds. Default value: 10000.</p>
 * @method void setConnectTimeout(integer $ConnectTimeout) Set <p>Connection timeout period. Value range: [1, 3600000]. Unit: Milliseconds. Default value: 10000.</p>
 * @method integer getWriteTimeout() Obtain <p>Write timeout period. Value range: [1, 3600000]. Unit: Milliseconds. Default value: 60000.</p>
 * @method void setWriteTimeout(integer $WriteTimeout) Set <p>Write timeout period. Value range: [1, 3600000]. Unit: Milliseconds. Default value: 60000.</p>
 * @method integer getReadTimeout() Obtain <p>Read timeout period. Value range: [1, 3600000]. Unit: Milliseconds. Default value: 60000.</p>
 * @method void setReadTimeout(integer $ReadTimeout) Set <p>Read timeout period. Value range: [1, 3600000]. Unit: Milliseconds. Default value: 60000.</p>
 * @method integer getRetries() Obtain <p>Number of retries. Value range: [0, 5]. Unit: count. Default value: 0.</p>
 * @method void setRetries(integer $Retries) Set <p>Number of retries. Value range: [0, 5]. Unit: count. Default value: 0.</p>
 * @method string getUpstreamUrlMode() Obtain <p>Path concatenation mode. Valid values: FixedPath: fixed address; AutoConcat: automatic concatenation.</p>
 * @method void setUpstreamUrlMode(string $UpstreamUrlMode) Set <p>Path concatenation mode. Valid values: FixedPath: fixed address; AutoConcat: automatic concatenation.</p>
 * @method string getSNI() Obtain <p>sni</p>
 * @method void setSNI(string $SNI) Set <p>sni</p>
 * @method AIGWLLMQuotaLimit getQuotaLimit() Obtain <p>Model service-level quota limit (RPM/TPM). Requires gateway version 3.9.4 or later.</p>
 * @method void setQuotaLimit(AIGWLLMQuotaLimit $QuotaLimit) Set <p>Model service-level quota limit (RPM/TPM). Requires gateway version 3.9.4 or later.</p>
 * @method array getTags() Obtain <p>Tag.</p>
 * @method void setTags(array $Tags) Set <p>Tag.</p>
 * @method array getModelRewriteRules() Obtain <p>Parameter rewrite rule.</p>
 * @method void setModelRewriteRules(array $ModelRewriteRules) Set <p>Parameter rewrite rule.</p>
 * @method string getCustomProviderName() Obtain <p>Custom model provider name.</p>
 * @method void setCustomProviderName(string $CustomProviderName) Set <p>Custom model provider name.</p>
 * @method string getCustomProviderId() Obtain <p>Custom model provider ID.</p>
 * @method void setCustomProviderId(string $CustomProviderId) Set <p>Custom model provider ID.</p>
 * @method string getExternalInstanceId() Obtain <p>External service source ID.</p>
 * @method void setExternalInstanceId(string $ExternalInstanceId) Set <p>External service source ID.</p>
 * @method array getExtParams() Obtain <p>Other parameters.</p>
 * @method void setExtParams(array $ExtParams) Set <p>Other parameters.</p>
 * @method boolean getKeyRotationEnabled() Obtain <p>Key rotation switch.</p>
 * @method void setKeyRotationEnabled(boolean $KeyRotationEnabled) Set <p>Key rotation switch.</p>
 * @method integer getKeyRotationPeriodDays() Obtain <p>Key rotation period. Unit: Days.</p>
 * @method void setKeyRotationPeriodDays(integer $KeyRotationPeriodDays) Set <p>Key rotation period. Unit: Days.</p>
 * @method string getSourceId() Obtain <p>Source service ID.</p>
 * @method void setSourceId(string $SourceId) Set <p>Source service ID.</p>
 * @method string getNamespace() Obtain <p>Namespace.</p>
 * @method void setNamespace(string $Namespace) Set <p>Namespace.</p>
 * @method string getServiceName() Obtain <p>Service name.</p>
 * @method void setServiceName(string $ServiceName) Set <p>Service name.</p>
 * @method string getProtocol() Obtain <p>Protocol type, such as OpenAI and Custom.</p>
 * @method void setProtocol(string $Protocol) Set <p>Protocol type, such as OpenAI and Custom.</p>
 * @method AIGWLoadBalanceConfig getLoadBalanceConfig() Obtain <p>CLB configuration.</p>
 * @method void setLoadBalanceConfig(AIGWLoadBalanceConfig $LoadBalanceConfig) Set <p>CLB configuration.</p>
 * @method AIGWSmartBalanceConfig getSmartBalance() Obtain <p>Intelligent CLB configuration.</p>
 * @method void setSmartBalance(AIGWSmartBalanceConfig $SmartBalance) Set <p>Intelligent CLB configuration.</p>
 * @method AIGWLengthLimitConfig getLengthLimitConfig() Obtain <p>Content length limit configuration.</p>
 * @method void setLengthLimitConfig(AIGWLengthLimitConfig $LengthLimitConfig) Set <p>Content length limit configuration.</p>
 */
class CreateCloudNativeAPIGatewayLLMModelServiceRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Service name, containing up to 60 characters, including Chinese characters, uppercase and lowercase English letters, digits, and separators ("-" and "_"). It cannot start with a digit or separator, or end with a separator.</p>
     */
    public $Name;

    /**
     * @var string <p>Service type. Currently, only LLMService is supported. Enumeration values: LLMService: Large language model service.</p>
     */
    public $ServiceType;

    /**
     * @var string <p>Specifies the model provider to be selected. Options: OpenAI, Anthropic, Azure OpenAI, and so on.</p>
     */
    public $ModelProvider;

    /**
     * @var string <p>API protocol standard, which varies dynamically by vendor: OpenAI -> OpenAI/v1, Anthropic -> Anthropic/v1, and so on.</p>
     */
    public $ModelProtocol;

    /**
     * @var string <p>Model selection method. Options: Specify (specified model), and PassThrough (pass-through request model).</p>
     */
    public $ModelSelector;

    /**
     * @var array <p>Authentication token issued by the LLM vendor.</p>
     */
    public $SecretKeyIds;

    /**
     * @var string <p>Default model. This parameter is required when the model selection method is `Specify`.</p>
     */
    public $DefaultModel;

    /**
     * @var boolean <p>Whether to enable model downgrade. It is required when the model selection method is Specify.</p>
     */
    public $EnableModelFallback;

    /**
     * @var CloudNativeAPIGatewayLLMModelFallbackRule <p>Fallback model rule that can be configured. This field is required when EnableSpecifyModelFallbackxa0 is set to true.</p>
     */
    public $ModelFallbackRule;

    /**
     * @var boolean <p>Whether to enable model parameter validation and validate the model parameter passed by the client. This field is required when the model selection mode is PassThrough.</p>
     */
    public $EnableModelParamCheck;

    /**
     * @var CloudNativeAPIGatewayLLMModelParamCheckInfo <p>Model validation information. It is required when EnableModelParamCheckxa0 is set to true.</p>
     */
    public $ModelParamCheckRule;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var string <p>Custom url of the service provider.</p>
     */
    public $UpstreamURL;

    /**
     * @var integer <p>Connection timeout period. Value range: [1, 3600000]. Unit: Milliseconds. Default value: 10000.</p>
     */
    public $ConnectTimeout;

    /**
     * @var integer <p>Write timeout period. Value range: [1, 3600000]. Unit: Milliseconds. Default value: 60000.</p>
     */
    public $WriteTimeout;

    /**
     * @var integer <p>Read timeout period. Value range: [1, 3600000]. Unit: Milliseconds. Default value: 60000.</p>
     */
    public $ReadTimeout;

    /**
     * @var integer <p>Number of retries. Value range: [0, 5]. Unit: count. Default value: 0.</p>
     */
    public $Retries;

    /**
     * @var string <p>Path concatenation mode. Valid values: FixedPath: fixed address; AutoConcat: automatic concatenation.</p>
     */
    public $UpstreamUrlMode;

    /**
     * @var string <p>sni</p>
     */
    public $SNI;

    /**
     * @var AIGWLLMQuotaLimit <p>Model service-level quota limit (RPM/TPM). Requires gateway version 3.9.4 or later.</p>
     */
    public $QuotaLimit;

    /**
     * @var array <p>Tag.</p>
     */
    public $Tags;

    /**
     * @var array <p>Parameter rewrite rule.</p>
     */
    public $ModelRewriteRules;

    /**
     * @var string <p>Custom model provider name.</p>
     */
    public $CustomProviderName;

    /**
     * @var string <p>Custom model provider ID.</p>
     */
    public $CustomProviderId;

    /**
     * @var string <p>External service source ID.</p>
     */
    public $ExternalInstanceId;

    /**
     * @var array <p>Other parameters.</p>
     */
    public $ExtParams;

    /**
     * @var boolean <p>Key rotation switch.</p>
     */
    public $KeyRotationEnabled;

    /**
     * @var integer <p>Key rotation period. Unit: Days.</p>
     */
    public $KeyRotationPeriodDays;

    /**
     * @var string <p>Source service ID.</p>
     */
    public $SourceId;

    /**
     * @var string <p>Namespace.</p>
     */
    public $Namespace;

    /**
     * @var string <p>Service name.</p>
     */
    public $ServiceName;

    /**
     * @var string <p>Protocol type, such as OpenAI and Custom.</p>
     */
    public $Protocol;

    /**
     * @var AIGWLoadBalanceConfig <p>CLB configuration.</p>
     */
    public $LoadBalanceConfig;

    /**
     * @var AIGWSmartBalanceConfig <p>Intelligent CLB configuration.</p>
     */
    public $SmartBalance;

    /**
     * @var AIGWLengthLimitConfig <p>Content length limit configuration.</p>
     */
    public $LengthLimitConfig;

    /**
     * @param string $GatewayId <p>Gateway ID.</p>
     * @param string $Name <p>Service name, containing up to 60 characters, including Chinese characters, uppercase and lowercase English letters, digits, and separators ("-" and "_"). It cannot start with a digit or separator, or end with a separator.</p>
     * @param string $ServiceType <p>Service type. Currently, only LLMService is supported. Enumeration values: LLMService: Large language model service.</p>
     * @param string $ModelProvider <p>Specifies the model provider to be selected. Options: OpenAI, Anthropic, Azure OpenAI, and so on.</p>
     * @param string $ModelProtocol <p>API protocol standard, which varies dynamically by vendor: OpenAI -> OpenAI/v1, Anthropic -> Anthropic/v1, and so on.</p>
     * @param string $ModelSelector <p>Model selection method. Options: Specify (specified model), and PassThrough (pass-through request model).</p>
     * @param array $SecretKeyIds <p>Authentication token issued by the LLM vendor.</p>
     * @param string $DefaultModel <p>Default model. This parameter is required when the model selection method is `Specify`.</p>
     * @param boolean $EnableModelFallback <p>Whether to enable model downgrade. It is required when the model selection method is Specify.</p>
     * @param CloudNativeAPIGatewayLLMModelFallbackRule $ModelFallbackRule <p>Fallback model rule that can be configured. This field is required when EnableSpecifyModelFallbackxa0 is set to true.</p>
     * @param boolean $EnableModelParamCheck <p>Whether to enable model parameter validation and validate the model parameter passed by the client. This field is required when the model selection mode is PassThrough.</p>
     * @param CloudNativeAPIGatewayLLMModelParamCheckInfo $ModelParamCheckRule <p>Model validation information. It is required when EnableModelParamCheckxa0 is set to true.</p>
     * @param string $Description <p>Description.</p>
     * @param string $UpstreamURL <p>Custom url of the service provider.</p>
     * @param integer $ConnectTimeout <p>Connection timeout period. Value range: [1, 3600000]. Unit: Milliseconds. Default value: 10000.</p>
     * @param integer $WriteTimeout <p>Write timeout period. Value range: [1, 3600000]. Unit: Milliseconds. Default value: 60000.</p>
     * @param integer $ReadTimeout <p>Read timeout period. Value range: [1, 3600000]. Unit: Milliseconds. Default value: 60000.</p>
     * @param integer $Retries <p>Number of retries. Value range: [0, 5]. Unit: count. Default value: 0.</p>
     * @param string $UpstreamUrlMode <p>Path concatenation mode. Valid values: FixedPath: fixed address; AutoConcat: automatic concatenation.</p>
     * @param string $SNI <p>sni</p>
     * @param AIGWLLMQuotaLimit $QuotaLimit <p>Model service-level quota limit (RPM/TPM). Requires gateway version 3.9.4 or later.</p>
     * @param array $Tags <p>Tag.</p>
     * @param array $ModelRewriteRules <p>Parameter rewrite rule.</p>
     * @param string $CustomProviderName <p>Custom model provider name.</p>
     * @param string $CustomProviderId <p>Custom model provider ID.</p>
     * @param string $ExternalInstanceId <p>External service source ID.</p>
     * @param array $ExtParams <p>Other parameters.</p>
     * @param boolean $KeyRotationEnabled <p>Key rotation switch.</p>
     * @param integer $KeyRotationPeriodDays <p>Key rotation period. Unit: Days.</p>
     * @param string $SourceId <p>Source service ID.</p>
     * @param string $Namespace <p>Namespace.</p>
     * @param string $ServiceName <p>Service name.</p>
     * @param string $Protocol <p>Protocol type, such as OpenAI and Custom.</p>
     * @param AIGWLoadBalanceConfig $LoadBalanceConfig <p>CLB configuration.</p>
     * @param AIGWSmartBalanceConfig $SmartBalance <p>Intelligent CLB configuration.</p>
     * @param AIGWLengthLimitConfig $LengthLimitConfig <p>Content length limit configuration.</p>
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

        if (array_key_exists("ServiceType",$param) and $param["ServiceType"] !== null) {
            $this->ServiceType = $param["ServiceType"];
        }

        if (array_key_exists("ModelProvider",$param) and $param["ModelProvider"] !== null) {
            $this->ModelProvider = $param["ModelProvider"];
        }

        if (array_key_exists("ModelProtocol",$param) and $param["ModelProtocol"] !== null) {
            $this->ModelProtocol = $param["ModelProtocol"];
        }

        if (array_key_exists("ModelSelector",$param) and $param["ModelSelector"] !== null) {
            $this->ModelSelector = $param["ModelSelector"];
        }

        if (array_key_exists("SecretKeyIds",$param) and $param["SecretKeyIds"] !== null) {
            $this->SecretKeyIds = $param["SecretKeyIds"];
        }

        if (array_key_exists("DefaultModel",$param) and $param["DefaultModel"] !== null) {
            $this->DefaultModel = $param["DefaultModel"];
        }

        if (array_key_exists("EnableModelFallback",$param) and $param["EnableModelFallback"] !== null) {
            $this->EnableModelFallback = $param["EnableModelFallback"];
        }

        if (array_key_exists("ModelFallbackRule",$param) and $param["ModelFallbackRule"] !== null) {
            $this->ModelFallbackRule = new CloudNativeAPIGatewayLLMModelFallbackRule();
            $this->ModelFallbackRule->deserialize($param["ModelFallbackRule"]);
        }

        if (array_key_exists("EnableModelParamCheck",$param) and $param["EnableModelParamCheck"] !== null) {
            $this->EnableModelParamCheck = $param["EnableModelParamCheck"];
        }

        if (array_key_exists("ModelParamCheckRule",$param) and $param["ModelParamCheckRule"] !== null) {
            $this->ModelParamCheckRule = new CloudNativeAPIGatewayLLMModelParamCheckInfo();
            $this->ModelParamCheckRule->deserialize($param["ModelParamCheckRule"]);
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("UpstreamURL",$param) and $param["UpstreamURL"] !== null) {
            $this->UpstreamURL = $param["UpstreamURL"];
        }

        if (array_key_exists("ConnectTimeout",$param) and $param["ConnectTimeout"] !== null) {
            $this->ConnectTimeout = $param["ConnectTimeout"];
        }

        if (array_key_exists("WriteTimeout",$param) and $param["WriteTimeout"] !== null) {
            $this->WriteTimeout = $param["WriteTimeout"];
        }

        if (array_key_exists("ReadTimeout",$param) and $param["ReadTimeout"] !== null) {
            $this->ReadTimeout = $param["ReadTimeout"];
        }

        if (array_key_exists("Retries",$param) and $param["Retries"] !== null) {
            $this->Retries = $param["Retries"];
        }

        if (array_key_exists("UpstreamUrlMode",$param) and $param["UpstreamUrlMode"] !== null) {
            $this->UpstreamUrlMode = $param["UpstreamUrlMode"];
        }

        if (array_key_exists("SNI",$param) and $param["SNI"] !== null) {
            $this->SNI = $param["SNI"];
        }

        if (array_key_exists("QuotaLimit",$param) and $param["QuotaLimit"] !== null) {
            $this->QuotaLimit = new AIGWLLMQuotaLimit();
            $this->QuotaLimit->deserialize($param["QuotaLimit"]);
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = $param["Tags"];
        }

        if (array_key_exists("ModelRewriteRules",$param) and $param["ModelRewriteRules"] !== null) {
            $this->ModelRewriteRules = [];
            foreach ($param["ModelRewriteRules"] as $key => $value){
                $obj = new AIGWModelRewriteRule();
                $obj->deserialize($value);
                array_push($this->ModelRewriteRules, $obj);
            }
        }

        if (array_key_exists("CustomProviderName",$param) and $param["CustomProviderName"] !== null) {
            $this->CustomProviderName = $param["CustomProviderName"];
        }

        if (array_key_exists("CustomProviderId",$param) and $param["CustomProviderId"] !== null) {
            $this->CustomProviderId = $param["CustomProviderId"];
        }

        if (array_key_exists("ExternalInstanceId",$param) and $param["ExternalInstanceId"] !== null) {
            $this->ExternalInstanceId = $param["ExternalInstanceId"];
        }

        if (array_key_exists("ExtParams",$param) and $param["ExtParams"] !== null) {
            $this->ExtParams = [];
            foreach ($param["ExtParams"] as $key => $value){
                $obj = new KeyValue();
                $obj->deserialize($value);
                array_push($this->ExtParams, $obj);
            }
        }

        if (array_key_exists("KeyRotationEnabled",$param) and $param["KeyRotationEnabled"] !== null) {
            $this->KeyRotationEnabled = $param["KeyRotationEnabled"];
        }

        if (array_key_exists("KeyRotationPeriodDays",$param) and $param["KeyRotationPeriodDays"] !== null) {
            $this->KeyRotationPeriodDays = $param["KeyRotationPeriodDays"];
        }

        if (array_key_exists("SourceId",$param) and $param["SourceId"] !== null) {
            $this->SourceId = $param["SourceId"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("ServiceName",$param) and $param["ServiceName"] !== null) {
            $this->ServiceName = $param["ServiceName"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("LoadBalanceConfig",$param) and $param["LoadBalanceConfig"] !== null) {
            $this->LoadBalanceConfig = new AIGWLoadBalanceConfig();
            $this->LoadBalanceConfig->deserialize($param["LoadBalanceConfig"]);
        }

        if (array_key_exists("SmartBalance",$param) and $param["SmartBalance"] !== null) {
            $this->SmartBalance = new AIGWSmartBalanceConfig();
            $this->SmartBalance->deserialize($param["SmartBalance"]);
        }

        if (array_key_exists("LengthLimitConfig",$param) and $param["LengthLimitConfig"] !== null) {
            $this->LengthLimitConfig = new AIGWLengthLimitConfig();
            $this->LengthLimitConfig->deserialize($param["LengthLimitConfig"]);
        }
    }
}
