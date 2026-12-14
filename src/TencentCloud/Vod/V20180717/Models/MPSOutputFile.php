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
 * Describes the returned file result of an MPS video processing task.
 *
 * @method string getFileType() Obtain <p>File type, used to identify the specific returned file in the MPS video processing task execution result.<br>Valid values:<li>AiAnalysis.DeLogo.Video: Video file generated in the smart erasure task, stored in the original file type by default;</li><li>AiAnalysis.DeLogo.OriginSubtitle: Subtitle file extracted from frames in the smart erasure task;</li><li>AiAnalysis.DeLogo.TranslateSubtitle: Translated subtitle file extracted from frames in the smart erasure task.</li><li>MediaProcess.Transcode.Video: Enhanced audio/video file in the audio/video enhancement task, stored in the transcoded file type by default.</li></p><li>AiAnalysis.HorizontalToVerticalTask.Video: Video file generated in the horizontal-to-vertical task, stored in the smart media file type by default.</li><li>AiAnalysis.VideoRemakeTask.Video: Video file generated in the smart deduplication task, stored in the smart media file type by default.</li><li>AiAnalysis.SegmentTask.Video: Video file generated in the smart segmentation task, stored in the smart media file type by default.</li><li>SmartErase.Video: Video file generated in the smart erasure task, stored in the smart media file type by default.</li>
 * @method void setFileType(string $FileType) Set <p>File type, used to identify the specific returned file in the MPS video processing task execution result.<br>Valid values:<li>AiAnalysis.DeLogo.Video: Video file generated in the smart erasure task, stored in the original file type by default;</li><li>AiAnalysis.DeLogo.OriginSubtitle: Subtitle file extracted from frames in the smart erasure task;</li><li>AiAnalysis.DeLogo.TranslateSubtitle: Translated subtitle file extracted from frames in the smart erasure task.</li><li>MediaProcess.Transcode.Video: Enhanced audio/video file in the audio/video enhancement task, stored in the transcoded file type by default.</li></p><li>AiAnalysis.HorizontalToVerticalTask.Video: Video file generated in the horizontal-to-vertical task, stored in the smart media file type by default.</li><li>AiAnalysis.VideoRemakeTask.Video: Video file generated in the smart deduplication task, stored in the smart media file type by default.</li><li>AiAnalysis.SegmentTask.Video: Video file generated in the smart segmentation task, stored in the smart media file type by default.</li><li>SmartErase.Video: Video file generated in the smart erasure task, stored in the smart media file type by default.</li>
 * @method string getStorageMode() Obtain Storage type, indicating the storage type of the result file. Valid values:<li>Permanent: Permanent storage;</li><li>Temporary: Temporary storage.</li>
 * @method void setStorageMode(string $StorageMode) Set Storage type, indicating the storage type of the result file. Valid values:<li>Permanent: Permanent storage;</li><li>Temporary: Temporary storage.</li>
 * @method string getFileId() Obtain Media file ID, valid when Type is Permanent, indicating that the result file is stored as a video asset in the VOD platform. The field value is the FileId of the video asset.
 * @method void setFileId(string $FileId) Set Media file ID, valid when Type is Permanent, indicating that the result file is stored as a video asset in the VOD platform. The field value is the FileId of the video asset.
 * @method string getUrl() Obtain Downloadable Url of the result file.
 * @method void setUrl(string $Url) Set Downloadable Url of the result file.
 * @method string getDefinition() Obtain Transcoding specification ID, valid when FileType is MediaProcess.Transcode.Video. A value of 0 indicates the original file. 
 * @method void setDefinition(string $Definition) Set Transcoding specification ID, valid when FileType is MediaProcess.Transcode.Video. A value of 0 indicates the original file. 
 * @method integer getExpiredTime() Obtain Expiration time, valid when StorageMode is Temporary, indicating the expiration time of the Url, in seconds.
 * @method void setExpiredTime(integer $ExpiredTime) Set Expiration time, valid when StorageMode is Temporary, indicating the expiration time of the Url, in seconds.
 */
class MPSOutputFile extends AbstractModel
{
    /**
     * @var string <p>File type, used to identify the specific returned file in the MPS video processing task execution result.<br>Valid values:<li>AiAnalysis.DeLogo.Video: Video file generated in the smart erasure task, stored in the original file type by default;</li><li>AiAnalysis.DeLogo.OriginSubtitle: Subtitle file extracted from frames in the smart erasure task;</li><li>AiAnalysis.DeLogo.TranslateSubtitle: Translated subtitle file extracted from frames in the smart erasure task.</li><li>MediaProcess.Transcode.Video: Enhanced audio/video file in the audio/video enhancement task, stored in the transcoded file type by default.</li></p><li>AiAnalysis.HorizontalToVerticalTask.Video: Video file generated in the horizontal-to-vertical task, stored in the smart media file type by default.</li><li>AiAnalysis.VideoRemakeTask.Video: Video file generated in the smart deduplication task, stored in the smart media file type by default.</li><li>AiAnalysis.SegmentTask.Video: Video file generated in the smart segmentation task, stored in the smart media file type by default.</li><li>SmartErase.Video: Video file generated in the smart erasure task, stored in the smart media file type by default.</li>
     */
    public $FileType;

    /**
     * @var string Storage type, indicating the storage type of the result file. Valid values:<li>Permanent: Permanent storage;</li><li>Temporary: Temporary storage.</li>
     */
    public $StorageMode;

    /**
     * @var string Media file ID, valid when Type is Permanent, indicating that the result file is stored as a video asset in the VOD platform. The field value is the FileId of the video asset.
     */
    public $FileId;

    /**
     * @var string Downloadable Url of the result file.
     */
    public $Url;

    /**
     * @var string Transcoding specification ID, valid when FileType is MediaProcess.Transcode.Video. A value of 0 indicates the original file. 
     */
    public $Definition;

    /**
     * @var integer Expiration time, valid when StorageMode is Temporary, indicating the expiration time of the Url, in seconds.
     */
    public $ExpiredTime;

    /**
     * @param string $FileType <p>File type, used to identify the specific returned file in the MPS video processing task execution result.<br>Valid values:<li>AiAnalysis.DeLogo.Video: Video file generated in the smart erasure task, stored in the original file type by default;</li><li>AiAnalysis.DeLogo.OriginSubtitle: Subtitle file extracted from frames in the smart erasure task;</li><li>AiAnalysis.DeLogo.TranslateSubtitle: Translated subtitle file extracted from frames in the smart erasure task.</li><li>MediaProcess.Transcode.Video: Enhanced audio/video file in the audio/video enhancement task, stored in the transcoded file type by default.</li></p><li>AiAnalysis.HorizontalToVerticalTask.Video: Video file generated in the horizontal-to-vertical task, stored in the smart media file type by default.</li><li>AiAnalysis.VideoRemakeTask.Video: Video file generated in the smart deduplication task, stored in the smart media file type by default.</li><li>AiAnalysis.SegmentTask.Video: Video file generated in the smart segmentation task, stored in the smart media file type by default.</li><li>SmartErase.Video: Video file generated in the smart erasure task, stored in the smart media file type by default.</li>
     * @param string $StorageMode Storage type, indicating the storage type of the result file. Valid values:<li>Permanent: Permanent storage;</li><li>Temporary: Temporary storage.</li>
     * @param string $FileId Media file ID, valid when Type is Permanent, indicating that the result file is stored as a video asset in the VOD platform. The field value is the FileId of the video asset.
     * @param string $Url Downloadable Url of the result file.
     * @param string $Definition Transcoding specification ID, valid when FileType is MediaProcess.Transcode.Video. A value of 0 indicates the original file. 
     * @param integer $ExpiredTime Expiration time, valid when StorageMode is Temporary, indicating the expiration time of the Url, in seconds.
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

        if (array_key_exists("StorageMode",$param) and $param["StorageMode"] !== null) {
            $this->StorageMode = $param["StorageMode"];
        }

        if (array_key_exists("FileId",$param) and $param["FileId"] !== null) {
            $this->FileId = $param["FileId"];
        }

        if (array_key_exists("Url",$param) and $param["Url"] !== null) {
            $this->Url = $param["Url"];
        }

        if (array_key_exists("Definition",$param) and $param["Definition"] !== null) {
            $this->Definition = $param["Definition"];
        }

        if (array_key_exists("ExpiredTime",$param) and $param["ExpiredTime"] !== null) {
            $this->ExpiredTime = $param["ExpiredTime"];
        }
    }
}
