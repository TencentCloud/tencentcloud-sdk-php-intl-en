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
 * AI gateway MCP Server authentication configuration details
 *
 * @method string getAuthType() Obtain <p>MCP server authentication type.</p><p>Valid values:</p><ul><li>None: no authentication.</li><li>ApiKey: API Key authentication.</li></ul>
 * @method void setAuthType(string $AuthType) Set <p>MCP server authentication type.</p><p>Valid values:</p><ul><li>None: no authentication.</li><li>ApiKey: API Key authentication.</li></ul>
 * @method AIGWJWTAuthPluginConfig getJWTAuthConfig() Obtain <p>JWT authentication configuration.</p>
 * @method void setJWTAuthConfig(AIGWJWTAuthPluginConfig $JWTAuthConfig) Set <p>JWT authentication configuration.</p>
 * @method AIGWOAuthAuthPluginConfig getOAuthAuthConfig() Obtain <p>OAuth2 authentication configuration.</p>
 * @method void setOAuthAuthConfig(AIGWOAuthAuthPluginConfig $OAuthAuthConfig) Set <p>OAuth2 authentication configuration.</p>
 * @method AIGWOIDCAuthPluginConfig getOIDCAuthConfig() Obtain <p>OIDC authentication configuration.</p>
 * @method void setOIDCAuthConfig(AIGWOIDCAuthPluginConfig $OIDCAuthConfig) Set <p>OIDC authentication configuration.</p>
 */
class AIGWMCPServerAuthResult extends AbstractModel
{
    /**
     * @var string <p>MCP server authentication type.</p><p>Valid values:</p><ul><li>None: no authentication.</li><li>ApiKey: API Key authentication.</li></ul>
     */
    public $AuthType;

    /**
     * @var AIGWJWTAuthPluginConfig <p>JWT authentication configuration.</p>
     */
    public $JWTAuthConfig;

    /**
     * @var AIGWOAuthAuthPluginConfig <p>OAuth2 authentication configuration.</p>
     */
    public $OAuthAuthConfig;

    /**
     * @var AIGWOIDCAuthPluginConfig <p>OIDC authentication configuration.</p>
     */
    public $OIDCAuthConfig;

    /**
     * @param string $AuthType <p>MCP server authentication type.</p><p>Valid values:</p><ul><li>None: no authentication.</li><li>ApiKey: API Key authentication.</li></ul>
     * @param AIGWJWTAuthPluginConfig $JWTAuthConfig <p>JWT authentication configuration.</p>
     * @param AIGWOAuthAuthPluginConfig $OAuthAuthConfig <p>OAuth2 authentication configuration.</p>
     * @param AIGWOIDCAuthPluginConfig $OIDCAuthConfig <p>OIDC authentication configuration.</p>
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
        if (array_key_exists("AuthType",$param) and $param["AuthType"] !== null) {
            $this->AuthType = $param["AuthType"];
        }

        if (array_key_exists("JWTAuthConfig",$param) and $param["JWTAuthConfig"] !== null) {
            $this->JWTAuthConfig = new AIGWJWTAuthPluginConfig();
            $this->JWTAuthConfig->deserialize($param["JWTAuthConfig"]);
        }

        if (array_key_exists("OAuthAuthConfig",$param) and $param["OAuthAuthConfig"] !== null) {
            $this->OAuthAuthConfig = new AIGWOAuthAuthPluginConfig();
            $this->OAuthAuthConfig->deserialize($param["OAuthAuthConfig"]);
        }

        if (array_key_exists("OIDCAuthConfig",$param) and $param["OIDCAuthConfig"] !== null) {
            $this->OIDCAuthConfig = new AIGWOIDCAuthPluginConfig();
            $this->OIDCAuthConfig->deserialize($param["OIDCAuthConfig"]);
        }
    }
}
