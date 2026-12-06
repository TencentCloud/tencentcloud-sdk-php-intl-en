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
 * Dynamic range information of the image.
 *
 * @method string getType() Obtain <p>Dynamic range information of the image.</p><p>Valid values:</p><ul><li>SDR: Standard Dynamic Range</li><li>HDR: High Dynamic Range</li><li>Unknown: The dynamic range of the video cannot be determined, for example, no recognizable HDR/SDR attributes are detected or detection fails.</li></ul>
 * @method void setType(string $Type) Set <p>Dynamic range information of the image.</p><p>Valid values:</p><ul><li>SDR: Standard Dynamic Range</li><li>HDR: High Dynamic Range</li><li>Unknown: The dynamic range of the video cannot be determined, for example, no recognizable HDR/SDR attributes are detected or detection fails.</li></ul>
 * @method string getHDRType() Obtain <p>High dynamic range type. This parameter is valid only when Type is HDR. Currently supported values:</p><li>hdr10: hdr10 standard</li><li>hlg: hlg standard</li>
 * @method void setHDRType(string $HDRType) Set <p>High dynamic range type. This parameter is valid only when Type is HDR. Currently supported values:</p><li>hdr10: hdr10 standard</li><li>hlg: hlg standard</li>
 */
class DynamicRangeInfo extends AbstractModel
{
    /**
     * @var string <p>Dynamic range information of the image.</p><p>Valid values:</p><ul><li>SDR: Standard Dynamic Range</li><li>HDR: High Dynamic Range</li><li>Unknown: The dynamic range of the video cannot be determined, for example, no recognizable HDR/SDR attributes are detected or detection fails.</li></ul>
     */
    public $Type;

    /**
     * @var string <p>High dynamic range type. This parameter is valid only when Type is HDR. Currently supported values:</p><li>hdr10: hdr10 standard</li><li>hlg: hlg standard</li>
     */
    public $HDRType;

    /**
     * @param string $Type <p>Dynamic range information of the image.</p><p>Valid values:</p><ul><li>SDR: Standard Dynamic Range</li><li>HDR: High Dynamic Range</li><li>Unknown: The dynamic range of the video cannot be determined, for example, no recognizable HDR/SDR attributes are detected or detection fails.</li></ul>
     * @param string $HDRType <p>High dynamic range type. This parameter is valid only when Type is HDR. Currently supported values:</p><li>hdr10: hdr10 standard</li><li>hlg: hlg standard</li>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("HDRType",$param) and $param["HDRType"] !== null) {
            $this->HDRType = $param["HDRType"];
        }
    }
}
