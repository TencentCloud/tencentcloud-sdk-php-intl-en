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
 * Intelligent recognition result.
 *
 * @method string getType() Obtain Task type. Valid values:
<li>FaceRecognition: face recognition,</li>
<li>AsrWordsRecognition: ASR keyword recognition,</li>
<li>OcrWordsRecognition: text keyword recognition,</li>
<li>AsrFullTextRecognition: ASR full-text recognition,</li>
<li>AsrTranslateRecognition: ASR translation recognition,</li>
<li>OcrFullTextRecognition: text full-text recognition,</li>
<li>HeadTailRecognition: video opening and ending recognition,</li>
<li>ObjectRecognition: object recognition.</li>
 * @method void setType(string $Type) Set Task type. Valid values:
<li>FaceRecognition: face recognition,</li>
<li>AsrWordsRecognition: ASR keyword recognition,</li>
<li>OcrWordsRecognition: text keyword recognition,</li>
<li>AsrFullTextRecognition: ASR full-text recognition,</li>
<li>AsrTranslateRecognition: ASR translation recognition,</li>
<li>OcrFullTextRecognition: text full-text recognition,</li>
<li>HeadTailRecognition: video opening and ending recognition,</li>
<li>ObjectRecognition: object recognition.</li>
 * @method AiRecognitionTaskHeadTailResult getHeadTailTask() Obtain Video opening and ending recognition result, when Type is
 Valid when Type is HeadTailRecognition.
 * @method void setHeadTailTask(AiRecognitionTaskHeadTailResult $HeadTailTask) Set Video opening and ending recognition result, when Type is
 Valid when Type is HeadTailRecognition.
 * @method AiRecognitionTaskSegmentResult getSegmentTask() Obtain Video splitting recognition result, when Type is
 Valid when Type is SegmentRecognition.
 * @method void setSegmentTask(AiRecognitionTaskSegmentResult $SegmentTask) Set Video splitting recognition result, when Type is
 Valid when Type is SegmentRecognition.
 * @method AiRecognitionTaskFaceResult getFaceTask() Obtain Face recognition result, when Type is 
 Valid when Type is FaceRecognition.
 * @method void setFaceTask(AiRecognitionTaskFaceResult $FaceTask) Set Face recognition result, when Type is 
 Valid when Type is FaceRecognition.
 * @method AiRecognitionTaskAsrWordsResult getAsrWordsTask() Obtain Speech keyword recognition result, when Type is
 Valid when Type is AsrWordsRecognition.
 * @method void setAsrWordsTask(AiRecognitionTaskAsrWordsResult $AsrWordsTask) Set Speech keyword recognition result, when Type is
 Valid when Type is AsrWordsRecognition.
 * @method AiRecognitionTaskAsrFullTextResult getAsrFullTextTask() Obtain Full speech recognition result, when Type is
 Valid when Type is AsrFullTextRecognition.
 * @method void setAsrFullTextTask(AiRecognitionTaskAsrFullTextResult $AsrFullTextTask) Set Full speech recognition result, when Type is
 Valid when Type is AsrFullTextRecognition.
 * @method AiRecognitionTaskAsrTranslateResult getAsrTranslateTask() Obtain Speech translation result, valid when Type is AsrTranslateRecognition.
 * @method void setAsrTranslateTask(AiRecognitionTaskAsrTranslateResult $AsrTranslateTask) Set Speech translation result, valid when Type is AsrTranslateRecognition.
 * @method AiRecognitionTaskOcrWordsResult getOcrWordsTask() Obtain Text keyword recognition result, when Type is
 Valid when Type is OcrWordsRecognition.
 * @method void setOcrWordsTask(AiRecognitionTaskOcrWordsResult $OcrWordsTask) Set Text keyword recognition result, when Type is
 Valid when Type is OcrWordsRecognition.
 * @method AiRecognitionTaskOcrFullTextResult getOcrFullTextTask() Obtain Full text recognition result, when Type is
 Valid when Type is OcrFullTextRecognition.
 * @method void setOcrFullTextTask(AiRecognitionTaskOcrFullTextResult $OcrFullTextTask) Set Full text recognition result, when Type is
 Valid when Type is OcrFullTextRecognition.
 * @method AiRecognitionTaskObjectResult getObjectTask() Obtain Object recognition result, when Type is
 Valid when Type is ObjectRecognition.
 * @method void setObjectTask(AiRecognitionTaskObjectResult $ObjectTask) Set Object recognition result, when Type is
 Valid when Type is ObjectRecognition.
 */
class AiRecognitionResult extends AbstractModel
{
    /**
     * @var string Task type. Valid values:
<li>FaceRecognition: face recognition,</li>
<li>AsrWordsRecognition: ASR keyword recognition,</li>
<li>OcrWordsRecognition: text keyword recognition,</li>
<li>AsrFullTextRecognition: ASR full-text recognition,</li>
<li>AsrTranslateRecognition: ASR translation recognition,</li>
<li>OcrFullTextRecognition: text full-text recognition,</li>
<li>HeadTailRecognition: video opening and ending recognition,</li>
<li>ObjectRecognition: object recognition.</li>
     */
    public $Type;

    /**
     * @var AiRecognitionTaskHeadTailResult Video opening and ending recognition result, when Type is
 Valid when Type is HeadTailRecognition.
     */
    public $HeadTailTask;

    /**
     * @var AiRecognitionTaskSegmentResult Video splitting recognition result, when Type is
 Valid when Type is SegmentRecognition.
     */
    public $SegmentTask;

    /**
     * @var AiRecognitionTaskFaceResult Face recognition result, when Type is 
 Valid when Type is FaceRecognition.
     */
    public $FaceTask;

    /**
     * @var AiRecognitionTaskAsrWordsResult Speech keyword recognition result, when Type is
 Valid when Type is AsrWordsRecognition.
     */
    public $AsrWordsTask;

    /**
     * @var AiRecognitionTaskAsrFullTextResult Full speech recognition result, when Type is
 Valid when Type is AsrFullTextRecognition.
     */
    public $AsrFullTextTask;

    /**
     * @var AiRecognitionTaskAsrTranslateResult Speech translation result, valid when Type is AsrTranslateRecognition.
     */
    public $AsrTranslateTask;

    /**
     * @var AiRecognitionTaskOcrWordsResult Text keyword recognition result, when Type is
 Valid when Type is OcrWordsRecognition.
     */
    public $OcrWordsTask;

    /**
     * @var AiRecognitionTaskOcrFullTextResult Full text recognition result, when Type is
 Valid when Type is OcrFullTextRecognition.
     */
    public $OcrFullTextTask;

    /**
     * @var AiRecognitionTaskObjectResult Object recognition result, when Type is
 Valid when Type is ObjectRecognition.
     */
    public $ObjectTask;

    /**
     * @param string $Type Task type. Valid values:
<li>FaceRecognition: face recognition,</li>
<li>AsrWordsRecognition: ASR keyword recognition,</li>
<li>OcrWordsRecognition: text keyword recognition,</li>
<li>AsrFullTextRecognition: ASR full-text recognition,</li>
<li>AsrTranslateRecognition: ASR translation recognition,</li>
<li>OcrFullTextRecognition: text full-text recognition,</li>
<li>HeadTailRecognition: video opening and ending recognition,</li>
<li>ObjectRecognition: object recognition.</li>
     * @param AiRecognitionTaskHeadTailResult $HeadTailTask Video opening and ending recognition result, when Type is
 Valid when Type is HeadTailRecognition.
     * @param AiRecognitionTaskSegmentResult $SegmentTask Video splitting recognition result, when Type is
 Valid when Type is SegmentRecognition.
     * @param AiRecognitionTaskFaceResult $FaceTask Face recognition result, when Type is 
 Valid when Type is FaceRecognition.
     * @param AiRecognitionTaskAsrWordsResult $AsrWordsTask Speech keyword recognition result, when Type is
 Valid when Type is AsrWordsRecognition.
     * @param AiRecognitionTaskAsrFullTextResult $AsrFullTextTask Full speech recognition result, when Type is
 Valid when Type is AsrFullTextRecognition.
     * @param AiRecognitionTaskAsrTranslateResult $AsrTranslateTask Speech translation result, valid when Type is AsrTranslateRecognition.
     * @param AiRecognitionTaskOcrWordsResult $OcrWordsTask Text keyword recognition result, when Type is
 Valid when Type is OcrWordsRecognition.
     * @param AiRecognitionTaskOcrFullTextResult $OcrFullTextTask Full text recognition result, when Type is
 Valid when Type is OcrFullTextRecognition.
     * @param AiRecognitionTaskObjectResult $ObjectTask Object recognition result, when Type is
 Valid when Type is ObjectRecognition.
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

        if (array_key_exists("HeadTailTask",$param) and $param["HeadTailTask"] !== null) {
            $this->HeadTailTask = new AiRecognitionTaskHeadTailResult();
            $this->HeadTailTask->deserialize($param["HeadTailTask"]);
        }

        if (array_key_exists("SegmentTask",$param) and $param["SegmentTask"] !== null) {
            $this->SegmentTask = new AiRecognitionTaskSegmentResult();
            $this->SegmentTask->deserialize($param["SegmentTask"]);
        }

        if (array_key_exists("FaceTask",$param) and $param["FaceTask"] !== null) {
            $this->FaceTask = new AiRecognitionTaskFaceResult();
            $this->FaceTask->deserialize($param["FaceTask"]);
        }

        if (array_key_exists("AsrWordsTask",$param) and $param["AsrWordsTask"] !== null) {
            $this->AsrWordsTask = new AiRecognitionTaskAsrWordsResult();
            $this->AsrWordsTask->deserialize($param["AsrWordsTask"]);
        }

        if (array_key_exists("AsrFullTextTask",$param) and $param["AsrFullTextTask"] !== null) {
            $this->AsrFullTextTask = new AiRecognitionTaskAsrFullTextResult();
            $this->AsrFullTextTask->deserialize($param["AsrFullTextTask"]);
        }

        if (array_key_exists("AsrTranslateTask",$param) and $param["AsrTranslateTask"] !== null) {
            $this->AsrTranslateTask = new AiRecognitionTaskAsrTranslateResult();
            $this->AsrTranslateTask->deserialize($param["AsrTranslateTask"]);
        }

        if (array_key_exists("OcrWordsTask",$param) and $param["OcrWordsTask"] !== null) {
            $this->OcrWordsTask = new AiRecognitionTaskOcrWordsResult();
            $this->OcrWordsTask->deserialize($param["OcrWordsTask"]);
        }

        if (array_key_exists("OcrFullTextTask",$param) and $param["OcrFullTextTask"] !== null) {
            $this->OcrFullTextTask = new AiRecognitionTaskOcrFullTextResult();
            $this->OcrFullTextTask->deserialize($param["OcrFullTextTask"]);
        }

        if (array_key_exists("ObjectTask",$param) and $param["ObjectTask"] !== null) {
            $this->ObjectTask = new AiRecognitionTaskObjectResult();
            $this->ObjectTask->deserialize($param["ObjectTask"]);
        }
    }
}
