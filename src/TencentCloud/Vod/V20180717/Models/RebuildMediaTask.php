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
 * Audio/video quality remastering task
 *
 * @method string getTaskId() Obtain Task ID.
 * @method void setTaskId(string $TaskId) Set Task ID.
 * @method string getStatus() Obtain Task flow status. Valid values:
<li>PROCESSING: processing</li>
<li>FINISH: completed</li>
 * @method void setStatus(string $Status) Set Task flow status. Valid values:
<li>PROCESSING: processing</li>
<li>FINISH: completed</li>
 * @method integer getErrCode() Obtain Error code. 0 indicates success, and other values indicate failure:
<li>40000: Invalid input parameter. Check the input parameter.</li>
<li>60000: Source file error (for example, video data is corrupted). Check whether the source file is normal.</li>
<li>70000: Internal service error. Retry is recommended.</li>
 * @method void setErrCode(integer $ErrCode) Set Error code. 0 indicates success, and other values indicate failure:
<li>40000: Invalid input parameter. Check the input parameter.</li>
<li>60000: Source file error (for example, video data is corrupted). Check whether the source file is normal.</li>
<li>70000: Internal service error. Retry is recommended.</li>
 * @method string getMessage() Obtain Error message.
 * @method void setMessage(string $Message) Set Error message.
 * @method string getErrCodeExt() Obtain Error code. An empty string indicates success, and other values indicate failure. For valid values, see [Video processing error codes](https://www.tencentcloud.com/document/product/266/50368?from_cn_redirect=1#.E8.A7.86.E9.A2.91.E5.A4.84.E7.90.86.E7.B1.BB.E9.94.99.E8.AF.AF.E7.A0.81).
 * @method void setErrCodeExt(string $ErrCodeExt) Set Error code. An empty string indicates success, and other values indicate failure. For valid values, see [Video processing error codes](https://www.tencentcloud.com/document/product/266/50368?from_cn_redirect=1#.E8.A7.86.E9.A2.91.E5.A4.84.E7.90.86.E7.B1.BB.E9.94.99.E8.AF.AF.E7.A0.81).
 * @method integer getProgress() Obtain Progress of the audio/video remastering task. Value range: [0-100].
 * @method void setProgress(integer $Progress) Set Progress of the audio/video remastering task. Value range: [0-100].
 * @method RebuildMediaTaskInput getInput() Obtain Input of the audio/video remastering task.
 * @method void setInput(RebuildMediaTaskInput $Input) Set Input of the audio/video remastering task.
 * @method RebuildMediaTaskOutput getOutput() Obtain Output of the audio/video remastering task.
 * @method void setOutput(RebuildMediaTaskOutput $Output) Set Output of the audio/video remastering task.
 * @method MediaMetaData getMetaData() Obtain Metadata of the output video of audio/video remastering.
 * @method void setMetaData(MediaMetaData $MetaData) Set Metadata of the output video of audio/video remastering.
 * @method string getSessionId() Obtain Deduplication identifier. If a request with the same identifier was made within the last 7 days, the current request will return an error. The maximum length is 50 characters. An empty string or no value indicates that deduplication is not performed.
 * @method void setSessionId(string $SessionId) Set Deduplication identifier. If a request with the same identifier was made within the last 7 days, the current request will return an error. The maximum length is 50 characters. An empty string or no value indicates that deduplication is not performed.
 * @method string getSessionContext() Obtain Source context, which is used to pass through the user request information. The callback for task flow status changes will return the value of this field. The maximum length is 1,000 characters.
 * @method void setSessionContext(string $SessionContext) Set Source context, which is used to pass through the user request information. The callback for task flow status changes will return the value of this field. The maximum length is 1,000 characters.
 */
class RebuildMediaTask extends AbstractModel
{
    /**
     * @var string Task ID.
     */
    public $TaskId;

    /**
     * @var string Task flow status. Valid values:
<li>PROCESSING: processing</li>
<li>FINISH: completed</li>
     */
    public $Status;

    /**
     * @var integer Error code. 0 indicates success, and other values indicate failure:
<li>40000: Invalid input parameter. Check the input parameter.</li>
<li>60000: Source file error (for example, video data is corrupted). Check whether the source file is normal.</li>
<li>70000: Internal service error. Retry is recommended.</li>
     */
    public $ErrCode;

    /**
     * @var string Error message.
     */
    public $Message;

    /**
     * @var string Error code. An empty string indicates success, and other values indicate failure. For valid values, see [Video processing error codes](https://www.tencentcloud.com/document/product/266/50368?from_cn_redirect=1#.E8.A7.86.E9.A2.91.E5.A4.84.E7.90.86.E7.B1.BB.E9.94.99.E8.AF.AF.E7.A0.81).
     */
    public $ErrCodeExt;

    /**
     * @var integer Progress of the audio/video remastering task. Value range: [0-100].
     */
    public $Progress;

    /**
     * @var RebuildMediaTaskInput Input of the audio/video remastering task.
     */
    public $Input;

    /**
     * @var RebuildMediaTaskOutput Output of the audio/video remastering task.
     */
    public $Output;

    /**
     * @var MediaMetaData Metadata of the output video of audio/video remastering.
     */
    public $MetaData;

    /**
     * @var string Deduplication identifier. If a request with the same identifier was made within the last 7 days, the current request will return an error. The maximum length is 50 characters. An empty string or no value indicates that deduplication is not performed.
     */
    public $SessionId;

    /**
     * @var string Source context, which is used to pass through the user request information. The callback for task flow status changes will return the value of this field. The maximum length is 1,000 characters.
     */
    public $SessionContext;

    /**
     * @param string $TaskId Task ID.
     * @param string $Status Task flow status. Valid values:
<li>PROCESSING: processing</li>
<li>FINISH: completed</li>
     * @param integer $ErrCode Error code. 0 indicates success, and other values indicate failure:
<li>40000: Invalid input parameter. Check the input parameter.</li>
<li>60000: Source file error (for example, video data is corrupted). Check whether the source file is normal.</li>
<li>70000: Internal service error. Retry is recommended.</li>
     * @param string $Message Error message.
     * @param string $ErrCodeExt Error code. An empty string indicates success, and other values indicate failure. For valid values, see [Video processing error codes](https://www.tencentcloud.com/document/product/266/50368?from_cn_redirect=1#.E8.A7.86.E9.A2.91.E5.A4.84.E7.90.86.E7.B1.BB.E9.94.99.E8.AF.AF.E7.A0.81).
     * @param integer $Progress Progress of the audio/video remastering task. Value range: [0-100].
     * @param RebuildMediaTaskInput $Input Input of the audio/video remastering task.
     * @param RebuildMediaTaskOutput $Output Output of the audio/video remastering task.
     * @param MediaMetaData $MetaData Metadata of the output video of audio/video remastering.
     * @param string $SessionId Deduplication identifier. If a request with the same identifier was made within the last 7 days, the current request will return an error. The maximum length is 50 characters. An empty string or no value indicates that deduplication is not performed.
     * @param string $SessionContext Source context, which is used to pass through the user request information. The callback for task flow status changes will return the value of this field. The maximum length is 1,000 characters.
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
        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ErrCode",$param) and $param["ErrCode"] !== null) {
            $this->ErrCode = $param["ErrCode"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("ErrCodeExt",$param) and $param["ErrCodeExt"] !== null) {
            $this->ErrCodeExt = $param["ErrCodeExt"];
        }

        if (array_key_exists("Progress",$param) and $param["Progress"] !== null) {
            $this->Progress = $param["Progress"];
        }

        if (array_key_exists("Input",$param) and $param["Input"] !== null) {
            $this->Input = new RebuildMediaTaskInput();
            $this->Input->deserialize($param["Input"]);
        }

        if (array_key_exists("Output",$param) and $param["Output"] !== null) {
            $this->Output = new RebuildMediaTaskOutput();
            $this->Output->deserialize($param["Output"]);
        }

        if (array_key_exists("MetaData",$param) and $param["MetaData"] !== null) {
            $this->MetaData = new MediaMetaData();
            $this->MetaData->deserialize($param["MetaData"]);
        }

        if (array_key_exists("SessionId",$param) and $param["SessionId"] !== null) {
            $this->SessionId = $param["SessionId"];
        }

        if (array_key_exists("SessionContext",$param) and $param["SessionContext"] !== null) {
            $this->SessionContext = $param["SessionContext"];
        }
    }
}
