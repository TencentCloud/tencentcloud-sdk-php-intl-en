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
 * Cloud-native gateway MCP backend information, for display purposes.
 *
 * @method string getSourceId() Obtain <p>Registry source ID.</p>
 * @method void setSourceId(string $SourceId) Set <p>Registry source ID.</p>
 * @method string getSourceName() Obtain <p>Registry source name. This parameter is not required in the request and is only returned in the response.</p>
 * @method void setSourceName(string $SourceName) Set <p>Registry source name. This parameter is not required in the request and is only returned in the response.</p>
 * @method string getNamespace() Obtain <p>Namespace.</p>
 * @method void setNamespace(string $Namespace) Set <p>Namespace.</p>
 * @method string getMCPServerId() Obtain <p>Service id.</p>
 * @method void setMCPServerId(string $MCPServerId) Set <p>Service id.</p>
 * @method string getProtocol() Obtain <p>Protocol. This parameter is required when UpstreamType is Registry.</p><ul><li>http</li><li>https</li></ul>
 * @method void setProtocol(string $Protocol) Set <p>Protocol. This parameter is required when UpstreamType is Registry.</p><ul><li>http</li><li>https</li></ul>
 * @method string getHost() Obtain <p>Domain name or ip.</p>
 * @method void setHost(string $Host) Set <p>Domain name or ip.</p>
 * @method integer getPort() Obtain <p>Port.</p>
 * @method void setPort(integer $Port) Set <p>Port.</p>
 * @method string getServiceId() Obtain <p>Service id.</p>
 * @method void setServiceId(string $ServiceId) Set <p>Service id.</p>
 * @method string getServiceName() Obtain <p>Service name.</p>
 * @method void setServiceName(string $ServiceName) Set <p>Service name.</p>
 * @method string getServiceGroup() Obtain <p>Service group.</p>
 * @method void setServiceGroup(string $ServiceGroup) Set <p>Service group.</p>
 * @method string getMCPEndpoint() Obtain <p>mcp endpoint</p>
 * @method void setMCPEndpoint(string $MCPEndpoint) Set <p>mcp endpoint</p>
 * @method string getMessageEndpoint() Obtain <p>SSE message path.</p>
 * @method void setMessageEndpoint(string $MessageEndpoint) Set <p>SSE message path.</p>
 * @method AIGWUpstreamTLSConfig getTLSConfig() Obtain <p>TLS configuration.</p>
 * @method void setTLSConfig(AIGWUpstreamTLSConfig $TLSConfig) Set <p>TLS configuration.</p>
 */
class AIGWMCPUpstreamInfoDetail extends AbstractModel
{
    /**
     * @var string <p>Registry source ID.</p>
     */
    public $SourceId;

    /**
     * @var string <p>Registry source name. This parameter is not required in the request and is only returned in the response.</p>
     */
    public $SourceName;

    /**
     * @var string <p>Namespace.</p>
     */
    public $Namespace;

    /**
     * @var string <p>Service id.</p>
     */
    public $MCPServerId;

    /**
     * @var string <p>Protocol. This parameter is required when UpstreamType is Registry.</p><ul><li>http</li><li>https</li></ul>
     */
    public $Protocol;

    /**
     * @var string <p>Domain name or ip.</p>
     */
    public $Host;

    /**
     * @var integer <p>Port.</p>
     */
    public $Port;

    /**
     * @var string <p>Service id.</p>
     */
    public $ServiceId;

    /**
     * @var string <p>Service name.</p>
     */
    public $ServiceName;

    /**
     * @var string <p>Service group.</p>
     */
    public $ServiceGroup;

    /**
     * @var string <p>mcp endpoint</p>
     */
    public $MCPEndpoint;

    /**
     * @var string <p>SSE message path.</p>
     */
    public $MessageEndpoint;

    /**
     * @var AIGWUpstreamTLSConfig <p>TLS configuration.</p>
     */
    public $TLSConfig;

    /**
     * @param string $SourceId <p>Registry source ID.</p>
     * @param string $SourceName <p>Registry source name. This parameter is not required in the request and is only returned in the response.</p>
     * @param string $Namespace <p>Namespace.</p>
     * @param string $MCPServerId <p>Service id.</p>
     * @param string $Protocol <p>Protocol. This parameter is required when UpstreamType is Registry.</p><ul><li>http</li><li>https</li></ul>
     * @param string $Host <p>Domain name or ip.</p>
     * @param integer $Port <p>Port.</p>
     * @param string $ServiceId <p>Service id.</p>
     * @param string $ServiceName <p>Service name.</p>
     * @param string $ServiceGroup <p>Service group.</p>
     * @param string $MCPEndpoint <p>mcp endpoint</p>
     * @param string $MessageEndpoint <p>SSE message path.</p>
     * @param AIGWUpstreamTLSConfig $TLSConfig <p>TLS configuration.</p>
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
        if (array_key_exists("SourceId",$param) and $param["SourceId"] !== null) {
            $this->SourceId = $param["SourceId"];
        }

        if (array_key_exists("SourceName",$param) and $param["SourceName"] !== null) {
            $this->SourceName = $param["SourceName"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("MCPServerId",$param) and $param["MCPServerId"] !== null) {
            $this->MCPServerId = $param["MCPServerId"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("ServiceId",$param) and $param["ServiceId"] !== null) {
            $this->ServiceId = $param["ServiceId"];
        }

        if (array_key_exists("ServiceName",$param) and $param["ServiceName"] !== null) {
            $this->ServiceName = $param["ServiceName"];
        }

        if (array_key_exists("ServiceGroup",$param) and $param["ServiceGroup"] !== null) {
            $this->ServiceGroup = $param["ServiceGroup"];
        }

        if (array_key_exists("MCPEndpoint",$param) and $param["MCPEndpoint"] !== null) {
            $this->MCPEndpoint = $param["MCPEndpoint"];
        }

        if (array_key_exists("MessageEndpoint",$param) and $param["MessageEndpoint"] !== null) {
            $this->MessageEndpoint = $param["MessageEndpoint"];
        }

        if (array_key_exists("TLSConfig",$param) and $param["TLSConfig"] !== null) {
            $this->TLSConfig = new AIGWUpstreamTLSConfig();
            $this->TLSConfig->deserialize($param["TLSConfig"]);
        }
    }
}
