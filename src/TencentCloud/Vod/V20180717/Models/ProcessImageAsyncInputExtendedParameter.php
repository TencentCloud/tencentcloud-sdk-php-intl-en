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
 * Extended parameters for asynchronous image processing.
 *
 * @method array getPrompts() Obtain <p>Prompt for the input model.</p>
 * @method void setPrompts(array $Prompts) Set <p>Prompt for the input model.</p>
 * @method ImageMaskInfo getMaskInfo() Obtain <p>Erase mask. White areas are erased, and black areas are retained.<br>Valid only in the general object and person erasure template.</p>
 * @method void setMaskInfo(ImageMaskInfo $MaskInfo) Set <p>Erase mask. White areas are erased, and black areas are retained.<br>Valid only in the general object and person erasure template.</p>
 */
class ProcessImageAsyncInputExtendedParameter extends AbstractModel
{
    /**
     * @var array <p>Prompt for the input model.</p>
     */
    public $Prompts;

    /**
     * @var ImageMaskInfo <p>Erase mask. White areas are erased, and black areas are retained.<br>Valid only in the general object and person erasure template.</p>
     */
    public $MaskInfo;

    /**
     * @param array $Prompts <p>Prompt for the input model.</p>
     * @param ImageMaskInfo $MaskInfo <p>Erase mask. White areas are erased, and black areas are retained.<br>Valid only in the general object and person erasure template.</p>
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
        if (array_key_exists("Prompts",$param) and $param["Prompts"] !== null) {
            $this->Prompts = $param["Prompts"];
        }

        if (array_key_exists("MaskInfo",$param) and $param["MaskInfo"] !== null) {
            $this->MaskInfo = new ImageMaskInfo();
            $this->MaskInfo->deserialize($param["MaskInfo"]);
        }
    }
}
