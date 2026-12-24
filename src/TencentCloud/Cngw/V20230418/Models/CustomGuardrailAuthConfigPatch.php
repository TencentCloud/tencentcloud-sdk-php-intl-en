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
 * @method string getAuthType() Obtain <p>Valid authentication types are none, api_key, hmac, and oauth2. When modifying, existing credentials can continue to be used if omitted.</p>
 * @method void setAuthType(string $AuthType) Set <p>Valid authentication types are none, api_key, hmac, and oauth2. When modifying, existing credentials can continue to be used if omitted.</p>
 * @method string getHeaderName() Obtain <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. A valid HTTP Header name required when AuthType=api_key, for example, X-Audit-Key or Authorization. Protocol-reserved headers are not allowed. It must not be specified when AuthType=none.</p>
 * @method void setHeaderName(string $HeaderName) Set <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. A valid HTTP Header name required when AuthType=api_key, for example, X-Audit-Key or Authorization. Protocol-reserved headers are not allowed. It must not be specified when AuthType=none.</p>
 * @method string getApiKey() Obtain <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Required when AuthType=api_key. It is sent as the complete Header value as-is. For Bearer, the caller must include the prefix. When modifying, omit this field to continue using the saved key. HasApiKey cannot be used as a substitute for the actual key.</p>
 * @method void setApiKey(string $ApiKey) Set <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Required when AuthType=api_key. It is sent as the complete Header value as-is. For Bearer, the caller must include the prefix. When modifying, omit this field to continue using the saved key. HasApiKey cannot be used as a substitute for the actual key.</p>
 * @method boolean getClearApiKey() Obtain <p>true indicates clearing the saved key. It cannot be passed together with ApiKey. If only ClearApiKey=true is passed, the authentication type is also switched to none and the authentication Header is cleared. You can also clear the existing key by setting AuthType=none.</p><p>Omit this field to retain the original value when modifying.</p>
 * @method void setClearApiKey(boolean $ClearApiKey) Set <p>true indicates clearing the saved key. It cannot be passed together with ApiKey. If only ClearApiKey=true is passed, the authentication type is also switched to none and the authentication Header is cleared. You can also clear the existing key by setting AuthType=none.</p><p>Omit this field to retain the original value when modifying.</p>
 */
class CustomGuardrailAuthConfigPatch extends AbstractModel
{
    /**
     * @var string <p>Valid authentication types are none, api_key, hmac, and oauth2. When modifying, existing credentials can continue to be used if omitted.</p>
     */
    public $AuthType;

    /**
     * @var string <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. A valid HTTP Header name required when AuthType=api_key, for example, X-Audit-Key or Authorization. Protocol-reserved headers are not allowed. It must not be specified when AuthType=none.</p>
     */
    public $HeaderName;

    /**
     * @var string <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Required when AuthType=api_key. It is sent as the complete Header value as-is. For Bearer, the caller must include the prefix. When modifying, omit this field to continue using the saved key. HasApiKey cannot be used as a substitute for the actual key.</p>
     */
    public $ApiKey;

    /**
     * @var boolean <p>true indicates clearing the saved key. It cannot be passed together with ApiKey. If only ClearApiKey=true is passed, the authentication type is also switched to none and the authentication Header is cleared. You can also clear the existing key by setting AuthType=none.</p><p>Omit this field to retain the original value when modifying.</p>
     */
    public $ClearApiKey;

    /**
     * @param string $AuthType <p>Valid authentication types are none, api_key, hmac, and oauth2. When modifying, existing credentials can continue to be used if omitted.</p>
     * @param string $HeaderName <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. A valid HTTP Header name required when AuthType=api_key, for example, X-Audit-Key or Authorization. Protocol-reserved headers are not allowed. It must not be specified when AuthType=none.</p>
     * @param string $ApiKey <p>Partial update: Omit this field to retain the original value. If explicitly specified, it must meet the enumeration and conditional required constraints. Required when AuthType=api_key. It is sent as the complete Header value as-is. For Bearer, the caller must include the prefix. When modifying, omit this field to continue using the saved key. HasApiKey cannot be used as a substitute for the actual key.</p>
     * @param boolean $ClearApiKey <p>true indicates clearing the saved key. It cannot be passed together with ApiKey. If only ClearApiKey=true is passed, the authentication type is also switched to none and the authentication Header is cleared. You can also clear the existing key by setting AuthType=none.</p><p>Omit this field to retain the original value when modifying.</p>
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

        if (array_key_exists("ApiKey",$param) and $param["ApiKey"] !== null) {
            $this->ApiKey = $param["ApiKey"];
        }

        if (array_key_exists("ClearApiKey",$param) and $param["ClearApiKey"] !== null) {
            $this->ClearApiKey = $param["ClearApiKey"];
        }
    }
}
