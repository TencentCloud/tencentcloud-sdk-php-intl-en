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
 * AI gateway intent routing rule
 *
 * @method string getIntentCode() Obtain <p>Intent code.</p><p>Enumeration values:</p><ul><li>Coder: code writing</li><li>Math: mathematical calculation</li><li>Translation: translation</li><li>Flash: quick Q&A</li><li>Complex: complex reasoning</li></ul>
 * @method void setIntentCode(string $IntentCode) Set <p>Intent code.</p><p>Enumeration values:</p><ul><li>Coder: code writing</li><li>Math: mathematical calculation</li><li>Translation: translation</li><li>Flash: quick Q&A</li><li>Complex: complex reasoning</li></ul>
 * @method string getModelServiceId() Obtain <p>ModelService ID.</p>
 * @method void setModelServiceId(string $ModelServiceId) Set <p>ModelService ID.</p>
 * @method string getIntentId() Obtain <p>Intent ID.</p>
 * @method void setIntentId(string $IntentId) Set <p>Intent ID.</p>
 * @method string getIntentName() Obtain <p>Intent name.</p>
 * @method void setIntentName(string $IntentName) Set <p>Intent name.</p>
 * @method string getStandardModelName() Obtain <p>Standard model name corresponding to the target ModelServiceId in the current intent routing rule. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 * @method void setStandardModelName(string $StandardModelName) Set <p>Standard model name corresponding to the target ModelServiceId in the current intent routing rule. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 * @method AIGWIntentRouteTarget getTarget() Obtain <p>Secondary routing configuration for intent routing.</p>
 * @method void setTarget(AIGWIntentRouteTarget $Target) Set <p>Secondary routing configuration for intent routing.</p>
 */
class AIGWIntentRouteRule extends AbstractModel
{
    /**
     * @var string <p>Intent code.</p><p>Enumeration values:</p><ul><li>Coder: code writing</li><li>Math: mathematical calculation</li><li>Translation: translation</li><li>Flash: quick Q&A</li><li>Complex: complex reasoning</li></ul>
     */
    public $IntentCode;

    /**
     * @var string <p>ModelService ID.</p>
     */
    public $ModelServiceId;

    /**
     * @var string <p>Intent ID.</p>
     */
    public $IntentId;

    /**
     * @var string <p>Intent name.</p>
     */
    public $IntentName;

    /**
     * @var string <p>Standard model name corresponding to the target ModelServiceId in the current intent routing rule. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
     */
    public $StandardModelName;

    /**
     * @var AIGWIntentRouteTarget <p>Secondary routing configuration for intent routing.</p>
     */
    public $Target;

    /**
     * @param string $IntentCode <p>Intent code.</p><p>Enumeration values:</p><ul><li>Coder: code writing</li><li>Math: mathematical calculation</li><li>Translation: translation</li><li>Flash: quick Q&A</li><li>Complex: complex reasoning</li></ul>
     * @param string $ModelServiceId <p>ModelService ID.</p>
     * @param string $IntentId <p>Intent ID.</p>
     * @param string $IntentName <p>Intent name.</p>
     * @param string $StandardModelName <p>Standard model name corresponding to the target ModelServiceId in the current intent routing rule. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
     * @param AIGWIntentRouteTarget $Target <p>Secondary routing configuration for intent routing.</p>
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
        if (array_key_exists("IntentCode",$param) and $param["IntentCode"] !== null) {
            $this->IntentCode = $param["IntentCode"];
        }

        if (array_key_exists("ModelServiceId",$param) and $param["ModelServiceId"] !== null) {
            $this->ModelServiceId = $param["ModelServiceId"];
        }

        if (array_key_exists("IntentId",$param) and $param["IntentId"] !== null) {
            $this->IntentId = $param["IntentId"];
        }

        if (array_key_exists("IntentName",$param) and $param["IntentName"] !== null) {
            $this->IntentName = $param["IntentName"];
        }

        if (array_key_exists("StandardModelName",$param) and $param["StandardModelName"] !== null) {
            $this->StandardModelName = $param["StandardModelName"];
        }

        if (array_key_exists("Target",$param) and $param["Target"] !== null) {
            $this->Target = new AIGWIntentRouteTarget();
            $this->Target->deserialize($param["Target"]);
        }
    }
}
