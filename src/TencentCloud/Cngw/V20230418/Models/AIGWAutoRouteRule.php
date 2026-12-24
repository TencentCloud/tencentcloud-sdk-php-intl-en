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
 * AI gateway AUTO intelligent routing rule
 *
 * @method string getModelServiceId() Obtain <p>Target model service ID. It must belong to ListModelServiceId of this model API.</p>
 * @method void setModelServiceId(string $ModelServiceId) Set <p>Target model service ID. It must belong to ListModelServiceId of this model API.</p>
 * @method string getIntentCode() Obtain <p>Built-in intent code. Use either this parameter or IntentId.</p><p>Enumeration values:</p><ul><li>Coder: Code writing</li><li>Math: Mathematical calculation</li><li>Translation: Translation</li><li>Flash: Quick Q&A</li><li>Complex: Complex reasoning</li></ul>
 * @method void setIntentCode(string $IntentCode) Set <p>Built-in intent code. Use either this parameter or IntentId.</p><p>Enumeration values:</p><ul><li>Coder: Code writing</li><li>Math: Mathematical calculation</li><li>Translation: Translation</li><li>Flash: Quick Q&A</li><li>Complex: Complex reasoning</li></ul>
 * @method string getIntentId() Obtain <p>Custom intent ID. Use either this parameter or IntentCode.</p>
 * @method void setIntentId(string $IntentId) Set <p>Custom intent ID. Use either this parameter or IntentCode.</p>
 * @method string getIntentName() Obtain <p>Display name of the intent. Returned only in query responses and ignored during saving.</p>
 * @method void setIntentName(string $IntentName) Set <p>Display name of the intent. Returned only in query responses and ignored during saving.</p>
 * @method string getModelServiceName() Obtain <p>Name of the target model service. Returned only in query responses and ignored during saving.</p>
 * @method void setModelServiceName(string $ModelServiceName) Set <p>Name of the target model service. Returned only in query responses and ignored during saving.</p>
 * @method string getModelName() Obtain <p>Current specified model name of the target service. Returned only in query responses and ignored during saving.</p>
 * @method void setModelName(string $ModelName) Set <p>Current specified model name of the target service. Returned only in query responses and ignored during saving.</p>
 * @method string getSource() Obtain <p>Rule source. If not specified, Manual is saved. Valid values: Recommend (intelligent recommendation) and Manual (manually added).</p>
 * @method void setSource(string $Source) Set <p>Rule source. If not specified, Manual is saved. Valid values: Recommend (intelligent recommendation) and Manual (manually added).</p>
 */
class AIGWAutoRouteRule extends AbstractModel
{
    /**
     * @var string <p>Target model service ID. It must belong to ListModelServiceId of this model API.</p>
     */
    public $ModelServiceId;

    /**
     * @var string <p>Built-in intent code. Use either this parameter or IntentId.</p><p>Enumeration values:</p><ul><li>Coder: Code writing</li><li>Math: Mathematical calculation</li><li>Translation: Translation</li><li>Flash: Quick Q&A</li><li>Complex: Complex reasoning</li></ul>
     */
    public $IntentCode;

    /**
     * @var string <p>Custom intent ID. Use either this parameter or IntentCode.</p>
     */
    public $IntentId;

    /**
     * @var string <p>Display name of the intent. Returned only in query responses and ignored during saving.</p>
     */
    public $IntentName;

    /**
     * @var string <p>Name of the target model service. Returned only in query responses and ignored during saving.</p>
     */
    public $ModelServiceName;

    /**
     * @var string <p>Current specified model name of the target service. Returned only in query responses and ignored during saving.</p>
     */
    public $ModelName;

    /**
     * @var string <p>Rule source. If not specified, Manual is saved. Valid values: Recommend (intelligent recommendation) and Manual (manually added).</p>
     */
    public $Source;

    /**
     * @param string $ModelServiceId <p>Target model service ID. It must belong to ListModelServiceId of this model API.</p>
     * @param string $IntentCode <p>Built-in intent code. Use either this parameter or IntentId.</p><p>Enumeration values:</p><ul><li>Coder: Code writing</li><li>Math: Mathematical calculation</li><li>Translation: Translation</li><li>Flash: Quick Q&A</li><li>Complex: Complex reasoning</li></ul>
     * @param string $IntentId <p>Custom intent ID. Use either this parameter or IntentCode.</p>
     * @param string $IntentName <p>Display name of the intent. Returned only in query responses and ignored during saving.</p>
     * @param string $ModelServiceName <p>Name of the target model service. Returned only in query responses and ignored during saving.</p>
     * @param string $ModelName <p>Current specified model name of the target service. Returned only in query responses and ignored during saving.</p>
     * @param string $Source <p>Rule source. If not specified, Manual is saved. Valid values: Recommend (intelligent recommendation) and Manual (manually added).</p>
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

        if (array_key_exists("IntentCode",$param) and $param["IntentCode"] !== null) {
            $this->IntentCode = $param["IntentCode"];
        }

        if (array_key_exists("IntentId",$param) and $param["IntentId"] !== null) {
            $this->IntentId = $param["IntentId"];
        }

        if (array_key_exists("IntentName",$param) and $param["IntentName"] !== null) {
            $this->IntentName = $param["IntentName"];
        }

        if (array_key_exists("ModelServiceName",$param) and $param["ModelServiceName"] !== null) {
            $this->ModelServiceName = $param["ModelServiceName"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }
    }
}
