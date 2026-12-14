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
 * Control parameters for the HDR type.
 *
 * @method string getSwitch() Obtain HDR type control switch. Valid values:
<li>ON: enables HDR type conversion;</li>
<li>OFF: disables HDR type conversion.</li>
 * @method void setSwitch(string $Switch) Set HDR type control switch. Valid values:
<li>ON: enables HDR type conversion;</li>
<li>OFF: disables HDR type conversion.</li>
 * @method string getType() Obtain HDR type. Valid values:
<li>hdr10: hdr10 standard;</li>
<li>hlg: hlg standard.</li>

Note:
<li> Valid only when the HDR type control switch is ON;</li>
<li>Valid only when the video stream encoding format Codec in the target parameter is set to libx264 or libx265.</li>
 * @method void setType(string $Type) Set HDR type. Valid values:
<li>hdr10: hdr10 standard;</li>
<li>hlg: hlg standard.</li>

Note:
<li> Valid only when the HDR type control switch is ON;</li>
<li>Valid only when the video stream encoding format Codec in the target parameter is set to libx264 or libx265.</li>
 */
class HDRInfo extends AbstractModel
{
    /**
     * @var string HDR type control switch. Valid values:
<li>ON: enables HDR type conversion;</li>
<li>OFF: disables HDR type conversion.</li>
     */
    public $Switch;

    /**
     * @var string HDR type. Valid values:
<li>hdr10: hdr10 standard;</li>
<li>hlg: hlg standard.</li>

Note:
<li> Valid only when the HDR type control switch is ON;</li>
<li>Valid only when the video stream encoding format Codec in the target parameter is set to libx264 or libx265.</li>
     */
    public $Type;

    /**
     * @param string $Switch HDR type control switch. Valid values:
<li>ON: enables HDR type conversion;</li>
<li>OFF: disables HDR type conversion.</li>
     * @param string $Type HDR type. Valid values:
<li>hdr10: hdr10 standard;</li>
<li>hlg: hlg standard.</li>

Note:
<li> Valid only when the HDR type control switch is ON;</li>
<li>Valid only when the video stream encoding format Codec in the target parameter is set to libx264 or libx265.</li>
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
        if (array_key_exists("Switch",$param) and $param["Switch"] !== null) {
            $this->Switch = $param["Switch"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
