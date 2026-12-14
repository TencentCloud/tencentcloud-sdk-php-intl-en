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
 * Video denoising control parameters
 *
 * @method string getSwitch() Obtain Video denoising control switch. Valid values:
<li>ON: enable video denoising;</li>
<li>OFF: disable video denoising.</li>
 * @method void setSwitch(string $Switch) Set Video denoising control switch. Valid values:
<li>ON: enable video denoising;</li>
<li>OFF: disable video denoising.</li>
 * @method string getType() Obtain Video denoising type. This parameter is valid only when the video denoising control switch is set to ON. Valid values:
<li>weak: light video denoising;</li>
<li>strong: strong video denoising.</li>
Default value: weak.
 * @method void setType(string $Type) Set Video denoising type. This parameter is valid only when the video denoising control switch is set to ON. Valid values:
<li>weak: light video denoising;</li>
<li>strong: strong video denoising.</li>
Default value: weak.
 */
class VideoDenoiseInfo extends AbstractModel
{
    /**
     * @var string Video denoising control switch. Valid values:
<li>ON: enable video denoising;</li>
<li>OFF: disable video denoising.</li>
     */
    public $Switch;

    /**
     * @var string Video denoising type. This parameter is valid only when the video denoising control switch is set to ON. Valid values:
<li>weak: light video denoising;</li>
<li>strong: strong video denoising.</li>
Default value: weak.
     */
    public $Type;

    /**
     * @param string $Switch Video denoising control switch. Valid values:
<li>ON: enable video denoising;</li>
<li>OFF: disable video denoising.</li>
     * @param string $Type Video denoising type. This parameter is valid only when the video denoising control switch is set to ON. Valid values:
<li>weak: light video denoising;</li>
<li>strong: strong video denoising.</li>
Default value: weak.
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
