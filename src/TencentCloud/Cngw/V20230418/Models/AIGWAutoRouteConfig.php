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
 * AI gateway AUTO intelligent routing configuration
 *
 * @method string getDefaultModelServiceId() Obtain <p>Default ModelService ID that belongs to this instance. Requests are forwarded to this service when no intent is matched, the confidence is below the threshold, or recognition fails.</p>
 * @method void setDefaultModelServiceId(string $DefaultModelServiceId) Set <p>Default ModelService ID that belongs to this instance. Requests are forwarded to this service when no intent is matched, the confidence is below the threshold, or recognition fails.</p>
 * @method string getIntentModelServiceId() Obtain <p>ModelService ID used for intent recognition at runtime. It must belong to the current gateway.</p>
 * @method void setIntentModelServiceId(string $IntentModelServiceId) Set <p>ModelService ID used for intent recognition at runtime. It must belong to the current gateway.</p>
 * @method array getRules() Obtain <p>At least 2 rules are required. Intents cannot be duplicated, and targets must cover at least 2 different model services. The maximum number of rules is validated against the AutoRouteRuleCount quota of the gateway instance.</p>
 * @method void setRules(array $Rules) Set <p>At least 2 rules are required. Intents cannot be duplicated, and targets must cover at least 2 different model services. The maximum number of rules is validated against the AutoRouteRuleCount quota of the gateway instance.</p>
 * @method float getConfidenceThreshold() Obtain <p>Required for creation and modification. Valid range: 0–1.</p>
 * @method void setConfidenceThreshold(float $ConfidenceThreshold) Set <p>Required for creation and modification. Valid range: 0–1.</p>
 * @method string getDefaultModelServiceName() Obtain <p>Name of the default model service. Returned only in query responses and ignored during saving.</p>
 * @method void setDefaultModelServiceName(string $DefaultModelServiceName) Set <p>Name of the default model service. Returned only in query responses and ignored during saving.</p>
 * @method string getIntentModelServiceName() Obtain <p>Name of the intent recognition model service. Returned only in query responses and ignored during saving.</p>
 * @method void setIntentModelServiceName(string $IntentModelServiceName) Set <p>Name of the intent recognition model service. Returned only in query responses and ignored during saving.</p>
 * @method boolean getCompressionEnabled() Obtain <p>Whether to enable intelligent compression. Defaults to false. When enabled, the platform compresses tool result content based on built-in configurations and automatically selects a compressor based on the content type. CCR can retrieve the original text. The instance must be eligible for context compression. Otherwise, OperationDenied.OperationDenied is returned. When modifying the model API, full replacement is used. If this field is not passed, it is equivalent to disabling. When the routing policy is changed to a non-AUTO policy, this feature is automatically disabled. Query returns the current switch. For the effective progress, see CompressionStatus.</p>
 * @method void setCompressionEnabled(boolean $CompressionEnabled) Set <p>Whether to enable intelligent compression. Defaults to false. When enabled, the platform compresses tool result content based on built-in configurations and automatically selects a compressor based on the content type. CCR can retrieve the original text. The instance must be eligible for context compression. Otherwise, OperationDenied.OperationDenied is returned. When modifying the model API, full replacement is used. If this field is not passed, it is equivalent to disabling. When the routing policy is changed to a non-AUTO policy, this feature is automatically disabled. Query returns the current switch. For the effective progress, see CompressionStatus.</p>
 * @method string getCompressionStatus() Obtain <p>Intelligent compression status. Read-only. Returned only in query responses and ignored during submission. Valid values: Disabled: Not enabled. Enabling: Being enabled (resource preparation and configuration delivery are in progress). Enabled: Effective. Disabling: Being disabled. Failed: Failed (see CompressionError for the reason).</p>
 * @method void setCompressionStatus(string $CompressionStatus) Set <p>Intelligent compression status. Read-only. Returned only in query responses and ignored during submission. Valid values: Disabled: Not enabled. Enabling: Being enabled (resource preparation and configuration delivery are in progress). Enabled: Effective. Disabling: Being disabled. Failed: Failed (see CompressionError for the reason).</p>
 * @method string getCompressionError() Obtain <p>Reason for intelligent compression failure. Read-only. Returned only in query responses and ignored during submission. When CompressionStatus is Failed, this field contains the desensitized failure reason, up to 256 characters. Otherwise, it is an empty string.</p>
 * @method void setCompressionError(string $CompressionError) Set <p>Reason for intelligent compression failure. Read-only. Returned only in query responses and ignored during submission. When CompressionStatus is Failed, this field contains the desensitized failure reason, up to 256 characters. Otherwise, it is an empty string.</p>
 */
class AIGWAutoRouteConfig extends AbstractModel
{
    /**
     * @var string <p>Default ModelService ID that belongs to this instance. Requests are forwarded to this service when no intent is matched, the confidence is below the threshold, or recognition fails.</p>
     */
    public $DefaultModelServiceId;

    /**
     * @var string <p>ModelService ID used for intent recognition at runtime. It must belong to the current gateway.</p>
     */
    public $IntentModelServiceId;

    /**
     * @var array <p>At least 2 rules are required. Intents cannot be duplicated, and targets must cover at least 2 different model services. The maximum number of rules is validated against the AutoRouteRuleCount quota of the gateway instance.</p>
     */
    public $Rules;

    /**
     * @var float <p>Required for creation and modification. Valid range: 0–1.</p>
     */
    public $ConfidenceThreshold;

    /**
     * @var string <p>Name of the default model service. Returned only in query responses and ignored during saving.</p>
     */
    public $DefaultModelServiceName;

    /**
     * @var string <p>Name of the intent recognition model service. Returned only in query responses and ignored during saving.</p>
     */
    public $IntentModelServiceName;

    /**
     * @var boolean <p>Whether to enable intelligent compression. Defaults to false. When enabled, the platform compresses tool result content based on built-in configurations and automatically selects a compressor based on the content type. CCR can retrieve the original text. The instance must be eligible for context compression. Otherwise, OperationDenied.OperationDenied is returned. When modifying the model API, full replacement is used. If this field is not passed, it is equivalent to disabling. When the routing policy is changed to a non-AUTO policy, this feature is automatically disabled. Query returns the current switch. For the effective progress, see CompressionStatus.</p>
     */
    public $CompressionEnabled;

    /**
     * @var string <p>Intelligent compression status. Read-only. Returned only in query responses and ignored during submission. Valid values: Disabled: Not enabled. Enabling: Being enabled (resource preparation and configuration delivery are in progress). Enabled: Effective. Disabling: Being disabled. Failed: Failed (see CompressionError for the reason).</p>
     */
    public $CompressionStatus;

    /**
     * @var string <p>Reason for intelligent compression failure. Read-only. Returned only in query responses and ignored during submission. When CompressionStatus is Failed, this field contains the desensitized failure reason, up to 256 characters. Otherwise, it is an empty string.</p>
     */
    public $CompressionError;

    /**
     * @param string $DefaultModelServiceId <p>Default ModelService ID that belongs to this instance. Requests are forwarded to this service when no intent is matched, the confidence is below the threshold, or recognition fails.</p>
     * @param string $IntentModelServiceId <p>ModelService ID used for intent recognition at runtime. It must belong to the current gateway.</p>
     * @param array $Rules <p>At least 2 rules are required. Intents cannot be duplicated, and targets must cover at least 2 different model services. The maximum number of rules is validated against the AutoRouteRuleCount quota of the gateway instance.</p>
     * @param float $ConfidenceThreshold <p>Required for creation and modification. Valid range: 0–1.</p>
     * @param string $DefaultModelServiceName <p>Name of the default model service. Returned only in query responses and ignored during saving.</p>
     * @param string $IntentModelServiceName <p>Name of the intent recognition model service. Returned only in query responses and ignored during saving.</p>
     * @param boolean $CompressionEnabled <p>Whether to enable intelligent compression. Defaults to false. When enabled, the platform compresses tool result content based on built-in configurations and automatically selects a compressor based on the content type. CCR can retrieve the original text. The instance must be eligible for context compression. Otherwise, OperationDenied.OperationDenied is returned. When modifying the model API, full replacement is used. If this field is not passed, it is equivalent to disabling. When the routing policy is changed to a non-AUTO policy, this feature is automatically disabled. Query returns the current switch. For the effective progress, see CompressionStatus.</p>
     * @param string $CompressionStatus <p>Intelligent compression status. Read-only. Returned only in query responses and ignored during submission. Valid values: Disabled: Not enabled. Enabling: Being enabled (resource preparation and configuration delivery are in progress). Enabled: Effective. Disabling: Being disabled. Failed: Failed (see CompressionError for the reason).</p>
     * @param string $CompressionError <p>Reason for intelligent compression failure. Read-only. Returned only in query responses and ignored during submission. When CompressionStatus is Failed, this field contains the desensitized failure reason, up to 256 characters. Otherwise, it is an empty string.</p>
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
        if (array_key_exists("DefaultModelServiceId",$param) and $param["DefaultModelServiceId"] !== null) {
            $this->DefaultModelServiceId = $param["DefaultModelServiceId"];
        }

        if (array_key_exists("IntentModelServiceId",$param) and $param["IntentModelServiceId"] !== null) {
            $this->IntentModelServiceId = $param["IntentModelServiceId"];
        }

        if (array_key_exists("Rules",$param) and $param["Rules"] !== null) {
            $this->Rules = [];
            foreach ($param["Rules"] as $key => $value){
                $obj = new AIGWAutoRouteRule();
                $obj->deserialize($value);
                array_push($this->Rules, $obj);
            }
        }

        if (array_key_exists("ConfidenceThreshold",$param) and $param["ConfidenceThreshold"] !== null) {
            $this->ConfidenceThreshold = $param["ConfidenceThreshold"];
        }

        if (array_key_exists("DefaultModelServiceName",$param) and $param["DefaultModelServiceName"] !== null) {
            $this->DefaultModelServiceName = $param["DefaultModelServiceName"];
        }

        if (array_key_exists("IntentModelServiceName",$param) and $param["IntentModelServiceName"] !== null) {
            $this->IntentModelServiceName = $param["IntentModelServiceName"];
        }

        if (array_key_exists("CompressionEnabled",$param) and $param["CompressionEnabled"] !== null) {
            $this->CompressionEnabled = $param["CompressionEnabled"];
        }

        if (array_key_exists("CompressionStatus",$param) and $param["CompressionStatus"] !== null) {
            $this->CompressionStatus = $param["CompressionStatus"];
        }

        if (array_key_exists("CompressionError",$param) and $param["CompressionError"] !== null) {
            $this->CompressionError = $param["CompressionError"];
        }
    }
}
