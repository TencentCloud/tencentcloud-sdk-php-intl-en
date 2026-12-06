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
 * Subtitle template.
 *
 * @method integer getTemplateId() Obtain <p>Template ID. This parameter is not required when calling CreateSubtitleTemplate.<br>This parameter is required when calling ModifySubtitleTemplate.</p>
 * @method void setTemplateId(integer $TemplateId) Set <p>Template ID. This parameter is not required when calling CreateSubtitleTemplate.<br>This parameter is required when calling ModifySubtitleTemplate.</p>
 * @method string getTemplateName() Obtain <p>Template name. This parameter is required when calling CreateSubtitleTemplate. The prefix must be "subtitle", and the total name length must be 9–38 bytes.</p>
 * @method void setTemplateName(string $TemplateName) Set <p>Template name. This parameter is required when calling CreateSubtitleTemplate. The prefix must be "subtitle", and the total name length must be 9–38 bytes.</p>
 * @method string getDescription() Obtain <p>Subtitle description.</p>
 * @method void setDescription(string $Description) Set <p>Subtitle description.</p>
 * @method string getFont() Obtain <p>Font.</p>
 * @method void setFont(string $Font) Set <p>Font.</p>
 * @method string getFontColor() Obtain <p>Font color.</p>
 * @method void setFontColor(string $FontColor) Set <p>Font color.</p>
 * @method integer getDisplayBackgroundBox() Obtain <p>Whether to display the background box. 0: No; 3: Yes.</p>
 * @method void setDisplayBackgroundBox(integer $DisplayBackgroundBox) Set <p>Whether to display the background box. 0: No; 3: Yes.</p>
 * @method integer getXPositionPercent() Obtain <p>Horizontal distance.</p>
 * @method void setXPositionPercent(integer $XPositionPercent) Set <p>Horizontal distance.</p>
 * @method integer getYPositionPercent() Obtain <p>Vertical distance.</p>
 * @method void setYPositionPercent(integer $YPositionPercent) Set <p>Vertical distance.</p>
 * @method integer getMaxLines() Obtain <p>Maximum number of display lines.</p>
 * @method void setMaxLines(integer $MaxLines) Set <p>Maximum number of display lines.</p>
 * @method integer getMaxWordsPerLine() Obtain <p>Maximum number of characters per line.</p>
 * @method void setMaxWordsPerLine(integer $MaxWordsPerLine) Set <p>Maximum number of characters per line.</p>
 * @method string getPreviewContent() Obtain <p>Preview content.</p>
 * @method void setPreviewContent(string $PreviewContent) Set <p>Preview content.</p>
 * @method integer getPreviewWindowWidth() Obtain <p>Preview window width.</p>
 * @method void setPreviewWindowWidth(integer $PreviewWindowWidth) Set <p>Preview window width.</p>
 * @method integer getPreviewWindowHeight() Obtain <p>Preview window height.</p>
 * @method void setPreviewWindowHeight(integer $PreviewWindowHeight) Set <p>Preview window height.</p>
 * @method integer getBackgroundBoxColor() Obtain <p>Background box color.</p>
 * @method void setBackgroundBoxColor(integer $BackgroundBoxColor) Set <p>Background box color.</p>
 * @method integer getBackgroundBoxAlpha() Obtain <p>Background box opacity. 0: Fully transparent; 100: Fully opaque.</p>
 * @method void setBackgroundBoxAlpha(integer $BackgroundBoxAlpha) Set <p>Background box opacity. 0: Fully transparent; 100: Fully opaque.</p>
 * @method string getSourceLanguage() Obtain <p>Language type of the audio/video source.<br>zh (Chinese), en (English), ja (Japanese), ko (Korean).</p>
 * @method void setSourceLanguage(string $SourceLanguage) Set <p>Language type of the audio/video source.<br>zh (Chinese), en (English), ja (Japanese), ko (Korean).</p>
 * @method array getTargetLanguage() Obtain <p>Target language.</p>
 * @method void setTargetLanguage(array $TargetLanguage) Set <p>Target language.</p>
 * @method integer getType() Obtain <p>int</p><p>Default value: 0</p><p>Mode. 0: Subtitles; 1: Subtitles + simultaneous interpretation.</p>
 * @method void setType(integer $Type) Set <p>int</p><p>Default value: 0</p><p>Mode. 0: Subtitles; 1: Subtitles + simultaneous interpretation.</p>
 * @method string getTranslateSubtitleFont() Obtain <p>Font of translated subtitles.</p>
 * @method void setTranslateSubtitleFont(string $TranslateSubtitleFont) Set <p>Font of translated subtitles.</p>
 * @method integer getTranslateSubtitleFontColor() Obtain <p>Color of the translated font.</p>
 * @method void setTranslateSubtitleFontColor(integer $TranslateSubtitleFontColor) Set <p>Color of the translated font.</p>
 * @method integer getDisplayMode() Obtain <p>Subtitle display effect. 1: Delayed steady display; 2: Real-time dynamic display.</p>
 * @method void setDisplayMode(integer $DisplayMode) Set <p>Subtitle display effect. 1: Delayed steady display; 2: Real-time dynamic display.</p>
 * @method integer getDelayTimeMS() Obtain <p>Subtitle delayed display time, in milliseconds. This parameter takes effect only when display_mode is 1.</p>
 * @method void setDelayTimeMS(integer $DelayTimeMS) Set <p>Subtitle delayed display time, in milliseconds. This parameter takes effect only when display_mode is 1.</p>
 * @method integer getHotWordsConfID() Obtain <p>Hot word ID.</p>
 * @method void setHotWordsConfID(integer $HotWordsConfID) Set <p>Hot word ID.</p>
 * @method integer getTermBaseConfID() Obtain <p>Terminology library id.</p>
 * @method void setTermBaseConfID(integer $TermBaseConfID) Set <p>Terminology library id.</p>
 * @method integer getBackgroundType() Obtain <p>Subtitle background type. 1: Preset style; 2: Custom upload.</p>
 * @method void setBackgroundType(integer $BackgroundType) Set <p>Subtitle background type. 1: Preset style; 2: Custom upload.</p>
 * @method integer getTextBoxWidthPercent() Obtain <p>Width of the text box as a percentage of the total video width. Value range: 0-100.</p>
 * @method void setTextBoxWidthPercent(integer $TextBoxWidthPercent) Set <p>Width of the text box as a percentage of the total video width. Value range: 0-100.</p>
 * @method string getBackgroudPicURL() Obtain <p>url of the background image, which is the address after the image is uploaded to cos.</p>
 * @method void setBackgroudPicURL(string $BackgroudPicURL) Set <p>url of the background image, which is the address after the image is uploaded to cos.</p>
 * @method integer getBackgroundPicXPositionPercent() Obtain <p>Distance from the background image to the leftmost side of the subtitle content as a percentage of the total video width. Value range: -10000 to 10000.</p>
 * @method void setBackgroundPicXPositionPercent(integer $BackgroundPicXPositionPercent) Set <p>Distance from the background image to the leftmost side of the subtitle content as a percentage of the total video width. Value range: -10000 to 10000.</p>
 * @method integer getBackgroundPicYPositionPercent() Obtain <p>Distance from the background image to the top-left corner of the subtitle content as a percentage of the total video height. Value range: -10000 to 10000.</p>
 * @method void setBackgroundPicYPositionPercent(integer $BackgroundPicYPositionPercent) Set <p>Distance from the background image to the top-left corner of the subtitle content as a percentage of the total video height. Value range: -10000 to 10000.</p>
 * @method integer getBackgroundPicWidthPercent() Obtain <p>Width of the background image as a percentage of the total subtitle width. Value range: 0-10000.</p>
 * @method void setBackgroundPicWidthPercent(integer $BackgroundPicWidthPercent) Set <p>Width of the background image as a percentage of the total subtitle width. Value range: 0-10000.</p>
 * @method integer getBackgroundPicHeightPercent() Obtain <p>Height of the background image as a percentage of the total subtitle height. Value range: 0-10000.</p>
 * @method void setBackgroundPicHeightPercent(integer $BackgroundPicHeightPercent) Set <p>Height of the background image as a percentage of the total subtitle height. Value range: 0-10000.</p>
 * @method integer getTextBoxXPositionPercent() Obtain <p>Distance from the text box to the left side as a percentage of the total video width. Value range: 0-10000.</p>
 * @method void setTextBoxXPositionPercent(integer $TextBoxXPositionPercent) Set <p>Distance from the text box to the left side as a percentage of the total video width. Value range: 0-10000.</p>
 * @method integer getTextBoxYPositionPercent() Obtain <p>Distance from the text box to the bottom as a percentage of the total video height. Value range: 0-10000.</p>
 * @method void setTextBoxYPositionPercent(integer $TextBoxYPositionPercent) Set <p>Distance from the text box to the bottom as a percentage of the total video height. Value range: 0-10000.</p>
 * @method integer getAudioTranslationVoiceType() Obtain <p>Real-time voice translation voice id. For specific values, refer to the list of voice ids supported by Tencent Cloud TTS. 1 represents the same voice.</p>
 * @method void setAudioTranslationVoiceType(integer $AudioTranslationVoiceType) Set <p>Real-time voice translation voice id. For specific values, refer to the list of voice ids supported by Tencent Cloud TTS. 1 represents the same voice.</p>
 * @method integer getAuditConfId() Obtain <p>id of the bound moderation template</p><p>Default value: 0</p><p>The default value is 0, indicating that no moderation template is bound.</p>
 * @method void setAuditConfId(integer $AuditConfId) Set <p>id of the bound moderation template</p><p>Default value: 0</p><p>The default value is 0, indicating that no moderation template is bound.</p>
 * @method string getAudioTextBizType() Obtain <p>biztype of the bound moderation template</p>
 * @method void setAudioTextBizType(string $AudioTextBizType) Set <p>biztype of the bound moderation template</p>
 * @method string getMode() Obtain <p>Subtitle mode</p><p>Valid values:</p><ul><li>hardsub: embedded subtitles (hard subtitles, default)</li><li>softsub: sidecar subtitles (HLS + WebVTT)</li></ul><p>Default value: hardsub</p>
 * @method void setMode(string $Mode) Set <p>Subtitle mode</p><p>Valid values:</p><ul><li>hardsub: embedded subtitles (hard subtitles, default)</li><li>softsub: sidecar subtitles (HLS + WebVTT)</li></ul><p>Default value: hardsub</p>
 * @method string getSubtitleLangType() Obtain <p>Monolingual or bilingual option</p><p>Valid values:</p><ul><li>mono: monolingual subtitles</li><li>dual: bilingual subtitles</li></ul><p>Default value: mono</p>
 * @method void setSubtitleLangType(string $SubtitleLangType) Set <p>Monolingual or bilingual option</p><p>Valid values:</p><ul><li>mono: monolingual subtitles</li><li>dual: bilingual subtitles</li></ul><p>Default value: mono</p>
 */
class SubtitleTemplate extends AbstractModel
{
    /**
     * @var integer <p>Template ID. This parameter is not required when calling CreateSubtitleTemplate.<br>This parameter is required when calling ModifySubtitleTemplate.</p>
     */
    public $TemplateId;

    /**
     * @var string <p>Template name. This parameter is required when calling CreateSubtitleTemplate. The prefix must be "subtitle", and the total name length must be 9–38 bytes.</p>
     */
    public $TemplateName;

    /**
     * @var string <p>Subtitle description.</p>
     */
    public $Description;

    /**
     * @var string <p>Font.</p>
     */
    public $Font;

    /**
     * @var string <p>Font color.</p>
     */
    public $FontColor;

    /**
     * @var integer <p>Whether to display the background box. 0: No; 3: Yes.</p>
     */
    public $DisplayBackgroundBox;

    /**
     * @var integer <p>Horizontal distance.</p>
     */
    public $XPositionPercent;

    /**
     * @var integer <p>Vertical distance.</p>
     */
    public $YPositionPercent;

    /**
     * @var integer <p>Maximum number of display lines.</p>
     */
    public $MaxLines;

    /**
     * @var integer <p>Maximum number of characters per line.</p>
     */
    public $MaxWordsPerLine;

    /**
     * @var string <p>Preview content.</p>
     */
    public $PreviewContent;

    /**
     * @var integer <p>Preview window width.</p>
     */
    public $PreviewWindowWidth;

    /**
     * @var integer <p>Preview window height.</p>
     */
    public $PreviewWindowHeight;

    /**
     * @var integer <p>Background box color.</p>
     */
    public $BackgroundBoxColor;

    /**
     * @var integer <p>Background box opacity. 0: Fully transparent; 100: Fully opaque.</p>
     */
    public $BackgroundBoxAlpha;

    /**
     * @var string <p>Language type of the audio/video source.<br>zh (Chinese), en (English), ja (Japanese), ko (Korean).</p>
     */
    public $SourceLanguage;

    /**
     * @var array <p>Target language.</p>
     */
    public $TargetLanguage;

    /**
     * @var integer <p>int</p><p>Default value: 0</p><p>Mode. 0: Subtitles; 1: Subtitles + simultaneous interpretation.</p>
     */
    public $Type;

    /**
     * @var string <p>Font of translated subtitles.</p>
     */
    public $TranslateSubtitleFont;

    /**
     * @var integer <p>Color of the translated font.</p>
     */
    public $TranslateSubtitleFontColor;

    /**
     * @var integer <p>Subtitle display effect. 1: Delayed steady display; 2: Real-time dynamic display.</p>
     */
    public $DisplayMode;

    /**
     * @var integer <p>Subtitle delayed display time, in milliseconds. This parameter takes effect only when display_mode is 1.</p>
     */
    public $DelayTimeMS;

    /**
     * @var integer <p>Hot word ID.</p>
     */
    public $HotWordsConfID;

    /**
     * @var integer <p>Terminology library id.</p>
     */
    public $TermBaseConfID;

    /**
     * @var integer <p>Subtitle background type. 1: Preset style; 2: Custom upload.</p>
     */
    public $BackgroundType;

    /**
     * @var integer <p>Width of the text box as a percentage of the total video width. Value range: 0-100.</p>
     */
    public $TextBoxWidthPercent;

    /**
     * @var string <p>url of the background image, which is the address after the image is uploaded to cos.</p>
     */
    public $BackgroudPicURL;

    /**
     * @var integer <p>Distance from the background image to the leftmost side of the subtitle content as a percentage of the total video width. Value range: -10000 to 10000.</p>
     */
    public $BackgroundPicXPositionPercent;

    /**
     * @var integer <p>Distance from the background image to the top-left corner of the subtitle content as a percentage of the total video height. Value range: -10000 to 10000.</p>
     */
    public $BackgroundPicYPositionPercent;

    /**
     * @var integer <p>Width of the background image as a percentage of the total subtitle width. Value range: 0-10000.</p>
     */
    public $BackgroundPicWidthPercent;

    /**
     * @var integer <p>Height of the background image as a percentage of the total subtitle height. Value range: 0-10000.</p>
     */
    public $BackgroundPicHeightPercent;

    /**
     * @var integer <p>Distance from the text box to the left side as a percentage of the total video width. Value range: 0-10000.</p>
     */
    public $TextBoxXPositionPercent;

    /**
     * @var integer <p>Distance from the text box to the bottom as a percentage of the total video height. Value range: 0-10000.</p>
     */
    public $TextBoxYPositionPercent;

    /**
     * @var integer <p>Real-time voice translation voice id. For specific values, refer to the list of voice ids supported by Tencent Cloud TTS. 1 represents the same voice.</p>
     */
    public $AudioTranslationVoiceType;

    /**
     * @var integer <p>id of the bound moderation template</p><p>Default value: 0</p><p>The default value is 0, indicating that no moderation template is bound.</p>
     */
    public $AuditConfId;

    /**
     * @var string <p>biztype of the bound moderation template</p>
     */
    public $AudioTextBizType;

    /**
     * @var string <p>Subtitle mode</p><p>Valid values:</p><ul><li>hardsub: embedded subtitles (hard subtitles, default)</li><li>softsub: sidecar subtitles (HLS + WebVTT)</li></ul><p>Default value: hardsub</p>
     */
    public $Mode;

    /**
     * @var string <p>Monolingual or bilingual option</p><p>Valid values:</p><ul><li>mono: monolingual subtitles</li><li>dual: bilingual subtitles</li></ul><p>Default value: mono</p>
     */
    public $SubtitleLangType;

    /**
     * @param integer $TemplateId <p>Template ID. This parameter is not required when calling CreateSubtitleTemplate.<br>This parameter is required when calling ModifySubtitleTemplate.</p>
     * @param string $TemplateName <p>Template name. This parameter is required when calling CreateSubtitleTemplate. The prefix must be "subtitle", and the total name length must be 9–38 bytes.</p>
     * @param string $Description <p>Subtitle description.</p>
     * @param string $Font <p>Font.</p>
     * @param string $FontColor <p>Font color.</p>
     * @param integer $DisplayBackgroundBox <p>Whether to display the background box. 0: No; 3: Yes.</p>
     * @param integer $XPositionPercent <p>Horizontal distance.</p>
     * @param integer $YPositionPercent <p>Vertical distance.</p>
     * @param integer $MaxLines <p>Maximum number of display lines.</p>
     * @param integer $MaxWordsPerLine <p>Maximum number of characters per line.</p>
     * @param string $PreviewContent <p>Preview content.</p>
     * @param integer $PreviewWindowWidth <p>Preview window width.</p>
     * @param integer $PreviewWindowHeight <p>Preview window height.</p>
     * @param integer $BackgroundBoxColor <p>Background box color.</p>
     * @param integer $BackgroundBoxAlpha <p>Background box opacity. 0: Fully transparent; 100: Fully opaque.</p>
     * @param string $SourceLanguage <p>Language type of the audio/video source.<br>zh (Chinese), en (English), ja (Japanese), ko (Korean).</p>
     * @param array $TargetLanguage <p>Target language.</p>
     * @param integer $Type <p>int</p><p>Default value: 0</p><p>Mode. 0: Subtitles; 1: Subtitles + simultaneous interpretation.</p>
     * @param string $TranslateSubtitleFont <p>Font of translated subtitles.</p>
     * @param integer $TranslateSubtitleFontColor <p>Color of the translated font.</p>
     * @param integer $DisplayMode <p>Subtitle display effect. 1: Delayed steady display; 2: Real-time dynamic display.</p>
     * @param integer $DelayTimeMS <p>Subtitle delayed display time, in milliseconds. This parameter takes effect only when display_mode is 1.</p>
     * @param integer $HotWordsConfID <p>Hot word ID.</p>
     * @param integer $TermBaseConfID <p>Terminology library id.</p>
     * @param integer $BackgroundType <p>Subtitle background type. 1: Preset style; 2: Custom upload.</p>
     * @param integer $TextBoxWidthPercent <p>Width of the text box as a percentage of the total video width. Value range: 0-100.</p>
     * @param string $BackgroudPicURL <p>url of the background image, which is the address after the image is uploaded to cos.</p>
     * @param integer $BackgroundPicXPositionPercent <p>Distance from the background image to the leftmost side of the subtitle content as a percentage of the total video width. Value range: -10000 to 10000.</p>
     * @param integer $BackgroundPicYPositionPercent <p>Distance from the background image to the top-left corner of the subtitle content as a percentage of the total video height. Value range: -10000 to 10000.</p>
     * @param integer $BackgroundPicWidthPercent <p>Width of the background image as a percentage of the total subtitle width. Value range: 0-10000.</p>
     * @param integer $BackgroundPicHeightPercent <p>Height of the background image as a percentage of the total subtitle height. Value range: 0-10000.</p>
     * @param integer $TextBoxXPositionPercent <p>Distance from the text box to the left side as a percentage of the total video width. Value range: 0-10000.</p>
     * @param integer $TextBoxYPositionPercent <p>Distance from the text box to the bottom as a percentage of the total video height. Value range: 0-10000.</p>
     * @param integer $AudioTranslationVoiceType <p>Real-time voice translation voice id. For specific values, refer to the list of voice ids supported by Tencent Cloud TTS. 1 represents the same voice.</p>
     * @param integer $AuditConfId <p>id of the bound moderation template</p><p>Default value: 0</p><p>The default value is 0, indicating that no moderation template is bound.</p>
     * @param string $AudioTextBizType <p>biztype of the bound moderation template</p>
     * @param string $Mode <p>Subtitle mode</p><p>Valid values:</p><ul><li>hardsub: embedded subtitles (hard subtitles, default)</li><li>softsub: sidecar subtitles (HLS + WebVTT)</li></ul><p>Default value: hardsub</p>
     * @param string $SubtitleLangType <p>Monolingual or bilingual option</p><p>Valid values:</p><ul><li>mono: monolingual subtitles</li><li>dual: bilingual subtitles</li></ul><p>Default value: mono</p>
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

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Font",$param) and $param["Font"] !== null) {
            $this->Font = $param["Font"];
        }

        if (array_key_exists("FontColor",$param) and $param["FontColor"] !== null) {
            $this->FontColor = $param["FontColor"];
        }

        if (array_key_exists("DisplayBackgroundBox",$param) and $param["DisplayBackgroundBox"] !== null) {
            $this->DisplayBackgroundBox = $param["DisplayBackgroundBox"];
        }

        if (array_key_exists("XPositionPercent",$param) and $param["XPositionPercent"] !== null) {
            $this->XPositionPercent = $param["XPositionPercent"];
        }

        if (array_key_exists("YPositionPercent",$param) and $param["YPositionPercent"] !== null) {
            $this->YPositionPercent = $param["YPositionPercent"];
        }

        if (array_key_exists("MaxLines",$param) and $param["MaxLines"] !== null) {
            $this->MaxLines = $param["MaxLines"];
        }

        if (array_key_exists("MaxWordsPerLine",$param) and $param["MaxWordsPerLine"] !== null) {
            $this->MaxWordsPerLine = $param["MaxWordsPerLine"];
        }

        if (array_key_exists("PreviewContent",$param) and $param["PreviewContent"] !== null) {
            $this->PreviewContent = $param["PreviewContent"];
        }

        if (array_key_exists("PreviewWindowWidth",$param) and $param["PreviewWindowWidth"] !== null) {
            $this->PreviewWindowWidth = $param["PreviewWindowWidth"];
        }

        if (array_key_exists("PreviewWindowHeight",$param) and $param["PreviewWindowHeight"] !== null) {
            $this->PreviewWindowHeight = $param["PreviewWindowHeight"];
        }

        if (array_key_exists("BackgroundBoxColor",$param) and $param["BackgroundBoxColor"] !== null) {
            $this->BackgroundBoxColor = $param["BackgroundBoxColor"];
        }

        if (array_key_exists("BackgroundBoxAlpha",$param) and $param["BackgroundBoxAlpha"] !== null) {
            $this->BackgroundBoxAlpha = $param["BackgroundBoxAlpha"];
        }

        if (array_key_exists("SourceLanguage",$param) and $param["SourceLanguage"] !== null) {
            $this->SourceLanguage = $param["SourceLanguage"];
        }

        if (array_key_exists("TargetLanguage",$param) and $param["TargetLanguage"] !== null) {
            $this->TargetLanguage = $param["TargetLanguage"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("TranslateSubtitleFont",$param) and $param["TranslateSubtitleFont"] !== null) {
            $this->TranslateSubtitleFont = $param["TranslateSubtitleFont"];
        }

        if (array_key_exists("TranslateSubtitleFontColor",$param) and $param["TranslateSubtitleFontColor"] !== null) {
            $this->TranslateSubtitleFontColor = $param["TranslateSubtitleFontColor"];
        }

        if (array_key_exists("DisplayMode",$param) and $param["DisplayMode"] !== null) {
            $this->DisplayMode = $param["DisplayMode"];
        }

        if (array_key_exists("DelayTimeMS",$param) and $param["DelayTimeMS"] !== null) {
            $this->DelayTimeMS = $param["DelayTimeMS"];
        }

        if (array_key_exists("HotWordsConfID",$param) and $param["HotWordsConfID"] !== null) {
            $this->HotWordsConfID = $param["HotWordsConfID"];
        }

        if (array_key_exists("TermBaseConfID",$param) and $param["TermBaseConfID"] !== null) {
            $this->TermBaseConfID = $param["TermBaseConfID"];
        }

        if (array_key_exists("BackgroundType",$param) and $param["BackgroundType"] !== null) {
            $this->BackgroundType = $param["BackgroundType"];
        }

        if (array_key_exists("TextBoxWidthPercent",$param) and $param["TextBoxWidthPercent"] !== null) {
            $this->TextBoxWidthPercent = $param["TextBoxWidthPercent"];
        }

        if (array_key_exists("BackgroudPicURL",$param) and $param["BackgroudPicURL"] !== null) {
            $this->BackgroudPicURL = $param["BackgroudPicURL"];
        }

        if (array_key_exists("BackgroundPicXPositionPercent",$param) and $param["BackgroundPicXPositionPercent"] !== null) {
            $this->BackgroundPicXPositionPercent = $param["BackgroundPicXPositionPercent"];
        }

        if (array_key_exists("BackgroundPicYPositionPercent",$param) and $param["BackgroundPicYPositionPercent"] !== null) {
            $this->BackgroundPicYPositionPercent = $param["BackgroundPicYPositionPercent"];
        }

        if (array_key_exists("BackgroundPicWidthPercent",$param) and $param["BackgroundPicWidthPercent"] !== null) {
            $this->BackgroundPicWidthPercent = $param["BackgroundPicWidthPercent"];
        }

        if (array_key_exists("BackgroundPicHeightPercent",$param) and $param["BackgroundPicHeightPercent"] !== null) {
            $this->BackgroundPicHeightPercent = $param["BackgroundPicHeightPercent"];
        }

        if (array_key_exists("TextBoxXPositionPercent",$param) and $param["TextBoxXPositionPercent"] !== null) {
            $this->TextBoxXPositionPercent = $param["TextBoxXPositionPercent"];
        }

        if (array_key_exists("TextBoxYPositionPercent",$param) and $param["TextBoxYPositionPercent"] !== null) {
            $this->TextBoxYPositionPercent = $param["TextBoxYPositionPercent"];
        }

        if (array_key_exists("AudioTranslationVoiceType",$param) and $param["AudioTranslationVoiceType"] !== null) {
            $this->AudioTranslationVoiceType = $param["AudioTranslationVoiceType"];
        }

        if (array_key_exists("AuditConfId",$param) and $param["AuditConfId"] !== null) {
            $this->AuditConfId = $param["AuditConfId"];
        }

        if (array_key_exists("AudioTextBizType",$param) and $param["AudioTextBizType"] !== null) {
            $this->AudioTextBizType = $param["AudioTextBizType"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("SubtitleLangType",$param) and $param["SubtitleLangType"] !== null) {
            $this->SubtitleLangType = $param["SubtitleLangType"];
        }
    }
}
