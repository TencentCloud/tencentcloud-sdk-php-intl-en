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
 * Result information of identifying objectionable information.
 *
 * @method float getConfidence() Obtain Score of the video identified as involving objectionable information. The score ranges from 0 to 100.
 * @method void setConfidence(float $Confidence) Set Score of the video identified as involving objectionable information. The score ranges from 0 to 100.
 * @method string getSuggestion() Obtain Suggestion for the result of identifying objectionable information. Valid values:
<li>pass.</li>
<li>review.</li>
<li>block.</li>
 * @method void setSuggestion(string $Suggestion) Set Suggestion for the result of identifying objectionable information. Valid values:
<li>pass.</li>
<li>review.</li>
<li>block.</li>
 * @method string getLabel() Obtain Result label of the video identified as involving objectionable information. Valid values:
<li>porn: Pornographic.</li>
<li>sexy: Sexy.</li>
<li>vulgar: Vulgar.</li>
<li>intimacy: Intimate behavior.</li>
 * @method void setLabel(string $Label) Set Result label of the video identified as involving objectionable information. Valid values:
<li>porn: Pornographic.</li>
<li>sexy: Sexy.</li>
<li>vulgar: Vulgar.</li>
<li>intimacy: Intimate behavior.</li>
 * @method array getSegmentSet() Obtain List of video segments suspected of involving objectionable information.
<font color=red>Note</font>: This list displays only the first 100 elements at most. To get the complete result, obtain it from the file corresponding to SegmentSetFileUrl.
 * @method void setSegmentSet(array $SegmentSet) Set List of video segments suspected of involving objectionable information.
<font color=red>Note</font>: This list displays only the first 100 elements at most. To get the complete result, obtain it from the file corresponding to SegmentSetFileUrl.
 * @method string getSegmentSetFileUrl() Obtain URL of the file that contains the list of video segments suspected of involving objectionable information. The file content is in JSON format, and its data structure is the same as that of the SegmentSet field. (The file is not stored permanently. It will be deleted after the time specified by SegmentSetFileUrlExpireTime.)
 * @method void setSegmentSetFileUrl(string $SegmentSetFileUrl) Set URL of the file that contains the list of video segments suspected of involving objectionable information. The file content is in JSON format, and its data structure is the same as that of the SegmentSet field. (The file is not stored permanently. It will be deleted after the time specified by SegmentSetFileUrlExpireTime.)
 * @method string getSegmentSetFileUrlExpireTime() Obtain Expiration time of the URL of the file that contains the list of video segments suspected of involving objectionable information, in [ISO date format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
 * @method void setSegmentSetFileUrlExpireTime(string $SegmentSetFileUrlExpireTime) Set Expiration time of the URL of the file that contains the list of video segments suspected of involving objectionable information, in [ISO date format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
 */
class AiReviewPornTaskOutput extends AbstractModel
{
    /**
     * @var float Score of the video identified as involving objectionable information. The score ranges from 0 to 100.
     */
    public $Confidence;

    /**
     * @var string Suggestion for the result of identifying objectionable information. Valid values:
<li>pass.</li>
<li>review.</li>
<li>block.</li>
     */
    public $Suggestion;

    /**
     * @var string Result label of the video identified as involving objectionable information. Valid values:
<li>porn: Pornographic.</li>
<li>sexy: Sexy.</li>
<li>vulgar: Vulgar.</li>
<li>intimacy: Intimate behavior.</li>
     */
    public $Label;

    /**
     * @var array List of video segments suspected of involving objectionable information.
<font color=red>Note</font>: This list displays only the first 100 elements at most. To get the complete result, obtain it from the file corresponding to SegmentSetFileUrl.
     */
    public $SegmentSet;

    /**
     * @var string URL of the file that contains the list of video segments suspected of involving objectionable information. The file content is in JSON format, and its data structure is the same as that of the SegmentSet field. (The file is not stored permanently. It will be deleted after the time specified by SegmentSetFileUrlExpireTime.)
     */
    public $SegmentSetFileUrl;

    /**
     * @var string Expiration time of the URL of the file that contains the list of video segments suspected of involving objectionable information, in [ISO date format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
     */
    public $SegmentSetFileUrlExpireTime;

    /**
     * @param float $Confidence Score of the video identified as involving objectionable information. The score ranges from 0 to 100.
     * @param string $Suggestion Suggestion for the result of identifying objectionable information. Valid values:
<li>pass.</li>
<li>review.</li>
<li>block.</li>
     * @param string $Label Result label of the video identified as involving objectionable information. Valid values:
<li>porn: Pornographic.</li>
<li>sexy: Sexy.</li>
<li>vulgar: Vulgar.</li>
<li>intimacy: Intimate behavior.</li>
     * @param array $SegmentSet List of video segments suspected of involving objectionable information.
<font color=red>Note</font>: This list displays only the first 100 elements at most. To get the complete result, obtain it from the file corresponding to SegmentSetFileUrl.
     * @param string $SegmentSetFileUrl URL of the file that contains the list of video segments suspected of involving objectionable information. The file content is in JSON format, and its data structure is the same as that of the SegmentSet field. (The file is not stored permanently. It will be deleted after the time specified by SegmentSetFileUrlExpireTime.)
     * @param string $SegmentSetFileUrlExpireTime Expiration time of the URL of the file that contains the list of video segments suspected of involving objectionable information, in [ISO date format](https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I).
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
        if (array_key_exists("Confidence",$param) and $param["Confidence"] !== null) {
            $this->Confidence = $param["Confidence"];
        }

        if (array_key_exists("Suggestion",$param) and $param["Suggestion"] !== null) {
            $this->Suggestion = $param["Suggestion"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("SegmentSet",$param) and $param["SegmentSet"] !== null) {
            $this->SegmentSet = [];
            foreach ($param["SegmentSet"] as $key => $value){
                $obj = new MediaContentReviewSegmentItem();
                $obj->deserialize($value);
                array_push($this->SegmentSet, $obj);
            }
        }

        if (array_key_exists("SegmentSetFileUrl",$param) and $param["SegmentSetFileUrl"] !== null) {
            $this->SegmentSetFileUrl = $param["SegmentSetFileUrl"];
        }

        if (array_key_exists("SegmentSetFileUrlExpireTime",$param) and $param["SegmentSetFileUrlExpireTime"] !== null) {
            $this->SegmentSetFileUrlExpireTime = $param["SegmentSetFileUrlExpireTime"];
        }
    }
}
