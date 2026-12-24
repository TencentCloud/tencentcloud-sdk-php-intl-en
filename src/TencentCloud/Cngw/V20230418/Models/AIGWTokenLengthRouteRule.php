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
 * AI gateway Token length routing rule
 *
 * @method integer getMinTokenLength() Obtain <p>Lower bound of the token length, inclusive. 0 is valid.</p>
 * @method void setMinTokenLength(integer $MinTokenLength) Set <p>Lower bound of the token length, inclusive. 0 is valid.</p>
 * @method integer getMaxTokenLength() Obtain <p>Upper bound of the token length, inclusive.</p>
 * @method void setMaxTokenLength(integer $MaxTokenLength) Set <p>Upper bound of the token length, inclusive.</p>
 * @method AIGWLLMModelServiceSubRoute getTarget() Obtain <p>Secondary route to be executed when this segment is matched.</p>
 * @method void setTarget(AIGWLLMModelServiceSubRoute $Target) Set <p>Secondary route to be executed when this segment is matched.</p>
 */
class AIGWTokenLengthRouteRule extends AbstractModel
{
    /**
     * @var integer <p>Lower bound of the token length, inclusive. 0 is valid.</p>
     */
    public $MinTokenLength;

    /**
     * @var integer <p>Upper bound of the token length, inclusive.</p>
     */
    public $MaxTokenLength;

    /**
     * @var AIGWLLMModelServiceSubRoute <p>Secondary route to be executed when this segment is matched.</p>
     */
    public $Target;

    /**
     * @param integer $MinTokenLength <p>Lower bound of the token length, inclusive. 0 is valid.</p>
     * @param integer $MaxTokenLength <p>Upper bound of the token length, inclusive.</p>
     * @param AIGWLLMModelServiceSubRoute $Target <p>Secondary route to be executed when this segment is matched.</p>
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
        if (array_key_exists("MinTokenLength",$param) and $param["MinTokenLength"] !== null) {
            $this->MinTokenLength = $param["MinTokenLength"];
        }

        if (array_key_exists("MaxTokenLength",$param) and $param["MaxTokenLength"] !== null) {
            $this->MaxTokenLength = $param["MaxTokenLength"];
        }

        if (array_key_exists("Target",$param) and $param["Target"] !== null) {
            $this->Target = new AIGWLLMModelServiceSubRoute();
            $this->Target->deserialize($param["Target"]);
        }
    }
}
