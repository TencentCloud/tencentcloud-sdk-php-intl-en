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
namespace TencentCloud\Faceid\V20180301\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CompareFaceLiveness request structure.
 *
 * @method string getImageBase64() Obtain Base64 value of the photo used for face comparison.
- The size of the Base64-encoded image data cannot exceed 3 MB. Only jpg and png formats are supported.
- Use standard Base64 encoding (with = padding). For encoding specifications, see RFC4648.
 * @method void setImageBase64(string $ImageBase64) Set Base64 value of the photo used for face comparison.
- The size of the Base64-encoded image data cannot exceed 3 MB. Only jpg and png formats are supported.
- Use standard Base64 encoding (with = padding). For encoding specifications, see RFC4648.
 * @method string getVideoBase64() Obtain Base64 value of the video used for liveness detection.
- The size of the Base64-encoded video cannot exceed 8 MB. Only mp4, avi, and flv formats are supported.
- Use standard Base64 encoding (with = padding). For encoding specifications, see RFC4648.
 * @method void setVideoBase64(string $VideoBase64) Set Base64 value of the video used for liveness detection.
- The size of the Base64-encoded video cannot exceed 8 MB. Only mp4, avi, and flv formats are supported.
- Use standard Base64 encoding (with = padding). For encoding specifications, see RFC4648.
 * @method string getLivenessType() Obtain Liveness detection type.
- Valid values:
ACTION: action mode.
SILENT: silent mode.
- Pass in one of the two modes.
 * @method void setLivenessType(string $LivenessType) Set Liveness detection type.
- Valid values:
ACTION: action mode.
SILENT: silent mode.
- Pass in one of the two modes.
 * @method string getValidateData() Obtain Controls the action sequence. Action types: 1 (open mouth), 2 (blink), 3 (nod), and 4 (shake head). You can select one or two of the four actions.
- Required when the value of `LivenessType` is `ACTION`.
- Example of passing a single action: "1".
- Example of passing multiple actions: "4,2".
- Leave this parameter empty when the value of `LivenessType` is `SILENT`.
 * @method void setValidateData(string $ValidateData) Set Controls the action sequence. Action types: 1 (open mouth), 2 (blink), 3 (nod), and 4 (shake head). You can select one or two of the four actions.
- Required when the value of `LivenessType` is `ACTION`.
- Example of passing a single action: "1".
- Example of passing multiple actions: "4,2".
- Leave this parameter empty when the value of `LivenessType` is `SILENT`.
 */
class CompareFaceLivenessRequest extends AbstractModel
{
    /**
     * @var string Base64 value of the photo used for face comparison.
- The size of the Base64-encoded image data cannot exceed 3 MB. Only jpg and png formats are supported.
- Use standard Base64 encoding (with = padding). For encoding specifications, see RFC4648.
     */
    public $ImageBase64;

    /**
     * @var string Base64 value of the video used for liveness detection.
- The size of the Base64-encoded video cannot exceed 8 MB. Only mp4, avi, and flv formats are supported.
- Use standard Base64 encoding (with = padding). For encoding specifications, see RFC4648.
     */
    public $VideoBase64;

    /**
     * @var string Liveness detection type.
- Valid values:
ACTION: action mode.
SILENT: silent mode.
- Pass in one of the two modes.
     */
    public $LivenessType;

    /**
     * @var string Controls the action sequence. Action types: 1 (open mouth), 2 (blink), 3 (nod), and 4 (shake head). You can select one or two of the four actions.
- Required when the value of `LivenessType` is `ACTION`.
- Example of passing a single action: "1".
- Example of passing multiple actions: "4,2".
- Leave this parameter empty when the value of `LivenessType` is `SILENT`.
     */
    public $ValidateData;

    /**
     * @param string $ImageBase64 Base64 value of the photo used for face comparison.
- The size of the Base64-encoded image data cannot exceed 3 MB. Only jpg and png formats are supported.
- Use standard Base64 encoding (with = padding). For encoding specifications, see RFC4648.
     * @param string $VideoBase64 Base64 value of the video used for liveness detection.
- The size of the Base64-encoded video cannot exceed 8 MB. Only mp4, avi, and flv formats are supported.
- Use standard Base64 encoding (with = padding). For encoding specifications, see RFC4648.
     * @param string $LivenessType Liveness detection type.
- Valid values:
ACTION: action mode.
SILENT: silent mode.
- Pass in one of the two modes.
     * @param string $ValidateData Controls the action sequence. Action types: 1 (open mouth), 2 (blink), 3 (nod), and 4 (shake head). You can select one or two of the four actions.
- Required when the value of `LivenessType` is `ACTION`.
- Example of passing a single action: "1".
- Example of passing multiple actions: "4,2".
- Leave this parameter empty when the value of `LivenessType` is `SILENT`.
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
        if (array_key_exists("ImageBase64",$param) and $param["ImageBase64"] !== null) {
            $this->ImageBase64 = $param["ImageBase64"];
        }

        if (array_key_exists("VideoBase64",$param) and $param["VideoBase64"] !== null) {
            $this->VideoBase64 = $param["VideoBase64"];
        }

        if (array_key_exists("LivenessType",$param) and $param["LivenessType"] !== null) {
            $this->LivenessType = $param["LivenessType"];
        }

        if (array_key_exists("ValidateData",$param) and $param["ValidateData"] !== null) {
            $this->ValidateData = $param["ValidateData"];
        }
    }
}
