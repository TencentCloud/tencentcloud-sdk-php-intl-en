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
 * OIDC authentication plugin configuration on the resource side.
 *
 * @method string getAudience() Obtain <p>Target audience.</p>
 * @method void setAudience(string $Audience) Set <p>Target audience.</p>
 * @method boolean getBearerOnly() Obtain <p>Whether it is BearerOnly.</p><p>Currently, it can only be true.</p>
 * @method void setBearerOnly(boolean $BearerOnly) Set <p>Whether it is BearerOnly.</p><p>Currently, it can only be true.</p>
 * @method array getScopes() Obtain <p>Authorization scope.</p>
 * @method void setScopes(array $Scopes) Set <p>Authorization scope.</p>
 * @method string getConsumerClaim() Obtain <p>Consumer identifier.</p>
 * @method void setConsumerClaim(string $ConsumerClaim) Set <p>Consumer identifier.</p>
 * @method string getRealm() Obtain <p>Authentication realm.</p>
 * @method void setRealm(string $Realm) Set <p>Authentication realm.</p>
 * @method integer getTimeout() Obtain <p>Timeout period.</p>
 * @method void setTimeout(integer $Timeout) Set <p>Timeout period.</p>
 * @method string getTokenEndpointAuthMethod() Obtain <p>Token endpoint authentication method.</p><p>Valid values:</p><ul><li>client_secret_post: client_secret_post</li><li>client_secret_basic: client_secret_basic</li><li>private_key_jwt: private_key_jwt</li></ul>
 * @method void setTokenEndpointAuthMethod(string $TokenEndpointAuthMethod) Set <p>Token endpoint authentication method.</p><p>Valid values:</p><ul><li>client_secret_post: client_secret_post</li><li>client_secret_basic: client_secret_basic</li><li>private_key_jwt: private_key_jwt</li></ul>
 * @method string getIntrospectionEndpoint() Obtain <p>Token introspection endpoint.</p>
 * @method void setIntrospectionEndpoint(string $IntrospectionEndpoint) Set <p>Token introspection endpoint.</p>
 * @method string getIntrospectionEndpointAuthMethod() Obtain <p>Token introspection endpoint authentication method.</p><p>Valid values:</p><ul><li>client_secret_basic: client_secret_basic</li><li>client_secret_post: client_secret_post</li></ul>
 * @method void setIntrospectionEndpointAuthMethod(string $IntrospectionEndpointAuthMethod) Set <p>Token introspection endpoint authentication method.</p><p>Valid values:</p><ul><li>client_secret_basic: client_secret_basic</li><li>client_secret_post: client_secret_post</li></ul>
 * @method string getIssuerURL() Obtain <p>Issuer URL.</p>
 * @method void setIssuerURL(string $IssuerURL) Set <p>Issuer URL.</p>
 * @method string getClientId() Obtain <p>Client ID.</p>
 * @method void setClientId(string $ClientId) Set <p>Client ID.</p>
 * @method string getClientSecret() Obtain <p>Client secret.</p>
 * @method void setClientSecret(string $ClientSecret) Set <p>Client secret.</p>
 */
class AIGWOIDCAuthPluginConfig extends AbstractModel
{
    /**
     * @var string <p>Target audience.</p>
     */
    public $Audience;

    /**
     * @var boolean <p>Whether it is BearerOnly.</p><p>Currently, it can only be true.</p>
     */
    public $BearerOnly;

    /**
     * @var array <p>Authorization scope.</p>
     */
    public $Scopes;

    /**
     * @var string <p>Consumer identifier.</p>
     */
    public $ConsumerClaim;

    /**
     * @var string <p>Authentication realm.</p>
     */
    public $Realm;

    /**
     * @var integer <p>Timeout period.</p>
     */
    public $Timeout;

    /**
     * @var string <p>Token endpoint authentication method.</p><p>Valid values:</p><ul><li>client_secret_post: client_secret_post</li><li>client_secret_basic: client_secret_basic</li><li>private_key_jwt: private_key_jwt</li></ul>
     */
    public $TokenEndpointAuthMethod;

    /**
     * @var string <p>Token introspection endpoint.</p>
     */
    public $IntrospectionEndpoint;

    /**
     * @var string <p>Token introspection endpoint authentication method.</p><p>Valid values:</p><ul><li>client_secret_basic: client_secret_basic</li><li>client_secret_post: client_secret_post</li></ul>
     */
    public $IntrospectionEndpointAuthMethod;

    /**
     * @var string <p>Issuer URL.</p>
     */
    public $IssuerURL;

    /**
     * @var string <p>Client ID.</p>
     */
    public $ClientId;

    /**
     * @var string <p>Client secret.</p>
     */
    public $ClientSecret;

    /**
     * @param string $Audience <p>Target audience.</p>
     * @param boolean $BearerOnly <p>Whether it is BearerOnly.</p><p>Currently, it can only be true.</p>
     * @param array $Scopes <p>Authorization scope.</p>
     * @param string $ConsumerClaim <p>Consumer identifier.</p>
     * @param string $Realm <p>Authentication realm.</p>
     * @param integer $Timeout <p>Timeout period.</p>
     * @param string $TokenEndpointAuthMethod <p>Token endpoint authentication method.</p><p>Valid values:</p><ul><li>client_secret_post: client_secret_post</li><li>client_secret_basic: client_secret_basic</li><li>private_key_jwt: private_key_jwt</li></ul>
     * @param string $IntrospectionEndpoint <p>Token introspection endpoint.</p>
     * @param string $IntrospectionEndpointAuthMethod <p>Token introspection endpoint authentication method.</p><p>Valid values:</p><ul><li>client_secret_basic: client_secret_basic</li><li>client_secret_post: client_secret_post</li></ul>
     * @param string $IssuerURL <p>Issuer URL.</p>
     * @param string $ClientId <p>Client ID.</p>
     * @param string $ClientSecret <p>Client secret.</p>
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
        if (array_key_exists("Audience",$param) and $param["Audience"] !== null) {
            $this->Audience = $param["Audience"];
        }

        if (array_key_exists("BearerOnly",$param) and $param["BearerOnly"] !== null) {
            $this->BearerOnly = $param["BearerOnly"];
        }

        if (array_key_exists("Scopes",$param) and $param["Scopes"] !== null) {
            $this->Scopes = $param["Scopes"];
        }

        if (array_key_exists("ConsumerClaim",$param) and $param["ConsumerClaim"] !== null) {
            $this->ConsumerClaim = $param["ConsumerClaim"];
        }

        if (array_key_exists("Realm",$param) and $param["Realm"] !== null) {
            $this->Realm = $param["Realm"];
        }

        if (array_key_exists("Timeout",$param) and $param["Timeout"] !== null) {
            $this->Timeout = $param["Timeout"];
        }

        if (array_key_exists("TokenEndpointAuthMethod",$param) and $param["TokenEndpointAuthMethod"] !== null) {
            $this->TokenEndpointAuthMethod = $param["TokenEndpointAuthMethod"];
        }

        if (array_key_exists("IntrospectionEndpoint",$param) and $param["IntrospectionEndpoint"] !== null) {
            $this->IntrospectionEndpoint = $param["IntrospectionEndpoint"];
        }

        if (array_key_exists("IntrospectionEndpointAuthMethod",$param) and $param["IntrospectionEndpointAuthMethod"] !== null) {
            $this->IntrospectionEndpointAuthMethod = $param["IntrospectionEndpointAuthMethod"];
        }

        if (array_key_exists("IssuerURL",$param) and $param["IssuerURL"] !== null) {
            $this->IssuerURL = $param["IssuerURL"];
        }

        if (array_key_exists("ClientId",$param) and $param["ClientId"] !== null) {
            $this->ClientId = $param["ClientId"];
        }

        if (array_key_exists("ClientSecret",$param) and $param["ClientSecret"] !== null) {
            $this->ClientSecret = $param["ClientSecret"];
        }
    }
}
