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
 * Suspected segments involving objectionable or unsafe information in audio/video moderation.
 *
 * @method float getStartTimeOffset() Obtain Offset time of the start of the suspected segment, in seconds.
 * @method void setStartTimeOffset(float $StartTimeOffset) Set Offset time of the start of the suspected segment, in seconds.
 * @method float getEndTimeOffset() Obtain Offset time of the end of the suspected segment, in seconds.
 * @method void setEndTimeOffset(float $EndTimeOffset) Set Offset time of the end of the suspected segment, in seconds.
 * @method float getConfidence() Obtain Score of the suspected segment involving objectionable information.
 * @method void setConfidence(float $Confidence) Set Score of the suspected segment involving objectionable information.
 * @method string getLabel() Obtain Result label of the suspected segment involving objectionable information.
 * @method void setLabel(string $Label) Set Result label of the suspected segment involving objectionable information.
 * @method string getSuggestion() Obtain Suggestion for the suspected segment identified as involving objectionable information. Valid values:
<li>pass.</li>
<li>review.</li>
<li>block.</li>
 * @method void setSuggestion(string $Suggestion) Set Suggestion for the suspected segment identified as involving objectionable information. Valid values:
<li>pass.</li>
<li>review.</li>
<li>block.</li>
 * @method string getUrl() Obtain URL of the suspected image (the image will not be stored permanently. It will be deleted at
 The image will be deleted after PicUrlExpireTime).
 * @method void setUrl(string $Url) Set URL of the suspected image (the image will not be stored permanently. It will be deleted at
 The image will be deleted after PicUrlExpireTime).
 * @method integer getPicUrlExpireTimeStamp() Obtain This field is deprecated. Use PicUrlExpireTime instead.
 * @method void setPicUrlExpireTimeStamp(integer $PicUrlExpireTimeStamp) Set This field is deprecated. Use PicUrlExpireTime instead.
 * @method string getPicUrlExpireTime() Obtain Expiration time of the suspected image URL, in [ISO date format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
 * @method void setPicUrlExpireTime(string $PicUrlExpireTime) Set Expiration time of the suspected image URL, in [ISO date format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
 */
class MediaContentReviewSegmentItem extends AbstractModel
{
    /**
     * @var float Offset time of the start of the suspected segment, in seconds.
     */
    public $StartTimeOffset;

    /**
     * @var float Offset time of the end of the suspected segment, in seconds.
     */
    public $EndTimeOffset;

    /**
     * @var float Score of the suspected segment involving objectionable information.
     */
    public $Confidence;

    /**
     * @var string Result label of the suspected segment involving objectionable information.
     */
    public $Label;

    /**
     * @var string Suggestion for the suspected segment identified as involving objectionable information. Valid values:
<li>pass.</li>
<li>review.</li>
<li>block.</li>
     */
    public $Suggestion;

    /**
     * @var string URL of the suspected image (the image will not be stored permanently. It will be deleted at
 The image will be deleted after PicUrlExpireTime).
     */
    public $Url;

    /**
     * @var integer This field is deprecated. Use PicUrlExpireTime instead.
     * @deprecated
     */
    public $PicUrlExpireTimeStamp;

    /**
     * @var string Expiration time of the suspected image URL, in [ISO date format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
     */
    public $PicUrlExpireTime;

    /**
     * @param float $StartTimeOffset Offset time of the start of the suspected segment, in seconds.
     * @param float $EndTimeOffset Offset time of the end of the suspected segment, in seconds.
     * @param float $Confidence Score of the suspected segment involving objectionable information.
     * @param string $Label Result label of the suspected segment involving objectionable information.
     * @param string $Suggestion Suggestion for the suspected segment identified as involving objectionable information. Valid values:
<li>pass.</li>
<li>review.</li>
<li>block.</li>
     * @param string $Url URL of the suspected image (the image will not be stored permanently. It will be deleted at
 The image will be deleted after PicUrlExpireTime).
     * @param integer $PicUrlExpireTimeStamp This field is deprecated. Use PicUrlExpireTime instead.
     * @param string $PicUrlExpireTime Expiration time of the suspected image URL, in [ISO date format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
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
        if (array_key_exists("StartTimeOffset",$param) and $param["StartTimeOffset"] !== null) {
            $this->StartTimeOffset = $param["StartTimeOffset"];
        }

        if (array_key_exists("EndTimeOffset",$param) and $param["EndTimeOffset"] !== null) {
            $this->EndTimeOffset = $param["EndTimeOffset"];
        }

        if (array_key_exists("Confidence",$param) and $param["Confidence"] !== null) {
            $this->Confidence = $param["Confidence"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("Suggestion",$param) and $param["Suggestion"] !== null) {
            $this->Suggestion = $param["Suggestion"];
        }

        if (array_key_exists("Url",$param) and $param["Url"] !== null) {
            $this->Url = $param["Url"];
        }

        if (array_key_exists("PicUrlExpireTimeStamp",$param) and $param["PicUrlExpireTimeStamp"] !== null) {
            $this->PicUrlExpireTimeStamp = $param["PicUrlExpireTimeStamp"];
        }

        if (array_key_exists("PicUrlExpireTime",$param) and $param["PicUrlExpireTime"] !== null) {
            $this->PicUrlExpireTime = $param["PicUrlExpireTime"];
        }
    }
}
