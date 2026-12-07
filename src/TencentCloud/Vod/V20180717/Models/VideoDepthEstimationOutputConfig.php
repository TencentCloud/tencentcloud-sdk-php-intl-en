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
 * Output storage configuration for video depth estimation.
 *
 * @method string getStorageMode() Obtain <p>Storage mode. Valid values: Temporary (default, the output is stored temporarily for 7 days and no FileId is returned) and Permanent (the output is written to the media asset library of the current application and a FileId is returned).</p>
 * @method void setStorageMode(string $StorageMode) Set <p>Storage mode. Valid values: Temporary (default, the output is stored temporarily for 7 days and no FileId is returned) and Permanent (the output is written to the media asset library of the current application and a FileId is returned).</p>
 * @method string getMediaName() Obtain <p>Name of the output media asset. This parameter takes effect only when StorageMode is Permanent. If not specified, the default value is depthVideoGenFile.</p>
 * @method void setMediaName(string $MediaName) Set <p>Name of the output media asset. This parameter takes effect only when StorageMode is Permanent. If not specified, the default value is depthVideoGenFile.</p>
 * @method string getExpireTime() Obtain <p>Expiration time of the output media asset, in <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO date format</a>. This parameter takes effect only when StorageMode is Permanent. If not specified, the media asset never expires.</p>
 * @method void setExpireTime(string $ExpireTime) Set <p>Expiration time of the output media asset, in <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO date format</a>. This parameter takes effect only when StorageMode is Permanent. If not specified, the media asset never expires.</p>
 * @method string getKeepAudio() Obtain <p>Whether to retain the audio of the original video. By default, the audio is not retained.</p><p>Valid values:</p><ul><li>ON: Retain the audio</li><li>OFF: Do not retain the audio</li></ul>
 * @method void setKeepAudio(string $KeepAudio) Set <p>Whether to retain the audio of the original video. By default, the audio is not retained.</p><p>Valid values:</p><ul><li>ON: Retain the audio</li><li>OFF: Do not retain the audio</li></ul>
 */
class VideoDepthEstimationOutputConfig extends AbstractModel
{
    /**
     * @var string <p>Storage mode. Valid values: Temporary (default, the output is stored temporarily for 7 days and no FileId is returned) and Permanent (the output is written to the media asset library of the current application and a FileId is returned).</p>
     */
    public $StorageMode;

    /**
     * @var string <p>Name of the output media asset. This parameter takes effect only when StorageMode is Permanent. If not specified, the default value is depthVideoGenFile.</p>
     */
    public $MediaName;

    /**
     * @var string <p>Expiration time of the output media asset, in <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO date format</a>. This parameter takes effect only when StorageMode is Permanent. If not specified, the media asset never expires.</p>
     */
    public $ExpireTime;

    /**
     * @var string <p>Whether to retain the audio of the original video. By default, the audio is not retained.</p><p>Valid values:</p><ul><li>ON: Retain the audio</li><li>OFF: Do not retain the audio</li></ul>
     */
    public $KeepAudio;

    /**
     * @param string $StorageMode <p>Storage mode. Valid values: Temporary (default, the output is stored temporarily for 7 days and no FileId is returned) and Permanent (the output is written to the media asset library of the current application and a FileId is returned).</p>
     * @param string $MediaName <p>Name of the output media asset. This parameter takes effect only when StorageMode is Permanent. If not specified, the default value is depthVideoGenFile.</p>
     * @param string $ExpireTime <p>Expiration time of the output media asset, in <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO date format</a>. This parameter takes effect only when StorageMode is Permanent. If not specified, the media asset never expires.</p>
     * @param string $KeepAudio <p>Whether to retain the audio of the original video. By default, the audio is not retained.</p><p>Valid values:</p><ul><li>ON: Retain the audio</li><li>OFF: Do not retain the audio</li></ul>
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
        if (array_key_exists("StorageMode",$param) and $param["StorageMode"] !== null) {
            $this->StorageMode = $param["StorageMode"];
        }

        if (array_key_exists("MediaName",$param) and $param["MediaName"] !== null) {
            $this->MediaName = $param["MediaName"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }

        if (array_key_exists("KeepAudio",$param) and $param["KeepAudio"] !== null) {
            $this->KeepAudio = $param["KeepAudio"];
        }
    }
}
