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
 * Custom guardrail authentication configuration. API keys are not returned in plaintext.
 *
 * @method string getAuthType() Obtain <p>Valid authentication types are none, api_key, hmac, and oauth2. When modifying, existing credentials can continue to be used if omitted.</p>
 * @method void setAuthType(string $AuthType) Set <p>Valid authentication types are none, api_key, hmac, and oauth2. When modifying, existing credentials can continue to be used if omitted.</p>
 * @method string getHeaderName() Obtain <p>Authentication Header name for the api_key mode, for example, X-Audit-Key or Authorization. It must be a valid Header name. Reserved names such as Content-Type, Accept, or names with the x-cngw-audit- prefix cannot be used. Headers that affect HTTP protocol semantics, such as Host and Content-Length, are not recommended.</p>
 * @method void setHeaderName(string $HeaderName) Set <p>Authentication Header name for the api_key mode, for example, X-Audit-Key or Authorization. It must be a valid Header name. Reserved names such as Content-Type, Accept, or names with the x-cngw-audit- prefix cannot be used. Headers that affect HTTP protocol semantics, such as Host and Content-Length, are not recommended.</p>
 * @method boolean getHasApiKey() Obtain <p>Read-only: Whether the review engine authentication key has been saved. The key itself is not returned. This field does not need to be passed back when modifying.</p>
 * @method void setHasApiKey(boolean $HasApiKey) Set <p>Read-only: Whether the review engine authentication key has been saved. The key itself is not returned. This field does not need to be passed back when modifying.</p>
 */
class CustomGuardrailAuthConfig extends AbstractModel
{
    /**
     * @var string <p>Valid authentication types are none, api_key, hmac, and oauth2. When modifying, existing credentials can continue to be used if omitted.</p>
     */
    public $AuthType;

    /**
     * @var string <p>Authentication Header name for the api_key mode, for example, X-Audit-Key or Authorization. It must be a valid Header name. Reserved names such as Content-Type, Accept, or names with the x-cngw-audit- prefix cannot be used. Headers that affect HTTP protocol semantics, such as Host and Content-Length, are not recommended.</p>
     */
    public $HeaderName;

    /**
     * @var boolean <p>Read-only: Whether the review engine authentication key has been saved. The key itself is not returned. This field does not need to be passed back when modifying.</p>
     */
    public $HasApiKey;

    /**
     * @param string $AuthType <p>Valid authentication types are none, api_key, hmac, and oauth2. When modifying, existing credentials can continue to be used if omitted.</p>
     * @param string $HeaderName <p>Authentication Header name for the api_key mode, for example, X-Audit-Key or Authorization. It must be a valid Header name. Reserved names such as Content-Type, Accept, or names with the x-cngw-audit- prefix cannot be used. Headers that affect HTTP protocol semantics, such as Host and Content-Length, are not recommended.</p>
     * @param boolean $HasApiKey <p>Read-only: Whether the review engine authentication key has been saved. The key itself is not returned. This field does not need to be passed back when modifying.</p>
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

        if (array_key_exists("HeaderName",$param) and $param["HeaderName"] !== null) {
            $this->HeaderName = $param["HeaderName"];
        }

        if (array_key_exists("HasApiKey",$param) and $param["HasApiKey"] !== null) {
            $this->HasApiKey = $param["HasApiKey"];
        }
    }
}
