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
 * Result of querying custom guardrail capabilities.
 *
 * @method string getMinGatewayVersion() Obtain <p>Minimum gateway version that supports this capability. Currently, it is 3.9.6.</p>
 * @method void setMinGatewayVersion(string $MinGatewayVersion) Set <p>Minimum gateway version that supports this capability. Currently, it is 3.9.6.</p>
 * @method array getSupportedResourceTypes() Obtain <p>Business resource types that can be bound.</p>
 * @method void setSupportedResourceTypes(array $SupportedResourceTypes) Set <p>Business resource types that can be bound.</p>
 * @method array getSupportedProtocols() Obtain <p>Protocol categories that the current control plane allows to bind, subject to the returned values. It does not mean that every protocol variant is available. Dify, Custom Agent, and Legacy SSE MCP are not open currently.</p>
 * @method void setSupportedProtocols(array $SupportedProtocols) Set <p>Protocol categories that the current control plane allows to bind, subject to the returned values. It does not mean that every protocol variant is available. Dify, Custom Agent, and Legacy SSE MCP are not open currently.</p>
 * @method array getSupportedDirections() Obtain <p>Audit directions that can be configured currently. Valid values: input and both.</p>
 * @method void setSupportedDirections(array $SupportedDirections) Set <p>Audit directions that can be configured currently. Valid values: input and both.</p>
 * @method boolean getSupportsStreaming() Obtain <p>Indicates whether streaming request and response review is supported.</p>
 * @method void setSupportsStreaming(boolean $SupportsStreaming) Set <p>Indicates whether streaming request and response review is supported.</p>
 * @method boolean getSupportsFieldMapping() Obtain <p>Indicates whether custom review response field mapping is supported.</p>
 * @method void setSupportsFieldMapping(boolean $SupportsFieldMapping) Set <p>Indicates whether custom review response field mapping is supported.</p>
 * @method string getDefaultBlockMessage() Obtain <p>Default system block message.</p>
 * @method void setDefaultBlockMessage(string $DefaultBlockMessage) Set <p>Default system block message.</p>
 * @method integer getMaxBlockMessageLength() Obtain <p>Maximum characters of the block message.</p>
 * @method void setMaxBlockMessageLength(integer $MaxBlockMessageLength) Set <p>Maximum characters of the block message.</p>
 * @method CustomGuardrailCapabilityLimits getLimits() Obtain <p>Capability limits/default values published by the control plane. They are not configuration objects that can be modified in the current request, nor are they values read from each DP in real time. Window size, concurrent review count, and other parameters are not exposed as policy API input parameters.</p>
 * @method void setLimits(CustomGuardrailCapabilityLimits $Limits) Set <p>Capability limits/default values published by the control plane. They are not configuration objects that can be modified in the current request, nor are they values read from each DP in real time. Window size, concurrent review count, and other parameters are not exposed as policy API input parameters.</p>
 */
class DescribeAIGWCustomGuardrailCapabilitiesResult extends AbstractModel
{
    /**
     * @var string <p>Minimum gateway version that supports this capability. Currently, it is 3.9.6.</p>
     */
    public $MinGatewayVersion;

    /**
     * @var array <p>Business resource types that can be bound.</p>
     */
    public $SupportedResourceTypes;

    /**
     * @var array <p>Protocol categories that the current control plane allows to bind, subject to the returned values. It does not mean that every protocol variant is available. Dify, Custom Agent, and Legacy SSE MCP are not open currently.</p>
     */
    public $SupportedProtocols;

    /**
     * @var array <p>Audit directions that can be configured currently. Valid values: input and both.</p>
     */
    public $SupportedDirections;

    /**
     * @var boolean <p>Indicates whether streaming request and response review is supported.</p>
     */
    public $SupportsStreaming;

    /**
     * @var boolean <p>Indicates whether custom review response field mapping is supported.</p>
     */
    public $SupportsFieldMapping;

    /**
     * @var string <p>Default system block message.</p>
     */
    public $DefaultBlockMessage;

    /**
     * @var integer <p>Maximum characters of the block message.</p>
     */
    public $MaxBlockMessageLength;

    /**
     * @var CustomGuardrailCapabilityLimits <p>Capability limits/default values published by the control plane. They are not configuration objects that can be modified in the current request, nor are they values read from each DP in real time. Window size, concurrent review count, and other parameters are not exposed as policy API input parameters.</p>
     */
    public $Limits;

    /**
     * @param string $MinGatewayVersion <p>Minimum gateway version that supports this capability. Currently, it is 3.9.6.</p>
     * @param array $SupportedResourceTypes <p>Business resource types that can be bound.</p>
     * @param array $SupportedProtocols <p>Protocol categories that the current control plane allows to bind, subject to the returned values. It does not mean that every protocol variant is available. Dify, Custom Agent, and Legacy SSE MCP are not open currently.</p>
     * @param array $SupportedDirections <p>Audit directions that can be configured currently. Valid values: input and both.</p>
     * @param boolean $SupportsStreaming <p>Indicates whether streaming request and response review is supported.</p>
     * @param boolean $SupportsFieldMapping <p>Indicates whether custom review response field mapping is supported.</p>
     * @param string $DefaultBlockMessage <p>Default system block message.</p>
     * @param integer $MaxBlockMessageLength <p>Maximum characters of the block message.</p>
     * @param CustomGuardrailCapabilityLimits $Limits <p>Capability limits/default values published by the control plane. They are not configuration objects that can be modified in the current request, nor are they values read from each DP in real time. Window size, concurrent review count, and other parameters are not exposed as policy API input parameters.</p>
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
        if (array_key_exists("MinGatewayVersion",$param) and $param["MinGatewayVersion"] !== null) {
            $this->MinGatewayVersion = $param["MinGatewayVersion"];
        }

        if (array_key_exists("SupportedResourceTypes",$param) and $param["SupportedResourceTypes"] !== null) {
            $this->SupportedResourceTypes = $param["SupportedResourceTypes"];
        }

        if (array_key_exists("SupportedProtocols",$param) and $param["SupportedProtocols"] !== null) {
            $this->SupportedProtocols = $param["SupportedProtocols"];
        }

        if (array_key_exists("SupportedDirections",$param) and $param["SupportedDirections"] !== null) {
            $this->SupportedDirections = $param["SupportedDirections"];
        }

        if (array_key_exists("SupportsStreaming",$param) and $param["SupportsStreaming"] !== null) {
            $this->SupportsStreaming = $param["SupportsStreaming"];
        }

        if (array_key_exists("SupportsFieldMapping",$param) and $param["SupportsFieldMapping"] !== null) {
            $this->SupportsFieldMapping = $param["SupportsFieldMapping"];
        }

        if (array_key_exists("DefaultBlockMessage",$param) and $param["DefaultBlockMessage"] !== null) {
            $this->DefaultBlockMessage = $param["DefaultBlockMessage"];
        }

        if (array_key_exists("MaxBlockMessageLength",$param) and $param["MaxBlockMessageLength"] !== null) {
            $this->MaxBlockMessageLength = $param["MaxBlockMessageLength"];
        }

        if (array_key_exists("Limits",$param) and $param["Limits"] !== null) {
            $this->Limits = new CustomGuardrailCapabilityLimits();
            $this->Limits->deserialize($param["Limits"]);
        }
    }
}
