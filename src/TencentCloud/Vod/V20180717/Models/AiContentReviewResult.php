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
 * Audio/video moderation result
 *
 * @method string getType() Obtain Task type. Valid values:
<li>Porn: Detects whether the image contains offensive information.</li>
<li>Terrorism: Detects whether the image contains unsafe information.</li>
<li>Political: Detects whether the image contains inappropriate information.</li>
<li>Porn.Asr: Detects whether the Asr text (text in the audio) contains offensive information.</li>
<li>Porn.Ocr: Detects whether the Ocr text contains offensive information.</li>
<li>Political.Asr: Detects whether the Asr text (text in the audio) contains inappropriate information.</li>
<li>Political.Ocr: Detects whether the Ocr text contains inappropriate information.</li>
<li>Terrorism.Ocr: Detects whether the Ocr text contains unsafe information.</li>
<li>Prohibited.Asr: Detects prohibited content in the Asr text (text in the audio).</li>
<li>Prohibited.Ocr: Detects prohibited content in the Ocr text.</li>
 * @method void setType(string $Type) Set Task type. Valid values:
<li>Porn: Detects whether the image contains offensive information.</li>
<li>Terrorism: Detects whether the image contains unsafe information.</li>
<li>Political: Detects whether the image contains inappropriate information.</li>
<li>Porn.Asr: Detects whether the Asr text (text in the audio) contains offensive information.</li>
<li>Porn.Ocr: Detects whether the Ocr text contains offensive information.</li>
<li>Political.Asr: Detects whether the Asr text (text in the audio) contains inappropriate information.</li>
<li>Political.Ocr: Detects whether the Ocr text contains inappropriate information.</li>
<li>Terrorism.Ocr: Detects whether the Ocr text contains unsafe information.</li>
<li>Prohibited.Asr: Detects prohibited content in the Asr text (text in the audio).</li>
<li>Prohibited.Ocr: Detects prohibited content in the Ocr text.</li>
 * @method AiReviewTaskPornResult getPornTask() Obtain Query result of the video and audio moderation task (frames containing offensive information). This parameter is valid only when the task type is Porn.
 * @method void setPornTask(AiReviewTaskPornResult $PornTask) Set Query result of the video and audio moderation task (frames containing offensive information). This parameter is valid only when the task type is Porn.
 * @method AiReviewTaskTerrorismResult getTerrorismTask() Obtain Query result of the video and audio moderation task (frames containing unsafe information). This parameter is valid only when the task type is Terrorism.
 * @method void setTerrorismTask(AiReviewTaskTerrorismResult $TerrorismTask) Set Query result of the video and audio moderation task (frames containing unsafe information). This parameter is valid only when the task type is Terrorism.
 * @method AiReviewTaskPoliticalResult getPoliticalTask() Obtain Query result of the video and audio moderation task (frames containing inappropriate information). This parameter is valid only when the task type is Political.
 * @method void setPoliticalTask(AiReviewTaskPoliticalResult $PoliticalTask) Set Query result of the video and audio moderation task (frames containing inappropriate information). This parameter is valid only when the task type is Political.
 * @method AiReviewTaskPornAsrResult getPornAsrTask() Obtain Query result of the video and audio moderation task (Asr text containing offensive information). This parameter is valid only when the task type is Porn.Asr.
 * @method void setPornAsrTask(AiReviewTaskPornAsrResult $PornAsrTask) Set Query result of the video and audio moderation task (Asr text containing offensive information). This parameter is valid only when the task type is Porn.Asr.
 * @method AiReviewTaskPornOcrResult getPornOcrTask() Obtain Query result of the video and audio moderation task (Ocr text containing offensive information). This parameter is valid only when the task type is Porn.Ocr.
 * @method void setPornOcrTask(AiReviewTaskPornOcrResult $PornOcrTask) Set Query result of the video and audio moderation task (Ocr text containing offensive information). This parameter is valid only when the task type is Porn.Ocr.
 * @method AiReviewTaskPoliticalAsrResult getPoliticalAsrTask() Obtain Query result of the video and audio moderation task (Asr text containing inappropriate information). This parameter is valid only when the task type is Political.Asr.
 * @method void setPoliticalAsrTask(AiReviewTaskPoliticalAsrResult $PoliticalAsrTask) Set Query result of the video and audio moderation task (Asr text containing inappropriate information). This parameter is valid only when the task type is Political.Asr.
 * @method AiReviewTaskPoliticalOcrResult getPoliticalOcrTask() Obtain Query result of the video and audio moderation task (Ocr text containing inappropriate information). This parameter is valid only when the task type is Political.Ocr.
 * @method void setPoliticalOcrTask(AiReviewTaskPoliticalOcrResult $PoliticalOcrTask) Set Query result of the video and audio moderation task (Ocr text containing inappropriate information). This parameter is valid only when the task type is Political.Ocr.
 * @method AiReviewTaskTerrorismOcrResult getTerrorismOcrTask() Obtain Query result of the video and audio moderation task (Ocr text containing unsafe information). This parameter is valid only when the task type is Terrorism.Ocr.
 * @method void setTerrorismOcrTask(AiReviewTaskTerrorismOcrResult $TerrorismOcrTask) Set Query result of the video and audio moderation task (Ocr text containing unsafe information). This parameter is valid only when the task type is Terrorism.Ocr.
 * @method AiReviewTaskProhibitedOcrResult getProhibitedOcrTask() Obtain Query result of the video and audio moderation task for detecting prohibited content in Ocr text. This parameter is valid only when the task type is Prohibited.Ocr.
 * @method void setProhibitedOcrTask(AiReviewTaskProhibitedOcrResult $ProhibitedOcrTask) Set Query result of the video and audio moderation task for detecting prohibited content in Ocr text. This parameter is valid only when the task type is Prohibited.Ocr.
 * @method AiReviewTaskProhibitedAsrResult getProhibitedAsrTask() Obtain Query result of the video and audio moderation task for detecting prohibited content in Asr text. This parameter is valid only when the task type is Prohibited.Asr.
 * @method void setProhibitedAsrTask(AiReviewTaskProhibitedAsrResult $ProhibitedAsrTask) Set Query result of the video and audio moderation task for detecting prohibited content in Asr text. This parameter is valid only when the task type is Prohibited.Asr.
 */
class AiContentReviewResult extends AbstractModel
{
    /**
     * @var string Task type. Valid values:
<li>Porn: Detects whether the image contains offensive information.</li>
<li>Terrorism: Detects whether the image contains unsafe information.</li>
<li>Political: Detects whether the image contains inappropriate information.</li>
<li>Porn.Asr: Detects whether the Asr text (text in the audio) contains offensive information.</li>
<li>Porn.Ocr: Detects whether the Ocr text contains offensive information.</li>
<li>Political.Asr: Detects whether the Asr text (text in the audio) contains inappropriate information.</li>
<li>Political.Ocr: Detects whether the Ocr text contains inappropriate information.</li>
<li>Terrorism.Ocr: Detects whether the Ocr text contains unsafe information.</li>
<li>Prohibited.Asr: Detects prohibited content in the Asr text (text in the audio).</li>
<li>Prohibited.Ocr: Detects prohibited content in the Ocr text.</li>
     */
    public $Type;

    /**
     * @var AiReviewTaskPornResult Query result of the video and audio moderation task (frames containing offensive information). This parameter is valid only when the task type is Porn.
     */
    public $PornTask;

    /**
     * @var AiReviewTaskTerrorismResult Query result of the video and audio moderation task (frames containing unsafe information). This parameter is valid only when the task type is Terrorism.
     */
    public $TerrorismTask;

    /**
     * @var AiReviewTaskPoliticalResult Query result of the video and audio moderation task (frames containing inappropriate information). This parameter is valid only when the task type is Political.
     */
    public $PoliticalTask;

    /**
     * @var AiReviewTaskPornAsrResult Query result of the video and audio moderation task (Asr text containing offensive information). This parameter is valid only when the task type is Porn.Asr.
     */
    public $PornAsrTask;

    /**
     * @var AiReviewTaskPornOcrResult Query result of the video and audio moderation task (Ocr text containing offensive information). This parameter is valid only when the task type is Porn.Ocr.
     */
    public $PornOcrTask;

    /**
     * @var AiReviewTaskPoliticalAsrResult Query result of the video and audio moderation task (Asr text containing inappropriate information). This parameter is valid only when the task type is Political.Asr.
     */
    public $PoliticalAsrTask;

    /**
     * @var AiReviewTaskPoliticalOcrResult Query result of the video and audio moderation task (Ocr text containing inappropriate information). This parameter is valid only when the task type is Political.Ocr.
     */
    public $PoliticalOcrTask;

    /**
     * @var AiReviewTaskTerrorismOcrResult Query result of the video and audio moderation task (Ocr text containing unsafe information). This parameter is valid only when the task type is Terrorism.Ocr.
     */
    public $TerrorismOcrTask;

    /**
     * @var AiReviewTaskProhibitedOcrResult Query result of the video and audio moderation task for detecting prohibited content in Ocr text. This parameter is valid only when the task type is Prohibited.Ocr.
     */
    public $ProhibitedOcrTask;

    /**
     * @var AiReviewTaskProhibitedAsrResult Query result of the video and audio moderation task for detecting prohibited content in Asr text. This parameter is valid only when the task type is Prohibited.Asr.
     */
    public $ProhibitedAsrTask;

    /**
     * @param string $Type Task type. Valid values:
<li>Porn: Detects whether the image contains offensive information.</li>
<li>Terrorism: Detects whether the image contains unsafe information.</li>
<li>Political: Detects whether the image contains inappropriate information.</li>
<li>Porn.Asr: Detects whether the Asr text (text in the audio) contains offensive information.</li>
<li>Porn.Ocr: Detects whether the Ocr text contains offensive information.</li>
<li>Political.Asr: Detects whether the Asr text (text in the audio) contains inappropriate information.</li>
<li>Political.Ocr: Detects whether the Ocr text contains inappropriate information.</li>
<li>Terrorism.Ocr: Detects whether the Ocr text contains unsafe information.</li>
<li>Prohibited.Asr: Detects prohibited content in the Asr text (text in the audio).</li>
<li>Prohibited.Ocr: Detects prohibited content in the Ocr text.</li>
     * @param AiReviewTaskPornResult $PornTask Query result of the video and audio moderation task (frames containing offensive information). This parameter is valid only when the task type is Porn.
     * @param AiReviewTaskTerrorismResult $TerrorismTask Query result of the video and audio moderation task (frames containing unsafe information). This parameter is valid only when the task type is Terrorism.
     * @param AiReviewTaskPoliticalResult $PoliticalTask Query result of the video and audio moderation task (frames containing inappropriate information). This parameter is valid only when the task type is Political.
     * @param AiReviewTaskPornAsrResult $PornAsrTask Query result of the video and audio moderation task (Asr text containing offensive information). This parameter is valid only when the task type is Porn.Asr.
     * @param AiReviewTaskPornOcrResult $PornOcrTask Query result of the video and audio moderation task (Ocr text containing offensive information). This parameter is valid only when the task type is Porn.Ocr.
     * @param AiReviewTaskPoliticalAsrResult $PoliticalAsrTask Query result of the video and audio moderation task (Asr text containing inappropriate information). This parameter is valid only when the task type is Political.Asr.
     * @param AiReviewTaskPoliticalOcrResult $PoliticalOcrTask Query result of the video and audio moderation task (Ocr text containing inappropriate information). This parameter is valid only when the task type is Political.Ocr.
     * @param AiReviewTaskTerrorismOcrResult $TerrorismOcrTask Query result of the video and audio moderation task (Ocr text containing unsafe information). This parameter is valid only when the task type is Terrorism.Ocr.
     * @param AiReviewTaskProhibitedOcrResult $ProhibitedOcrTask Query result of the video and audio moderation task for detecting prohibited content in Ocr text. This parameter is valid only when the task type is Prohibited.Ocr.
     * @param AiReviewTaskProhibitedAsrResult $ProhibitedAsrTask Query result of the video and audio moderation task for detecting prohibited content in Asr text. This parameter is valid only when the task type is Prohibited.Asr.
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("PornTask",$param) and $param["PornTask"] !== null) {
            $this->PornTask = new AiReviewTaskPornResult();
            $this->PornTask->deserialize($param["PornTask"]);
        }

        if (array_key_exists("TerrorismTask",$param) and $param["TerrorismTask"] !== null) {
            $this->TerrorismTask = new AiReviewTaskTerrorismResult();
            $this->TerrorismTask->deserialize($param["TerrorismTask"]);
        }

        if (array_key_exists("PoliticalTask",$param) and $param["PoliticalTask"] !== null) {
            $this->PoliticalTask = new AiReviewTaskPoliticalResult();
            $this->PoliticalTask->deserialize($param["PoliticalTask"]);
        }

        if (array_key_exists("PornAsrTask",$param) and $param["PornAsrTask"] !== null) {
            $this->PornAsrTask = new AiReviewTaskPornAsrResult();
            $this->PornAsrTask->deserialize($param["PornAsrTask"]);
        }

        if (array_key_exists("PornOcrTask",$param) and $param["PornOcrTask"] !== null) {
            $this->PornOcrTask = new AiReviewTaskPornOcrResult();
            $this->PornOcrTask->deserialize($param["PornOcrTask"]);
        }

        if (array_key_exists("PoliticalAsrTask",$param) and $param["PoliticalAsrTask"] !== null) {
            $this->PoliticalAsrTask = new AiReviewTaskPoliticalAsrResult();
            $this->PoliticalAsrTask->deserialize($param["PoliticalAsrTask"]);
        }

        if (array_key_exists("PoliticalOcrTask",$param) and $param["PoliticalOcrTask"] !== null) {
            $this->PoliticalOcrTask = new AiReviewTaskPoliticalOcrResult();
            $this->PoliticalOcrTask->deserialize($param["PoliticalOcrTask"]);
        }

        if (array_key_exists("TerrorismOcrTask",$param) and $param["TerrorismOcrTask"] !== null) {
            $this->TerrorismOcrTask = new AiReviewTaskTerrorismOcrResult();
            $this->TerrorismOcrTask->deserialize($param["TerrorismOcrTask"]);
        }

        if (array_key_exists("ProhibitedOcrTask",$param) and $param["ProhibitedOcrTask"] !== null) {
            $this->ProhibitedOcrTask = new AiReviewTaskProhibitedOcrResult();
            $this->ProhibitedOcrTask->deserialize($param["ProhibitedOcrTask"]);
        }

        if (array_key_exists("ProhibitedAsrTask",$param) and $param["ProhibitedAsrTask"] !== null) {
            $this->ProhibitedAsrTask = new AiReviewTaskProhibitedAsrResult();
            $this->ProhibitedAsrTask->deserialize($param["ProhibitedAsrTask"]);
        }
    }
}
