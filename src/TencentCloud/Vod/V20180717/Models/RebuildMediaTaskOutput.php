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
 * Output of the audio/video quality remastering task
 *
 * @method string getFileType() Obtain File type, for example, mp4 and flv.
 * @method void setFileType(string $FileType) Set File type, for example, mp4 and flv.
 * @method string getFileUrl() Obtain Playback URL of the media file.
 * @method void setFileUrl(string $FileUrl) Set Playback URL of the media file.
 * @method string getFileId() Obtain Media file ID.
 * @method void setFileId(string $FileId) Set Media file ID.
 * @method string getMediaName() Obtain Output file name, up to 64 characters. By default, the system generates a file name.
 * @method void setMediaName(string $MediaName) Set Output file name, up to 64 characters. By default, the system generates a file name.
 * @method integer getClassId() Obtain Category ID, used for media category management. You can create a category and obtain the category ID through the [Create Category](https://www.tencentcloud.com/document/product/266/7812?from_cn_redirect=1) API.
<li>Default value: 0, indicating other categories.</li>
 * @method void setClassId(integer $ClassId) Set Category ID, used for media category management. You can create a category and obtain the category ID through the [Create Category](https://www.tencentcloud.com/document/product/266/7812?from_cn_redirect=1) API.
<li>Default value: 0, indicating other categories.</li>
 * @method string getExpireTime() Obtain Expiration time of the output file. The file will be deleted after the expiration time. By default, the file never expires. The format follows the ISO 8601 standard. For details, see [ISO Date Format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
 * @method void setExpireTime(string $ExpireTime) Set Expiration time of the output file. The file will be deleted after the expiration time. By default, the file never expires. The format follows the ISO 8601 standard. For details, see [ISO Date Format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
 */
class RebuildMediaTaskOutput extends AbstractModel
{
    /**
     * @var string File type, for example, mp4 and flv.
     */
    public $FileType;

    /**
     * @var string Playback URL of the media file.
     */
    public $FileUrl;

    /**
     * @var string Media file ID.
     */
    public $FileId;

    /**
     * @var string Output file name, up to 64 characters. By default, the system generates a file name.
     */
    public $MediaName;

    /**
     * @var integer Category ID, used for media category management. You can create a category and obtain the category ID through the [Create Category](https://www.tencentcloud.com/document/product/266/7812?from_cn_redirect=1) API.
<li>Default value: 0, indicating other categories.</li>
     */
    public $ClassId;

    /**
     * @var string Expiration time of the output file. The file will be deleted after the expiration time. By default, the file never expires. The format follows the ISO 8601 standard. For details, see [ISO Date Format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
     */
    public $ExpireTime;

    /**
     * @param string $FileType File type, for example, mp4 and flv.
     * @param string $FileUrl Playback URL of the media file.
     * @param string $FileId Media file ID.
     * @param string $MediaName Output file name, up to 64 characters. By default, the system generates a file name.
     * @param integer $ClassId Category ID, used for media category management. You can create a category and obtain the category ID through the [Create Category](https://www.tencentcloud.com/document/product/266/7812?from_cn_redirect=1) API.
<li>Default value: 0, indicating other categories.</li>
     * @param string $ExpireTime Expiration time of the output file. The file will be deleted after the expiration time. By default, the file never expires. The format follows the ISO 8601 standard. For details, see [ISO Date Format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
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
        if (array_key_exists("FileType",$param) and $param["FileType"] !== null) {
            $this->FileType = $param["FileType"];
        }

        if (array_key_exists("FileUrl",$param) and $param["FileUrl"] !== null) {
            $this->FileUrl = $param["FileUrl"];
        }

        if (array_key_exists("FileId",$param) and $param["FileId"] !== null) {
            $this->FileId = $param["FileId"];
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
    }
}
