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
 * Partial update configuration. Only explicitly provided fields are updated. Fields not passed are retained. Conditional required fields are validated against the merged complete policy, and you are not required to resend all configurations each time.
 *
 * @method string getAddressMode() Obtain <p>Partial update: If this field is omitted, the original value is retained. If explicitly specified, it must meet the enum and conditional required constraints. Source of the moderation service address. You must explicitly select service (existing service) or manual (manual URL). It cannot be omitted, empty, or null. If service is selected, ServiceId is required. If manual is selected, Endpoint is required. The two address types are mutually exclusive.</p>
 * @method void setAddressMode(string $AddressMode) Set <p>Partial update: If this field is omitted, the original value is retained. If explicitly specified, it must meet the enum and conditional required constraints. Source of the moderation service address. You must explicitly select service (existing service) or manual (manual URL). It cannot be omitted, empty, or null. If service is selected, ServiceId is required. If manual is selected, Endpoint is required. The two address types are mutually exclusive.</p>
 * @method string getServiceId() Obtain <p>Required when AddressMode=service. Enter the Kong Service ID corresponding to the moderation engine, not the ID of the model API, MCP Server, or Agent API being moderated. The moderation URL is constructed based on the protocol, host, port, and path of this service. The URL is requested directly, not through the gateway Route of this service, and does not automatically inherit its Route plugins or business authentication. Do not enter this parameter in manual mode.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setServiceId(string $ServiceId) Set <p>Required when AddressMode=service. Enter the Kong Service ID corresponding to the moderation engine, not the ID of the model API, MCP Server, or Agent API being moderated. The moderation URL is constructed based on the protocol, host, port, and path of this service. The URL is requested directly, not through the gateway Route of this service, and does not automatically inherit its Route plugins or business authentication. Do not enter this parameter in manual mode.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method string getEndpoint() Obtain <p>Required when AddressMode=manual. The complete HTTP/HTTPS URL that the moderation engine accepts POST requests on, for example, https://audit.example.com/v2/audit. The path is subject to the actual engine and will not be automatically appended with /v2/audit. Do not enter this parameter in service mode. Enter the URL as plain text, not as a Markdown link.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setEndpoint(string $Endpoint) Set <p>Required when AddressMode=manual. The complete HTTP/HTTPS URL that the moderation engine accepts POST requests on, for example, https://audit.example.com/v2/audit. The path is subject to the actual engine and will not be automatically appended with /v2/audit. Do not enter this parameter in service mode. Enter the URL as plain text, not as a Markdown link.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method boolean getSSLVerify() Obtain <p>Indicates whether to verify the HTTPS certificate of the moderation engine. Default value upon creation: true. This only affects moderation HTTP calls, not the TLS settings for client access to the gateway.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setSSLVerify(boolean $SSLVerify) Set <p>Indicates whether to verify the HTTPS certificate of the moderation engine. Default value upon creation: true. This only affects moderation HTTP calls, not the TLS settings for client access to the gateway.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method boolean getQueryPassthroughEnabled() Obtain <p>Indicates whether to include the complete Query string of the original business request in the moderation request body. Default value upon creation: false. If enabled, credentials or personal information in the Query string may be sent to the moderation service. Ensure that the receiving party is trusted. This is not a switch for the Query string of the moderation service URL itself.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setQueryPassthroughEnabled(boolean $QueryPassthroughEnabled) Set <p>Indicates whether to include the complete Query string of the original business request in the moderation request body. Default value upon creation: false. If enabled, credentials or personal information in the Query string may be sent to the moderation service. Ensure that the receiving party is trusted. This is not a switch for the Query string of the moderation service URL itself.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method array getHeaderAllowList() Obtain <p>Names of original HTTP headers that are allowed to be additionally written into the moderation request body. Up to 64 entries, each up to 128 bytes. Names are case-insensitive. Default value: []. Built-in reserved headers include content-type, accept, mcp-protocol-version, and a2a-version. Restricted headers such as Authorization, Cookie, API Key, MCP session identifiers, and internal Relay headers will not be allowed even if added to this list. Use AuthConfig for authentication of the moderation service itself.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setHeaderAllowList(array $HeaderAllowList) Set <p>Names of original HTTP headers that are allowed to be additionally written into the moderation request body. Up to 64 entries, each up to 128 bytes. Names are case-insensitive. Default value: []. Built-in reserved headers include content-type, accept, mcp-protocol-version, and a2a-version. Restricted headers such as Authorization, Cookie, API Key, MCP session identifiers, and internal Relay headers will not be allowed even if added to this list. Use AuthConfig for authentication of the moderation service itself.</p><p>If this field is omitted during modification, the original value is retained.</p>
 */
class CustomGuardrailServiceConfigPatch extends AbstractModel
{
    /**
     * @var string <p>Partial update: If this field is omitted, the original value is retained. If explicitly specified, it must meet the enum and conditional required constraints. Source of the moderation service address. You must explicitly select service (existing service) or manual (manual URL). It cannot be omitted, empty, or null. If service is selected, ServiceId is required. If manual is selected, Endpoint is required. The two address types are mutually exclusive.</p>
     */
    public $AddressMode;

    /**
     * @var string <p>Required when AddressMode=service. Enter the Kong Service ID corresponding to the moderation engine, not the ID of the model API, MCP Server, or Agent API being moderated. The moderation URL is constructed based on the protocol, host, port, and path of this service. The URL is requested directly, not through the gateway Route of this service, and does not automatically inherit its Route plugins or business authentication. Do not enter this parameter in manual mode.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $ServiceId;

    /**
     * @var string <p>Required when AddressMode=manual. The complete HTTP/HTTPS URL that the moderation engine accepts POST requests on, for example, https://audit.example.com/v2/audit. The path is subject to the actual engine and will not be automatically appended with /v2/audit. Do not enter this parameter in service mode. Enter the URL as plain text, not as a Markdown link.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $Endpoint;

    /**
     * @var boolean <p>Indicates whether to verify the HTTPS certificate of the moderation engine. Default value upon creation: true. This only affects moderation HTTP calls, not the TLS settings for client access to the gateway.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $SSLVerify;

    /**
     * @var boolean <p>Indicates whether to include the complete Query string of the original business request in the moderation request body. Default value upon creation: false. If enabled, credentials or personal information in the Query string may be sent to the moderation service. Ensure that the receiving party is trusted. This is not a switch for the Query string of the moderation service URL itself.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $QueryPassthroughEnabled;

    /**
     * @var array <p>Names of original HTTP headers that are allowed to be additionally written into the moderation request body. Up to 64 entries, each up to 128 bytes. Names are case-insensitive. Default value: []. Built-in reserved headers include content-type, accept, mcp-protocol-version, and a2a-version. Restricted headers such as Authorization, Cookie, API Key, MCP session identifiers, and internal Relay headers will not be allowed even if added to this list. Use AuthConfig for authentication of the moderation service itself.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $HeaderAllowList;

    /**
     * @param string $AddressMode <p>Partial update: If this field is omitted, the original value is retained. If explicitly specified, it must meet the enum and conditional required constraints. Source of the moderation service address. You must explicitly select service (existing service) or manual (manual URL). It cannot be omitted, empty, or null. If service is selected, ServiceId is required. If manual is selected, Endpoint is required. The two address types are mutually exclusive.</p>
     * @param string $ServiceId <p>Required when AddressMode=service. Enter the Kong Service ID corresponding to the moderation engine, not the ID of the model API, MCP Server, or Agent API being moderated. The moderation URL is constructed based on the protocol, host, port, and path of this service. The URL is requested directly, not through the gateway Route of this service, and does not automatically inherit its Route plugins or business authentication. Do not enter this parameter in manual mode.</p><p>If this field is omitted during modification, the original value is retained.</p>
     * @param string $Endpoint <p>Required when AddressMode=manual. The complete HTTP/HTTPS URL that the moderation engine accepts POST requests on, for example, https://audit.example.com/v2/audit. The path is subject to the actual engine and will not be automatically appended with /v2/audit. Do not enter this parameter in service mode. Enter the URL as plain text, not as a Markdown link.</p><p>If this field is omitted during modification, the original value is retained.</p>
     * @param boolean $SSLVerify <p>Indicates whether to verify the HTTPS certificate of the moderation engine. Default value upon creation: true. This only affects moderation HTTP calls, not the TLS settings for client access to the gateway.</p><p>If this field is omitted during modification, the original value is retained.</p>
     * @param boolean $QueryPassthroughEnabled <p>Indicates whether to include the complete Query string of the original business request in the moderation request body. Default value upon creation: false. If enabled, credentials or personal information in the Query string may be sent to the moderation service. Ensure that the receiving party is trusted. This is not a switch for the Query string of the moderation service URL itself.</p><p>If this field is omitted during modification, the original value is retained.</p>
     * @param array $HeaderAllowList <p>Names of original HTTP headers that are allowed to be additionally written into the moderation request body. Up to 64 entries, each up to 128 bytes. Names are case-insensitive. Default value: []. Built-in reserved headers include content-type, accept, mcp-protocol-version, and a2a-version. Restricted headers such as Authorization, Cookie, API Key, MCP session identifiers, and internal Relay headers will not be allowed even if added to this list. Use AuthConfig for authentication of the moderation service itself.</p><p>If this field is omitted during modification, the original value is retained.</p>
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
        if (array_key_exists("AddressMode",$param) and $param["AddressMode"] !== null) {
            $this->AddressMode = $param["AddressMode"];
        }

        if (array_key_exists("ServiceId",$param) and $param["ServiceId"] !== null) {
            $this->ServiceId = $param["ServiceId"];
        }

        if (array_key_exists("Endpoint",$param) and $param["Endpoint"] !== null) {
            $this->Endpoint = $param["Endpoint"];
        }

        if (array_key_exists("SSLVerify",$param) and $param["SSLVerify"] !== null) {
            $this->SSLVerify = $param["SSLVerify"];
        }

        if (array_key_exists("QueryPassthroughEnabled",$param) and $param["QueryPassthroughEnabled"] !== null) {
            $this->QueryPassthroughEnabled = $param["QueryPassthroughEnabled"];
        }

        if (array_key_exists("HeaderAllowList",$param) and $param["HeaderAllowList"] !== null) {
            $this->HeaderAllowList = $param["HeaderAllowList"];
        }
    }
}
