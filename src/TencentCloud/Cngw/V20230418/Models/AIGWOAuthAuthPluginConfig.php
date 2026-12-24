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
 * OAuth2 authentication plugin configuration on the resource side.
 *
 * @method array getHeaderNames() Obtain <p>Header name for obtaining the token.</p>
 * @method void setHeaderNames(array $HeaderNames) Set <p>Header name for obtaining the token.</p>
 * @method integer getTokenExpiration() Obtain <p>Expiration time.</p>
 * @method void setTokenExpiration(integer $TokenExpiration) Set <p>Expiration time.</p>
 * @method array getScopes() Obtain <p>Authorization scope.</p>
 * @method void setScopes(array $Scopes) Set <p>Authorization scope.</p>
 * @method boolean getMandatoryScope() Obtain <p>Indicates whether to forcibly determine the authorization scope.</p>
 * @method void setMandatoryScope(boolean $MandatoryScope) Set <p>Indicates whether to forcibly determine the authorization scope.</p>
 */
class AIGWOAuthAuthPluginConfig extends AbstractModel
{
    /**
     * @var array <p>Header name for obtaining the token.</p>
     */
    public $HeaderNames;

    /**
     * @var integer <p>Expiration time.</p>
     */
    public $TokenExpiration;

    /**
     * @var array <p>Authorization scope.</p>
     */
    public $Scopes;

    /**
     * @var boolean <p>Indicates whether to forcibly determine the authorization scope.</p>
     */
    public $MandatoryScope;

    /**
     * @param array $HeaderNames <p>Header name for obtaining the token.</p>
     * @param integer $TokenExpiration <p>Expiration time.</p>
     * @param array $Scopes <p>Authorization scope.</p>
     * @param boolean $MandatoryScope <p>Indicates whether to forcibly determine the authorization scope.</p>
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

        if (array_key_exists("TokenExpiration",$param) and $param["TokenExpiration"] !== null) {
            $this->TokenExpiration = $param["TokenExpiration"];
        }

        if (array_key_exists("Scopes",$param) and $param["Scopes"] !== null) {
            $this->Scopes = $param["Scopes"];
        }

        if (array_key_exists("MandatoryScope",$param) and $param["MandatoryScope"] !== null) {
            $this->MandatoryScope = $param["MandatoryScope"];
        }
    }
}
