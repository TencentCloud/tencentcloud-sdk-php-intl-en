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
 * Input parameter type for adaptive bitrate streaming of a video.
 *
 * @method integer getDefinition() Obtain <p>Adaptive bitrate streaming template ID.</p>
 * @method void setDefinition(integer $Definition) Set <p>Adaptive bitrate streaming template ID.</p>
 * @method array getWatermarkSet() Obtain <p>Watermark list. Up to 10 image or text watermarks are supported.</p>
 * @method void setWatermarkSet(array $WatermarkSet) Set <p>Watermark list. Up to 10 image or text watermarks are supported.</p>
 * @method TraceWatermarkInput getTraceWatermark() Obtain <p>Traceability watermark.</p>
 * @method void setTraceWatermark(TraceWatermarkInput $TraceWatermark) Set <p>Traceability watermark.</p>
 * @method CopyRightWatermarkInput getCopyRightWatermark() Obtain <p>Copyright watermark.</p>
 * @method void setCopyRightWatermark(CopyRightWatermarkInput $CopyRightWatermark) Set <p>Copyright watermark.</p>
 * @method BlindWatermarkInput getBlindWatermark() Obtain <p>Digital watermark.</p>
 * @method void setBlindWatermark(BlindWatermarkInput $BlindWatermark) Set <p>Digital watermark.</p>
 * @method array getSubtitleSet() Obtain <p>External subtitle list, whose elements are subtitle IDs. Up to 16 subtitles are supported.</p>
 * @method void setSubtitleSet(array $SubtitleSet) Set <p>External subtitle list, whose elements are subtitle IDs. Up to 16 subtitles are supported.</p>
 * @method array getSubtitleInfoSet() Obtain <p>Subtitle burn-in list. Up to 2 subtitles are supported.</p>
 * @method void setSubtitleInfoSet(array $SubtitleInfoSet) Set <p>Subtitle burn-in list. Up to 2 subtitles are supported.</p>
 * @method ThirdPartyDrmInfo getDrmInfo() Obtain <p>Third-party DRM encryption information. Currently, initiating tasks with third-party DRM information through task flows is not supported.</p>
 * @method void setDrmInfo(ThirdPartyDrmInfo $DrmInfo) Set <p>Third-party DRM encryption information. Currently, initiating tasks with third-party DRM information through task flows is not supported.</p>
 * @method string getOutputObjectPath() Obtain <p>Save path of the output file. The following variable names can be used:</p><ul><li><code>{inputName}</code>: Source object file name without extension</li><li><code>{inputFormat}</code>: Source object file extension without <code>.</code></li><li><code>{format}</code>: Output file extension without <code>.</code></li><li><code>{definition}</code>: ID of the processing template used by this subtask</li><li><code>{inputFileId}</code>: FileId of the source media asset</li></ul><p>Requires OutputAsIndependentMedia=ON<br>Needs to be used with the <a href="https://www.tencentcloud.com/document/product/266/126825?from_cn_redirect=1">FileID + Path mode</a> application</p>
 * @method void setOutputObjectPath(string $OutputObjectPath) Set <p>Save path of the output file. The following variable names can be used:</p><ul><li><code>{inputName}</code>: Source object file name without extension</li><li><code>{inputFormat}</code>: Source object file extension without <code>.</code></li><li><code>{format}</code>: Output file extension without <code>.</code></li><li><code>{definition}</code>: ID of the processing template used by this subtask</li><li><code>{inputFileId}</code>: FileId of the source media asset</li></ul><p>Requires OutputAsIndependentMedia=ON<br>Needs to be used with the <a href="https://www.tencentcloud.com/document/product/266/126825?from_cn_redirect=1">FileID + Path mode</a> application</p>
 */
class AdaptiveDynamicStreamingTaskInput extends AbstractModel
{
    /**
     * @var integer <p>Adaptive bitrate streaming template ID.</p>
     */
    public $Definition;

    /**
     * @var array <p>Watermark list. Up to 10 image or text watermarks are supported.</p>
     */
    public $WatermarkSet;

    /**
     * @var TraceWatermarkInput <p>Traceability watermark.</p>
     */
    public $TraceWatermark;

    /**
     * @var CopyRightWatermarkInput <p>Copyright watermark.</p>
     */
    public $CopyRightWatermark;

    /**
     * @var BlindWatermarkInput <p>Digital watermark.</p>
     */
    public $BlindWatermark;

    /**
     * @var array <p>External subtitle list, whose elements are subtitle IDs. Up to 16 subtitles are supported.</p>
     */
    public $SubtitleSet;

    /**
     * @var array <p>Subtitle burn-in list. Up to 2 subtitles are supported.</p>
     */
    public $SubtitleInfoSet;

    /**
     * @var ThirdPartyDrmInfo <p>Third-party DRM encryption information. Currently, initiating tasks with third-party DRM information through task flows is not supported.</p>
     */
    public $DrmInfo;

    /**
     * @var string <p>Save path of the output file. The following variable names can be used:</p><ul><li><code>{inputName}</code>: Source object file name without extension</li><li><code>{inputFormat}</code>: Source object file extension without <code>.</code></li><li><code>{format}</code>: Output file extension without <code>.</code></li><li><code>{definition}</code>: ID of the processing template used by this subtask</li><li><code>{inputFileId}</code>: FileId of the source media asset</li></ul><p>Requires OutputAsIndependentMedia=ON<br>Needs to be used with the <a href="https://www.tencentcloud.com/document/product/266/126825?from_cn_redirect=1">FileID + Path mode</a> application</p>
     */
    public $OutputObjectPath;

    /**
     * @param integer $Definition <p>Adaptive bitrate streaming template ID.</p>
     * @param array $WatermarkSet <p>Watermark list. Up to 10 image or text watermarks are supported.</p>
     * @param TraceWatermarkInput $TraceWatermark <p>Traceability watermark.</p>
     * @param CopyRightWatermarkInput $CopyRightWatermark <p>Copyright watermark.</p>
     * @param BlindWatermarkInput $BlindWatermark <p>Digital watermark.</p>
     * @param array $SubtitleSet <p>External subtitle list, whose elements are subtitle IDs. Up to 16 subtitles are supported.</p>
     * @param array $SubtitleInfoSet <p>Subtitle burn-in list. Up to 2 subtitles are supported.</p>
     * @param ThirdPartyDrmInfo $DrmInfo <p>Third-party DRM encryption information. Currently, initiating tasks with third-party DRM information through task flows is not supported.</p>
     * @param string $OutputObjectPath <p>Save path of the output file. The following variable names can be used:</p><ul><li><code>{inputName}</code>: Source object file name without extension</li><li><code>{inputFormat}</code>: Source object file extension without <code>.</code></li><li><code>{format}</code>: Output file extension without <code>.</code></li><li><code>{definition}</code>: ID of the processing template used by this subtask</li><li><code>{inputFileId}</code>: FileId of the source media asset</li></ul><p>Requires OutputAsIndependentMedia=ON<br>Needs to be used with the <a href="https://www.tencentcloud.com/document/product/266/126825?from_cn_redirect=1">FileID + Path mode</a> application</p>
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
        if (array_key_exists("Definition",$param) and $param["Definition"] !== null) {
            $this->Definition = $param["Definition"];
        }

        if (array_key_exists("WatermarkSet",$param) and $param["WatermarkSet"] !== null) {
            $this->WatermarkSet = [];
            foreach ($param["WatermarkSet"] as $key => $value){
                $obj = new WatermarkInput();
                $obj->deserialize($value);
                array_push($this->WatermarkSet, $obj);
            }
        }

        if (array_key_exists("TraceWatermark",$param) and $param["TraceWatermark"] !== null) {
            $this->TraceWatermark = new TraceWatermarkInput();
            $this->TraceWatermark->deserialize($param["TraceWatermark"]);
        }

        if (array_key_exists("CopyRightWatermark",$param) and $param["CopyRightWatermark"] !== null) {
            $this->CopyRightWatermark = new CopyRightWatermarkInput();
            $this->CopyRightWatermark->deserialize($param["CopyRightWatermark"]);
        }

        if (array_key_exists("BlindWatermark",$param) and $param["BlindWatermark"] !== null) {
            $this->BlindWatermark = new BlindWatermarkInput();
            $this->BlindWatermark->deserialize($param["BlindWatermark"]);
        }

        if (array_key_exists("SubtitleSet",$param) and $param["SubtitleSet"] !== null) {
            $this->SubtitleSet = $param["SubtitleSet"];
        }

        if (array_key_exists("SubtitleInfoSet",$param) and $param["SubtitleInfoSet"] !== null) {
            $this->SubtitleInfoSet = [];
            foreach ($param["SubtitleInfoSet"] as $key => $value){
                $obj = new SubtitleInfoInput();
                $obj->deserialize($value);
                array_push($this->SubtitleInfoSet, $obj);
            }
        }

        if (array_key_exists("DrmInfo",$param) and $param["DrmInfo"] !== null) {
            $this->DrmInfo = new ThirdPartyDrmInfo();
            $this->DrmInfo->deserialize($param["DrmInfo"]);
        }

        if (array_key_exists("OutputObjectPath",$param) and $param["OutputObjectPath"] !== null) {
            $this->OutputObjectPath = $param["OutputObjectPath"];
        }
    }
}
