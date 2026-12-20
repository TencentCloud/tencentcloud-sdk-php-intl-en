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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyRealtimeLogDeliveryTask request structure.
 *
 * @method string getZoneId() Obtain <p>Zone ID.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Zone ID.</p>
 * @method string getTaskId() Obtain <p>ID of the real-time log shipping task.</p>
 * @method void setTaskId(string $TaskId) Set <p>ID of the real-time log shipping task.</p>
 * @method string getTaskName() Obtain <p>Name of the real-time log shipping task. It can contain up to 200 characters, including digits, letters, hyphens (-), and underscores (_). If this parameter is not specified, the original configuration is retained.</p>
 * @method void setTaskName(string $TaskName) Set <p>Name of the real-time log shipping task. It can contain up to 200 characters, including digits, letters, hyphens (-), and underscores (_). If this parameter is not specified, the original configuration is retained.</p>
 * @method string getDeliveryStatus() Obtain <p>Status of the real-time log shipping task. Valid values:</p><li>enabled: enabled;</li><li>disabled: disabled.</li>If this parameter is not specified, the original configuration is retained.
 * @method void setDeliveryStatus(string $DeliveryStatus) Set <p>Status of the real-time log shipping task. Valid values:</p><li>enabled: enabled;</li><li>disabled: disabled.</li>If this parameter is not specified, the original configuration is retained.
 * @method array getEntityList() Obtain <p>List of entities (L7 domain names or L4 proxy instances) corresponding to a real-time log shipping task. Valid value examples:</p><li>L7 domain name: domain.example.com;</li><li>L4 proxy instance: sid-2s69eb5wcms7.</li>If this parameter is not specified, the original configuration is retained.<p>For valid values, see <a href="https://www.tencentcloud.com/document/api/1552/80690?from_cn_redirect=1">DescribeApplicationProxies</a></p>
 * @method void setEntityList(array $EntityList) Set <p>List of entities (L7 domain names or L4 proxy instances) corresponding to a real-time log shipping task. Valid value examples:</p><li>L7 domain name: domain.example.com;</li><li>L4 proxy instance: sid-2s69eb5wcms7.</li>If this parameter is not specified, the original configuration is retained.<p>For valid values, see <a href="https://www.tencentcloud.com/document/api/1552/80690?from_cn_redirect=1">DescribeApplicationProxies</a></p>
 * @method array getFields() Obtain <p>List of preset fields to ship. If this parameter is not specified, the original configuration is retained.</p><p>For valid values, see DescribeLogFields</p>
 * @method void setFields(array $Fields) Set <p>List of preset fields to ship. If this parameter is not specified, the original configuration is retained.</p><p>For valid values, see DescribeLogFields</p>
 * @method array getCustomFields() Obtain <p>List of custom fields to ship. You can extract specified content from HTTP request headers, response headers, cookies, and request bodies.<br>Custom field names must be unique. Custom fields can be added only for L7 access logs (LogType=l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to a quota limit. If the quota is insufficient, please [contact us](https://www.tencentcloud.com/online?from_cn_redirect=1-service?from=sales&amp;source=PRESALE).</p>
 * @method void setCustomFields(array $CustomFields) Set <p>List of custom fields to ship. You can extract specified content from HTTP request headers, response headers, cookies, and request bodies.<br>Custom field names must be unique. Custom fields can be added only for L7 access logs (LogType=l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to a quota limit. If the quota is insufficient, please [contact us](https://www.tencentcloud.com/online?from_cn_redirect=1-service?from=sales&amp;source=PRESALE).</p>
 * @method array getCustomExpressionFields() Obtain <p>List of custom expression fields to ship. You can customize the field name and value expression for log push to implement personalized real-time log content push. For details, see [Custom log field expressions](https://www.tencentcloud.com/document/product/1552/105794?from_cn_redirect=1).<br>Custom fields can be added only for L7 access logs (LogType=l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to a quota limit. If the quota is insufficient, please [contact us](https://www.tencentcloud.com/online?from_cn_redirect=1-service?from=sales&amp;source=PRESALE).<br>**Note**: If a field in CustomExpressionFields has the same name as a field in Fields or CustomFields, the value in CustomExpressionFields takes precedence.</p>
 * @method void setCustomExpressionFields(array $CustomExpressionFields) Set <p>List of custom expression fields to ship. You can customize the field name and value expression for log push to implement personalized real-time log content push. For details, see [Custom log field expressions](https://www.tencentcloud.com/document/product/1552/105794?from_cn_redirect=1).<br>Custom fields can be added only for L7 access logs (LogType=l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to a quota limit. If the quota is insufficient, please [contact us](https://www.tencentcloud.com/online?from_cn_redirect=1-service?from=sales&amp;source=PRESALE).<br>**Note**: If a field in CustomExpressionFields has the same name as a field in Fields or CustomFields, the value in CustomExpressionFields takes precedence.</p>
 * @method array getDeliveryConditions() Obtain <p>Filter criteria for log shipping. If this parameter is not specified, all logs are shipped.</p>
 * @method void setDeliveryConditions(array $DeliveryConditions) Set <p>Filter criteria for log shipping. If this parameter is not specified, all logs are shipped.</p>
 * @method integer getSample() Obtain <p>Sampling rate in per mille. Valid range: 1-1000. For example, 605 indicates a sampling rate of 60.5%. If this parameter is not specified, the original configuration is retained.</p>
 * @method void setSample(integer $Sample) Set <p>Sampling rate in per mille. Valid range: 1-1000. For example, 605 indicates a sampling rate of 60.5%. If this parameter is not specified, the original configuration is retained.</p>
 * @method LogFormat getLogFormat() Obtain <p>Output format of log shipping. For details, see <a href="https://www.tencentcloud.com/document/product/1552/110448?from_cn_redirect=1">Custom log output format</a>. If this parameter is not specified, the default format is used. The default format logic is as follows:<ul><li>When TaskType is custom_endpoint, the default format is an array of multiple JSON objects, each of which is a log;</li><li>When TaskType is s3, the default format is JSON Lines;</li></ul>In particular, when TaskType is cls or log_analysis, the value of LogFormat.FormatType can only be json, and other parameters in LogFormat will be ignored. It is recommended not to pass in LogFormat.</p>
 * @method void setLogFormat(LogFormat $LogFormat) Set <p>Output format of log shipping. For details, see <a href="https://www.tencentcloud.com/document/product/1552/110448?from_cn_redirect=1">Custom log output format</a>. If this parameter is not specified, the default format is used. The default format logic is as follows:<ul><li>When TaskType is custom_endpoint, the default format is an array of multiple JSON objects, each of which is a log;</li><li>When TaskType is s3, the default format is JSON Lines;</li></ul>In particular, when TaskType is cls or log_analysis, the value of LogFormat.FormatType can only be json, and other parameters in LogFormat will be ignored. It is recommended not to pass in LogFormat.</p>
 * @method CustomEndpoint getCustomEndpoint() Obtain <p>Configuration information of the custom HTTP service. If this parameter is not specified, the original configuration is retained.</p>
 * @method void setCustomEndpoint(CustomEndpoint $CustomEndpoint) Set <p>Configuration information of the custom HTTP service. If this parameter is not specified, the original configuration is retained.</p>
 * @method S3 getS3() Obtain <p>Configuration information of the S3-compatible object storage (compatible with the SigV4 authentication algorithm). If this parameter is not specified, the original configuration is retained.</p>
 * @method void setS3(S3 $S3) Set <p>Configuration information of the S3-compatible object storage (compatible with the SigV4 authentication algorithm). If this parameter is not specified, the original configuration is retained.</p>
 * @method AWSS3 getAWSS3() Obtain <p>Configuration information of the AWS S3 object storage. If this parameter is not specified, the original configuration is retained.</p>
 * @method void setAWSS3(AWSS3 $AWSS3) Set <p>Configuration information of the AWS S3 object storage. If this parameter is not specified, the original configuration is retained.</p>
 */
class ModifyRealtimeLogDeliveryTaskRequest extends AbstractModel
{
    /**
     * @var string <p>Zone ID.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>ID of the real-time log shipping task.</p>
     */
    public $TaskId;

    /**
     * @var string <p>Name of the real-time log shipping task. It can contain up to 200 characters, including digits, letters, hyphens (-), and underscores (_). If this parameter is not specified, the original configuration is retained.</p>
     */
    public $TaskName;

    /**
     * @var string <p>Status of the real-time log shipping task. Valid values:</p><li>enabled: enabled;</li><li>disabled: disabled.</li>If this parameter is not specified, the original configuration is retained.
     */
    public $DeliveryStatus;

    /**
     * @var array <p>List of entities (L7 domain names or L4 proxy instances) corresponding to a real-time log shipping task. Valid value examples:</p><li>L7 domain name: domain.example.com;</li><li>L4 proxy instance: sid-2s69eb5wcms7.</li>If this parameter is not specified, the original configuration is retained.<p>For valid values, see <a href="https://www.tencentcloud.com/document/api/1552/80690?from_cn_redirect=1">DescribeApplicationProxies</a></p>
     */
    public $EntityList;

    /**
     * @var array <p>List of preset fields to ship. If this parameter is not specified, the original configuration is retained.</p><p>For valid values, see DescribeLogFields</p>
     */
    public $Fields;

    /**
     * @var array <p>List of custom fields to ship. You can extract specified content from HTTP request headers, response headers, cookies, and request bodies.<br>Custom field names must be unique. Custom fields can be added only for L7 access logs (LogType=l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to a quota limit. If the quota is insufficient, please [contact us](https://www.tencentcloud.com/online?from_cn_redirect=1-service?from=sales&amp;source=PRESALE).</p>
     */
    public $CustomFields;

    /**
     * @var array <p>List of custom expression fields to ship. You can customize the field name and value expression for log push to implement personalized real-time log content push. For details, see [Custom log field expressions](https://www.tencentcloud.com/document/product/1552/105794?from_cn_redirect=1).<br>Custom fields can be added only for L7 access logs (LogType=l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to a quota limit. If the quota is insufficient, please [contact us](https://www.tencentcloud.com/online?from_cn_redirect=1-service?from=sales&amp;source=PRESALE).<br>**Note**: If a field in CustomExpressionFields has the same name as a field in Fields or CustomFields, the value in CustomExpressionFields takes precedence.</p>
     */
    public $CustomExpressionFields;

    /**
     * @var array <p>Filter criteria for log shipping. If this parameter is not specified, all logs are shipped.</p>
     */
    public $DeliveryConditions;

    /**
     * @var integer <p>Sampling rate in per mille. Valid range: 1-1000. For example, 605 indicates a sampling rate of 60.5%. If this parameter is not specified, the original configuration is retained.</p>
     */
    public $Sample;

    /**
     * @var LogFormat <p>Output format of log shipping. For details, see <a href="https://www.tencentcloud.com/document/product/1552/110448?from_cn_redirect=1">Custom log output format</a>. If this parameter is not specified, the default format is used. The default format logic is as follows:<ul><li>When TaskType is custom_endpoint, the default format is an array of multiple JSON objects, each of which is a log;</li><li>When TaskType is s3, the default format is JSON Lines;</li></ul>In particular, when TaskType is cls or log_analysis, the value of LogFormat.FormatType can only be json, and other parameters in LogFormat will be ignored. It is recommended not to pass in LogFormat.</p>
     */
    public $LogFormat;

    /**
     * @var CustomEndpoint <p>Configuration information of the custom HTTP service. If this parameter is not specified, the original configuration is retained.</p>
     */
    public $CustomEndpoint;

    /**
     * @var S3 <p>Configuration information of the S3-compatible object storage (compatible with the SigV4 authentication algorithm). If this parameter is not specified, the original configuration is retained.</p>
     */
    public $S3;

    /**
     * @var AWSS3 <p>Configuration information of the AWS S3 object storage. If this parameter is not specified, the original configuration is retained.</p>
     */
    public $AWSS3;

    /**
     * @param string $ZoneId <p>Zone ID.</p>
     * @param string $TaskId <p>ID of the real-time log shipping task.</p>
     * @param string $TaskName <p>Name of the real-time log shipping task. It can contain up to 200 characters, including digits, letters, hyphens (-), and underscores (_). If this parameter is not specified, the original configuration is retained.</p>
     * @param string $DeliveryStatus <p>Status of the real-time log shipping task. Valid values:</p><li>enabled: enabled;</li><li>disabled: disabled.</li>If this parameter is not specified, the original configuration is retained.
     * @param array $EntityList <p>List of entities (L7 domain names or L4 proxy instances) corresponding to a real-time log shipping task. Valid value examples:</p><li>L7 domain name: domain.example.com;</li><li>L4 proxy instance: sid-2s69eb5wcms7.</li>If this parameter is not specified, the original configuration is retained.<p>For valid values, see <a href="https://www.tencentcloud.com/document/api/1552/80690?from_cn_redirect=1">DescribeApplicationProxies</a></p>
     * @param array $Fields <p>List of preset fields to ship. If this parameter is not specified, the original configuration is retained.</p><p>For valid values, see DescribeLogFields</p>
     * @param array $CustomFields <p>List of custom fields to ship. You can extract specified content from HTTP request headers, response headers, cookies, and request bodies.<br>Custom field names must be unique. Custom fields can be added only for L7 access logs (LogType=l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to a quota limit. If the quota is insufficient, please [contact us](https://www.tencentcloud.com/online?from_cn_redirect=1-service?from=sales&amp;source=PRESALE).</p>
     * @param array $CustomExpressionFields <p>List of custom expression fields to ship. You can customize the field name and value expression for log push to implement personalized real-time log content push. For details, see [Custom log field expressions](https://www.tencentcloud.com/document/product/1552/105794?from_cn_redirect=1).<br>Custom fields can be added only for L7 access logs (LogType=l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to a quota limit. If the quota is insufficient, please [contact us](https://www.tencentcloud.com/online?from_cn_redirect=1-service?from=sales&amp;source=PRESALE).<br>**Note**: If a field in CustomExpressionFields has the same name as a field in Fields or CustomFields, the value in CustomExpressionFields takes precedence.</p>
     * @param array $DeliveryConditions <p>Filter criteria for log shipping. If this parameter is not specified, all logs are shipped.</p>
     * @param integer $Sample <p>Sampling rate in per mille. Valid range: 1-1000. For example, 605 indicates a sampling rate of 60.5%. If this parameter is not specified, the original configuration is retained.</p>
     * @param LogFormat $LogFormat <p>Output format of log shipping. For details, see <a href="https://www.tencentcloud.com/document/product/1552/110448?from_cn_redirect=1">Custom log output format</a>. If this parameter is not specified, the default format is used. The default format logic is as follows:<ul><li>When TaskType is custom_endpoint, the default format is an array of multiple JSON objects, each of which is a log;</li><li>When TaskType is s3, the default format is JSON Lines;</li></ul>In particular, when TaskType is cls or log_analysis, the value of LogFormat.FormatType can only be json, and other parameters in LogFormat will be ignored. It is recommended not to pass in LogFormat.</p>
     * @param CustomEndpoint $CustomEndpoint <p>Configuration information of the custom HTTP service. If this parameter is not specified, the original configuration is retained.</p>
     * @param S3 $S3 <p>Configuration information of the S3-compatible object storage (compatible with the SigV4 authentication algorithm). If this parameter is not specified, the original configuration is retained.</p>
     * @param AWSS3 $AWSS3 <p>Configuration information of the AWS S3 object storage. If this parameter is not specified, the original configuration is retained.</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("TaskName",$param) and $param["TaskName"] !== null) {
            $this->TaskName = $param["TaskName"];
        }

        if (array_key_exists("DeliveryStatus",$param) and $param["DeliveryStatus"] !== null) {
            $this->DeliveryStatus = $param["DeliveryStatus"];
        }

        if (array_key_exists("EntityList",$param) and $param["EntityList"] !== null) {
            $this->EntityList = $param["EntityList"];
        }

        if (array_key_exists("Fields",$param) and $param["Fields"] !== null) {
            $this->Fields = $param["Fields"];
        }

        if (array_key_exists("CustomFields",$param) and $param["CustomFields"] !== null) {
            $this->CustomFields = [];
            foreach ($param["CustomFields"] as $key => $value){
                $obj = new CustomField();
                $obj->deserialize($value);
                array_push($this->CustomFields, $obj);
            }
        }

        if (array_key_exists("CustomExpressionFields",$param) and $param["CustomExpressionFields"] !== null) {
            $this->CustomExpressionFields = [];
            foreach ($param["CustomExpressionFields"] as $key => $value){
                $obj = new CustomExpressionField();
                $obj->deserialize($value);
                array_push($this->CustomExpressionFields, $obj);
            }
        }

        if (array_key_exists("DeliveryConditions",$param) and $param["DeliveryConditions"] !== null) {
            $this->DeliveryConditions = [];
            foreach ($param["DeliveryConditions"] as $key => $value){
                $obj = new DeliveryCondition();
                $obj->deserialize($value);
                array_push($this->DeliveryConditions, $obj);
            }
        }

        if (array_key_exists("Sample",$param) and $param["Sample"] !== null) {
            $this->Sample = $param["Sample"];
        }

        if (array_key_exists("LogFormat",$param) and $param["LogFormat"] !== null) {
            $this->LogFormat = new LogFormat();
            $this->LogFormat->deserialize($param["LogFormat"]);
        }

        if (array_key_exists("CustomEndpoint",$param) and $param["CustomEndpoint"] !== null) {
            $this->CustomEndpoint = new CustomEndpoint();
            $this->CustomEndpoint->deserialize($param["CustomEndpoint"]);
        }

        if (array_key_exists("S3",$param) and $param["S3"] !== null) {
            $this->S3 = new S3();
            $this->S3->deserialize($param["S3"]);
        }

        if (array_key_exists("AWSS3",$param) and $param["AWSS3"] !== null) {
            $this->AWSS3 = new AWSS3();
            $this->AWSS3->deserialize($param["AWSS3"]);
        }
    }
}
