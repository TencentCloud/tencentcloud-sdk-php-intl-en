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
 * Usage of AIGC image generation tasks.
 *
 * @method integer getInputTextTokens() Obtain <p>Number of tokens in the input text.</p>
 * @method void setInputTextTokens(integer $InputTextTokens) Set <p>Number of tokens in the input text.</p>
 * @method integer getInputImageTokens() Obtain <p>Number of tokens in the input image.</p>
 * @method void setInputImageTokens(integer $InputImageTokens) Set <p>Number of tokens in the input image.</p>
 * @method integer getOutputImageTokens() Obtain <p>Number of tokens in the output image.</p>
 * @method void setOutputImageTokens(integer $OutputImageTokens) Set <p>Number of tokens in the output image.</p>
 */
class AigcImageTaskUsage extends AbstractModel
{
    /**
     * @var integer <p>Number of tokens in the input text.</p>
     */
    public $InputTextTokens;

    /**
     * @var integer <p>Number of tokens in the input image.</p>
     */
    public $InputImageTokens;

    /**
     * @var integer <p>Number of tokens in the output image.</p>
     */
    public $OutputImageTokens;

    /**
     * @param integer $InputTextTokens <p>Number of tokens in the input text.</p>
     * @param integer $InputImageTokens <p>Number of tokens in the input image.</p>
     * @param integer $OutputImageTokens <p>Number of tokens in the output image.</p>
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
        if (array_key_exists("InputTextTokens",$param) and $param["InputTextTokens"] !== null) {
            $this->InputTextTokens = $param["InputTextTokens"];
        }

        if (array_key_exists("InputImageTokens",$param) and $param["InputImageTokens"] !== null) {
            $this->InputImageTokens = $param["InputImageTokens"];
        }

        if (array_key_exists("OutputImageTokens",$param) and $param["OutputImageTokens"] !== null) {
            $this->OutputImageTokens = $param["OutputImageTokens"];
        }
    }
}
