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
namespace TencentCloud\Live\V20180801\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Adaptive bitrate transcoding template, sub-template, and input/output parameters.
 *
 * @method integer getTemplateId() Obtain <p>Adaptive bitrate transcoding template, sub-template Id.<br>When used as an input parameter, fill in this field to update a sub-template; Otherwise, a new sub-template will be created.</p>
 * @method void setTemplateId(integer $TemplateId) Set <p>Adaptive bitrate transcoding template, sub-template Id.<br>When used as an input parameter, fill in this field to update a sub-template; Otherwise, a new sub-template will be created.</p>
 * @method string getTemplateName() Obtain <p>Sub-template name.</p>
 * @method void setTemplateName(string $TemplateName) Set <p>Sub-template name.</p>
 * @method string getVcodec() Obtain <p>Video codec: h264/h265/origin. Default value: origin.</p><p>origin: Keep the original codec.</p>
 * @method void setVcodec(string $Vcodec) Set <p>Video codec: h264/h265/origin. Default value: origin.</p><p>origin: Keep the original codec.</p>
 * @method integer getVideoBitrate() Obtain <p>Video bitrate. Value range: 0kbps - 8000kbps.<br>0 means keeping the original bitrate.<br>Note: Transcoding templates require a unique bitrate, so the final saved bitrate may differ from the input bitrate.</p>
 * @method void setVideoBitrate(integer $VideoBitrate) Set <p>Video bitrate. Value range: 0kbps - 8000kbps.<br>0 means keeping the original bitrate.<br>Note: Transcoding templates require a unique bitrate, so the final saved bitrate may differ from the input bitrate.</p>
 * @method integer getWidth() Obtain <p>Width. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original width.</p>
 * @method void setWidth(integer $Width) Set <p>Width. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original width.</p>
 * @method integer getHeight() Obtain <p>Height. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original height.</p>
 * @method void setHeight(integer $Height) Set <p>Height. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original height.</p>
 * @method integer getFps() Obtain <p>Frame rate. Default value: 0.<br>Range: 0-60fps.</p>
 * @method void setFps(integer $Fps) Set <p>Frame rate. Default value: 0.<br>Range: 0-60fps.</p>
 * @method integer getGop() Obtain <p>Keyframe interval, in seconds.<br>Default value: original interval.<br>Value range: 2-6.<br>All sub-templates under the same parent template must have the same gop, and gop is required.</p>
 * @method void setGop(integer $Gop) Set <p>Keyframe interval, in seconds.<br>Default value: original interval.<br>Value range: 2-6.<br>All sub-templates under the same parent template must have the same gop, and gop is required.</p>
 * @method integer getNeedVideo() Obtain <p>Whether to keep the video. 0: No; 1: Yes. Default value: 1.</p>
 * @method void setNeedVideo(integer $NeedVideo) Set <p>Whether to keep the video. 0: No; 1: Yes. Default value: 1.</p>
 * @method integer getNeedAudio() Obtain <p>Whether to keep the audio. 0: No; 1: Yes. Default value: 1.</p>
 * @method void setNeedAudio(integer $NeedAudio) Set <p>Whether to keep the audio. 0: No; 1: Yes. Default value: 1.</p>
 * @method integer getBitrateToOrig() Obtain <p>Whether to use the original bitrate when the specified bitrate &gt; the original bitrate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
 * @method void setBitrateToOrig(integer $BitrateToOrig) Set <p>Whether to use the original bitrate when the specified bitrate &gt; the original bitrate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
 * @method integer getHeightToOrig() Obtain <p>Whether to use the original height when the specified height &gt; the original height.<br>0: No; 1: Yes.<br>Default value: 0.</p>
 * @method void setHeightToOrig(integer $HeightToOrig) Set <p>Whether to use the original height when the specified height &gt; the original height.<br>0: No; 1: Yes.<br>Default value: 0.</p>
 * @method integer getFpsToOrig() Obtain <p>Whether to use the original frame rate when the specified frame rate &gt; the original frame rate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
 * @method void setFpsToOrig(integer $FpsToOrig) Set <p>Whether to use the original frame rate when the specified frame rate &gt; the original frame rate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
 * @method integer getShortEdgeAsHeight() Obtain <p>Whether to use the short side as the height. 0: No; 1: Yes. Default value: 0.</p>
 * @method void setShortEdgeAsHeight(integer $ShortEdgeAsHeight) Set <p>Whether to use the short side as the height. 0: No; 1: Yes. Default value: 0.</p>
 * @method string getHlsContainerFormat() Obtain <p>HLS segment type.<br>Valid values: ts and fmp4.<br>Note: This parameter takes effect only when the encoding method is H.265.</p>
 * @method void setHlsContainerFormat(string $HlsContainerFormat) Set <p>HLS segment type.<br>Valid values: ts and fmp4.<br>Note: This parameter takes effect only when the encoding method is H.265.</p>
 * @method string getHlsMp4VideoCodecTag() Obtain <p>Encoding tag.<br>Valid values: hvc1 and hev1.<br>Note: This parameter takes effect only when the HLS segment type is fmp4.</p>
 * @method void setHlsMp4VideoCodecTag(string $HlsMp4VideoCodecTag) Set <p>Encoding tag.<br>Valid values: hvc1 and hev1.<br>Note: This parameter takes effect only when the HLS segment type is fmp4.</p>
 * @method string getAcodec() Obtain <p>Substream audio coding type. Default value: Auto.</p>
 * @method void setAcodec(string $Acodec) Set <p>Substream audio coding type. Default value: Auto.</p>
 * @method integer getAudioBitrate() Obtain <p>Substream audio bitrate</p><p>Unit: Kbps</p>
 * @method void setAudioBitrate(integer $AudioBitrate) Set <p>Substream audio bitrate</p><p>Unit: Kbps</p>
 */
class ChildTemplateInfo extends AbstractModel
{
    /**
     * @var integer <p>Adaptive bitrate transcoding template, sub-template Id.<br>When used as an input parameter, fill in this field to update a sub-template; Otherwise, a new sub-template will be created.</p>
     */
    public $TemplateId;

    /**
     * @var string <p>Sub-template name.</p>
     */
    public $TemplateName;

    /**
     * @var string <p>Video codec: h264/h265/origin. Default value: origin.</p><p>origin: Keep the original codec.</p>
     */
    public $Vcodec;

    /**
     * @var integer <p>Video bitrate. Value range: 0kbps - 8000kbps.<br>0 means keeping the original bitrate.<br>Note: Transcoding templates require a unique bitrate, so the final saved bitrate may differ from the input bitrate.</p>
     */
    public $VideoBitrate;

    /**
     * @var integer <p>Width. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original width.</p>
     */
    public $Width;

    /**
     * @var integer <p>Height. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original height.</p>
     */
    public $Height;

    /**
     * @var integer <p>Frame rate. Default value: 0.<br>Range: 0-60fps.</p>
     */
    public $Fps;

    /**
     * @var integer <p>Keyframe interval, in seconds.<br>Default value: original interval.<br>Value range: 2-6.<br>All sub-templates under the same parent template must have the same gop, and gop is required.</p>
     */
    public $Gop;

    /**
     * @var integer <p>Whether to keep the video. 0: No; 1: Yes. Default value: 1.</p>
     */
    public $NeedVideo;

    /**
     * @var integer <p>Whether to keep the audio. 0: No; 1: Yes. Default value: 1.</p>
     */
    public $NeedAudio;

    /**
     * @var integer <p>Whether to use the original bitrate when the specified bitrate &gt; the original bitrate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
     */
    public $BitrateToOrig;

    /**
     * @var integer <p>Whether to use the original height when the specified height &gt; the original height.<br>0: No; 1: Yes.<br>Default value: 0.</p>
     */
    public $HeightToOrig;

    /**
     * @var integer <p>Whether to use the original frame rate when the specified frame rate &gt; the original frame rate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
     */
    public $FpsToOrig;

    /**
     * @var integer <p>Whether to use the short side as the height. 0: No; 1: Yes. Default value: 0.</p>
     */
    public $ShortEdgeAsHeight;

    /**
     * @var string <p>HLS segment type.<br>Valid values: ts and fmp4.<br>Note: This parameter takes effect only when the encoding method is H.265.</p>
     */
    public $HlsContainerFormat;

    /**
     * @var string <p>Encoding tag.<br>Valid values: hvc1 and hev1.<br>Note: This parameter takes effect only when the HLS segment type is fmp4.</p>
     */
    public $HlsMp4VideoCodecTag;

    /**
     * @var string <p>Substream audio coding type. Default value: Auto.</p>
     */
    public $Acodec;

    /**
     * @var integer <p>Substream audio bitrate</p><p>Unit: Kbps</p>
     */
    public $AudioBitrate;

    /**
     * @param integer $TemplateId <p>Adaptive bitrate transcoding template, sub-template Id.<br>When used as an input parameter, fill in this field to update a sub-template; Otherwise, a new sub-template will be created.</p>
     * @param string $TemplateName <p>Sub-template name.</p>
     * @param string $Vcodec <p>Video codec: h264/h265/origin. Default value: origin.</p><p>origin: Keep the original codec.</p>
     * @param integer $VideoBitrate <p>Video bitrate. Value range: 0kbps - 8000kbps.<br>0 means keeping the original bitrate.<br>Note: Transcoding templates require a unique bitrate, so the final saved bitrate may differ from the input bitrate.</p>
     * @param integer $Width <p>Width. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original width.</p>
     * @param integer $Height <p>Height. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original height.</p>
     * @param integer $Fps <p>Frame rate. Default value: 0.<br>Range: 0-60fps.</p>
     * @param integer $Gop <p>Keyframe interval, in seconds.<br>Default value: original interval.<br>Value range: 2-6.<br>All sub-templates under the same parent template must have the same gop, and gop is required.</p>
     * @param integer $NeedVideo <p>Whether to keep the video. 0: No; 1: Yes. Default value: 1.</p>
     * @param integer $NeedAudio <p>Whether to keep the audio. 0: No; 1: Yes. Default value: 1.</p>
     * @param integer $BitrateToOrig <p>Whether to use the original bitrate when the specified bitrate &gt; the original bitrate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
     * @param integer $HeightToOrig <p>Whether to use the original height when the specified height &gt; the original height.<br>0: No; 1: Yes.<br>Default value: 0.</p>
     * @param integer $FpsToOrig <p>Whether to use the original frame rate when the specified frame rate &gt; the original frame rate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
     * @param integer $ShortEdgeAsHeight <p>Whether to use the short side as the height. 0: No; 1: Yes. Default value: 0.</p>
     * @param string $HlsContainerFormat <p>HLS segment type.<br>Valid values: ts and fmp4.<br>Note: This parameter takes effect only when the encoding method is H.265.</p>
     * @param string $HlsMp4VideoCodecTag <p>Encoding tag.<br>Valid values: hvc1 and hev1.<br>Note: This parameter takes effect only when the HLS segment type is fmp4.</p>
     * @param string $Acodec <p>Substream audio coding type. Default value: Auto.</p>
     * @param integer $AudioBitrate <p>Substream audio bitrate</p><p>Unit: Kbps</p>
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
        if (array_key_exists("TemplateId",$param) and $param["TemplateId"] !== null) {
            $this->TemplateId = $param["TemplateId"];
        }

        if (array_key_exists("TemplateName",$param) and $param["TemplateName"] !== null) {
            $this->TemplateName = $param["TemplateName"];
        }

        if (array_key_exists("Vcodec",$param) and $param["Vcodec"] !== null) {
            $this->Vcodec = $param["Vcodec"];
        }

        if (array_key_exists("VideoBitrate",$param) and $param["VideoBitrate"] !== null) {
            $this->VideoBitrate = $param["VideoBitrate"];
        }

        if (array_key_exists("Width",$param) and $param["Width"] !== null) {
            $this->Width = $param["Width"];
        }

        if (array_key_exists("Height",$param) and $param["Height"] !== null) {
            $this->Height = $param["Height"];
        }

        if (array_key_exists("Fps",$param) and $param["Fps"] !== null) {
            $this->Fps = $param["Fps"];
        }

        if (array_key_exists("Gop",$param) and $param["Gop"] !== null) {
            $this->Gop = $param["Gop"];
        }

        if (array_key_exists("NeedVideo",$param) and $param["NeedVideo"] !== null) {
            $this->NeedVideo = $param["NeedVideo"];
        }

        if (array_key_exists("NeedAudio",$param) and $param["NeedAudio"] !== null) {
            $this->NeedAudio = $param["NeedAudio"];
        }

        if (array_key_exists("BitrateToOrig",$param) and $param["BitrateToOrig"] !== null) {
            $this->BitrateToOrig = $param["BitrateToOrig"];
        }

        if (array_key_exists("HeightToOrig",$param) and $param["HeightToOrig"] !== null) {
            $this->HeightToOrig = $param["HeightToOrig"];
        }

        if (array_key_exists("FpsToOrig",$param) and $param["FpsToOrig"] !== null) {
            $this->FpsToOrig = $param["FpsToOrig"];
        }

        if (array_key_exists("ShortEdgeAsHeight",$param) and $param["ShortEdgeAsHeight"] !== null) {
            $this->ShortEdgeAsHeight = $param["ShortEdgeAsHeight"];
        }

        if (array_key_exists("HlsContainerFormat",$param) and $param["HlsContainerFormat"] !== null) {
            $this->HlsContainerFormat = $param["HlsContainerFormat"];
        }

        if (array_key_exists("HlsMp4VideoCodecTag",$param) and $param["HlsMp4VideoCodecTag"] !== null) {
            $this->HlsMp4VideoCodecTag = $param["HlsMp4VideoCodecTag"];
        }

        if (array_key_exists("Acodec",$param) and $param["Acodec"] !== null) {
            $this->Acodec = $param["Acodec"];
        }

        if (array_key_exists("AudioBitrate",$param) and $param["AudioBitrate"] !== null) {
            $this->AudioBitrate = $param["AudioBitrate"];
        }
    }
}
