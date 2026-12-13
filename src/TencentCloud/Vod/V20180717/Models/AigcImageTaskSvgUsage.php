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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SVG usage of AIGC image generation tasks.
 *
 * @method integer getInputTokens() Obtain <p>Number of input tokens for this task.</p>
 * @method void setInputTokens(integer $InputTokens) Set <p>Number of input tokens for this task.</p>
 * @method string getModel() Obtain <p>Name of the model used for this task.</p>
 * @method void setModel(string $Model) Set <p>Name of the model used for this task.</p>
 * @method integer getOutputTokens() Obtain <p>Number of output tokens for this task.</p>
 * @method void setOutputTokens(integer $OutputTokens) Set <p>Number of output tokens for this task.</p>
 * @method integer getReasoningTokens() Obtain <p>Number of reasoning tokens for this task.</p>
 * @method void setReasoningTokens(integer $ReasoningTokens) Set <p>Number of reasoning tokens for this task.</p>
 * @method integer getTotalTokens() Obtain <p>Total number of tokens for this task.</p>
 * @method void setTotalTokens(integer $TotalTokens) Set <p>Total number of tokens for this task.</p>
 */
class AigcImageTaskSvgUsage extends AbstractModel
{
    /**
     * @var integer <p>Number of input tokens for this task.</p>
     */
    public $InputTokens;

    /**
     * @var string <p>Name of the model used for this task.</p>
     */
    public $Model;

    /**
     * @var integer <p>Number of output tokens for this task.</p>
     */
    public $OutputTokens;

    /**
     * @var integer <p>Number of reasoning tokens for this task.</p>
     */
    public $ReasoningTokens;

    /**
     * @var integer <p>Total number of tokens for this task.</p>
     */
    public $TotalTokens;

    /**
     * @param integer $InputTokens <p>Number of input tokens for this task.</p>
     * @param string $Model <p>Name of the model used for this task.</p>
     * @param integer $OutputTokens <p>Number of output tokens for this task.</p>
     * @param integer $ReasoningTokens <p>Number of reasoning tokens for this task.</p>
     * @param integer $TotalTokens <p>Total number of tokens for this task.</p>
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
        if (array_key_exists("InputTokens",$param) and $param["InputTokens"] !== null) {
            $this->InputTokens = $param["InputTokens"];
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("OutputTokens",$param) and $param["OutputTokens"] !== null) {
            $this->OutputTokens = $param["OutputTokens"];
        }

        if (array_key_exists("ReasoningTokens",$param) and $param["ReasoningTokens"] !== null) {
            $this->ReasoningTokens = $param["ReasoningTokens"];
        }

        if (array_key_exists("TotalTokens",$param) and $param["TotalTokens"] !== null) {
            $this->TotalTokens = $param["TotalTokens"];
        }
    }
}
