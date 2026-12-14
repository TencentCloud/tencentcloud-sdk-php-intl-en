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
 * Output file information of the AIGC sound effect generation task.
 *
 * @method string getStorageMode() Obtain <p>Storage mode. Valid values: <li>Permanent: Permanent storage;</li> <li>Temporary: Temporary storage;</li><br>Default value: Temporary</p>
 * @method void setStorageMode(string $StorageMode) Set <p>Storage mode. Valid values: <li>Permanent: Permanent storage;</li> <li>Temporary: Temporary storage;</li><br>Default value: Temporary</p>
 * @method string getMediaName() Obtain <p>Output file name, up to 64 characters. If not specified, the system generates a file name. This parameter is valid only when StorageMode is Permanent.</p>
 * @method void setMediaName(string $MediaName) Set <p>Output file name, up to 64 characters. If not specified, the system generates a file name. This parameter is valid only when StorageMode is Permanent.</p>
 * @method integer getClassId() Obtain <p>Category ID, used for category management of media. You can create a category and obtain the category ID through the <a href="https://www.tencentcloud.com/document/product/266/7812?from_cn_redirect=1">Create Category</a> API. This parameter is valid only when StorageMode is Permanent.</p>
 * @method void setClassId(integer $ClassId) Set <p>Category ID, used for category management of media. You can create a category and obtain the category ID through the <a href="https://www.tencentcloud.com/document/product/266/7812?from_cn_redirect=1">Create Category</a> API. This parameter is valid only when StorageMode is Permanent.</p>
 * @method string getExpireTime() Obtain <p>Expiration time of the output file. The file will be deleted after the expiration time. By default, the file never expires. The time is in ISO 8601 format. For details, see <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO Date Format</a>.</p>
 * @method void setExpireTime(string $ExpireTime) Set <p>Expiration time of the output file. The file will be deleted after the expiration time. By default, the file never expires. The time is in ISO 8601 format. For details, see <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO Date Format</a>.</p>
 * @method string getFileType() Obtain <p>File type, such as mp4 and flv.</p>
 * @method void setFileType(string $FileType) Set <p>File type, such as mp4 and flv.</p>
 * @method string getFileUrl() Obtain <p>Playback URL of the media file.</p>
 * @method void setFileUrl(string $FileUrl) Set <p>Playback URL of the media file.</p>
 * @method string getFileId() Obtain <p>Media file ID. This parameter is valid only when StorageMode is Permanent.</p>
 * @method void setFileId(string $FileId) Set <p>Media file ID. This parameter is valid only when StorageMode is Permanent.</p>
 * @method MediaMetaData getMetaData() Obtain <p>Metadata of the output audio.</p>
 * @method void setMetaData(MediaMetaData $MetaData) Set <p>Metadata of the output audio.</p>
 * @method float getDuration() Obtain <p>Duration</p><p>Unit: Seconds</p>
 * @method void setDuration(float $Duration) Set <p>Duration</p><p>Unit: Seconds</p>
 */
class AigcAudioTaskOutputFileInfo extends AbstractModel
{
    /**
     * @var string <p>Storage mode. Valid values: <li>Permanent: Permanent storage;</li> <li>Temporary: Temporary storage;</li><br>Default value: Temporary</p>
     */
    public $StorageMode;

    /**
     * @var string <p>Output file name, up to 64 characters. If not specified, the system generates a file name. This parameter is valid only when StorageMode is Permanent.</p>
     */
    public $MediaName;

    /**
     * @var integer <p>Category ID, used for category management of media. You can create a category and obtain the category ID through the <a href="https://www.tencentcloud.com/document/product/266/7812?from_cn_redirect=1">Create Category</a> API. This parameter is valid only when StorageMode is Permanent.</p>
     */
    public $ClassId;

    /**
     * @var string <p>Expiration time of the output file. The file will be deleted after the expiration time. By default, the file never expires. The time is in ISO 8601 format. For details, see <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO Date Format</a>.</p>
     */
    public $ExpireTime;

    /**
     * @var string <p>File type, such as mp4 and flv.</p>
     */
    public $FileType;

    /**
     * @var string <p>Playback URL of the media file.</p>
     */
    public $FileUrl;

    /**
     * @var string <p>Media file ID. This parameter is valid only when StorageMode is Permanent.</p>
     */
    public $FileId;

    /**
     * @var MediaMetaData <p>Metadata of the output audio.</p>
     */
    public $MetaData;

    /**
     * @var float <p>Duration</p><p>Unit: Seconds</p>
     */
    public $Duration;

    /**
     * @param string $StorageMode <p>Storage mode. Valid values: <li>Permanent: Permanent storage;</li> <li>Temporary: Temporary storage;</li><br>Default value: Temporary</p>
     * @param string $MediaName <p>Output file name, up to 64 characters. If not specified, the system generates a file name. This parameter is valid only when StorageMode is Permanent.</p>
     * @param integer $ClassId <p>Category ID, used for category management of media. You can create a category and obtain the category ID through the <a href="https://www.tencentcloud.com/document/product/266/7812?from_cn_redirect=1">Create Category</a> API. This parameter is valid only when StorageMode is Permanent.</p>
     * @param string $ExpireTime <p>Expiration time of the output file. The file will be deleted after the expiration time. By default, the file never expires. The time is in ISO 8601 format. For details, see <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO Date Format</a>.</p>
     * @param string $FileType <p>File type, such as mp4 and flv.</p>
     * @param string $FileUrl <p>Playback URL of the media file.</p>
     * @param string $FileId <p>Media file ID. This parameter is valid only when StorageMode is Permanent.</p>
     * @param MediaMetaData $MetaData <p>Metadata of the output audio.</p>
     * @param float $Duration <p>Duration</p><p>Unit: Seconds</p>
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

        if (array_key_exists("FileType",$param) and $param["FileType"] !== null) {
            $this->FileType = $param["FileType"];
        }

        if (array_key_exists("FileUrl",$param) and $param["FileUrl"] !== null) {
            $this->FileUrl = $param["FileUrl"];
        }

        if (array_key_exists("FileId",$param) and $param["FileId"] !== null) {
            $this->FileId = $param["FileId"];
        }

        if (array_key_exists("MetaData",$param) and $param["MetaData"] !== null) {
            $this->MetaData = new MediaMetaData();
            $this->MetaData->deserialize($param["MetaData"]);
        }

        if (array_key_exists("Duration",$param) and $param["Duration"] !== null) {
            $this->Duration = $param["Duration"];
        }
    }
}
