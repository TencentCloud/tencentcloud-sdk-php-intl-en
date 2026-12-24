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
 * AI gateway MCP Server OAuth2 signature verification configuration
 *
 * @method string getVerifyMethod() Obtain <p>Token verification method.</p><p>Valid values:</p><ul><li>JWTJWKS: JWTJWKS</li><li>Introspection: Introspection</li></ul><p>After switching the method, fields specific to the other method do not take effect.</p>
 * @method void setVerifyMethod(string $VerifyMethod) Set <p>Token verification method.</p><p>Valid values:</p><ul><li>JWTJWKS: JWTJWKS</li><li>Introspection: Introspection</li></ul><p>After switching the method, fields specific to the other method do not take effect.</p>
 * @method string getIssuer() Obtain <p>Token issuer, used to verify iss. Required when VerifyMethod=JWTJWKS.</p>
 * @method void setIssuer(string $Issuer) Set <p>Token issuer, used to verify iss. Required when VerifyMethod=JWTJWKS.</p>
 * @method string getJwksUri() Obtain <p>JWKS URL.</p><p>Input restrictions: required when VerifyMethod=JWTJWKS.</p>
 * @method void setJwksUri(string $JwksUri) Set <p>JWKS URL.</p><p>Input restrictions: required when VerifyMethod=JWTJWKS.</p>
 * @method string getAudience() Obtain <p>Verifies aud.</p>
 * @method void setAudience(string $Audience) Set <p>Verifies aud.</p>
 * @method integer getJwksCacheTtl() Obtain <p>JWKS cache duration in seconds. Default value: 3600. Must be greater than 0.</p><p>Default value: 3600</p>
 * @method void setJwksCacheTtl(integer $JwksCacheTtl) Set <p>JWKS cache duration in seconds. Default value: 3600. Must be greater than 0.</p><p>Default value: 3600</p>
 * @method string getIntrospectionEndpoint() Obtain <p>Token introspection endpoint.</p><p>Input restrictions: required when VerifyMethod=Introspection.</p>
 * @method void setIntrospectionEndpoint(string $IntrospectionEndpoint) Set <p>Token introspection endpoint.</p><p>Input restrictions: required when VerifyMethod=Introspection.</p>
 * @method string getIntrospectionClientId() Obtain <p>Client ID used to call the introspection endpoint.</p><p>Input restrictions: required when VerifyMethod=Introspection.</p>
 * @method void setIntrospectionClientId(string $IntrospectionClientId) Set <p>Client ID used to call the introspection endpoint.</p><p>Input restrictions: required when VerifyMethod=Introspection.</p>
 * @method string getIntrospectionClientSecret() Obtain <p>Client Secret used to call the introspection endpoint.</p><p>Input restrictions: required when VerifyMethod=Introspection.</p><p>Encrypted for storage. Masked in queries regardless of the Enable status.</p>
 * @method void setIntrospectionClientSecret(string $IntrospectionClientSecret) Set <p>Client Secret used to call the introspection endpoint.</p><p>Input restrictions: required when VerifyMethod=Introspection.</p><p>Encrypted for storage. Masked in queries regardless of the Enable status.</p>
 * @method integer getIntrospectionCacheTtl() Obtain <p>Introspection result cache duration in seconds.</p><p>Default value: 60</p><p>0 indicates no caching.</p>
 * @method void setIntrospectionCacheTtl(integer $IntrospectionCacheTtl) Set <p>Introspection result cache duration in seconds.</p><p>Default value: 60</p><p>0 indicates no caching.</p>
 * @method string getScopeWhitelist() Obtain <p>Comma-separated scope allowlist. The token must match one of the scopes; otherwise, 401 is returned.</p>
 * @method void setScopeWhitelist(string $ScopeWhitelist) Set <p>Comma-separated scope allowlist. The token must match one of the scopes; otherwise, 401 is returned.</p>
 * @method string getTokenHeader() Obtain <p>Header name from which the caller token is read.</p><p>Default value: Authorization</p>
 * @method void setTokenHeader(string $TokenHeader) Set <p>Header name from which the caller token is read.</p><p>Default value: Authorization</p>
 */
class AIGWGatewayVerifyOAuthConfig extends AbstractModel
{
    /**
     * @var string <p>Token verification method.</p><p>Valid values:</p><ul><li>JWTJWKS: JWTJWKS</li><li>Introspection: Introspection</li></ul><p>After switching the method, fields specific to the other method do not take effect.</p>
     */
    public $VerifyMethod;

    /**
     * @var string <p>Token issuer, used to verify iss. Required when VerifyMethod=JWTJWKS.</p>
     */
    public $Issuer;

    /**
     * @var string <p>JWKS URL.</p><p>Input restrictions: required when VerifyMethod=JWTJWKS.</p>
     */
    public $JwksUri;

    /**
     * @var string <p>Verifies aud.</p>
     */
    public $Audience;

    /**
     * @var integer <p>JWKS cache duration in seconds. Default value: 3600. Must be greater than 0.</p><p>Default value: 3600</p>
     */
    public $JwksCacheTtl;

    /**
     * @var string <p>Token introspection endpoint.</p><p>Input restrictions: required when VerifyMethod=Introspection.</p>
     */
    public $IntrospectionEndpoint;

    /**
     * @var string <p>Client ID used to call the introspection endpoint.</p><p>Input restrictions: required when VerifyMethod=Introspection.</p>
     */
    public $IntrospectionClientId;

    /**
     * @var string <p>Client Secret used to call the introspection endpoint.</p><p>Input restrictions: required when VerifyMethod=Introspection.</p><p>Encrypted for storage. Masked in queries regardless of the Enable status.</p>
     */
    public $IntrospectionClientSecret;

    /**
     * @var integer <p>Introspection result cache duration in seconds.</p><p>Default value: 60</p><p>0 indicates no caching.</p>
     */
    public $IntrospectionCacheTtl;

    /**
     * @var string <p>Comma-separated scope allowlist. The token must match one of the scopes; otherwise, 401 is returned.</p>
     */
    public $ScopeWhitelist;

    /**
     * @var string <p>Header name from which the caller token is read.</p><p>Default value: Authorization</p>
     */
    public $TokenHeader;

    /**
     * @param string $VerifyMethod <p>Token verification method.</p><p>Valid values:</p><ul><li>JWTJWKS: JWTJWKS</li><li>Introspection: Introspection</li></ul><p>After switching the method, fields specific to the other method do not take effect.</p>
     * @param string $Issuer <p>Token issuer, used to verify iss. Required when VerifyMethod=JWTJWKS.</p>
     * @param string $JwksUri <p>JWKS URL.</p><p>Input restrictions: required when VerifyMethod=JWTJWKS.</p>
     * @param string $Audience <p>Verifies aud.</p>
     * @param integer $JwksCacheTtl <p>JWKS cache duration in seconds. Default value: 3600. Must be greater than 0.</p><p>Default value: 3600</p>
     * @param string $IntrospectionEndpoint <p>Token introspection endpoint.</p><p>Input restrictions: required when VerifyMethod=Introspection.</p>
     * @param string $IntrospectionClientId <p>Client ID used to call the introspection endpoint.</p><p>Input restrictions: required when VerifyMethod=Introspection.</p>
     * @param string $IntrospectionClientSecret <p>Client Secret used to call the introspection endpoint.</p><p>Input restrictions: required when VerifyMethod=Introspection.</p><p>Encrypted for storage. Masked in queries regardless of the Enable status.</p>
     * @param integer $IntrospectionCacheTtl <p>Introspection result cache duration in seconds.</p><p>Default value: 60</p><p>0 indicates no caching.</p>
     * @param string $ScopeWhitelist <p>Comma-separated scope allowlist. The token must match one of the scopes; otherwise, 401 is returned.</p>
     * @param string $TokenHeader <p>Header name from which the caller token is read.</p><p>Default value: Authorization</p>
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
        if (array_key_exists("VerifyMethod",$param) and $param["VerifyMethod"] !== null) {
            $this->VerifyMethod = $param["VerifyMethod"];
        }

        if (array_key_exists("Issuer",$param) and $param["Issuer"] !== null) {
            $this->Issuer = $param["Issuer"];
        }

        if (array_key_exists("JwksUri",$param) and $param["JwksUri"] !== null) {
            $this->JwksUri = $param["JwksUri"];
        }

        if (array_key_exists("Audience",$param) and $param["Audience"] !== null) {
            $this->Audience = $param["Audience"];
        }

        if (array_key_exists("JwksCacheTtl",$param) and $param["JwksCacheTtl"] !== null) {
            $this->JwksCacheTtl = $param["JwksCacheTtl"];
        }

        if (array_key_exists("IntrospectionEndpoint",$param) and $param["IntrospectionEndpoint"] !== null) {
            $this->IntrospectionEndpoint = $param["IntrospectionEndpoint"];
        }

        if (array_key_exists("IntrospectionClientId",$param) and $param["IntrospectionClientId"] !== null) {
            $this->IntrospectionClientId = $param["IntrospectionClientId"];
        }

        if (array_key_exists("IntrospectionClientSecret",$param) and $param["IntrospectionClientSecret"] !== null) {
            $this->IntrospectionClientSecret = $param["IntrospectionClientSecret"];
        }

        if (array_key_exists("IntrospectionCacheTtl",$param) and $param["IntrospectionCacheTtl"] !== null) {
            $this->IntrospectionCacheTtl = $param["IntrospectionCacheTtl"];
        }

        if (array_key_exists("ScopeWhitelist",$param) and $param["ScopeWhitelist"] !== null) {
            $this->ScopeWhitelist = $param["ScopeWhitelist"];
        }

        if (array_key_exists("TokenHeader",$param) and $param["TokenHeader"] !== null) {
            $this->TokenHeader = $param["TokenHeader"];
        }
    }
}
