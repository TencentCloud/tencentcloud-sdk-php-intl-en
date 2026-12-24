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
 * JWT authentication plugin configuration
 *
 * @method array getHeaderNames() Obtain <p>List of signed header names.</p>
 * @method void setHeaderNames(array $HeaderNames) Set <p>List of signed header names.</p>
 * @method array getCookieNames() Obtain <p>List of signed cookie names.</p>
 * @method void setCookieNames(array $CookieNames) Set <p>List of signed cookie names.</p>
 * @method array getURIParamNames() Obtain <p>List of signed URL parameter names.</p>
 * @method void setURIParamNames(array $URIParamNames) Set <p>List of signed URL parameter names.</p>
 * @method string getKeyClaimName() Obtain <p>Consumer identifier.</p>
 * @method void setKeyClaimName(string $KeyClaimName) Set <p>Consumer identifier.</p>
 * @method array getClaimsToVerify() Obtain <p>Standard consumer validation.</p><p>Enumeration values:</p><ul><li>exp: exp</li><li>nbf: nbf</li></ul>
 * @method void setClaimsToVerify(array $ClaimsToVerify) Set <p>Standard consumer validation.</p><p>Enumeration values:</p><ul><li>exp: exp</li><li>nbf: nbf</li></ul>
 * @method integer getMaximumExpiration() Obtain <p>Maximum validity period.</p>
 * @method void setMaximumExpiration(integer $MaximumExpiration) Set <p>Maximum validity period.</p>
 * @method boolean getSecretIsBase64() Obtain <p>Whether Base64 encoding is used.</p>
 * @method void setSecretIsBase64(boolean $SecretIsBase64) Set <p>Whether Base64 encoding is used.</p>
 * @method boolean getRunOnPreFlight() Obtain <p>CORS preflight verification.</p>
 * @method void setRunOnPreFlight(boolean $RunOnPreFlight) Set <p>CORS preflight verification.</p>
 */
class AIGWJWTAuthPluginConfig extends AbstractModel
{
    /**
     * @var array <p>List of signed header names.</p>
     */
    public $HeaderNames;

    /**
     * @var array <p>List of signed cookie names.</p>
     */
    public $CookieNames;

    /**
     * @var array <p>List of signed URL parameter names.</p>
     */
    public $URIParamNames;

    /**
     * @var string <p>Consumer identifier.</p>
     */
    public $KeyClaimName;

    /**
     * @var array <p>Standard consumer validation.</p><p>Enumeration values:</p><ul><li>exp: exp</li><li>nbf: nbf</li></ul>
     */
    public $ClaimsToVerify;

    /**
     * @var integer <p>Maximum validity period.</p>
     */
    public $MaximumExpiration;

    /**
     * @var boolean <p>Whether Base64 encoding is used.</p>
     */
    public $SecretIsBase64;

    /**
     * @var boolean <p>CORS preflight verification.</p>
     */
    public $RunOnPreFlight;

    /**
     * @param array $HeaderNames <p>List of signed header names.</p>
     * @param array $CookieNames <p>List of signed cookie names.</p>
     * @param array $URIParamNames <p>List of signed URL parameter names.</p>
     * @param string $KeyClaimName <p>Consumer identifier.</p>
     * @param array $ClaimsToVerify <p>Standard consumer validation.</p><p>Enumeration values:</p><ul><li>exp: exp</li><li>nbf: nbf</li></ul>
     * @param integer $MaximumExpiration <p>Maximum validity period.</p>
     * @param boolean $SecretIsBase64 <p>Whether Base64 encoding is used.</p>
     * @param boolean $RunOnPreFlight <p>CORS preflight verification.</p>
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
        if (array_key_exists("HeaderNames",$param) and $param["HeaderNames"] !== null) {
            $this->HeaderNames = $param["HeaderNames"];
        }

        if (array_key_exists("CookieNames",$param) and $param["CookieNames"] !== null) {
            $this->CookieNames = $param["CookieNames"];
        }

        if (array_key_exists("URIParamNames",$param) and $param["URIParamNames"] !== null) {
            $this->URIParamNames = $param["URIParamNames"];
        }

        if (array_key_exists("KeyClaimName",$param) and $param["KeyClaimName"] !== null) {
            $this->KeyClaimName = $param["KeyClaimName"];
        }

        if (array_key_exists("ClaimsToVerify",$param) and $param["ClaimsToVerify"] !== null) {
            $this->ClaimsToVerify = $param["ClaimsToVerify"];
        }

        if (array_key_exists("MaximumExpiration",$param) and $param["MaximumExpiration"] !== null) {
            $this->MaximumExpiration = $param["MaximumExpiration"];
        }

        if (array_key_exists("SecretIsBase64",$param) and $param["SecretIsBase64"] !== null) {
            $this->SecretIsBase64 = $param["SecretIsBase64"];
        }

        if (array_key_exists("RunOnPreFlight",$param) and $param["RunOnPreFlight"] !== null) {
            $this->RunOnPreFlight = $param["RunOnPreFlight"];
        }
    }
}
