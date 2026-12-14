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
 * Output media file configuration for AIGC scenario-based image generation tasks.
 *
 * @method string getStorageMode() Obtain <p>Storage mode</p><p>Valid values:</p><ul><li>Temporary: Temporary storage. The generated video file will not be stored in VOD. A temporary access URL valid for 7 days can be obtained in the event notification.</li><li>Permanent: Permanent storage. The generated video file will be stored in VOD. The FileId can be obtained in the event notification.</li></ul><p>Default value: Temporary</p>
 * @method void setStorageMode(string $StorageMode) Set <p>Storage mode</p><p>Valid values:</p><ul><li>Temporary: Temporary storage. The generated video file will not be stored in VOD. A temporary access URL valid for 7 days can be obtained in the event notification.</li><li>Permanent: Permanent storage. The generated video file will be stored in VOD. The FileId can be obtained in the event notification.</li></ul><p>Default value: Temporary</p>
 * @method string getMediaName() Obtain <p>Output file name, up to 64 characters. If not specified, the system will generate a file name.</p>
 * @method void setMediaName(string $MediaName) Set <p>Output file name, up to 64 characters. If not specified, the system will generate a file name.</p>
 * @method integer getClassId() Obtain <p>Category ID for media category management. You can create a category and obtain the category ID through the <a href="https://www.tencentcloud.com/document/product/266/7812?from_cn_redirect=1">Create Category</a> API.</p><li>Default value: 0, which indicates Other.</li>
 * @method void setClassId(integer $ClassId) Set <p>Category ID for media category management. You can create a category and obtain the category ID through the <a href="https://www.tencentcloud.com/document/product/266/7812?from_cn_redirect=1">Create Category</a> API.</p><li>Default value: 0, which indicates Other.</li>
 * @method string getExpireTime() Obtain <p>Expiration time of the output file. The file will be deleted after the expiration time. By default, the file never expires. The time is in ISO 8601 format. For details, see <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO Date Format</a>.</p>
 * @method void setExpireTime(string $ExpireTime) Set <p>Expiration time of the output file. The file will be deleted after the expiration time. By default, the file never expires. The time is in ISO 8601 format. For details, see <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO Date Format</a>.</p>
 * @method string getAspectRatio() Obtain <p>Specifies the aspect ratio of the generated image. The input format is W:H.<br>This field is valid in the following scenarios:</p><ul><li>Product image generation. Valid values: 1:1, 3:2, 2:3, 3:4, 4:3, 4:5, 5:4, 16:9, 9:16, and 21:9.</li><li>AI image expansion. Valid values: 1:1, 3:2, 2:3, 3:4, 4:3, 4:5, 5:4, 9:16, 16:9, and 21:9. This parameter can be used together with ImageWidth and ImageHeight. The rules are as follows: <ol><li>If only AspectRatio is specified, adaptive adjustment is performed based on the input image.</li><li>If AspectRatio and ImageWidth are specified, ImageHeight is calculated from the two, and vice versa.</li><li>If AspectRatio, ImageWidth, and ImageHeight are all specified, ImageWidth and ImageHeight take precedence.</li></ol></li></ul>
 * @method void setAspectRatio(string $AspectRatio) Set <p>Specifies the aspect ratio of the generated image. The input format is W:H.<br>This field is valid in the following scenarios:</p><ul><li>Product image generation. Valid values: 1:1, 3:2, 2:3, 3:4, 4:3, 4:5, 5:4, 16:9, 9:16, and 21:9.</li><li>AI image expansion. Valid values: 1:1, 3:2, 2:3, 3:4, 4:3, 4:5, 5:4, 9:16, 16:9, and 21:9. This parameter can be used together with ImageWidth and ImageHeight. The rules are as follows: <ol><li>If only AspectRatio is specified, adaptive adjustment is performed based on the input image.</li><li>If AspectRatio and ImageWidth are specified, ImageHeight is calculated from the two, and vice versa.</li><li>If AspectRatio, ImageWidth, and ImageHeight are all specified, ImageWidth and ImageHeight take precedence.</li></ol></li></ul>
 * @method ImageSceneAigcEncodeConfig getEncodeConfig() Obtain <p>Output image encoding format parameter.</p>
 * @method void setEncodeConfig(ImageSceneAigcEncodeConfig $EncodeConfig) Set <p>Output image encoding format parameter.</p>
 * @method integer getImageWidth() Obtain <p>Output image width. <strong>This field is valid only for <code>outpainting (AI image expansion)</code> and <code>ai_try_on (AI outfit change)</code> scenarios</strong>.</p>
 * @method void setImageWidth(integer $ImageWidth) Set <p>Output image width. <strong>This field is valid only for <code>outpainting (AI image expansion)</code> and <code>ai_try_on (AI outfit change)</code> scenarios</strong>.</p>
 * @method integer getImageHeight() Obtain <p>Output image height. <strong>This field is valid only for <code>outpainting (AI image expansion)</code> and <code>ai_try_on (AI outfit change)</code> scenarios</strong>.</p>
 * @method void setImageHeight(integer $ImageHeight) Set <p>Output image height. <strong>This field is valid only for <code>outpainting (AI image expansion)</code> and <code>ai_try_on (AI outfit change)</code> scenarios</strong>.</p>
 * @method string getResolution() Obtain <p>Output resolution. This field is valid only for the <code>ai_try_on</code> scenario. Valid values: 1K, 2K, and 4K.</p>
 * @method void setResolution(string $Resolution) Set <p>Output resolution. This field is valid only for the <code>ai_try_on</code> scenario. Valid values: 1K, 2K, and 4K.</p>
 */
class SceneAigcImageOutputConfig extends AbstractModel
{
    /**
     * @var string <p>Storage mode</p><p>Valid values:</p><ul><li>Temporary: Temporary storage. The generated video file will not be stored in VOD. A temporary access URL valid for 7 days can be obtained in the event notification.</li><li>Permanent: Permanent storage. The generated video file will be stored in VOD. The FileId can be obtained in the event notification.</li></ul><p>Default value: Temporary</p>
     */
    public $StorageMode;

    /**
     * @var string <p>Output file name, up to 64 characters. If not specified, the system will generate a file name.</p>
     */
    public $MediaName;

    /**
     * @var integer <p>Category ID for media category management. You can create a category and obtain the category ID through the <a href="https://www.tencentcloud.com/document/product/266/7812?from_cn_redirect=1">Create Category</a> API.</p><li>Default value: 0, which indicates Other.</li>
     */
    public $ClassId;

    /**
     * @var string <p>Expiration time of the output file. The file will be deleted after the expiration time. By default, the file never expires. The time is in ISO 8601 format. For details, see <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO Date Format</a>.</p>
     */
    public $ExpireTime;

    /**
     * @var string <p>Specifies the aspect ratio of the generated image. The input format is W:H.<br>This field is valid in the following scenarios:</p><ul><li>Product image generation. Valid values: 1:1, 3:2, 2:3, 3:4, 4:3, 4:5, 5:4, 16:9, 9:16, and 21:9.</li><li>AI image expansion. Valid values: 1:1, 3:2, 2:3, 3:4, 4:3, 4:5, 5:4, 9:16, 16:9, and 21:9. This parameter can be used together with ImageWidth and ImageHeight. The rules are as follows: <ol><li>If only AspectRatio is specified, adaptive adjustment is performed based on the input image.</li><li>If AspectRatio and ImageWidth are specified, ImageHeight is calculated from the two, and vice versa.</li><li>If AspectRatio, ImageWidth, and ImageHeight are all specified, ImageWidth and ImageHeight take precedence.</li></ol></li></ul>
     */
    public $AspectRatio;

    /**
     * @var ImageSceneAigcEncodeConfig <p>Output image encoding format parameter.</p>
     */
    public $EncodeConfig;

    /**
     * @var integer <p>Output image width. <strong>This field is valid only for <code>outpainting (AI image expansion)</code> and <code>ai_try_on (AI outfit change)</code> scenarios</strong>.</p>
     */
    public $ImageWidth;

    /**
     * @var integer <p>Output image height. <strong>This field is valid only for <code>outpainting (AI image expansion)</code> and <code>ai_try_on (AI outfit change)</code> scenarios</strong>.</p>
     */
    public $ImageHeight;

    /**
     * @var string <p>Output resolution. This field is valid only for the <code>ai_try_on</code> scenario. Valid values: 1K, 2K, and 4K.</p>
     */
    public $Resolution;

    /**
     * @param string $StorageMode <p>Storage mode</p><p>Valid values:</p><ul><li>Temporary: Temporary storage. The generated video file will not be stored in VOD. A temporary access URL valid for 7 days can be obtained in the event notification.</li><li>Permanent: Permanent storage. The generated video file will be stored in VOD. The FileId can be obtained in the event notification.</li></ul><p>Default value: Temporary</p>
     * @param string $MediaName <p>Output file name, up to 64 characters. If not specified, the system will generate a file name.</p>
     * @param integer $ClassId <p>Category ID for media category management. You can create a category and obtain the category ID through the <a href="https://www.tencentcloud.com/document/product/266/7812?from_cn_redirect=1">Create Category</a> API.</p><li>Default value: 0, which indicates Other.</li>
     * @param string $ExpireTime <p>Expiration time of the output file. The file will be deleted after the expiration time. By default, the file never expires. The time is in ISO 8601 format. For details, see <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO Date Format</a>.</p>
     * @param string $AspectRatio <p>Specifies the aspect ratio of the generated image. The input format is W:H.<br>This field is valid in the following scenarios:</p><ul><li>Product image generation. Valid values: 1:1, 3:2, 2:3, 3:4, 4:3, 4:5, 5:4, 16:9, 9:16, and 21:9.</li><li>AI image expansion. Valid values: 1:1, 3:2, 2:3, 3:4, 4:3, 4:5, 5:4, 9:16, 16:9, and 21:9. This parameter can be used together with ImageWidth and ImageHeight. The rules are as follows: <ol><li>If only AspectRatio is specified, adaptive adjustment is performed based on the input image.</li><li>If AspectRatio and ImageWidth are specified, ImageHeight is calculated from the two, and vice versa.</li><li>If AspectRatio, ImageWidth, and ImageHeight are all specified, ImageWidth and ImageHeight take precedence.</li></ol></li></ul>
     * @param ImageSceneAigcEncodeConfig $EncodeConfig <p>Output image encoding format parameter.</p>
     * @param integer $ImageWidth <p>Output image width. <strong>This field is valid only for <code>outpainting (AI image expansion)</code> and <code>ai_try_on (AI outfit change)</code> scenarios</strong>.</p>
     * @param integer $ImageHeight <p>Output image height. <strong>This field is valid only for <code>outpainting (AI image expansion)</code> and <code>ai_try_on (AI outfit change)</code> scenarios</strong>.</p>
     * @param string $Resolution <p>Output resolution. This field is valid only for the <code>ai_try_on</code> scenario. Valid values: 1K, 2K, and 4K.</p>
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

        if (array_key_exists("ClassId",$param) and $param["ClassId"] !== null) {
            $this->ClassId = $param["ClassId"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }

        if (array_key_exists("AspectRatio",$param) and $param["AspectRatio"] !== null) {
            $this->AspectRatio = $param["AspectRatio"];
        }

        if (array_key_exists("EncodeConfig",$param) and $param["EncodeConfig"] !== null) {
            $this->EncodeConfig = new ImageSceneAigcEncodeConfig();
            $this->EncodeConfig->deserialize($param["EncodeConfig"]);
        }

        if (array_key_exists("ImageWidth",$param) and $param["ImageWidth"] !== null) {
            $this->ImageWidth = $param["ImageWidth"];
        }

        if (array_key_exists("ImageHeight",$param) and $param["ImageHeight"] !== null) {
            $this->ImageHeight = $param["ImageHeight"];
        }

        if (array_key_exists("Resolution",$param) and $param["Resolution"] !== null) {
            $this->Resolution = $param["Resolution"];
        }
    }
}
