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
 * CreateAigcVideoRedrawTask request structure.
 *
 * @method integer getSubAppId() Obtain <p><b>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. For customers who activated VOD after December 25, 2023, this field must be set to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</b></p>
 * @method void setSubAppId(integer $SubAppId) Set <p><b>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. For customers who activated VOD after December 25, 2023, this field must be set to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</b></p>
 * @method AigcVideoRedrawTaskInputFileInfo getFileInfo() Obtain <p>Input video file information of the AIGC video stylization task. The input video must be shorter than 90 seconds and smaller than 2 GB.</p>
 * @method void setFileInfo(AigcVideoRedrawTaskInputFileInfo $FileInfo) Set <p>Input video file information of the AIGC video stylization task. The input video must be shorter than 90 seconds and smaller than 2 GB.</p>
 * @method AigcVideoRedrawTaskInfo getTaskInfo() Obtain <p>Parameter information of the AIGC video stylization task.</p>
 * @method void setTaskInfo(AigcVideoRedrawTaskInfo $TaskInfo) Set <p>Parameter information of the AIGC video stylization task.</p>
 * @method AigcVideoRedrawOutputConfig getOutputConfig() Obtain <p>Output media file configuration of the AIGC video stylization task.</p>
 * @method void setOutputConfig(AigcVideoRedrawOutputConfig $OutputConfig) Set <p>Output media file configuration of the AIGC video stylization task.</p>
 * @method string getSessionId() Obtain <p>Identifier for deduplication. If a request with the same identifier has been sent within the past three days, an error is returned for the current request. The maximum length is 50 characters. If this is not specified or left empty, deduplication is not performed.</p>
 * @method void setSessionId(string $SessionId) Set <p>Identifier for deduplication. If a request with the same identifier has been sent within the past three days, an error is returned for the current request. The maximum length is 50 characters. If this is not specified or left empty, deduplication is not performed.</p>
 * @method string getSessionContext() Obtain <p>Source context, used to pass through user request information. The value of this field will be returned in the audio/video remastering completion callback. Maximum length: 1,000 characters.</p>
 * @method void setSessionContext(string $SessionContext) Set <p>Source context, used to pass through user request information. The value of this field will be returned in the audio/video remastering completion callback. Maximum length: 1,000 characters.</p>
 * @method integer getTasksPriority() Obtain <p>Task priority. A larger value indicates a higher priority. The value range is -10 to 10. If not specified, the default value is 0.</p>
 * @method void setTasksPriority(integer $TasksPriority) Set <p>Task priority. A larger value indicates a higher priority. The value range is -10 to 10. If not specified, the default value is 0.</p>
 * @method string getExtInfo() Obtain <p>Reserved field for special use.</p>
 * @method void setExtInfo(string $ExtInfo) Set <p>Reserved field for special use.</p>
 */
class CreateAigcVideoRedrawTaskRequest extends AbstractModel
{
    /**
     * @var integer <p><b>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. For customers who activated VOD after December 25, 2023, this field must be set to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</b></p>
     */
    public $SubAppId;

    /**
     * @var AigcVideoRedrawTaskInputFileInfo <p>Input video file information of the AIGC video stylization task. The input video must be shorter than 90 seconds and smaller than 2 GB.</p>
     */
    public $FileInfo;

    /**
     * @var AigcVideoRedrawTaskInfo <p>Parameter information of the AIGC video stylization task.</p>
     */
    public $TaskInfo;

    /**
     * @var AigcVideoRedrawOutputConfig <p>Output media file configuration of the AIGC video stylization task.</p>
     */
    public $OutputConfig;

    /**
     * @var string <p>Identifier for deduplication. If a request with the same identifier has been sent within the past three days, an error is returned for the current request. The maximum length is 50 characters. If this is not specified or left empty, deduplication is not performed.</p>
     */
    public $SessionId;

    /**
     * @var string <p>Source context, used to pass through user request information. The value of this field will be returned in the audio/video remastering completion callback. Maximum length: 1,000 characters.</p>
     */
    public $SessionContext;

    /**
     * @var integer <p>Task priority. A larger value indicates a higher priority. The value range is -10 to 10. If not specified, the default value is 0.</p>
     */
    public $TasksPriority;

    /**
     * @var string <p>Reserved field for special use.</p>
     */
    public $ExtInfo;

    /**
     * @param integer $SubAppId <p><b>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. For customers who activated VOD after December 25, 2023, this field must be set to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</b></p>
     * @param AigcVideoRedrawTaskInputFileInfo $FileInfo <p>Input video file information of the AIGC video stylization task. The input video must be shorter than 90 seconds and smaller than 2 GB.</p>
     * @param AigcVideoRedrawTaskInfo $TaskInfo <p>Parameter information of the AIGC video stylization task.</p>
     * @param AigcVideoRedrawOutputConfig $OutputConfig <p>Output media file configuration of the AIGC video stylization task.</p>
     * @param string $SessionId <p>Identifier for deduplication. If a request with the same identifier has been sent within the past three days, an error is returned for the current request. The maximum length is 50 characters. If this is not specified or left empty, deduplication is not performed.</p>
     * @param string $SessionContext <p>Source context, used to pass through user request information. The value of this field will be returned in the audio/video remastering completion callback. Maximum length: 1,000 characters.</p>
     * @param integer $TasksPriority <p>Task priority. A larger value indicates a higher priority. The value range is -10 to 10. If not specified, the default value is 0.</p>
     * @param string $ExtInfo <p>Reserved field for special use.</p>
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
        if (array_key_exists("SubAppId",$param) and $param["SubAppId"] !== null) {
            $this->SubAppId = $param["SubAppId"];
        }

        if (array_key_exists("FileInfo",$param) and $param["FileInfo"] !== null) {
            $this->FileInfo = new AigcVideoRedrawTaskInputFileInfo();
            $this->FileInfo->deserialize($param["FileInfo"]);
        }

        if (array_key_exists("TaskInfo",$param) and $param["TaskInfo"] !== null) {
            $this->TaskInfo = new AigcVideoRedrawTaskInfo();
            $this->TaskInfo->deserialize($param["TaskInfo"]);
        }

        if (array_key_exists("OutputConfig",$param) and $param["OutputConfig"] !== null) {
            $this->OutputConfig = new AigcVideoRedrawOutputConfig();
            $this->OutputConfig->deserialize($param["OutputConfig"]);
        }

        if (array_key_exists("SessionId",$param) and $param["SessionId"] !== null) {
            $this->SessionId = $param["SessionId"];
        }

        if (array_key_exists("SessionContext",$param) and $param["SessionContext"] !== null) {
            $this->SessionContext = $param["SessionContext"];
        }

        if (array_key_exists("TasksPriority",$param) and $param["TasksPriority"] !== null) {
            $this->TasksPriority = $param["TasksPriority"];
        }

        if (array_key_exists("ExtInfo",$param) and $param["ExtInfo"] !== null) {
            $this->ExtInfo = $param["ExtInfo"];
        }
    }
}
