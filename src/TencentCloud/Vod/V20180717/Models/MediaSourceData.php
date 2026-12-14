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
 * Source file information
 *
 * @method string getSourceType() Obtain Source type of the media file:
<li>Record: From recording, such as live recording and live time-shift recording.</li>
<li>Upload: From upload, such as pull-based upload, server-side upload, and client UGC upload.</li>
<li>VideoProcessing: From video processing, such as video concatenation and video clipping.</li>
<li>TrtcRecord: From TRTC companion recording.</li>
<li>WebPageRecord: From panoramic recording.</li>
<li>Unknown: Unknown source.</li>
 * @method void setSourceType(string $SourceType) Set Source type of the media file:
<li>Record: From recording, such as live recording and live time-shift recording.</li>
<li>Upload: From upload, such as pull-based upload, server-side upload, and client UGC upload.</li>
<li>VideoProcessing: From video processing, such as video concatenation and video clipping.</li>
<li>TrtcRecord: From TRTC companion recording.</li>
<li>WebPageRecord: From panoramic recording.</li>
<li>Unknown: Unknown source.</li>
 * @method string getSourceContext() Obtain Field passed through when the user creates the file.
 * @method void setSourceContext(string $SourceContext) Set Field passed through when the user creates the file.
 * @method LiveRecordInfo getLiveRecordInfo() Obtain Live recording information. This parameter is valid only when the file source is Record.
 * @method void setLiveRecordInfo(LiveRecordInfo $LiveRecordInfo) Set Live recording information. This parameter is valid only when the file source is Record.
 * @method TrtcRecordInfo getTrtcRecordInfo() Obtain TRTC companion recording information. This parameter is valid only when the file source is TrtcRecord.
 * @method void setTrtcRecordInfo(TrtcRecordInfo $TrtcRecordInfo) Set TRTC companion recording information. This parameter is valid only when the file source is TrtcRecord.
 * @method WebPageRecordInfo getWebPageRecordInfo() Obtain Panoramic recording information. This parameter is valid only when the file source is WebPageRecord.
 * @method void setWebPageRecordInfo(WebPageRecordInfo $WebPageRecordInfo) Set Panoramic recording information. This parameter is valid only when the file source is WebPageRecord.
 */
class MediaSourceData extends AbstractModel
{
    /**
     * @var string Source type of the media file:
<li>Record: From recording, such as live recording and live time-shift recording.</li>
<li>Upload: From upload, such as pull-based upload, server-side upload, and client UGC upload.</li>
<li>VideoProcessing: From video processing, such as video concatenation and video clipping.</li>
<li>TrtcRecord: From TRTC companion recording.</li>
<li>WebPageRecord: From panoramic recording.</li>
<li>Unknown: Unknown source.</li>
     */
    public $SourceType;

    /**
     * @var string Field passed through when the user creates the file.
     */
    public $SourceContext;

    /**
     * @var LiveRecordInfo Live recording information. This parameter is valid only when the file source is Record.
     */
    public $LiveRecordInfo;

    /**
     * @var TrtcRecordInfo TRTC companion recording information. This parameter is valid only when the file source is TrtcRecord.
     */
    public $TrtcRecordInfo;

    /**
     * @var WebPageRecordInfo Panoramic recording information. This parameter is valid only when the file source is WebPageRecord.
     */
    public $WebPageRecordInfo;

    /**
     * @param string $SourceType Source type of the media file:
<li>Record: From recording, such as live recording and live time-shift recording.</li>
<li>Upload: From upload, such as pull-based upload, server-side upload, and client UGC upload.</li>
<li>VideoProcessing: From video processing, such as video concatenation and video clipping.</li>
<li>TrtcRecord: From TRTC companion recording.</li>
<li>WebPageRecord: From panoramic recording.</li>
<li>Unknown: Unknown source.</li>
     * @param string $SourceContext Field passed through when the user creates the file.
     * @param LiveRecordInfo $LiveRecordInfo Live recording information. This parameter is valid only when the file source is Record.
     * @param TrtcRecordInfo $TrtcRecordInfo TRTC companion recording information. This parameter is valid only when the file source is TrtcRecord.
     * @param WebPageRecordInfo $WebPageRecordInfo Panoramic recording information. This parameter is valid only when the file source is WebPageRecord.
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
        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }

        if (array_key_exists("SourceContext",$param) and $param["SourceContext"] !== null) {
            $this->SourceContext = $param["SourceContext"];
        }

        if (array_key_exists("LiveRecordInfo",$param) and $param["LiveRecordInfo"] !== null) {
            $this->LiveRecordInfo = new LiveRecordInfo();
            $this->LiveRecordInfo->deserialize($param["LiveRecordInfo"]);
        }

        if (array_key_exists("TrtcRecordInfo",$param) and $param["TrtcRecordInfo"] !== null) {
            $this->TrtcRecordInfo = new TrtcRecordInfo();
            $this->TrtcRecordInfo->deserialize($param["TrtcRecordInfo"]);
        }

        if (array_key_exists("WebPageRecordInfo",$param) and $param["WebPageRecordInfo"] !== null) {
            $this->WebPageRecordInfo = new WebPageRecordInfo();
            $this->WebPageRecordInfo->deserialize($param["WebPageRecordInfo"]);
        }
    }
}
