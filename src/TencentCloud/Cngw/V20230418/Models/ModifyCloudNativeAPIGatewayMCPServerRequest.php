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
 * ModifyCloudNativeAPIGatewayMCPServer request structure.
 *
 * @method string getGatewayId() Obtain <p>Instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Instance ID.</p>
 * @method string getDisplayName() Obtain <p>Display name.</p>
 * @method void setDisplayName(string $DisplayName) Set <p>Display name.</p>
 * @method string getServerId() Obtain <p>Service id.</p>
 * @method void setServerId(string $ServerId) Set <p>Service id.</p>
 * @method string getUpstreamType() Obtain <p>Backend type.</p><p>Enumeration values:</p><ul><li>MCPRegistry: MCP registry</li><li>Registry: Common registry</li><li>HostIP: Domain name or ip</li><li>VirtualMCPServer: Virtual MCP server</li><li>DNS: Private domain name</li><li>Kubernetes: Kubernetes service</li><li>Database: Database</li></ul>
 * @method void setUpstreamType(string $UpstreamType) Set <p>Backend type.</p><p>Enumeration values:</p><ul><li>MCPRegistry: MCP registry</li><li>Registry: Common registry</li><li>HostIP: Domain name or ip</li><li>VirtualMCPServer: Virtual MCP server</li><li>DNS: Private domain name</li><li>Kubernetes: Kubernetes service</li><li>Database: Database</li></ul>
 * @method integer getTimeout() Obtain <p>Timeout period, in milliseconds. Maximum value: 60000.</p>
 * @method void setTimeout(integer $Timeout) Set <p>Timeout period, in milliseconds. Maximum value: 60000.</p>
 * @method integer getRetryCount() Obtain <p>Number of retries. Maximum value: 3.</p>
 * @method void setRetryCount(integer $RetryCount) Set <p>Number of retries. Maximum value: 3.</p>
 * @method AIGWMCPUpstreamInfo getUpstreamInfo() Obtain <p>Registry source information.</p>
 * @method void setUpstreamInfo(AIGWMCPUpstreamInfo $UpstreamInfo) Set <p>Registry source information.</p>
 * @method AIGWMCPSessionConfig getSessionConfig() Obtain <p>Session configuration.</p>
 * @method void setSessionConfig(AIGWMCPSessionConfig $SessionConfig) Set <p>Session configuration.</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method boolean getEnableHealthCheck() Obtain <p>Whether to enable health check.</p>
 * @method void setEnableHealthCheck(boolean $EnableHealthCheck) Set <p>Whether to enable health check.</p>
 * @method AIGWHealthCheckSetting getHealthCheck() Obtain <p>Health check configuration.</p>
 * @method void setHealthCheck(AIGWHealthCheckSetting $HealthCheck) Set <p>Health check configuration.</p>
 * @method boolean getPreserveHost() Obtain <p>Whether to enable the feature of retaining the original Host.</p>
 * @method void setPreserveHost(boolean $PreserveHost) Set <p>Whether to enable the feature of retaining the original Host.</p>
 * @method AIGWLogConfig getLogConfig() Obtain <p>Log configuration.</p>
 * @method void setLogConfig(AIGWLogConfig $LogConfig) Set <p>Log configuration.</p>
 * @method AIGWMCPServerParamRewriteConfig getParamRewriteConfig() Obtain <p>Service-level parameter rewriting configuration.</p>
 * @method void setParamRewriteConfig(AIGWMCPServerParamRewriteConfig $ParamRewriteConfig) Set <p>Service-level parameter rewriting configuration.</p>
 * @method string getResponseContentType() Obtain <p>Response format of the Rest2MCP service.</p><p>Enumeration values:</p><ul><li>application/json: json format</li><li>text/event-stream: Streaming transmission</li></ul>
 * @method void setResponseContentType(string $ResponseContentType) Set <p>Response format of the Rest2MCP service.</p><p>Enumeration values:</p><ul><li>application/json: json format</li><li>text/event-stream: Streaming transmission</li></ul>
 * @method AIGWDBMappingConfig getMappingConfig() Obtain <p>Database mapping configuration.</p>
 * @method void setMappingConfig(AIGWDBMappingConfig $MappingConfig) Set <p>Database mapping configuration.</p>
 */
class ModifyCloudNativeAPIGatewayMCPServerRequest extends AbstractModel
{
    /**
     * @var string <p>Instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Display name.</p>
     */
    public $DisplayName;

    /**
     * @var string <p>Service id.</p>
     */
    public $ServerId;

    /**
     * @var string <p>Backend type.</p><p>Enumeration values:</p><ul><li>MCPRegistry: MCP registry</li><li>Registry: Common registry</li><li>HostIP: Domain name or ip</li><li>VirtualMCPServer: Virtual MCP server</li><li>DNS: Private domain name</li><li>Kubernetes: Kubernetes service</li><li>Database: Database</li></ul>
     */
    public $UpstreamType;

    /**
     * @var integer <p>Timeout period, in milliseconds. Maximum value: 60000.</p>
     */
    public $Timeout;

    /**
     * @var integer <p>Number of retries. Maximum value: 3.</p>
     */
    public $RetryCount;

    /**
     * @var AIGWMCPUpstreamInfo <p>Registry source information.</p>
     */
    public $UpstreamInfo;

    /**
     * @var AIGWMCPSessionConfig <p>Session configuration.</p>
     */
    public $SessionConfig;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var boolean <p>Whether to enable health check.</p>
     */
    public $EnableHealthCheck;

    /**
     * @var AIGWHealthCheckSetting <p>Health check configuration.</p>
     */
    public $HealthCheck;

    /**
     * @var boolean <p>Whether to enable the feature of retaining the original Host.</p>
     */
    public $PreserveHost;

    /**
     * @var AIGWLogConfig <p>Log configuration.</p>
     */
    public $LogConfig;

    /**
     * @var AIGWMCPServerParamRewriteConfig <p>Service-level parameter rewriting configuration.</p>
     */
    public $ParamRewriteConfig;

    /**
     * @var string <p>Response format of the Rest2MCP service.</p><p>Enumeration values:</p><ul><li>application/json: json format</li><li>text/event-stream: Streaming transmission</li></ul>
     */
    public $ResponseContentType;

    /**
     * @var AIGWDBMappingConfig <p>Database mapping configuration.</p>
     */
    public $MappingConfig;

    /**
     * @param string $GatewayId <p>Instance ID.</p>
     * @param string $DisplayName <p>Display name.</p>
     * @param string $ServerId <p>Service id.</p>
     * @param string $UpstreamType <p>Backend type.</p><p>Enumeration values:</p><ul><li>MCPRegistry: MCP registry</li><li>Registry: Common registry</li><li>HostIP: Domain name or ip</li><li>VirtualMCPServer: Virtual MCP server</li><li>DNS: Private domain name</li><li>Kubernetes: Kubernetes service</li><li>Database: Database</li></ul>
     * @param integer $Timeout <p>Timeout period, in milliseconds. Maximum value: 60000.</p>
     * @param integer $RetryCount <p>Number of retries. Maximum value: 3.</p>
     * @param AIGWMCPUpstreamInfo $UpstreamInfo <p>Registry source information.</p>
     * @param AIGWMCPSessionConfig $SessionConfig <p>Session configuration.</p>
     * @param string $Description <p>Description.</p>
     * @param boolean $EnableHealthCheck <p>Whether to enable health check.</p>
     * @param AIGWHealthCheckSetting $HealthCheck <p>Health check configuration.</p>
     * @param boolean $PreserveHost <p>Whether to enable the feature of retaining the original Host.</p>
     * @param AIGWLogConfig $LogConfig <p>Log configuration.</p>
     * @param AIGWMCPServerParamRewriteConfig $ParamRewriteConfig <p>Service-level parameter rewriting configuration.</p>
     * @param string $ResponseContentType <p>Response format of the Rest2MCP service.</p><p>Enumeration values:</p><ul><li>application/json: json format</li><li>text/event-stream: Streaming transmission</li></ul>
     * @param AIGWDBMappingConfig $MappingConfig <p>Database mapping configuration.</p>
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

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("ServerId",$param) and $param["ServerId"] !== null) {
            $this->ServerId = $param["ServerId"];
        }

        if (array_key_exists("UpstreamType",$param) and $param["UpstreamType"] !== null) {
            $this->UpstreamType = $param["UpstreamType"];
        }

        if (array_key_exists("Timeout",$param) and $param["Timeout"] !== null) {
            $this->Timeout = $param["Timeout"];
        }

        if (array_key_exists("RetryCount",$param) and $param["RetryCount"] !== null) {
            $this->RetryCount = $param["RetryCount"];
        }

        if (array_key_exists("UpstreamInfo",$param) and $param["UpstreamInfo"] !== null) {
            $this->UpstreamInfo = new AIGWMCPUpstreamInfo();
            $this->UpstreamInfo->deserialize($param["UpstreamInfo"]);
        }

        if (array_key_exists("SessionConfig",$param) and $param["SessionConfig"] !== null) {
            $this->SessionConfig = new AIGWMCPSessionConfig();
            $this->SessionConfig->deserialize($param["SessionConfig"]);
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("EnableHealthCheck",$param) and $param["EnableHealthCheck"] !== null) {
            $this->EnableHealthCheck = $param["EnableHealthCheck"];
        }

        if (array_key_exists("HealthCheck",$param) and $param["HealthCheck"] !== null) {
            $this->HealthCheck = new AIGWHealthCheckSetting();
            $this->HealthCheck->deserialize($param["HealthCheck"]);
        }

        if (array_key_exists("PreserveHost",$param) and $param["PreserveHost"] !== null) {
            $this->PreserveHost = $param["PreserveHost"];
        }

        if (array_key_exists("LogConfig",$param) and $param["LogConfig"] !== null) {
            $this->LogConfig = new AIGWLogConfig();
            $this->LogConfig->deserialize($param["LogConfig"]);
        }

        if (array_key_exists("ParamRewriteConfig",$param) and $param["ParamRewriteConfig"] !== null) {
            $this->ParamRewriteConfig = new AIGWMCPServerParamRewriteConfig();
            $this->ParamRewriteConfig->deserialize($param["ParamRewriteConfig"]);
        }

        if (array_key_exists("ResponseContentType",$param) and $param["ResponseContentType"] !== null) {
            $this->ResponseContentType = $param["ResponseContentType"];
        }

        if (array_key_exists("MappingConfig",$param) and $param["MappingConfig"] !== null) {
            $this->MappingConfig = new AIGWDBMappingConfig();
            $this->MappingConfig->deserialize($param["MappingConfig"]);
        }
    }
}
