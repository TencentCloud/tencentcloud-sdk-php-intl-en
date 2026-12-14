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
 * Audio/video processing task information
 *
 * @method string getTaskId() Obtain Audio/video processing task ID.
 * @method void setTaskId(string $TaskId) Set Audio/video processing task ID.
 * @method string getStatus() Obtain Task flow status. Valid values:
<li>PROCESSING: processing;</li>
<li>FINISH: completed</li>
 * @method void setStatus(string $Status) Set Task flow status. Valid values:
<li>PROCESSING: processing;</li>
<li>FINISH: completed</li>
 * @method integer getErrCode() Obtain Deprecated. Use ErrCode of each specific task instead.
 * @method void setErrCode(integer $ErrCode) Set Deprecated. Use ErrCode of each specific task instead.
 * @method string getMessage() Obtain Deprecated. Use Message of each specific task instead.
 * @method void setMessage(string $Message) Set Deprecated. Use Message of each specific task instead.
 * @method string getFileId() Obtain Media file ID
<li>If the process is initiated by [ProcessMedia](https://www.tencentcloud.com/document/product/266/33427?from_cn_redirect=1), this field indicates the FileId of [MediaInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInfo);</li>
<li>If the process is initiated by [ProcessMediaByUrl](https://www.tencentcloud.com/document/product/266/33426?from_cn_redirect=1), this field indicates the Id of [MediaInputInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInputInfo).</li>
 * @method void setFileId(string $FileId) Set Media file ID
<li>If the process is initiated by [ProcessMedia](https://www.tencentcloud.com/document/product/266/33427?from_cn_redirect=1), this field indicates the FileId of [MediaInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInfo);</li>
<li>If the process is initiated by [ProcessMediaByUrl](https://www.tencentcloud.com/document/product/266/33426?from_cn_redirect=1), this field indicates the Id of [MediaInputInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInputInfo).</li>
 * @method string getFileName() Obtain Media file name
<li>If the process is initiated by [ProcessMedia](https://www.tencentcloud.com/document/product/266/33427?from_cn_redirect=1), this field indicates the BasicInfo.Name of [MediaInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInfo);</li>
<li>If the process is initiated by [ProcessMediaByUrl](https://www.tencentcloud.com/document/product/266/33426?from_cn_redirect=1), this field indicates the Name of [MediaInputInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInputInfo).</li>
 * @method void setFileName(string $FileName) Set Media file name
<li>If the process is initiated by [ProcessMedia](https://www.tencentcloud.com/document/product/266/33427?from_cn_redirect=1), this field indicates the BasicInfo.Name of [MediaInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInfo);</li>
<li>If the process is initiated by [ProcessMediaByUrl](https://www.tencentcloud.com/document/product/266/33426?from_cn_redirect=1), this field indicates the Name of [MediaInputInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInputInfo).</li>
 * @method string getFileUrl() Obtain Media file URL
<li>If the process is initiated by [ProcessMedia](https://www.tencentcloud.com/document/product/266/33427?from_cn_redirect=1), this field indicates the BasicInfo.MediaUrl of [MediaInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInfo);</li>
<li>If the process is initiated by [ProcessMediaByUrl](https://www.tencentcloud.com/document/product/266/33426?from_cn_redirect=1), this field indicates the Url of [MediaInputInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInputInfo).</li>
 * @method void setFileUrl(string $FileUrl) Set Media file URL
<li>If the process is initiated by [ProcessMedia](https://www.tencentcloud.com/document/product/266/33427?from_cn_redirect=1), this field indicates the BasicInfo.MediaUrl of [MediaInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInfo);</li>
<li>If the process is initiated by [ProcessMediaByUrl](https://www.tencentcloud.com/document/product/266/33426?from_cn_redirect=1), this field indicates the Url of [MediaInputInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInputInfo).</li>
 * @method MediaMetaData getMetaData() Obtain Metadata of the original audio/video.
 * @method void setMetaData(MediaMetaData $MetaData) Set Metadata of the original audio/video.
 * @method array getMediaProcessResultSet() Obtain Execution status and result of the audio/video processing task.
 * @method void setMediaProcessResultSet(array $MediaProcessResultSet) Set Execution status and result of the audio/video processing task.
 * @method array getAiContentReviewResultSet() Obtain Execution status and result of the audio/video moderation task.
 * @method void setAiContentReviewResultSet(array $AiContentReviewResultSet) Set Execution status and result of the audio/video moderation task.
 * @method array getAiAnalysisResultSet() Obtain Execution status and result of the audio/video content analysis task.
 * @method void setAiAnalysisResultSet(array $AiAnalysisResultSet) Set Execution status and result of the audio/video content analysis task.
 * @method array getAiRecognitionResultSet() Obtain Execution status and result of the audio/video content recognition task.
 * @method void setAiRecognitionResultSet(array $AiRecognitionResultSet) Set Execution status and result of the audio/video content recognition task.
 * @method integer getTasksPriority() Obtain Priority of the task flow, with a value range of [-10, 10].
 * @method void setTasksPriority(integer $TasksPriority) Set Priority of the task flow, with a value range of [-10, 10].
 * @method string getTasksNotifyMode() Obtain Notification mode for task flow status changes.
<li>Finish: An event notification is sent only when the entire task flow is completed;</li>
<li>Change: An event notification is sent whenever the status of any subtask in the task flow changes;</li>
<li>None: Do not accept callbacks for this task flow.</li>
 * @method void setTasksNotifyMode(string $TasksNotifyMode) Set Notification mode for task flow status changes.
<li>Finish: An event notification is sent only when the entire task flow is completed;</li>
<li>Change: An event notification is sent whenever the status of any subtask in the task flow changes;</li>
<li>None: Do not accept callbacks for this task flow.</li>
 * @method string getSessionContext() Obtain Source context, which is used to pass through the user request information. The callback for task flow status changes will return the value of this field. The maximum length is 1,000 characters.
 * @method void setSessionContext(string $SessionContext) Set Source context, which is used to pass through the user request information. The callback for task flow status changes will return the value of this field. The maximum length is 1,000 characters.
 * @method string getSessionId() Obtain Deduplication identifier. If a request with the same identifier was made within the last seven days, this request will return an error. The maximum length is 50 characters. An empty or null value indicates that no deduplication is performed.
 * @method void setSessionId(string $SessionId) Set Deduplication identifier. If a request with the same identifier was made within the last seven days, this request will return an error. The maximum length is 50 characters. An empty or null value indicates that no deduplication is performed.
 * @method string getOperator() Obtain Operator. Valid values:
<li>System: Indicates that the task is triggered by the system.</li>
 * @method void setOperator(string $Operator) Set Operator. Valid values:
<li>System: Indicates that the task is triggered by the system.</li>
 * @method string getOperationType() Obtain Operation type. Valid values:
<li>TSC: Indicates that the top speed codec is used for intelligent bitrate reduction.</li>
 * @method void setOperationType(string $OperationType) Set Operation type. Valid values:
<li>TSC: Indicates that the top speed codec is used for intelligent bitrate reduction.</li>
 */
class ProcedureTask extends AbstractModel
{
    /**
     * @var string Audio/video processing task ID.
     */
    public $TaskId;

    /**
     * @var string Task flow status. Valid values:
<li>PROCESSING: processing;</li>
<li>FINISH: completed</li>
     */
    public $Status;

    /**
     * @var integer Deprecated. Use ErrCode of each specific task instead.
     * @deprecated
     */
    public $ErrCode;

    /**
     * @var string Deprecated. Use Message of each specific task instead.
     * @deprecated
     */
    public $Message;

    /**
     * @var string Media file ID
<li>If the process is initiated by [ProcessMedia](https://www.tencentcloud.com/document/product/266/33427?from_cn_redirect=1), this field indicates the FileId of [MediaInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInfo);</li>
<li>If the process is initiated by [ProcessMediaByUrl](https://www.tencentcloud.com/document/product/266/33426?from_cn_redirect=1), this field indicates the Id of [MediaInputInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInputInfo).</li>
     */
    public $FileId;

    /**
     * @var string Media file name
<li>If the process is initiated by [ProcessMedia](https://www.tencentcloud.com/document/product/266/33427?from_cn_redirect=1), this field indicates the BasicInfo.Name of [MediaInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInfo);</li>
<li>If the process is initiated by [ProcessMediaByUrl](https://www.tencentcloud.com/document/product/266/33426?from_cn_redirect=1), this field indicates the Name of [MediaInputInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInputInfo).</li>
     */
    public $FileName;

    /**
     * @var string Media file URL
<li>If the process is initiated by [ProcessMedia](https://www.tencentcloud.com/document/product/266/33427?from_cn_redirect=1), this field indicates the BasicInfo.MediaUrl of [MediaInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInfo);</li>
<li>If the process is initiated by [ProcessMediaByUrl](https://www.tencentcloud.com/document/product/266/33426?from_cn_redirect=1), this field indicates the Url of [MediaInputInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInputInfo).</li>
     */
    public $FileUrl;

    /**
     * @var MediaMetaData Metadata of the original audio/video.
     */
    public $MetaData;

    /**
     * @var array Execution status and result of the audio/video processing task.
     */
    public $MediaProcessResultSet;

    /**
     * @var array Execution status and result of the audio/video moderation task.
     */
    public $AiContentReviewResultSet;

    /**
     * @var array Execution status and result of the audio/video content analysis task.
     */
    public $AiAnalysisResultSet;

    /**
     * @var array Execution status and result of the audio/video content recognition task.
     */
    public $AiRecognitionResultSet;

    /**
     * @var integer Priority of the task flow, with a value range of [-10, 10].
     */
    public $TasksPriority;

    /**
     * @var string Notification mode for task flow status changes.
<li>Finish: An event notification is sent only when the entire task flow is completed;</li>
<li>Change: An event notification is sent whenever the status of any subtask in the task flow changes;</li>
<li>None: Do not accept callbacks for this task flow.</li>
     */
    public $TasksNotifyMode;

    /**
     * @var string Source context, which is used to pass through the user request information. The callback for task flow status changes will return the value of this field. The maximum length is 1,000 characters.
     */
    public $SessionContext;

    /**
     * @var string Deduplication identifier. If a request with the same identifier was made within the last seven days, this request will return an error. The maximum length is 50 characters. An empty or null value indicates that no deduplication is performed.
     */
    public $SessionId;

    /**
     * @var string Operator. Valid values:
<li>System: Indicates that the task is triggered by the system.</li>
     */
    public $Operator;

    /**
     * @var string Operation type. Valid values:
<li>TSC: Indicates that the top speed codec is used for intelligent bitrate reduction.</li>
     */
    public $OperationType;

    /**
     * @param string $TaskId Audio/video processing task ID.
     * @param string $Status Task flow status. Valid values:
<li>PROCESSING: processing;</li>
<li>FINISH: completed</li>
     * @param integer $ErrCode Deprecated. Use ErrCode of each specific task instead.
     * @param string $Message Deprecated. Use Message of each specific task instead.
     * @param string $FileId Media file ID
<li>If the process is initiated by [ProcessMedia](https://www.tencentcloud.com/document/product/266/33427?from_cn_redirect=1), this field indicates the FileId of [MediaInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInfo);</li>
<li>If the process is initiated by [ProcessMediaByUrl](https://www.tencentcloud.com/document/product/266/33426?from_cn_redirect=1), this field indicates the Id of [MediaInputInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInputInfo).</li>
     * @param string $FileName Media file name
<li>If the process is initiated by [ProcessMedia](https://www.tencentcloud.com/document/product/266/33427?from_cn_redirect=1), this field indicates the BasicInfo.Name of [MediaInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInfo);</li>
<li>If the process is initiated by [ProcessMediaByUrl](https://www.tencentcloud.com/document/product/266/33426?from_cn_redirect=1), this field indicates the Name of [MediaInputInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInputInfo).</li>
     * @param string $FileUrl Media file URL
<li>If the process is initiated by [ProcessMedia](https://www.tencentcloud.com/document/product/266/33427?from_cn_redirect=1), this field indicates the BasicInfo.MediaUrl of [MediaInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInfo);</li>
<li>If the process is initiated by [ProcessMediaByUrl](https://www.tencentcloud.com/document/product/266/33426?from_cn_redirect=1), this field indicates the Url of [MediaInputInfo](https://www.tencentcloud.com/document/product/266/31773?from_cn_redirect=1#MediaInputInfo).</li>
     * @param MediaMetaData $MetaData Metadata of the original audio/video.
     * @param array $MediaProcessResultSet Execution status and result of the audio/video processing task.
     * @param array $AiContentReviewResultSet Execution status and result of the audio/video moderation task.
     * @param array $AiAnalysisResultSet Execution status and result of the audio/video content analysis task.
     * @param array $AiRecognitionResultSet Execution status and result of the audio/video content recognition task.
     * @param integer $TasksPriority Priority of the task flow, with a value range of [-10, 10].
     * @param string $TasksNotifyMode Notification mode for task flow status changes.
<li>Finish: An event notification is sent only when the entire task flow is completed;</li>
<li>Change: An event notification is sent whenever the status of any subtask in the task flow changes;</li>
<li>None: Do not accept callbacks for this task flow.</li>
     * @param string $SessionContext Source context, which is used to pass through the user request information. The callback for task flow status changes will return the value of this field. The maximum length is 1,000 characters.
     * @param string $SessionId Deduplication identifier. If a request with the same identifier was made within the last seven days, this request will return an error. The maximum length is 50 characters. An empty or null value indicates that no deduplication is performed.
     * @param string $Operator Operator. Valid values:
<li>System: Indicates that the task is triggered by the system.</li>
     * @param string $OperationType Operation type. Valid values:
<li>TSC: Indicates that the top speed codec is used for intelligent bitrate reduction.</li>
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

        if (array_key_exists("FileId",$param) and $param["FileId"] !== null) {
            $this->FileId = $param["FileId"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }

        if (array_key_exists("FileUrl",$param) and $param["FileUrl"] !== null) {
            $this->FileUrl = $param["FileUrl"];
        }

        if (array_key_exists("MetaData",$param) and $param["MetaData"] !== null) {
            $this->MetaData = new MediaMetaData();
            $this->MetaData->deserialize($param["MetaData"]);
        }

        if (array_key_exists("MediaProcessResultSet",$param) and $param["MediaProcessResultSet"] !== null) {
            $this->MediaProcessResultSet = [];
            foreach ($param["MediaProcessResultSet"] as $key => $value){
                $obj = new MediaProcessTaskResult();
                $obj->deserialize($value);
                array_push($this->MediaProcessResultSet, $obj);
            }
        }

        if (array_key_exists("AiContentReviewResultSet",$param) and $param["AiContentReviewResultSet"] !== null) {
            $this->AiContentReviewResultSet = [];
            foreach ($param["AiContentReviewResultSet"] as $key => $value){
                $obj = new AiContentReviewResult();
                $obj->deserialize($value);
                array_push($this->AiContentReviewResultSet, $obj);
            }
        }

        if (array_key_exists("AiAnalysisResultSet",$param) and $param["AiAnalysisResultSet"] !== null) {
            $this->AiAnalysisResultSet = [];
            foreach ($param["AiAnalysisResultSet"] as $key => $value){
                $obj = new AiAnalysisResult();
                $obj->deserialize($value);
                array_push($this->AiAnalysisResultSet, $obj);
            }
        }

        if (array_key_exists("AiRecognitionResultSet",$param) and $param["AiRecognitionResultSet"] !== null) {
            $this->AiRecognitionResultSet = [];
            foreach ($param["AiRecognitionResultSet"] as $key => $value){
                $obj = new AiRecognitionResult();
                $obj->deserialize($value);
                array_push($this->AiRecognitionResultSet, $obj);
            }
        }

        if (array_key_exists("TasksPriority",$param) and $param["TasksPriority"] !== null) {
            $this->TasksPriority = $param["TasksPriority"];
        }

        if (array_key_exists("TasksNotifyMode",$param) and $param["TasksNotifyMode"] !== null) {
            $this->TasksNotifyMode = $param["TasksNotifyMode"];
        }

        if (array_key_exists("SessionContext",$param) and $param["SessionContext"] !== null) {
            $this->SessionContext = $param["SessionContext"];
        }

        if (array_key_exists("SessionId",$param) and $param["SessionId"] !== null) {
            $this->SessionId = $param["SessionId"];
        }

        if (array_key_exists("Operator",$param) and $param["Operator"] !== null) {
            $this->Operator = $param["Operator"];
        }

        if (array_key_exists("OperationType",$param) and $param["OperationType"] !== null) {
            $this->OperationType = $param["OperationType"];
        }
    }
}
