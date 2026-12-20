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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteApiKey request structure.
 *
 * @method string getApiKeyId() Obtain <p>API Key ID.</p>
 * @method void setApiKeyId(string $ApiKeyId) Set <p>API Key ID.</p>
 * @method string getPlatform() Obtain <p>Platform type. Value: maas.</p>
 * @method void setPlatform(string $Platform) Set <p>Platform type. Value: maas.</p>
 */
class DeleteApiKeyRequest extends AbstractModel
{
    /**
     * @var string <p>API Key ID.</p>
     */
    public $ApiKeyId;

    /**
     * @var string <p>Platform type. Value: maas.</p>
     */
    public $Platform;

    /**
     * @param string $ApiKeyId <p>API Key ID.</p>
     * @param string $Platform <p>Platform type. Value: maas.</p>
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
        if (array_key_exists("ApiKeyId",$param) and $param["ApiKeyId"] !== null) {
            $this->ApiKeyId = $param["ApiKeyId"];
        }

        if (array_key_exists("Platform",$param) and $param["Platform"] !== null) {
            $this->Platform = $param["Platform"];
        }
    }
}
