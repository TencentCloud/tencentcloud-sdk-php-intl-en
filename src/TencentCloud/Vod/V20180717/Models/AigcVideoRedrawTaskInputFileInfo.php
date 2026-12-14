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
 * Input file information of the AIGC video stylization task.
 *
 * @method string getType() Obtain <p>Type of the input video file. Valid values: <li>File: VOD media file;</li> <li>Url: Accessible Url;</li></p>
 * @method void setType(string $Type) Set <p>Type of the input video file. Valid values: <li>File: VOD media file;</li> <li>Url: Accessible Url;</li></p>
 * @method string getFileId() Obtain <p>Media file ID, which is the globally unique identifier of the file in VOD. It is assigned by the VOD backend after the upload succeeds. You can obtain this field from the <a href="https://www.tencentcloud.com/document/product/266/7830?from_cn_redirect=1">Video Upload Completion Event Notification</a> or the <a href="https://console.cloud.tencent.com/vod/media">VOD Console</a>. This parameter is valid when Type is File. Note: 1. Images smaller than 10 MB are recommended; 2. Valid image formats: jpeg, jpg, and png.</p>
 * @method void setFileId(string $FileId) Set <p>Media file ID, which is the globally unique identifier of the file in VOD. It is assigned by the VOD backend after the upload succeeds. You can obtain this field from the <a href="https://www.tencentcloud.com/document/product/266/7830?from_cn_redirect=1">Video Upload Completion Event Notification</a> or the <a href="https://console.cloud.tencent.com/vod/media">VOD Console</a>. This parameter is valid when Type is File. Note: 1. Images smaller than 10 MB are recommended; 2. Valid image formats: jpeg, jpg, and png.</p>
 * @method string getUrl() Obtain <p>Accessible file URL. This parameter is valid when Type is Url. Note: 1. Images smaller than 10 MB are recommended; 2. Valid image formats: jpeg, jpg, and png.</p>
 * @method void setUrl(string $Url) Set <p>Accessible file URL. This parameter is valid when Type is Url. Note: 1. Images smaller than 10 MB are recommended; 2. Valid image formats: jpeg, jpg, and png.</p>
 */
class AigcVideoRedrawTaskInputFileInfo extends AbstractModel
{
    /**
     * @var string <p>Type of the input video file. Valid values: <li>File: VOD media file;</li> <li>Url: Accessible Url;</li></p>
     */
    public $Type;

    /**
     * @var string <p>Media file ID, which is the globally unique identifier of the file in VOD. It is assigned by the VOD backend after the upload succeeds. You can obtain this field from the <a href="https://www.tencentcloud.com/document/product/266/7830?from_cn_redirect=1">Video Upload Completion Event Notification</a> or the <a href="https://console.cloud.tencent.com/vod/media">VOD Console</a>. This parameter is valid when Type is File. Note: 1. Images smaller than 10 MB are recommended; 2. Valid image formats: jpeg, jpg, and png.</p>
     */
    public $FileId;

    /**
     * @var string <p>Accessible file URL. This parameter is valid when Type is Url. Note: 1. Images smaller than 10 MB are recommended; 2. Valid image formats: jpeg, jpg, and png.</p>
     */
    public $Url;

    /**
     * @param string $Type <p>Type of the input video file. Valid values: <li>File: VOD media file;</li> <li>Url: Accessible Url;</li></p>
     * @param string $FileId <p>Media file ID, which is the globally unique identifier of the file in VOD. It is assigned by the VOD backend after the upload succeeds. You can obtain this field from the <a href="https://www.tencentcloud.com/document/product/266/7830?from_cn_redirect=1">Video Upload Completion Event Notification</a> or the <a href="https://console.cloud.tencent.com/vod/media">VOD Console</a>. This parameter is valid when Type is File. Note: 1. Images smaller than 10 MB are recommended; 2. Valid image formats: jpeg, jpg, and png.</p>
     * @param string $Url <p>Accessible file URL. This parameter is valid when Type is Url. Note: 1. Images smaller than 10 MB are recommended; 2. Valid image formats: jpeg, jpg, and png.</p>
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
    }
}
