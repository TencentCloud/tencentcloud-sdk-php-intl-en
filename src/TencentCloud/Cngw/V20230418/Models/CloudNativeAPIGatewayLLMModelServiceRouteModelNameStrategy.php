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
 * ModelService model name routing policy.
 *
 * @method string getModelServiceId() Obtain <p>ModelService ID.</p>
 * @method void setModelServiceId(string $ModelServiceId) Set <p>ModelService ID.</p>
 * @method string getMatchModelName() Obtain <p>Matched ModelService.</p>
 * @method void setMatchModelName(string $MatchModelName) Set <p>Matched ModelService.</p>
 * @method string getRewriteModelName() Obtain <p>Rewrite model.</p>
 * @method void setRewriteModelName(string $RewriteModelName) Set <p>Rewrite model.</p>
 * @method string getStandardModelName() Obtain <p>Standard model name corresponding to ModelServiceId in the current model name matching routing entry. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 * @method void setStandardModelName(string $StandardModelName) Set <p>Standard model name corresponding to ModelServiceId in the current model name matching routing entry. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 */
class CloudNativeAPIGatewayLLMModelServiceRouteModelNameStrategy extends AbstractModel
{
    /**
     * @var string <p>ModelService ID.</p>
     */
    public $ModelServiceId;

    /**
     * @var string <p>Matched ModelService.</p>
     */
    public $MatchModelName;

    /**
     * @var string <p>Rewrite model.</p>
     */
    public $RewriteModelName;

    /**
     * @var string <p>Standard model name corresponding to ModelServiceId in the current model name matching routing entry. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
     */
    public $StandardModelName;

    /**
     * @param string $ModelServiceId <p>ModelService ID.</p>
     * @param string $MatchModelName <p>Matched ModelService.</p>
     * @param string $RewriteModelName <p>Rewrite model.</p>
     * @param string $StandardModelName <p>Standard model name corresponding to ModelServiceId in the current model name matching routing entry. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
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
        if (array_key_exists("ModelServiceId",$param) and $param["ModelServiceId"] !== null) {
            $this->ModelServiceId = $param["ModelServiceId"];
        }

        if (array_key_exists("MatchModelName",$param) and $param["MatchModelName"] !== null) {
            $this->MatchModelName = $param["MatchModelName"];
        }

        if (array_key_exists("RewriteModelName",$param) and $param["RewriteModelName"] !== null) {
            $this->RewriteModelName = $param["RewriteModelName"];
        }

        if (array_key_exists("StandardModelName",$param) and $param["StandardModelName"] !== null) {
            $this->StandardModelName = $param["StandardModelName"];
        }
    }
}
