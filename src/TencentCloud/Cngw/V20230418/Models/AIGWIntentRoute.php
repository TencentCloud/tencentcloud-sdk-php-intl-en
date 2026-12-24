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
 * AI gateway intent routing configuration
 *
 * @method string getIntentModelServiceId() Obtain <p>ID of the intent recognition model.</p>
 * @method void setIntentModelServiceId(string $IntentModelServiceId) Set <p>ID of the intent recognition model.</p>
 * @method float getConfidenceThreshold() Obtain <p>Confidence.</p>
 * @method void setConfidenceThreshold(float $ConfidenceThreshold) Set <p>Confidence.</p>
 * @method string getDefaultModelServiceId() Obtain <p>Default service ID.</p>
 * @method void setDefaultModelServiceId(string $DefaultModelServiceId) Set <p>Default service ID.</p>
 * @method array getRules() Obtain <p>Rule.</p>
 * @method void setRules(array $Rules) Set <p>Rule.</p>
 * @method string getDefaultStandardModelName() Obtain <p>Standard model name corresponding to the default routing target DefaultModelServiceId. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 * @method void setDefaultStandardModelName(string $DefaultStandardModelName) Set <p>Standard model name corresponding to the default routing target DefaultModelServiceId. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 * @method string getIntentStandardModelName() Obtain <p>Standard model name corresponding to IntentModelServiceId that performs intent recognition. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 * @method void setIntentStandardModelName(string $IntentStandardModelName) Set <p>Standard model name corresponding to IntentModelServiceId that performs intent recognition. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
 */
class AIGWIntentRoute extends AbstractModel
{
    /**
     * @var string <p>ID of the intent recognition model.</p>
     */
    public $IntentModelServiceId;

    /**
     * @var float <p>Confidence.</p>
     */
    public $ConfidenceThreshold;

    /**
     * @var string <p>Default service ID.</p>
     */
    public $DefaultModelServiceId;

    /**
     * @var array <p>Rule.</p>
     */
    public $Rules;

    /**
     * @var string <p>Standard model name corresponding to the default routing target DefaultModelServiceId. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
     */
    public $DefaultStandardModelName;

    /**
     * @var string <p>Standard model name corresponding to IntentModelServiceId that performs intent recognition. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
     */
    public $IntentStandardModelName;

    /**
     * @param string $IntentModelServiceId <p>ID of the intent recognition model.</p>
     * @param float $ConfidenceThreshold <p>Confidence.</p>
     * @param string $DefaultModelServiceId <p>Default service ID.</p>
     * @param array $Rules <p>Rule.</p>
     * @param string $DefaultStandardModelName <p>Standard model name corresponding to the default routing target DefaultModelServiceId. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
     * @param string $IntentStandardModelName <p>Standard model name corresponding to IntentModelServiceId that performs intent recognition. An empty value indicates that it is not configured. It can be configured only for TIONE model services. A non-empty value can contain up to 256 bytes and supports Chinese characters, English letters, digits, underscores, and hyphens. It must start with a Chinese character, English letter, or digit. Different model APIs within the same gateway cannot use the same standard model name. If the same model service is configured in multiple places within the same model API, the standard model name must be consistent.</p>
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
        if (array_key_exists("IntentModelServiceId",$param) and $param["IntentModelServiceId"] !== null) {
            $this->IntentModelServiceId = $param["IntentModelServiceId"];
        }

        if (array_key_exists("ConfidenceThreshold",$param) and $param["ConfidenceThreshold"] !== null) {
            $this->ConfidenceThreshold = $param["ConfidenceThreshold"];
        }

        if (array_key_exists("DefaultModelServiceId",$param) and $param["DefaultModelServiceId"] !== null) {
            $this->DefaultModelServiceId = $param["DefaultModelServiceId"];
        }

        if (array_key_exists("Rules",$param) and $param["Rules"] !== null) {
            $this->Rules = [];
            foreach ($param["Rules"] as $key => $value){
                $obj = new AIGWIntentRouteRule();
                $obj->deserialize($value);
                array_push($this->Rules, $obj);
            }
        }

        if (array_key_exists("DefaultStandardModelName",$param) and $param["DefaultStandardModelName"] !== null) {
            $this->DefaultStandardModelName = $param["DefaultStandardModelName"];
        }

        if (array_key_exists("IntentStandardModelName",$param) and $param["IntentStandardModelName"] !== null) {
            $this->IntentStandardModelName = $param["IntentStandardModelName"];
        }
    }
}
