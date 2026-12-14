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
 * Suspect segments involving inappropriate information in audio/video moderation
 *
 * @method float getStartTimeOffset() Obtain Offset time of the start of the suspect segment, in seconds.
 * @method void setStartTimeOffset(float $StartTimeOffset) Set Offset time of the start of the suspect segment, in seconds.
 * @method float getEndTimeOffset() Obtain Offset time of the end of the suspect segment, in seconds.
 * @method void setEndTimeOffset(float $EndTimeOffset) Set Offset time of the end of the suspect segment, in seconds.
 * @method float getConfidence() Obtain Score of the suspect segment.
 * @method void setConfidence(float $Confidence) Set Score of the suspect segment.
 * @method string getSuggestion() Obtain Suggested result for the suspect segment involving inappropriate information. Valid values:
<li>pass.</li>
<li>review.</li>
<li>block.</li>
 * @method void setSuggestion(string $Suggestion) Set Suggested result for the suspect segment involving inappropriate information. Valid values:
<li>pass.</li>
<li>review.</li>
<li>block.</li>
 * @method string getName() Obtain Name of the icon involving inappropriate information or violations.
 * @method void setName(string $Name) Set Name of the icon involving inappropriate information or violations.
 * @method string getLabel() Obtain Result label for the suspect segment involving inappropriate information. Mapping between the LabelSet parameter in the audio/video moderation template [task control parameters for frames involving inappropriate information](https://www.tencentcloud.com/document/api/266/31773?from_cn_redirect=1#PoliticalImgReviewTemplateInfo) and the valid values of this parameter:
violation_photo:
<li>violation_photo: Violating icon.</li>
politician:
<li>nation_politician: National leader.</li>
<li>province_politician: Provincial or ministerial leader.</li>
<li>bureau_politician: Bureau-level leader.</li>
<li>county_politician: County-level leader.</li>
<li>rural_politician: Township-level leader.</li>
<li>sensitive_politician: Person related to violations.</li>
<li>foreign_politician: Foreign leader.</li>
entertainment:
<li>sensitive_entertainment: Entertainment celebrity related to violations.</li>
sport:
<li>sensitive_sport: Sports figure related to violations.</li>
entrepreneur:
<li>sensitive_entrepreneur: Business figure related to violations.</li>
scholar:
<li>sensitive_scholar: Education scholar related to violations.</li>
celebrity:
<li>sensitive_celebrity: Celebrity related to violations.</li>
<li>historical_celebrity: Historical celebrity.</li>
military:
<li>sensitive_military: Person related to violations.</li>
 * @method void setLabel(string $Label) Set Result label for the suspect segment involving inappropriate information. Mapping between the LabelSet parameter in the audio/video moderation template [task control parameters for frames involving inappropriate information](https://www.tencentcloud.com/document/api/266/31773?from_cn_redirect=1#PoliticalImgReviewTemplateInfo) and the valid values of this parameter:
violation_photo:
<li>violation_photo: Violating icon.</li>
politician:
<li>nation_politician: National leader.</li>
<li>province_politician: Provincial or ministerial leader.</li>
<li>bureau_politician: Bureau-level leader.</li>
<li>county_politician: County-level leader.</li>
<li>rural_politician: Township-level leader.</li>
<li>sensitive_politician: Person related to violations.</li>
<li>foreign_politician: Foreign leader.</li>
entertainment:
<li>sensitive_entertainment: Entertainment celebrity related to violations.</li>
sport:
<li>sensitive_sport: Sports figure related to violations.</li>
entrepreneur:
<li>sensitive_entrepreneur: Business figure related to violations.</li>
scholar:
<li>sensitive_scholar: Education scholar related to violations.</li>
celebrity:
<li>sensitive_celebrity: Celebrity related to violations.</li>
<li>historical_celebrity: Historical celebrity.</li>
military:
<li>sensitive_military: Person related to violations.</li>
 * @method string getUrl() Obtain URL of the suspicious image. (Images are not stored permanently.
 The image will be deleted after PicUrlExpireTime.)
 * @method void setUrl(string $Url) Set URL of the suspicious image. (Images are not stored permanently.
 The image will be deleted after PicUrlExpireTime.)
 * @method array getAreaCoordSet() Obtain Coordinates of the area where inappropriate information or violation icons appear, in pixels. [x1, y1, x2, y2] represents the coordinates of the upper-left corner and lower-right corner.
 * @method void setAreaCoordSet(array $AreaCoordSet) Set Coordinates of the area where inappropriate information or violation icons appear, in pixels. [x1, y1, x2, y2] represents the coordinates of the upper-left corner and lower-right corner.
 * @method integer getPicUrlExpireTimeStamp() Obtain This field is deprecated. Use PicUrlExpireTime instead.
 * @method void setPicUrlExpireTimeStamp(integer $PicUrlExpireTimeStamp) Set This field is deprecated. Use PicUrlExpireTime instead.
 * @method string getPicUrlExpireTime() Obtain Expiration time of the suspicious image URL, in [ISO date format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
 * @method void setPicUrlExpireTime(string $PicUrlExpireTime) Set Expiration time of the suspicious image URL, in [ISO date format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
 */
class MediaContentReviewPoliticalSegmentItem extends AbstractModel
{
    /**
     * @var float Offset time of the start of the suspect segment, in seconds.
     */
    public $StartTimeOffset;

    /**
     * @var float Offset time of the end of the suspect segment, in seconds.
     */
    public $EndTimeOffset;

    /**
     * @var float Score of the suspect segment.
     */
    public $Confidence;

    /**
     * @var string Suggested result for the suspect segment involving inappropriate information. Valid values:
<li>pass.</li>
<li>review.</li>
<li>block.</li>
     */
    public $Suggestion;

    /**
     * @var string Name of the icon involving inappropriate information or violations.
     */
    public $Name;

    /**
     * @var string Result label for the suspect segment involving inappropriate information. Mapping between the LabelSet parameter in the audio/video moderation template [task control parameters for frames involving inappropriate information](https://www.tencentcloud.com/document/api/266/31773?from_cn_redirect=1#PoliticalImgReviewTemplateInfo) and the valid values of this parameter:
violation_photo:
<li>violation_photo: Violating icon.</li>
politician:
<li>nation_politician: National leader.</li>
<li>province_politician: Provincial or ministerial leader.</li>
<li>bureau_politician: Bureau-level leader.</li>
<li>county_politician: County-level leader.</li>
<li>rural_politician: Township-level leader.</li>
<li>sensitive_politician: Person related to violations.</li>
<li>foreign_politician: Foreign leader.</li>
entertainment:
<li>sensitive_entertainment: Entertainment celebrity related to violations.</li>
sport:
<li>sensitive_sport: Sports figure related to violations.</li>
entrepreneur:
<li>sensitive_entrepreneur: Business figure related to violations.</li>
scholar:
<li>sensitive_scholar: Education scholar related to violations.</li>
celebrity:
<li>sensitive_celebrity: Celebrity related to violations.</li>
<li>historical_celebrity: Historical celebrity.</li>
military:
<li>sensitive_military: Person related to violations.</li>
     */
    public $Label;

    /**
     * @var string URL of the suspicious image. (Images are not stored permanently.
 The image will be deleted after PicUrlExpireTime.)
     */
    public $Url;

    /**
     * @var array Coordinates of the area where inappropriate information or violation icons appear, in pixels. [x1, y1, x2, y2] represents the coordinates of the upper-left corner and lower-right corner.
     */
    public $AreaCoordSet;

    /**
     * @var integer This field is deprecated. Use PicUrlExpireTime instead.
     * @deprecated
     */
    public $PicUrlExpireTimeStamp;

    /**
     * @var string Expiration time of the suspicious image URL, in [ISO date format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
     */
    public $PicUrlExpireTime;

    /**
     * @param float $StartTimeOffset Offset time of the start of the suspect segment, in seconds.
     * @param float $EndTimeOffset Offset time of the end of the suspect segment, in seconds.
     * @param float $Confidence Score of the suspect segment.
     * @param string $Suggestion Suggested result for the suspect segment involving inappropriate information. Valid values:
<li>pass.</li>
<li>review.</li>
<li>block.</li>
     * @param string $Name Name of the icon involving inappropriate information or violations.
     * @param string $Label Result label for the suspect segment involving inappropriate information. Mapping between the LabelSet parameter in the audio/video moderation template [task control parameters for frames involving inappropriate information](https://www.tencentcloud.com/document/api/266/31773?from_cn_redirect=1#PoliticalImgReviewTemplateInfo) and the valid values of this parameter:
violation_photo:
<li>violation_photo: Violating icon.</li>
politician:
<li>nation_politician: National leader.</li>
<li>province_politician: Provincial or ministerial leader.</li>
<li>bureau_politician: Bureau-level leader.</li>
<li>county_politician: County-level leader.</li>
<li>rural_politician: Township-level leader.</li>
<li>sensitive_politician: Person related to violations.</li>
<li>foreign_politician: Foreign leader.</li>
entertainment:
<li>sensitive_entertainment: Entertainment celebrity related to violations.</li>
sport:
<li>sensitive_sport: Sports figure related to violations.</li>
entrepreneur:
<li>sensitive_entrepreneur: Business figure related to violations.</li>
scholar:
<li>sensitive_scholar: Education scholar related to violations.</li>
celebrity:
<li>sensitive_celebrity: Celebrity related to violations.</li>
<li>historical_celebrity: Historical celebrity.</li>
military:
<li>sensitive_military: Person related to violations.</li>
     * @param string $Url URL of the suspicious image. (Images are not stored permanently.
 The image will be deleted after PicUrlExpireTime.)
     * @param array $AreaCoordSet Coordinates of the area where inappropriate information or violation icons appear, in pixels. [x1, y1, x2, y2] represents the coordinates of the upper-left corner and lower-right corner.
     * @param integer $PicUrlExpireTimeStamp This field is deprecated. Use PicUrlExpireTime instead.
     * @param string $PicUrlExpireTime Expiration time of the suspicious image URL, in [ISO date format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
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

        if (array_key_exists("Suggestion",$param) and $param["Suggestion"] !== null) {
            $this->Suggestion = $param["Suggestion"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("Url",$param) and $param["Url"] !== null) {
            $this->Url = $param["Url"];
        }

        if (array_key_exists("AreaCoordSet",$param) and $param["AreaCoordSet"] !== null) {
            $this->AreaCoordSet = $param["AreaCoordSet"];
        }

        if (array_key_exists("PicUrlExpireTimeStamp",$param) and $param["PicUrlExpireTimeStamp"] !== null) {
            $this->PicUrlExpireTimeStamp = $param["PicUrlExpireTimeStamp"];
        }

        if (array_key_exists("PicUrlExpireTime",$param) and $param["PicUrlExpireTime"] !== null) {
            $this->PicUrlExpireTime = $param["PicUrlExpireTime"];
        }
    }
}
