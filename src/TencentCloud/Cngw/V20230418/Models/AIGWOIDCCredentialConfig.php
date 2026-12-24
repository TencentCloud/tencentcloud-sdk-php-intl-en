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
 * OIDC credential material configuration.
 *
 * @method string getClientId() Obtain <p>client_id registered with the IdP.</p>
 * @method void setClientId(string $ClientId) Set <p>client_id registered with the IdP.</p>
 * @method string getClientSecret() Obtain <p>client_secret registered with the IdP.</p>
 * @method void setClientSecret(string $ClientSecret) Set <p>client_secret registered with the IdP.</p>
 * @method string getIssuerURL() Obtain <p>IdP Issuer URL</p>
 * @method void setIssuerURL(string $IssuerURL) Set <p>IdP Issuer URL</p>
 * @method string getConsumerClaimValue() Obtain <p>claim value of the user in the IdP.</p>
 * @method void setConsumerClaimValue(string $ConsumerClaimValue) Set <p>claim value of the user in the IdP.</p>
 */
class AIGWOIDCCredentialConfig extends AbstractModel
{
    /**
     * @var string <p>client_id registered with the IdP.</p>
     */
    public $ClientId;

    /**
     * @var string <p>client_secret registered with the IdP.</p>
     */
    public $ClientSecret;

    /**
     * @var string <p>IdP Issuer URL</p>
     */
    public $IssuerURL;

    /**
     * @var string <p>claim value of the user in the IdP.</p>
     */
    public $ConsumerClaimValue;

    /**
     * @param string $ClientId <p>client_id registered with the IdP.</p>
     * @param string $ClientSecret <p>client_secret registered with the IdP.</p>
     * @param string $IssuerURL <p>IdP Issuer URL</p>
     * @param string $ConsumerClaimValue <p>claim value of the user in the IdP.</p>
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
        if (array_key_exists("ClientId",$param) and $param["ClientId"] !== null) {
            $this->ClientId = $param["ClientId"];
        }

        if (array_key_exists("ClientSecret",$param) and $param["ClientSecret"] !== null) {
            $this->ClientSecret = $param["ClientSecret"];
        }

        if (array_key_exists("IssuerURL",$param) and $param["IssuerURL"] !== null) {
            $this->IssuerURL = $param["IssuerURL"];
        }

        if (array_key_exists("ConsumerClaimValue",$param) and $param["ConsumerClaimValue"] !== null) {
            $this->ConsumerClaimValue = $param["ConsumerClaimValue"];
        }
    }
}
