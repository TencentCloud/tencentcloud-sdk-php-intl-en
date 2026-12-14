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
 * Input file information of the AIGC image generation task
 *
 * @method string getType() Obtain <p>Type of the input file. Valid values: <li>File: VOD media file.</li> <li>Url: Accessible Url.</li> <li>Base64: Base64 string converted from an image or video.</li></p>
 * @method void setType(string $Type) Set <p>Type of the input file. Valid values: <li>File: VOD media file.</li> <li>Url: Accessible Url.</li> <li>Base64: Base64 string converted from an image or video.</li></p>
 * @method string getFileId() Obtain <p>Media file ID of the image file, which is the globally unique identifier of the file in VOD and is assigned by the VOD backend after successful upload. You can obtain this field from the <a href="https://www.tencentcloud.com/document/product/266/7830?from_cn_redirect=1">video upload completion event notification</a> or the <a href="https://console.cloud.tencent.com/vod/media">VOD console</a>. This parameter is valid only when Type is File.<br>Note:</p><ol><li>Images smaller than 7 MB are recommended.</li><li>Valid image formats: jpeg, jpg, png, and webp.</li></ol>
 * @method void setFileId(string $FileId) Set <p>Media file ID of the image file, which is the globally unique identifier of the file in VOD and is assigned by the VOD backend after successful upload. You can obtain this field from the <a href="https://www.tencentcloud.com/document/product/266/7830?from_cn_redirect=1">video upload completion event notification</a> or the <a href="https://console.cloud.tencent.com/vod/media">VOD console</a>. This parameter is valid only when Type is File.<br>Note:</p><ol><li>Images smaller than 7 MB are recommended.</li><li>Valid image formats: jpeg, jpg, png, and webp.</li></ol>
 * @method string getUrl() Obtain <p>Accessible file URL. This parameter is valid only when Type is Url. Note: 1. Images smaller than 7 MB are recommended. 2. Valid image formats: jpeg, jpg, png, and webp.</p>
 * @method void setUrl(string $Url) Set <p>Accessible file URL. This parameter is valid only when Type is Url. Note: 1. Images smaller than 7 MB are recommended. 2. Valid image formats: jpeg, jpg, png, and webp.</p>
 * @method string getBase64() Obtain <p>Accessible file Base64. This parameter is valid only when Type is Base64. Note:</p><ol><li>The total size of all files cannot exceed 7 MB to avoid exceeding the 10 MB packet size limit of cloud APIs after conversion to Base64.</li><li>Valid image formats: jpeg, jpg, png, and webp.</li><li>Do not include prefixes such as data:image/jpeg;base64,.</li></ol>
 * @method void setBase64(string $Base64) Set <p>Accessible file Base64. This parameter is valid only when Type is Base64. Note:</p><ol><li>The total size of all files cannot exceed 7 MB to avoid exceeding the 10 MB packet size limit of cloud APIs after conversion to Base64.</li><li>Valid image formats: jpeg, jpg, png, and webp.</li><li>Do not include prefixes such as data:image/jpeg;base64,.</li></ol>
 * @method string getText() Obtain <p>Description of the input image, which helps the model understand the image. This parameter is valid only for GEM 2.5 and GEM 3.0.</p>
 * @method void setText(string $Text) Set <p>Description of the input image, which helps the model understand the image. This parameter is valid only for GEM 2.5 and GEM 3.0.</p>
 * @method string getReferenceType() Obtain <p><strong>Valid only when ModelName is OG</strong>. Image type.</p><p>Valid values:</p><ul><li>mask: Image mask.</li></ul>
 * @method void setReferenceType(string $ReferenceType) Set <p><strong>Valid only when ModelName is OG</strong>. Image type.</p><p>Valid values:</p><ul><li>mask: Image mask.</li></ul>
 * @method string getId() Obtain <p>Custom Id, generally used to reference a reference image in the Prompt.</p>
 * @method void setId(string $Id) Set <p>Custom Id, generally used to reference a reference image in the Prompt.</p>
 */
class AigcImageTaskInputFileInfo extends AbstractModel
{
    /**
     * @var string <p>Type of the input file. Valid values: <li>File: VOD media file.</li> <li>Url: Accessible Url.</li> <li>Base64: Base64 string converted from an image or video.</li></p>
     */
    public $Type;

    /**
     * @var string <p>Media file ID of the image file, which is the globally unique identifier of the file in VOD and is assigned by the VOD backend after successful upload. You can obtain this field from the <a href="https://www.tencentcloud.com/document/product/266/7830?from_cn_redirect=1">video upload completion event notification</a> or the <a href="https://console.cloud.tencent.com/vod/media">VOD console</a>. This parameter is valid only when Type is File.<br>Note:</p><ol><li>Images smaller than 7 MB are recommended.</li><li>Valid image formats: jpeg, jpg, png, and webp.</li></ol>
     */
    public $FileId;

    /**
     * @var string <p>Accessible file URL. This parameter is valid only when Type is Url. Note: 1. Images smaller than 7 MB are recommended. 2. Valid image formats: jpeg, jpg, png, and webp.</p>
     */
    public $Url;

    /**
     * @var string <p>Accessible file Base64. This parameter is valid only when Type is Base64. Note:</p><ol><li>The total size of all files cannot exceed 7 MB to avoid exceeding the 10 MB packet size limit of cloud APIs after conversion to Base64.</li><li>Valid image formats: jpeg, jpg, png, and webp.</li><li>Do not include prefixes such as data:image/jpeg;base64,.</li></ol>
     */
    public $Base64;

    /**
     * @var string <p>Description of the input image, which helps the model understand the image. This parameter is valid only for GEM 2.5 and GEM 3.0.</p>
     */
    public $Text;

    /**
     * @var string <p><strong>Valid only when ModelName is OG</strong>. Image type.</p><p>Valid values:</p><ul><li>mask: Image mask.</li></ul>
     */
    public $ReferenceType;

    /**
     * @var string <p>Custom Id, generally used to reference a reference image in the Prompt.</p>
     */
    public $Id;

    /**
     * @param string $Type <p>Type of the input file. Valid values: <li>File: VOD media file.</li> <li>Url: Accessible Url.</li> <li>Base64: Base64 string converted from an image or video.</li></p>
     * @param string $FileId <p>Media file ID of the image file, which is the globally unique identifier of the file in VOD and is assigned by the VOD backend after successful upload. You can obtain this field from the <a href="https://www.tencentcloud.com/document/product/266/7830?from_cn_redirect=1">video upload completion event notification</a> or the <a href="https://console.cloud.tencent.com/vod/media">VOD console</a>. This parameter is valid only when Type is File.<br>Note:</p><ol><li>Images smaller than 7 MB are recommended.</li><li>Valid image formats: jpeg, jpg, png, and webp.</li></ol>
     * @param string $Url <p>Accessible file URL. This parameter is valid only when Type is Url. Note: 1. Images smaller than 7 MB are recommended. 2. Valid image formats: jpeg, jpg, png, and webp.</p>
     * @param string $Base64 <p>Accessible file Base64. This parameter is valid only when Type is Base64. Note:</p><ol><li>The total size of all files cannot exceed 7 MB to avoid exceeding the 10 MB packet size limit of cloud APIs after conversion to Base64.</li><li>Valid image formats: jpeg, jpg, png, and webp.</li><li>Do not include prefixes such as data:image/jpeg;base64,.</li></ol>
     * @param string $Text <p>Description of the input image, which helps the model understand the image. This parameter is valid only for GEM 2.5 and GEM 3.0.</p>
     * @param string $ReferenceType <p><strong>Valid only when ModelName is OG</strong>. Image type.</p><p>Valid values:</p><ul><li>mask: Image mask.</li></ul>
     * @param string $Id <p>Custom Id, generally used to reference a reference image in the Prompt.</p>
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

        if (array_key_exists("FileId",$param) and $param["FileId"] !== null) {
            $this->FileId = $param["FileId"];
        }

        if (array_key_exists("Url",$param) and $param["Url"] !== null) {
            $this->Url = $param["Url"];
        }

        if (array_key_exists("Base64",$param) and $param["Base64"] !== null) {
            $this->Base64 = $param["Base64"];
        }

        if (array_key_exists("Text",$param) and $param["Text"] !== null) {
            $this->Text = $param["Text"];
        }

        if (array_key_exists("ReferenceType",$param) and $param["ReferenceType"] !== null) {
            $this->ReferenceType = $param["ReferenceType"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }
    }
}
