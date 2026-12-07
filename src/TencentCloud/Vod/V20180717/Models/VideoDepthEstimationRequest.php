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
 * VideoDepthEstimation request structure.
 *
 * @method integer getSubAppId() Obtain <p><b>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. For customers who activate VOD on or after December 25, 2023, this field must be set to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</b></p>
 * @method void setSubAppId(integer $SubAppId) Set <p><b>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. For customers who activate VOD on or after December 25, 2023, this field must be set to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</b></p>
 * @method string getUrl() Obtain Input video URL. Required. Three forms are supported and automatically identified by prefix:
vod://{FileId} — References a VOD media asset under the current account. The media asset must exist and not be in a disabled state; otherwise, a parameter error will be reported. The source file is not affected.
http(s)://... — A publicly downloadable video URL, with a maximum length of 8182 characters.
data:{mime};base64,{payload} — Base64 inline media, suitable for small-sized materials. The maximum size after decoding is 20 MB, and the mime must be a video container type (such as video/mp4 or video/quicktime).
 * @method void setUrl(string $Url) Set Input video URL. Required. Three forms are supported and automatically identified by prefix:
vod://{FileId} — References a VOD media asset under the current account. The media asset must exist and not be in a disabled state; otherwise, a parameter error will be reported. The source file is not affected.
http(s)://... — A publicly downloadable video URL, with a maximum length of 8182 characters.
data:{mime};base64,{payload} — Base64 inline media, suitable for small-sized materials. The maximum size after decoding is 20 MB, and the mime must be a video container type (such as video/mp4 or video/quicktime).
 * @method VideoDepthEstimationOutputConfig getOutputConfig() Obtain Output storage configuration. If not specified, temporary storage is used.
 * @method void setOutputConfig(VideoDepthEstimationOutputConfig $OutputConfig) Set Output storage configuration. If not specified, temporary storage is used.
 * @method string getSessionId() Obtain Deduplication identifier. If a request with the same identifier was made within the last three days, the current request will return an error. The maximum length is 50 characters. If this parameter is not specified or is an empty string, no deduplication is performed.
 * @method void setSessionId(string $SessionId) Set Deduplication identifier. If a request with the same identifier was made within the last three days, the current request will return an error. The maximum length is 50 characters. If this parameter is not specified or is an empty string, no deduplication is performed.
 * @method string getSessionContext() Obtain Source context, used to pass through user request information. The task completion callback will return the value of this field. The maximum length is 1000 characters.
 * @method void setSessionContext(string $SessionContext) Set Source context, used to pass through user request information. The task completion callback will return the value of this field. The maximum length is 1000 characters.
 * @method integer getTasksPriority() Obtain Task priority. A larger value indicates a higher priority. The value range is -10 to 10. If not specified, the default value is 0.
 * @method void setTasksPriority(integer $TasksPriority) Set Task priority. A larger value indicates a higher priority. The value range is -10 to 10. If not specified, the default value is 0.
 * @method string getExtInfo() Obtain Reserved field for special use.
 * @method void setExtInfo(string $ExtInfo) Set Reserved field for special use.
 */
class VideoDepthEstimationRequest extends AbstractModel
{
    /**
     * @var integer <p><b>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. For customers who activate VOD on or after December 25, 2023, this field must be set to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</b></p>
     */
    public $SubAppId;

    /**
     * @var string Input video URL. Required. Three forms are supported and automatically identified by prefix:
vod://{FileId} — References a VOD media asset under the current account. The media asset must exist and not be in a disabled state; otherwise, a parameter error will be reported. The source file is not affected.
http(s)://... — A publicly downloadable video URL, with a maximum length of 8182 characters.
data:{mime};base64,{payload} — Base64 inline media, suitable for small-sized materials. The maximum size after decoding is 20 MB, and the mime must be a video container type (such as video/mp4 or video/quicktime).
     */
    public $Url;

    /**
     * @var VideoDepthEstimationOutputConfig Output storage configuration. If not specified, temporary storage is used.
     */
    public $OutputConfig;

    /**
     * @var string Deduplication identifier. If a request with the same identifier was made within the last three days, the current request will return an error. The maximum length is 50 characters. If this parameter is not specified or is an empty string, no deduplication is performed.
     */
    public $SessionId;

    /**
     * @var string Source context, used to pass through user request information. The task completion callback will return the value of this field. The maximum length is 1000 characters.
     */
    public $SessionContext;

    /**
     * @var integer Task priority. A larger value indicates a higher priority. The value range is -10 to 10. If not specified, the default value is 0.
     */
    public $TasksPriority;

    /**
     * @var string Reserved field for special use.
     */
    public $ExtInfo;

    /**
     * @param integer $SubAppId <p><b>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. For customers who activate VOD on or after December 25, 2023, this field must be set to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</b></p>
     * @param string $Url Input video URL. Required. Three forms are supported and automatically identified by prefix:
vod://{FileId} — References a VOD media asset under the current account. The media asset must exist and not be in a disabled state; otherwise, a parameter error will be reported. The source file is not affected.
http(s)://... — A publicly downloadable video URL, with a maximum length of 8182 characters.
data:{mime};base64,{payload} — Base64 inline media, suitable for small-sized materials. The maximum size after decoding is 20 MB, and the mime must be a video container type (such as video/mp4 or video/quicktime).
     * @param VideoDepthEstimationOutputConfig $OutputConfig Output storage configuration. If not specified, temporary storage is used.
     * @param string $SessionId Deduplication identifier. If a request with the same identifier was made within the last three days, the current request will return an error. The maximum length is 50 characters. If this parameter is not specified or is an empty string, no deduplication is performed.
     * @param string $SessionContext Source context, used to pass through user request information. The task completion callback will return the value of this field. The maximum length is 1000 characters.
     * @param integer $TasksPriority Task priority. A larger value indicates a higher priority. The value range is -10 to 10. If not specified, the default value is 0.
     * @param string $ExtInfo Reserved field for special use.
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

        if (array_key_exists("Url",$param) and $param["Url"] !== null) {
            $this->Url = $param["Url"];
        }

        if (array_key_exists("OutputConfig",$param) and $param["OutputConfig"] !== null) {
            $this->OutputConfig = new VideoDepthEstimationOutputConfig();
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
