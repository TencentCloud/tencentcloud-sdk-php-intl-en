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
 * AI gateway token length routing configuration
 *
 * @method string getDefaultEncodingName() Obtain <p>Default tokenizer encoder.</p><p>Enumeration values:</p><ul><li>o200k_base: OpenApi o200k_base</li><li>cl100k_base: OpenApi cl100k_base</li><li>p50k_base: OpenApi p50k_base</li><li>r50k_base: OpenApi r50k_base</li></ul>
 * @method void setDefaultEncodingName(string $DefaultEncodingName) Set <p>Default tokenizer encoder.</p><p>Enumeration values:</p><ul><li>o200k_base: OpenApi o200k_base</li><li>cl100k_base: OpenApi cl100k_base</li><li>p50k_base: OpenApi p50k_base</li><li>r50k_base: OpenApi r50k_base</li></ul>
 * @method AIGWLLMModelServiceSubRoute getDefaultTarget() Obtain <p>Default secondary route to be executed when token counting fails, rules are empty, or no rules are matched (currently only one specified model route can be selected).</p>
 * @method void setDefaultTarget(AIGWLLMModelServiceSubRoute $DefaultTarget) Set <p>Default secondary route to be executed when token counting fails, rules are empty, or no rules are matched (currently only one specified model route can be selected).</p>
 * @method array getRules() Obtain <p>Rule.</p>
 * @method void setRules(array $Rules) Set <p>Rule.</p>
 */
class AIGWTokenLengthRoute extends AbstractModel
{
    /**
     * @var string <p>Default tokenizer encoder.</p><p>Enumeration values:</p><ul><li>o200k_base: OpenApi o200k_base</li><li>cl100k_base: OpenApi cl100k_base</li><li>p50k_base: OpenApi p50k_base</li><li>r50k_base: OpenApi r50k_base</li></ul>
     */
    public $DefaultEncodingName;

    /**
     * @var AIGWLLMModelServiceSubRoute <p>Default secondary route to be executed when token counting fails, rules are empty, or no rules are matched (currently only one specified model route can be selected).</p>
     */
    public $DefaultTarget;

    /**
     * @var array <p>Rule.</p>
     */
    public $Rules;

    /**
     * @param string $DefaultEncodingName <p>Default tokenizer encoder.</p><p>Enumeration values:</p><ul><li>o200k_base: OpenApi o200k_base</li><li>cl100k_base: OpenApi cl100k_base</li><li>p50k_base: OpenApi p50k_base</li><li>r50k_base: OpenApi r50k_base</li></ul>
     * @param AIGWLLMModelServiceSubRoute $DefaultTarget <p>Default secondary route to be executed when token counting fails, rules are empty, or no rules are matched (currently only one specified model route can be selected).</p>
     * @param array $Rules <p>Rule.</p>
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
        if (array_key_exists("DefaultEncodingName",$param) and $param["DefaultEncodingName"] !== null) {
            $this->DefaultEncodingName = $param["DefaultEncodingName"];
        }

        if (array_key_exists("DefaultTarget",$param) and $param["DefaultTarget"] !== null) {
            $this->DefaultTarget = new AIGWLLMModelServiceSubRoute();
            $this->DefaultTarget->deserialize($param["DefaultTarget"]);
        }

        if (array_key_exists("Rules",$param) and $param["Rules"] !== null) {
            $this->Rules = [];
            foreach ($param["Rules"] as $key => $value){
                $obj = new AIGWTokenLengthRouteRule();
                $obj->deserialize($value);
                array_push($this->Rules, $obj);
            }
        }
    }
}
