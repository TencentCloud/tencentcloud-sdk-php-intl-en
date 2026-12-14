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
 * Usage of AIGC video generation tasks.
 *
 * @method integer getInputTokens() Obtain <p>Number of input tokens.</p><p>This value is valid only when the omni version of GV is used.</p>
 * @method void setInputTokens(integer $InputTokens) Set <p>Number of input tokens.</p><p>This value is valid only when the omni version of GV is used.</p>
 * @method integer getThoughtTokens() Obtain <p>Number of tokens generated during thinking.</p><p>This value is valid only when the omni version of GV is used.</p>
 * @method void setThoughtTokens(integer $ThoughtTokens) Set <p>Number of tokens generated during thinking.</p><p>This value is valid only when the omni version of GV is used.</p>
 * @method integer getInputImageCount() Obtain <p>Number of input images.</p><p>This value is valid only when Hailuo (H3/H3-Max) or wand-vega-video (1.0-lite) is used.</p>
 * @method void setInputImageCount(integer $InputImageCount) Set <p>Number of input images.</p><p>This value is valid only when Hailuo (H3/H3-Max) or wand-vega-video (1.0-lite) is used.</p>
 * @method integer getInputSeconds() Obtain <p>Duration of the input video.</p><p>Unit: seconds.</p><p>This value is valid only when Hailuo (H3/H3-Max), wand-vega-video (1.0-lite/1.0-pro/1.5-pro), or Wan (3.0/3.0-prime) is used.</p>
 * @method void setInputSeconds(integer $InputSeconds) Set <p>Duration of the input video.</p><p>Unit: seconds.</p><p>This value is valid only when Hailuo (H3/H3-Max), wand-vega-video (1.0-lite/1.0-pro/1.5-pro), or Wan (3.0/3.0-prime) is used.</p>
 * @method integer getOutputSeconds() Obtain <p>Duration of the output video.</p><p>Unit: seconds.</p><p>This value is valid for all model versions.</p>
 * @method void setOutputSeconds(integer $OutputSeconds) Set <p>Duration of the output video.</p><p>Unit: seconds.</p><p>This value is valid for all model versions.</p>
 * @method integer getTotalSeconds() Obtain <p>Total duration of input and output, in seconds.</p><p>Default value: seconds.</p><p>This value is valid only when Hailuo (H3/H3-Max), wand-vega-video (1.0-lite/1.0-pro/1.5-pro), or Wan (3.0/3.0-prime) is used.</p>
 * @method void setTotalSeconds(integer $TotalSeconds) Set <p>Total duration of input and output, in seconds.</p><p>Default value: seconds.</p><p>This value is valid only when Hailuo (H3/H3-Max), wand-vega-video (1.0-lite/1.0-pro/1.5-pro), or Wan (3.0/3.0-prime) is used.</p>
 */
class AigcVideoTaskUsage extends AbstractModel
{
    /**
     * @var integer <p>Number of input tokens.</p><p>This value is valid only when the omni version of GV is used.</p>
     */
    public $InputTokens;

    /**
     * @var integer <p>Number of tokens generated during thinking.</p><p>This value is valid only when the omni version of GV is used.</p>
     */
    public $ThoughtTokens;

    /**
     * @var integer <p>Number of input images.</p><p>This value is valid only when Hailuo (H3/H3-Max) or wand-vega-video (1.0-lite) is used.</p>
     */
    public $InputImageCount;

    /**
     * @var integer <p>Duration of the input video.</p><p>Unit: seconds.</p><p>This value is valid only when Hailuo (H3/H3-Max), wand-vega-video (1.0-lite/1.0-pro/1.5-pro), or Wan (3.0/3.0-prime) is used.</p>
     */
    public $InputSeconds;

    /**
     * @var integer <p>Duration of the output video.</p><p>Unit: seconds.</p><p>This value is valid for all model versions.</p>
     */
    public $OutputSeconds;

    /**
     * @var integer <p>Total duration of input and output, in seconds.</p><p>Default value: seconds.</p><p>This value is valid only when Hailuo (H3/H3-Max), wand-vega-video (1.0-lite/1.0-pro/1.5-pro), or Wan (3.0/3.0-prime) is used.</p>
     */
    public $TotalSeconds;

    /**
     * @param integer $InputTokens <p>Number of input tokens.</p><p>This value is valid only when the omni version of GV is used.</p>
     * @param integer $ThoughtTokens <p>Number of tokens generated during thinking.</p><p>This value is valid only when the omni version of GV is used.</p>
     * @param integer $InputImageCount <p>Number of input images.</p><p>This value is valid only when Hailuo (H3/H3-Max) or wand-vega-video (1.0-lite) is used.</p>
     * @param integer $InputSeconds <p>Duration of the input video.</p><p>Unit: seconds.</p><p>This value is valid only when Hailuo (H3/H3-Max), wand-vega-video (1.0-lite/1.0-pro/1.5-pro), or Wan (3.0/3.0-prime) is used.</p>
     * @param integer $OutputSeconds <p>Duration of the output video.</p><p>Unit: seconds.</p><p>This value is valid for all model versions.</p>
     * @param integer $TotalSeconds <p>Total duration of input and output, in seconds.</p><p>Default value: seconds.</p><p>This value is valid only when Hailuo (H3/H3-Max), wand-vega-video (1.0-lite/1.0-pro/1.5-pro), or Wan (3.0/3.0-prime) is used.</p>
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

        if (array_key_exists("ThoughtTokens",$param) and $param["ThoughtTokens"] !== null) {
            $this->ThoughtTokens = $param["ThoughtTokens"];
        }

        if (array_key_exists("InputImageCount",$param) and $param["InputImageCount"] !== null) {
            $this->InputImageCount = $param["InputImageCount"];
        }

        if (array_key_exists("InputSeconds",$param) and $param["InputSeconds"] !== null) {
            $this->InputSeconds = $param["InputSeconds"];
        }

        if (array_key_exists("OutputSeconds",$param) and $param["OutputSeconds"] !== null) {
            $this->OutputSeconds = $param["OutputSeconds"];
        }

        if (array_key_exists("TotalSeconds",$param) and $param["TotalSeconds"] !== null) {
            $this->TotalSeconds = $param["TotalSeconds"];
        }
    }
}
