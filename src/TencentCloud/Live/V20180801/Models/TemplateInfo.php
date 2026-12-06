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
 * Transcoding template information.
 *
 * @method string getVcodec() Obtain <p>Video codec: h264/h265/origin. Default value: h264.</p><p>origin: Keep the original codec.</p>
 * @method void setVcodec(string $Vcodec) Set <p>Video codec: h264/h265/origin. Default value: h264.</p><p>origin: Keep the original codec.</p>
 * @method integer getVideoBitrate() Obtain <p>Video bitrate. Value range: 0kbps - 8000kbps.<br>0 means keeping the original bitrate.<br>Note: Transcoding templates require a unique bitrate, so the final saved bitrate may differ from the input bitrate.</p>
 * @method void setVideoBitrate(integer $VideoBitrate) Set <p>Video bitrate. Value range: 0kbps - 8000kbps.<br>0 means keeping the original bitrate.<br>Note: Transcoding templates require a unique bitrate, so the final saved bitrate may differ from the input bitrate.</p>
 * @method string getAcodec() Obtain <p>Audio coding. Default value: Auto.</p>
 * @method void setAcodec(string $Acodec) Set <p>Audio coding. Default value: Auto.</p>
 * @method integer getAudioBitrate() Obtain <p>Audio bitrate. Value range: 0kbps - 500kbps.<br>Default value: 0.</p>
 * @method void setAudioBitrate(integer $AudioBitrate) Set <p>Audio bitrate. Value range: 0kbps - 500kbps.<br>Default value: 0.</p>
 * @method integer getWidth() Obtain <p>Width. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original width.</p>
 * @method void setWidth(integer $Width) Set <p>Width. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original width.</p>
 * @method integer getHeight() Obtain <p>Height. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original height.</p>
 * @method void setHeight(integer $Height) Set <p>Height. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original height.</p>
 * @method integer getFps() Obtain <p>Frame rate. Default value: 0.<br>Range: 0-60fps</p>
 * @method void setFps(integer $Fps) Set <p>Frame rate. Default value: 0.<br>Range: 0-60fps</p>
 * @method integer getGop() Obtain <p>Keyframe interval, in seconds.<br>Default value: original interval.<br>Range: 2-6.</p>
 * @method void setGop(integer $Gop) Set <p>Keyframe interval, in seconds.<br>Default value: original interval.<br>Range: 2-6.</p>
 * @method integer getRotate() Obtain <p>Rotation angle. Default value: 0.<br>Valid values: 0, 90, 180, and 270.</p>
 * @method void setRotate(integer $Rotate) Set <p>Rotation angle. Default value: 0.<br>Valid values: 0, 90, 180, and 270.</p>
 * @method string getProfile() Obtain <p>Encoding quality:<br>baseline/main/high. Default value: baseline.</p>
 * @method void setProfile(string $Profile) Set <p>Encoding quality:<br>baseline/main/high. Default value: baseline.</p>
 * @method integer getBitrateToOrig() Obtain <p>Whether to use the original bitrate when the specified bitrate &gt; the original bitrate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
 * @method void setBitrateToOrig(integer $BitrateToOrig) Set <p>Whether to use the original bitrate when the specified bitrate &gt; the original bitrate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
 * @method integer getHeightToOrig() Obtain <p>Whether to use the original height when the specified height &gt; the original height.<br>0: No; 1: Yes.<br>Default value: 0.</p>
 * @method void setHeightToOrig(integer $HeightToOrig) Set <p>Whether to use the original height when the specified height &gt; the original height.<br>0: No; 1: Yes.<br>Default value: 0.</p>
 * @method integer getFpsToOrig() Obtain <p>Whether to use the original frame rate when the specified frame rate &gt; the original frame rate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
 * @method void setFpsToOrig(integer $FpsToOrig) Set <p>Whether to use the original frame rate when the specified frame rate &gt; the original frame rate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
 * @method integer getNeedVideo() Obtain <p>Whether to keep the video. 0: No; 1: Yes.</p>
 * @method void setNeedVideo(integer $NeedVideo) Set <p>Whether to keep the video. 0: No; 1: Yes.</p>
 * @method integer getNeedAudio() Obtain <p>Whether to keep the audio. 0: No; 1: Yes.</p>
 * @method void setNeedAudio(integer $NeedAudio) Set <p>Whether to keep the audio. 0: No; 1: Yes.</p>
 * @method integer getTemplateId() Obtain <p>Template ID.</p>
 * @method void setTemplateId(integer $TemplateId) Set <p>Template ID.</p>
 * @method string getTemplateName() Obtain <p>Template name.</p>
 * @method void setTemplateName(string $TemplateName) Set <p>Template name.</p>
 * @method string getDescription() Obtain <p>Template description.</p>
 * @method void setDescription(string $Description) Set <p>Template description.</p>
 * @method integer getAiTransCode() Obtain <p>Whether it is a TSC template. 0: No; 1: Yes. Default value: 0.</p>
 * @method void setAiTransCode(integer $AiTransCode) Set <p>Whether it is a TSC template. 0: No; 1: Yes. Default value: 0.</p>
 * @method float getAdaptBitratePercent() Obtain <p>TSC video bitrate compression ratio.<br>TSC target bitrate = VideoBitrate * (1-AdaptBitratePercent)</p><p>Value range: 0.0 to 0.5</p>
 * @method void setAdaptBitratePercent(float $AdaptBitratePercent) Set <p>TSC video bitrate compression ratio.<br>TSC target bitrate = VideoBitrate * (1-AdaptBitratePercent)</p><p>Value range: 0.0 to 0.5</p>
 * @method integer getShortEdgeAsHeight() Obtain <p>Whether to use the short side as the height. 0: No; 1: Yes. Default value: 0.</p>
 * @method void setShortEdgeAsHeight(integer $ShortEdgeAsHeight) Set <p>Whether to use the short side as the height. 0: No; 1: Yes. Default value: 0.</p>
 * @method string getDRMType() Obtain <p>DRM encryption type. Valid values: fairplay, normalaes, and widevine.</p>
 * @method void setDRMType(string $DRMType) Set <p>DRM encryption type. Valid values: fairplay, normalaes, and widevine.</p>
 * @method string getDRMTracks() Obtain <p>DRM encryption items, separated by |. Valid values: AUDIO, SD, HD, UHD1, and UHD2. The last four values form a group, and only one of them can be selected.</p>
 * @method void setDRMTracks(string $DRMTracks) Set <p>DRM encryption items, separated by |. Valid values: AUDIO, SD, HD, UHD1, and UHD2. The last four values form a group, and only one of them can be selected.</p>
 * @method integer getIsAdaptiveBitRate() Obtain <p>Whether to create adaptive bitrate. Default value: 0.<br>0: No.<br>1: Yes.</p>
 * @method void setIsAdaptiveBitRate(integer $IsAdaptiveBitRate) Set <p>Whether to create adaptive bitrate. Default value: 0.<br>0: No.<br>1: Yes.</p>
 * @method array getAdaptiveChildren() Obtain <p>Adaptive bitrate, sub-transcoding template information. This parameter is valid only when IsAdaptiveBitRate is 1.</p>
 * @method void setAdaptiveChildren(array $AdaptiveChildren) Set <p>Adaptive bitrate, sub-transcoding template information. This parameter is valid only when IsAdaptiveBitRate is 1.</p>
 * @method integer getAudienceDrivenTranscode() Obtain <p>Whether to transcode on demand. 0: No; 1: Yes.</p>
 * @method void setAudienceDrivenTranscode(integer $AudienceDrivenTranscode) Set <p>Whether to transcode on demand. 0: No; 1: Yes.</p>
 * @method integer getAudienceThreshold() Obtain <p>Threshold of the number of viewers for on-demand transcoding.</p>
 * @method void setAudienceThreshold(integer $AudienceThreshold) Set <p>Threshold of the number of viewers for on-demand transcoding.</p>
 */
class TemplateInfo extends AbstractModel
{
    /**
     * @var string <p>Video codec: h264/h265/origin. Default value: h264.</p><p>origin: Keep the original codec.</p>
     */
    public $Vcodec;

    /**
     * @var integer <p>Video bitrate. Value range: 0kbps - 8000kbps.<br>0 means keeping the original bitrate.<br>Note: Transcoding templates require a unique bitrate, so the final saved bitrate may differ from the input bitrate.</p>
     */
    public $VideoBitrate;

    /**
     * @var string <p>Audio coding. Default value: Auto.</p>
     */
    public $Acodec;

    /**
     * @var integer <p>Audio bitrate. Value range: 0kbps - 500kbps.<br>Default value: 0.</p>
     */
    public $AudioBitrate;

    /**
     * @var integer <p>Width. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original width.</p>
     */
    public $Width;

    /**
     * @var integer <p>Height. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original height.</p>
     */
    public $Height;

    /**
     * @var integer <p>Frame rate. Default value: 0.<br>Range: 0-60fps</p>
     */
    public $Fps;

    /**
     * @var integer <p>Keyframe interval, in seconds.<br>Default value: original interval.<br>Range: 2-6.</p>
     */
    public $Gop;

    /**
     * @var integer <p>Rotation angle. Default value: 0.<br>Valid values: 0, 90, 180, and 270.</p>
     */
    public $Rotate;

    /**
     * @var string <p>Encoding quality:<br>baseline/main/high. Default value: baseline.</p>
     */
    public $Profile;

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
     * @var integer <p>Whether to keep the video. 0: No; 1: Yes.</p>
     */
    public $NeedVideo;

    /**
     * @var integer <p>Whether to keep the audio. 0: No; 1: Yes.</p>
     */
    public $NeedAudio;

    /**
     * @var integer <p>Template ID.</p>
     */
    public $TemplateId;

    /**
     * @var string <p>Template name.</p>
     */
    public $TemplateName;

    /**
     * @var string <p>Template description.</p>
     */
    public $Description;

    /**
     * @var integer <p>Whether it is a TSC template. 0: No; 1: Yes. Default value: 0.</p>
     */
    public $AiTransCode;

    /**
     * @var float <p>TSC video bitrate compression ratio.<br>TSC target bitrate = VideoBitrate * (1-AdaptBitratePercent)</p><p>Value range: 0.0 to 0.5</p>
     */
    public $AdaptBitratePercent;

    /**
     * @var integer <p>Whether to use the short side as the height. 0: No; 1: Yes. Default value: 0.</p>
     */
    public $ShortEdgeAsHeight;

    /**
     * @var string <p>DRM encryption type. Valid values: fairplay, normalaes, and widevine.</p>
     */
    public $DRMType;

    /**
     * @var string <p>DRM encryption items, separated by |. Valid values: AUDIO, SD, HD, UHD1, and UHD2. The last four values form a group, and only one of them can be selected.</p>
     */
    public $DRMTracks;

    /**
     * @var integer <p>Whether to create adaptive bitrate. Default value: 0.<br>0: No.<br>1: Yes.</p>
     */
    public $IsAdaptiveBitRate;

    /**
     * @var array <p>Adaptive bitrate, sub-transcoding template information. This parameter is valid only when IsAdaptiveBitRate is 1.</p>
     */
    public $AdaptiveChildren;

    /**
     * @var integer <p>Whether to transcode on demand. 0: No; 1: Yes.</p>
     */
    public $AudienceDrivenTranscode;

    /**
     * @var integer <p>Threshold of the number of viewers for on-demand transcoding.</p>
     */
    public $AudienceThreshold;

    /**
     * @param string $Vcodec <p>Video codec: h264/h265/origin. Default value: h264.</p><p>origin: Keep the original codec.</p>
     * @param integer $VideoBitrate <p>Video bitrate. Value range: 0kbps - 8000kbps.<br>0 means keeping the original bitrate.<br>Note: Transcoding templates require a unique bitrate, so the final saved bitrate may differ from the input bitrate.</p>
     * @param string $Acodec <p>Audio coding. Default value: Auto.</p>
     * @param integer $AudioBitrate <p>Audio bitrate. Value range: 0kbps - 500kbps.<br>Default value: 0.</p>
     * @param integer $Width <p>Width. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original width.</p>
     * @param integer $Height <p>Height. Default value: 0.<br>Value range: [0-3000].<br>The value must be a multiple of 2. 0 means the original height.</p>
     * @param integer $Fps <p>Frame rate. Default value: 0.<br>Range: 0-60fps</p>
     * @param integer $Gop <p>Keyframe interval, in seconds.<br>Default value: original interval.<br>Range: 2-6.</p>
     * @param integer $Rotate <p>Rotation angle. Default value: 0.<br>Valid values: 0, 90, 180, and 270.</p>
     * @param string $Profile <p>Encoding quality:<br>baseline/main/high. Default value: baseline.</p>
     * @param integer $BitrateToOrig <p>Whether to use the original bitrate when the specified bitrate &gt; the original bitrate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
     * @param integer $HeightToOrig <p>Whether to use the original height when the specified height &gt; the original height.<br>0: No; 1: Yes.<br>Default value: 0.</p>
     * @param integer $FpsToOrig <p>Whether to use the original frame rate when the specified frame rate &gt; the original frame rate.<br>0: No; 1: Yes.<br>Default value: 0.</p>
     * @param integer $NeedVideo <p>Whether to keep the video. 0: No; 1: Yes.</p>
     * @param integer $NeedAudio <p>Whether to keep the audio. 0: No; 1: Yes.</p>
     * @param integer $TemplateId <p>Template ID.</p>
     * @param string $TemplateName <p>Template name.</p>
     * @param string $Description <p>Template description.</p>
     * @param integer $AiTransCode <p>Whether it is a TSC template. 0: No; 1: Yes. Default value: 0.</p>
     * @param float $AdaptBitratePercent <p>TSC video bitrate compression ratio.<br>TSC target bitrate = VideoBitrate * (1-AdaptBitratePercent)</p><p>Value range: 0.0 to 0.5</p>
     * @param integer $ShortEdgeAsHeight <p>Whether to use the short side as the height. 0: No; 1: Yes. Default value: 0.</p>
     * @param string $DRMType <p>DRM encryption type. Valid values: fairplay, normalaes, and widevine.</p>
     * @param string $DRMTracks <p>DRM encryption items, separated by |. Valid values: AUDIO, SD, HD, UHD1, and UHD2. The last four values form a group, and only one of them can be selected.</p>
     * @param integer $IsAdaptiveBitRate <p>Whether to create adaptive bitrate. Default value: 0.<br>0: No.<br>1: Yes.</p>
     * @param array $AdaptiveChildren <p>Adaptive bitrate, sub-transcoding template information. This parameter is valid only when IsAdaptiveBitRate is 1.</p>
     * @param integer $AudienceDrivenTranscode <p>Whether to transcode on demand. 0: No; 1: Yes.</p>
     * @param integer $AudienceThreshold <p>Threshold of the number of viewers for on-demand transcoding.</p>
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
        if (array_key_exists("Vcodec",$param) and $param["Vcodec"] !== null) {
            $this->Vcodec = $param["Vcodec"];
        }

        if (array_key_exists("VideoBitrate",$param) and $param["VideoBitrate"] !== null) {
            $this->VideoBitrate = $param["VideoBitrate"];
        }

        if (array_key_exists("Acodec",$param) and $param["Acodec"] !== null) {
            $this->Acodec = $param["Acodec"];
        }

        if (array_key_exists("AudioBitrate",$param) and $param["AudioBitrate"] !== null) {
            $this->AudioBitrate = $param["AudioBitrate"];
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

        if (array_key_exists("Rotate",$param) and $param["Rotate"] !== null) {
            $this->Rotate = $param["Rotate"];
        }

        if (array_key_exists("Profile",$param) and $param["Profile"] !== null) {
            $this->Profile = $param["Profile"];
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

        if (array_key_exists("NeedVideo",$param) and $param["NeedVideo"] !== null) {
            $this->NeedVideo = $param["NeedVideo"];
        }

        if (array_key_exists("NeedAudio",$param) and $param["NeedAudio"] !== null) {
            $this->NeedAudio = $param["NeedAudio"];
        }

        if (array_key_exists("TemplateId",$param) and $param["TemplateId"] !== null) {
            $this->TemplateId = $param["TemplateId"];
        }

        if (array_key_exists("TemplateName",$param) and $param["TemplateName"] !== null) {
            $this->TemplateName = $param["TemplateName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("AiTransCode",$param) and $param["AiTransCode"] !== null) {
            $this->AiTransCode = $param["AiTransCode"];
        }

        if (array_key_exists("AdaptBitratePercent",$param) and $param["AdaptBitratePercent"] !== null) {
            $this->AdaptBitratePercent = $param["AdaptBitratePercent"];
        }

        if (array_key_exists("ShortEdgeAsHeight",$param) and $param["ShortEdgeAsHeight"] !== null) {
            $this->ShortEdgeAsHeight = $param["ShortEdgeAsHeight"];
        }

        if (array_key_exists("DRMType",$param) and $param["DRMType"] !== null) {
            $this->DRMType = $param["DRMType"];
        }

        if (array_key_exists("DRMTracks",$param) and $param["DRMTracks"] !== null) {
            $this->DRMTracks = $param["DRMTracks"];
        }

        if (array_key_exists("IsAdaptiveBitRate",$param) and $param["IsAdaptiveBitRate"] !== null) {
            $this->IsAdaptiveBitRate = $param["IsAdaptiveBitRate"];
        }

        if (array_key_exists("AdaptiveChildren",$param) and $param["AdaptiveChildren"] !== null) {
            $this->AdaptiveChildren = [];
            foreach ($param["AdaptiveChildren"] as $key => $value){
                $obj = new ChildTemplateInfo();
                $obj->deserialize($value);
                array_push($this->AdaptiveChildren, $obj);
            }
        }

        if (array_key_exists("AudienceDrivenTranscode",$param) and $param["AudienceDrivenTranscode"] !== null) {
            $this->AudienceDrivenTranscode = $param["AudienceDrivenTranscode"];
        }

        if (array_key_exists("AudienceThreshold",$param) and $param["AudienceThreshold"] !== null) {
            $this->AudienceThreshold = $param["AudienceThreshold"];
        }
    }
}
