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
 * MCP Server details.
 *
 * @method string getServerId() Obtain <p>MCP Server ID</p>
 * @method void setServerId(string $ServerId) Set <p>MCP Server ID</p>
 * @method string getName() Obtain <p>MCP Server name.</p>
 * @method void setName(string $Name) Set <p>MCP Server name.</p>
 * @method string getServerType() Obtain <p>MCP Server type. Valid values: MCP/Rest2MCP.</p>
 * @method void setServerType(string $ServerType) Set <p>MCP Server type. Valid values: MCP/Rest2MCP.</p>
 * @method string getTransport() Obtain <p>Protocol type. Valid values: StreamableHttp.</p>
 * @method void setTransport(string $Transport) Set <p>Protocol type. Valid values: StreamableHttp.</p>
 * @method string getUpstreamType() Obtain <p>Backend type.</p><p>Enumeration values:</p><ul><li>MCPRegistry: MCP registry</li><li>Registry: Common registry</li><li>HostIP: Domain name or ip</li><li>VirtualMCPServer: Virtual MCP server</li><li>DNS: Private domain name</li><li>Kubernetes: Kubernetes service</li></ul>
 * @method void setUpstreamType(string $UpstreamType) Set <p>Backend type.</p><p>Enumeration values:</p><ul><li>MCPRegistry: MCP registry</li><li>Registry: Common registry</li><li>HostIP: Domain name or ip</li><li>VirtualMCPServer: Virtual MCP server</li><li>DNS: Private domain name</li><li>Kubernetes: Kubernetes service</li></ul>
 * @method string getDisplayName() Obtain <p>Display name.</p>
 * @method void setDisplayName(string $DisplayName) Set <p>Display name.</p>
 * @method string getMCPEndpoint() Obtain <p>Endpoint provided by MCP to clients.</p>
 * @method void setMCPEndpoint(string $MCPEndpoint) Set <p>Endpoint provided by MCP to clients.</p>
 * @method AIGWMCPUpstreamInfoDetail getUpstreamInfo() Obtain <p>Registry source information.</p>
 * @method void setUpstreamInfo(AIGWMCPUpstreamInfoDetail $UpstreamInfo) Set <p>Registry source information.</p>
 * @method AIGWMCPSessionConfig getSessionConfig() Obtain <p>Session configuration.</p>
 * @method void setSessionConfig(AIGWMCPSessionConfig $SessionConfig) Set <p>Session configuration.</p>
 * @method integer getTimeout() Obtain <p>Timeout period, in milliseconds.</p>
 * @method void setTimeout(integer $Timeout) Set <p>Timeout period, in milliseconds.</p>
 * @method integer getRetryCount() Obtain <p>Number of retries after failure.</p>
 * @method void setRetryCount(integer $RetryCount) Set <p>Number of retries after failure.</p>
 * @method string getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p>
 * @method string getUpdateTime() Obtain <p>Update time.</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Update time.</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method string getStatus() Obtain <p>Running status.</p><p>Enumeration values:</p><ul><li>Online: Online</li><li>Offline: Offline</li><li>Error: Error</li></ul>
 * @method void setStatus(string $Status) Set <p>Running status.</p><p>Enumeration values:</p><ul><li>Online: Online</li><li>Offline: Offline</li><li>Error: Error</li></ul>
 * @method boolean getEnableHealthCheck() Obtain <p>Whether to enable health check.</p>
 * @method void setEnableHealthCheck(boolean $EnableHealthCheck) Set <p>Whether to enable health check.</p>
 * @method AIGWHealthCheckSetting getHealthCheck() Obtain <p>Health check configuration.</p>
 * @method void setHealthCheck(AIGWHealthCheckSetting $HealthCheck) Set <p>Health check configuration.</p>
 * @method integer getToolCountLimit() Obtain <p>Limit on the number of tools in a Tool group.</p>
 * @method void setToolCountLimit(integer $ToolCountLimit) Set <p>Limit on the number of tools in a Tool group.</p>
 * @method string getConflictStrategy() Obtain <p>Policy for handling tool naming conflicts within a Tool group.</p><p>Enumeration values:</p><ul><li>AutoPrefix: Auto prefix</li><li>Reject: Reject</li></ul>
 * @method void setConflictStrategy(string $ConflictStrategy) Set <p>Policy for handling tool naming conflicts within a Tool group.</p><p>Enumeration values:</p><ul><li>AutoPrefix: Auto prefix</li><li>Reject: Reject</li></ul>
 * @method string getMarketStatus() Obtain <p>MCP market publishing status.</p><p>Enumeration values:</p><ul><li>None: Unpublished</li><li>Published: Published</li></ul>
 * @method void setMarketStatus(string $MarketStatus) Set <p>MCP market publishing status.</p><p>Enumeration values:</p><ul><li>None: Unpublished</li><li>Published: Published</li></ul>
 * @method boolean getPreserveHost() Obtain <p>Whether to enable the feature of retaining the original Host.</p>
 * @method void setPreserveHost(boolean $PreserveHost) Set <p>Whether to enable the feature of retaining the original Host.</p>
 * @method AIGWLogConfig getLogConfig() Obtain <p>Log collection configuration.</p>
 * @method void setLogConfig(AIGWLogConfig $LogConfig) Set <p>Log collection configuration.</p>
 * @method AIGWMCPServerParamRewriteConfig getParamRewriteConfig() Obtain <p>Service-level parameter rewriting rule.</p>
 * @method void setParamRewriteConfig(AIGWMCPServerParamRewriteConfig $ParamRewriteConfig) Set <p>Service-level parameter rewriting rule.</p>
 * @method AIGWGatewayVerifyConfig getGatewayVerifyConfig() Obtain <p>Gateway signature verification configuration.</p>
 * @method void setGatewayVerifyConfig(AIGWGatewayVerifyConfig $GatewayVerifyConfig) Set <p>Gateway signature verification configuration.</p>
 * @method string getResponseContentType() Obtain <p>Response format of the Rest2MCP service.</p><p>Enumeration values:</p><ul><li>application/json: json format</li><li>text/event-stream: Streaming transmission</li></ul>
 * @method void setResponseContentType(string $ResponseContentType) Set <p>Response format of the Rest2MCP service.</p><p>Enumeration values:</p><ul><li>application/json: json format</li><li>text/event-stream: Streaming transmission</li></ul>
 * @method AIGWDBMappingConfig getMappingConfig() Obtain <p>Database mapping configuration.</p>
 * @method void setMappingConfig(AIGWDBMappingConfig $MappingConfig) Set <p>Database mapping configuration.</p>
 */
class AIGWMCPServer extends AbstractModel
{
    /**
     * @var string <p>MCP Server ID</p>
     */
    public $ServerId;

    /**
     * @var string <p>MCP Server name.</p>
     */
    public $Name;

    /**
     * @var string <p>MCP Server type. Valid values: MCP/Rest2MCP.</p>
     */
    public $ServerType;

    /**
     * @var string <p>Protocol type. Valid values: StreamableHttp.</p>
     */
    public $Transport;

    /**
     * @var string <p>Backend type.</p><p>Enumeration values:</p><ul><li>MCPRegistry: MCP registry</li><li>Registry: Common registry</li><li>HostIP: Domain name or ip</li><li>VirtualMCPServer: Virtual MCP server</li><li>DNS: Private domain name</li><li>Kubernetes: Kubernetes service</li></ul>
     */
    public $UpstreamType;

    /**
     * @var string <p>Display name.</p>
     */
    public $DisplayName;

    /**
     * @var string <p>Endpoint provided by MCP to clients.</p>
     */
    public $MCPEndpoint;

    /**
     * @var AIGWMCPUpstreamInfoDetail <p>Registry source information.</p>
     */
    public $UpstreamInfo;

    /**
     * @var AIGWMCPSessionConfig <p>Session configuration.</p>
     */
    public $SessionConfig;

    /**
     * @var integer <p>Timeout period, in milliseconds.</p>
     */
    public $Timeout;

    /**
     * @var integer <p>Number of retries after failure.</p>
     */
    public $RetryCount;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Update time.</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var string <p>Running status.</p><p>Enumeration values:</p><ul><li>Online: Online</li><li>Offline: Offline</li><li>Error: Error</li></ul>
     */
    public $Status;

    /**
     * @var boolean <p>Whether to enable health check.</p>
     */
    public $EnableHealthCheck;

    /**
     * @var AIGWHealthCheckSetting <p>Health check configuration.</p>
     */
    public $HealthCheck;

    /**
     * @var integer <p>Limit on the number of tools in a Tool group.</p>
     */
    public $ToolCountLimit;

    /**
     * @var string <p>Policy for handling tool naming conflicts within a Tool group.</p><p>Enumeration values:</p><ul><li>AutoPrefix: Auto prefix</li><li>Reject: Reject</li></ul>
     */
    public $ConflictStrategy;

    /**
     * @var string <p>MCP market publishing status.</p><p>Enumeration values:</p><ul><li>None: Unpublished</li><li>Published: Published</li></ul>
     */
    public $MarketStatus;

    /**
     * @var boolean <p>Whether to enable the feature of retaining the original Host.</p>
     */
    public $PreserveHost;

    /**
     * @var AIGWLogConfig <p>Log collection configuration.</p>
     */
    public $LogConfig;

    /**
     * @var AIGWMCPServerParamRewriteConfig <p>Service-level parameter rewriting rule.</p>
     */
    public $ParamRewriteConfig;

    /**
     * @var AIGWGatewayVerifyConfig <p>Gateway signature verification configuration.</p>
     */
    public $GatewayVerifyConfig;

    /**
     * @var string <p>Response format of the Rest2MCP service.</p><p>Enumeration values:</p><ul><li>application/json: json format</li><li>text/event-stream: Streaming transmission</li></ul>
     */
    public $ResponseContentType;

    /**
     * @var AIGWDBMappingConfig <p>Database mapping configuration.</p>
     */
    public $MappingConfig;

    /**
     * @param string $ServerId <p>MCP Server ID</p>
     * @param string $Name <p>MCP Server name.</p>
     * @param string $ServerType <p>MCP Server type. Valid values: MCP/Rest2MCP.</p>
     * @param string $Transport <p>Protocol type. Valid values: StreamableHttp.</p>
     * @param string $UpstreamType <p>Backend type.</p><p>Enumeration values:</p><ul><li>MCPRegistry: MCP registry</li><li>Registry: Common registry</li><li>HostIP: Domain name or ip</li><li>VirtualMCPServer: Virtual MCP server</li><li>DNS: Private domain name</li><li>Kubernetes: Kubernetes service</li></ul>
     * @param string $DisplayName <p>Display name.</p>
     * @param string $MCPEndpoint <p>Endpoint provided by MCP to clients.</p>
     * @param AIGWMCPUpstreamInfoDetail $UpstreamInfo <p>Registry source information.</p>
     * @param AIGWMCPSessionConfig $SessionConfig <p>Session configuration.</p>
     * @param integer $Timeout <p>Timeout period, in milliseconds.</p>
     * @param integer $RetryCount <p>Number of retries after failure.</p>
     * @param string $CreateTime <p>Creation time.</p>
     * @param string $UpdateTime <p>Update time.</p>
     * @param string $Description <p>Description.</p>
     * @param string $Status <p>Running status.</p><p>Enumeration values:</p><ul><li>Online: Online</li><li>Offline: Offline</li><li>Error: Error</li></ul>
     * @param boolean $EnableHealthCheck <p>Whether to enable health check.</p>
     * @param AIGWHealthCheckSetting $HealthCheck <p>Health check configuration.</p>
     * @param integer $ToolCountLimit <p>Limit on the number of tools in a Tool group.</p>
     * @param string $ConflictStrategy <p>Policy for handling tool naming conflicts within a Tool group.</p><p>Enumeration values:</p><ul><li>AutoPrefix: Auto prefix</li><li>Reject: Reject</li></ul>
     * @param string $MarketStatus <p>MCP market publishing status.</p><p>Enumeration values:</p><ul><li>None: Unpublished</li><li>Published: Published</li></ul>
     * @param boolean $PreserveHost <p>Whether to enable the feature of retaining the original Host.</p>
     * @param AIGWLogConfig $LogConfig <p>Log collection configuration.</p>
     * @param AIGWMCPServerParamRewriteConfig $ParamRewriteConfig <p>Service-level parameter rewriting rule.</p>
     * @param AIGWGatewayVerifyConfig $GatewayVerifyConfig <p>Gateway signature verification configuration.</p>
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
        if (array_key_exists("ServerId",$param) and $param["ServerId"] !== null) {
            $this->ServerId = $param["ServerId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ServerType",$param) and $param["ServerType"] !== null) {
            $this->ServerType = $param["ServerType"];
        }

        if (array_key_exists("Transport",$param) and $param["Transport"] !== null) {
            $this->Transport = $param["Transport"];
        }

        if (array_key_exists("UpstreamType",$param) and $param["UpstreamType"] !== null) {
            $this->UpstreamType = $param["UpstreamType"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("MCPEndpoint",$param) and $param["MCPEndpoint"] !== null) {
            $this->MCPEndpoint = $param["MCPEndpoint"];
        }

        if (array_key_exists("UpstreamInfo",$param) and $param["UpstreamInfo"] !== null) {
            $this->UpstreamInfo = new AIGWMCPUpstreamInfoDetail();
            $this->UpstreamInfo->deserialize($param["UpstreamInfo"]);
        }

        if (array_key_exists("SessionConfig",$param) and $param["SessionConfig"] !== null) {
            $this->SessionConfig = new AIGWMCPSessionConfig();
            $this->SessionConfig->deserialize($param["SessionConfig"]);
        }

        if (array_key_exists("Timeout",$param) and $param["Timeout"] !== null) {
            $this->Timeout = $param["Timeout"];
        }

        if (array_key_exists("RetryCount",$param) and $param["RetryCount"] !== null) {
            $this->RetryCount = $param["RetryCount"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("EnableHealthCheck",$param) and $param["EnableHealthCheck"] !== null) {
            $this->EnableHealthCheck = $param["EnableHealthCheck"];
        }

        if (array_key_exists("HealthCheck",$param) and $param["HealthCheck"] !== null) {
            $this->HealthCheck = new AIGWHealthCheckSetting();
            $this->HealthCheck->deserialize($param["HealthCheck"]);
        }

        if (array_key_exists("ToolCountLimit",$param) and $param["ToolCountLimit"] !== null) {
            $this->ToolCountLimit = $param["ToolCountLimit"];
        }

        if (array_key_exists("ConflictStrategy",$param) and $param["ConflictStrategy"] !== null) {
            $this->ConflictStrategy = $param["ConflictStrategy"];
        }

        if (array_key_exists("MarketStatus",$param) and $param["MarketStatus"] !== null) {
            $this->MarketStatus = $param["MarketStatus"];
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

        if (array_key_exists("GatewayVerifyConfig",$param) and $param["GatewayVerifyConfig"] !== null) {
            $this->GatewayVerifyConfig = new AIGWGatewayVerifyConfig();
            $this->GatewayVerifyConfig->deserialize($param["GatewayVerifyConfig"]);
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
