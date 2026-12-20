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
 * CreateRealtimeLogDeliveryTask request structure.
 *
 * @method string getZoneId() Obtain <p>Site ID.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Site ID.</p>
 * @method string getArea() Obtain <p>Data delivery region. Valid values: <ul><li>mainland: within the Chinese mainland;</li><li>overseas: global (excluding the Chinese mainland).</li></ul></p>
 * @method void setArea(string $Area) Set <p>Data delivery region. Valid values: <ul><li>mainland: within the Chinese mainland;</li><li>overseas: global (excluding the Chinese mainland).</li></ul></p>
 * @method string getLogType() Obtain <p>Data delivery type. Valid values: <ul><li>l7-access-logs: L7 access logs;</li><li>application: L4 proxy logs;</li><li>function: edge function runtime logs;</li><li>web-attack: managed rule logs;</li></ul>The following log types are merged into l7-access-logs and no longer support new additions:</p><ul><li>domain: site acceleration logs;</li><li>web-rateLiming: rate limiting and CC attack defense logs;</li><li>web-rule: custom rule logs;</li><li>web-bot: Bot management logs.</li></ul>
 * @method void setLogType(string $LogType) Set <p>Data delivery type. Valid values: <ul><li>l7-access-logs: L7 access logs;</li><li>application: L4 proxy logs;</li><li>function: edge function runtime logs;</li><li>web-attack: managed rule logs;</li></ul>The following log types are merged into l7-access-logs and no longer support new additions:</p><ul><li>domain: site acceleration logs;</li><li>web-rateLiming: rate limiting and CC attack defense logs;</li><li>web-rule: custom rule logs;</li><li>web-bot: Bot management logs.</li></ul>
 * @method string getTaskName() Obtain <p>Name of the real-time log shipping task. It can contain digits, letters, hyphens (-), and underscores (_), and can contain up to 200 characters.</p>
 * @method void setTaskName(string $TaskName) Set <p>Name of the real-time log shipping task. It can contain digits, letters, hyphens (-), and underscores (_), and can contain up to 200 characters.</p>
 * @method string getTaskType() Obtain <p>Type of the real-time log shipping task. Valid values: <ul><li>cls: Push to Tencent Cloud CLS;</li><li>custom_endpoint: Push to a custom HTTP(S) endpoint;</li><li>s3: Push to an S3-compatible object storage endpoint (compatible with the SigV4 authentication algorithm). This task type is not supported when <code>LogType = web-attack</code>;</li><li>aws_s3: Push to an AWS S3 bucket endpoint, authorized through an IAM role without long-term credentials. This applies only to AWS native S3;</li><li>log_analysis: Push to EdgeOne log analysis. This is supported only when <code>LogType = l7-access-logs</code> or <code>web-attack</code>.</li></ul></p>
 * @method void setTaskType(string $TaskType) Set <p>Type of the real-time log shipping task. Valid values: <ul><li>cls: Push to Tencent Cloud CLS;</li><li>custom_endpoint: Push to a custom HTTP(S) endpoint;</li><li>s3: Push to an S3-compatible object storage endpoint (compatible with the SigV4 authentication algorithm). This task type is not supported when <code>LogType = web-attack</code>;</li><li>aws_s3: Push to an AWS S3 bucket endpoint, authorized through an IAM role without long-term credentials. This applies only to AWS native S3;</li><li>log_analysis: Push to EdgeOne log analysis. This is supported only when <code>LogType = l7-access-logs</code> or <code>web-attack</code>.</li></ul></p>
 * @method array getEntityList() Obtain <p>List of entities corresponding to the real-time log shipping task. Valid value examples: <ul><li>L7 domain name: domain.example.com</li><li>L4 proxy instance: sid-2s69eb5wcms7</li><li>Edge function instance: test-zone-2mxigizoh9l9-1257626257</li></ul></p><p>For valid values, see <a href="https://www.tencentcloud.com/document/api/1552/103413?from_cn_redirect=1">DescribeL4Proxy</a></p>
 * @method void setEntityList(array $EntityList) Set <p>List of entities corresponding to the real-time log shipping task. Valid value examples: <ul><li>L7 domain name: domain.example.com</li><li>L4 proxy instance: sid-2s69eb5wcms7</li><li>Edge function instance: test-zone-2mxigizoh9l9-1257626257</li></ul></p><p>For valid values, see <a href="https://www.tencentcloud.com/document/api/1552/103413?from_cn_redirect=1">DescribeL4Proxy</a></p>
 * @method array getFields() Obtain <p>List of preset fields to deliver. For valid values, see: <ul><li><a href="https://www.tencentcloud.com/document/product/1552/105791?from_cn_redirect=1">L7 access logs (site acceleration logs)</a></li><li><a href="https://www.tencentcloud.com/document/product/1552/105792?from_cn_redirect=1">L4 proxy logs</a></li><li><a href="https://www.tencentcloud.com/document/product/1552/115585?from_cn_redirect=1">Edge function runtime logs</a></li></ul></p><p>For valid values, see DescribeLogFields</p>
 * @method void setFields(array $Fields) Set <p>List of preset fields to deliver. For valid values, see: <ul><li><a href="https://www.tencentcloud.com/document/product/1552/105791?from_cn_redirect=1">L7 access logs (site acceleration logs)</a></li><li><a href="https://www.tencentcloud.com/document/product/1552/105792?from_cn_redirect=1">L4 proxy logs</a></li><li><a href="https://www.tencentcloud.com/document/product/1552/115585?from_cn_redirect=1">Edge function runtime logs</a></li></ul></p><p>For valid values, see DescribeLogFields</p>
 * @method array getCustomFields() Obtain <p>List of custom fields to deliver. You can extract specified content from HTTP request headers, response headers, cookies, and request bodies.<br>Custom field names cannot be duplicated. Custom fields can be added only for L7 access logs (LogType= l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to quota limits. If the quota is insufficient, [contact us](https://www.tencentcloud.com/zh/contact-us).</p>
 * @method void setCustomFields(array $CustomFields) Set <p>List of custom fields to deliver. You can extract specified content from HTTP request headers, response headers, cookies, and request bodies.<br>Custom field names cannot be duplicated. Custom fields can be added only for L7 access logs (LogType= l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to quota limits. If the quota is insufficient, [contact us](https://www.tencentcloud.com/zh/contact-us).</p>
 * @method array getCustomExpressionFields() Obtain List of custom expression fields to deliver. You can customize the log field names and value expressions to deliver personalized real-time log content. For details, see [Custom log field expressions](https://www.tencentcloud.com/document/product/1552/105794?from_cn_redirect=1).<br>Custom fields can be added only for L7 access logs (LogType= l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to quota limits. If the quota is insufficient, [contact us](https://www.tencentcloud.com/zh/contact-us).
**Note**: If a field in CustomExpressionFields has the same name as a field in Fields or CustomFields, the value in CustomExpressionFields prevails.</p>
 * @method void setCustomExpressionFields(array $CustomExpressionFields) Set List of custom expression fields to deliver. You can customize the log field names and value expressions to deliver personalized real-time log content. For details, see [Custom log field expressions](https://www.tencentcloud.com/document/product/1552/105794?from_cn_redirect=1).<br>Custom fields can be added only for L7 access logs (LogType= l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to quota limits. If the quota is insufficient, [contact us](https://www.tencentcloud.com/zh/contact-us).
**Note**: If a field in CustomExpressionFields has the same name as a field in Fields or CustomFields, the value in CustomExpressionFields prevails.</p>
 * @method array getDeliveryConditions() Obtain <p>Filter criteria for log delivery. If not specified, all logs are delivered.</p>
 * @method void setDeliveryConditions(array $DeliveryConditions) Set <p>Filter criteria for log delivery. If not specified, all logs are delivered.</p>
 * @method integer getSample() Obtain <p>Sampling ratio in per mille. Valid values: 1-1000. For example, 605 indicates a sampling ratio of 60.5%. If not specified, the sampling ratio is 100%.</p>
 * @method void setSample(integer $Sample) Set <p>Sampling ratio in per mille. Valid values: 1-1000. For example, 605 indicates a sampling ratio of 60.5%. If not specified, the sampling ratio is 100%.</p>
 * @method LogFormat getLogFormat() Obtain <p>Output format of log delivery. For details, see <a href="https://www.tencentcloud.com/document/product/1552/110448?from_cn_redirect=1">Custom log output format</a>. If not specified, the default format is used. The default format logic is as follows: <ul><li>When TaskType is custom_endpoint, the default format is an array of multiple JSON objects, each of which is a log;</li><li>When TaskType is s3 or aws_s3, the default format is JSON Lines;</li></ul>In particular, when TaskType is cls or log_analysis, the value of LogFormat.FormatType can only be json, and other parameters in LogFormat will be ignored. It is recommended not to pass LogFormat.</p>
 * @method void setLogFormat(LogFormat $LogFormat) Set <p>Output format of log delivery. For details, see <a href="https://www.tencentcloud.com/document/product/1552/110448?from_cn_redirect=1">Custom log output format</a>. If not specified, the default format is used. The default format logic is as follows: <ul><li>When TaskType is custom_endpoint, the default format is an array of multiple JSON objects, each of which is a log;</li><li>When TaskType is s3 or aws_s3, the default format is JSON Lines;</li></ul>In particular, when TaskType is cls or log_analysis, the value of LogFormat.FormatType can only be json, and other parameters in LogFormat will be ignored. It is recommended not to pass LogFormat.</p>
 * @method CLSTopic getCLS() Obtain <p>CLS configuration. This parameter is required when TaskType is cls.</p>
 * @method void setCLS(CLSTopic $CLS) Set <p>CLS configuration. This parameter is required when TaskType is cls.</p>
 * @method CustomEndpoint getCustomEndpoint() Obtain <p>Configuration of the custom HTTP service. This parameter is required when TaskType is custom_endpoint.</p>
 * @method void setCustomEndpoint(CustomEndpoint $CustomEndpoint) Set <p>Configuration of the custom HTTP service. This parameter is required when TaskType is custom_endpoint.</p>
 * @method S3 getS3() Obtain <p>Configuration of the S3-compatible object storage (compatible with the SigV4 authentication algorithm). This parameter is required when TaskType is s3.</p>
 * @method void setS3(S3 $S3) Set <p>Configuration of the S3-compatible object storage (compatible with the SigV4 authentication algorithm). This parameter is required when TaskType is s3.</p>
 * @method AWSS3 getAWSS3() Obtain <p>Configuration of the AWS S3 object storage. IAM role authorization is used, eliminating the need for long-term keys. This applies only to AWS native S3. This parameter is required when TaskType is aws_s3.</p>
 * @method void setAWSS3(AWSS3 $AWSS3) Set <p>Configuration of the AWS S3 object storage. IAM role authorization is used, eliminating the need for long-term keys. This applies only to AWS native S3. This parameter is required when TaskType is aws_s3.</p>
 * @method LogStoreDeliveryInfo getLogStoreDeliveryInfo() Obtain <p>Configuration for delivering logs to the EdgeOne log store, which serves as the data source for <a href="https://www.tencentcloud.com/document/product/1552/124661?from_cn_redirect=1">EdgeOne log analysis</a>. This parameter is required when <code>TaskType</code> = <code>edgeone_logstore</code>.<br>The specified log store can be the log store of any site under the current account for which you have permissions. Cross-site log store delivery is allowed.<br>You can query the log stores you own through <code>DescribeLogStores</code>. Only log stores with the same <code>LogType</code> + <code>Area</code> as the current delivery task can be selected as the delivery target.<br>If no log store is available, create one through the <code>CreateLogStore</code> API first.</p>
 * @method void setLogStoreDeliveryInfo(LogStoreDeliveryInfo $LogStoreDeliveryInfo) Set <p>Configuration for delivering logs to the EdgeOne log store, which serves as the data source for <a href="https://www.tencentcloud.com/document/product/1552/124661?from_cn_redirect=1">EdgeOne log analysis</a>. This parameter is required when <code>TaskType</code> = <code>edgeone_logstore</code>.<br>The specified log store can be the log store of any site under the current account for which you have permissions. Cross-site log store delivery is allowed.<br>You can query the log stores you own through <code>DescribeLogStores</code>. Only log stores with the same <code>LogType</code> + <code>Area</code> as the current delivery task can be selected as the delivery target.<br>If no log store is available, create one through the <code>CreateLogStore</code> API first.</p>
 */
class CreateRealtimeLogDeliveryTaskRequest extends AbstractModel
{
    /**
     * @var string <p>Site ID.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Data delivery region. Valid values: <ul><li>mainland: within the Chinese mainland;</li><li>overseas: global (excluding the Chinese mainland).</li></ul></p>
     */
    public $Area;

    /**
     * @var string <p>Data delivery type. Valid values: <ul><li>l7-access-logs: L7 access logs;</li><li>application: L4 proxy logs;</li><li>function: edge function runtime logs;</li><li>web-attack: managed rule logs;</li></ul>The following log types are merged into l7-access-logs and no longer support new additions:</p><ul><li>domain: site acceleration logs;</li><li>web-rateLiming: rate limiting and CC attack defense logs;</li><li>web-rule: custom rule logs;</li><li>web-bot: Bot management logs.</li></ul>
     */
    public $LogType;

    /**
     * @var string <p>Name of the real-time log shipping task. It can contain digits, letters, hyphens (-), and underscores (_), and can contain up to 200 characters.</p>
     */
    public $TaskName;

    /**
     * @var string <p>Type of the real-time log shipping task. Valid values: <ul><li>cls: Push to Tencent Cloud CLS;</li><li>custom_endpoint: Push to a custom HTTP(S) endpoint;</li><li>s3: Push to an S3-compatible object storage endpoint (compatible with the SigV4 authentication algorithm). This task type is not supported when <code>LogType = web-attack</code>;</li><li>aws_s3: Push to an AWS S3 bucket endpoint, authorized through an IAM role without long-term credentials. This applies only to AWS native S3;</li><li>log_analysis: Push to EdgeOne log analysis. This is supported only when <code>LogType = l7-access-logs</code> or <code>web-attack</code>.</li></ul></p>
     */
    public $TaskType;

    /**
     * @var array <p>List of entities corresponding to the real-time log shipping task. Valid value examples: <ul><li>L7 domain name: domain.example.com</li><li>L4 proxy instance: sid-2s69eb5wcms7</li><li>Edge function instance: test-zone-2mxigizoh9l9-1257626257</li></ul></p><p>For valid values, see <a href="https://www.tencentcloud.com/document/api/1552/103413?from_cn_redirect=1">DescribeL4Proxy</a></p>
     */
    public $EntityList;

    /**
     * @var array <p>List of preset fields to deliver. For valid values, see: <ul><li><a href="https://www.tencentcloud.com/document/product/1552/105791?from_cn_redirect=1">L7 access logs (site acceleration logs)</a></li><li><a href="https://www.tencentcloud.com/document/product/1552/105792?from_cn_redirect=1">L4 proxy logs</a></li><li><a href="https://www.tencentcloud.com/document/product/1552/115585?from_cn_redirect=1">Edge function runtime logs</a></li></ul></p><p>For valid values, see DescribeLogFields</p>
     */
    public $Fields;

    /**
     * @var array <p>List of custom fields to deliver. You can extract specified content from HTTP request headers, response headers, cookies, and request bodies.<br>Custom field names cannot be duplicated. Custom fields can be added only for L7 access logs (LogType= l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to quota limits. If the quota is insufficient, [contact us](https://www.tencentcloud.com/zh/contact-us).</p>
     */
    public $CustomFields;

    /**
     * @var array List of custom expression fields to deliver. You can customize the log field names and value expressions to deliver personalized real-time log content. For details, see [Custom log field expressions](https://www.tencentcloud.com/document/product/1552/105794?from_cn_redirect=1).<br>Custom fields can be added only for L7 access logs (LogType= l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to quota limits. If the quota is insufficient, [contact us](https://www.tencentcloud.com/zh/contact-us).
**Note**: If a field in CustomExpressionFields has the same name as a field in Fields or CustomFields, the value in CustomExpressionFields prevails.</p>
     */
    public $CustomExpressionFields;

    /**
     * @var array <p>Filter criteria for log delivery. If not specified, all logs are delivered.</p>
     */
    public $DeliveryConditions;

    /**
     * @var integer <p>Sampling ratio in per mille. Valid values: 1-1000. For example, 605 indicates a sampling ratio of 60.5%. If not specified, the sampling ratio is 100%.</p>
     */
    public $Sample;

    /**
     * @var LogFormat <p>Output format of log delivery. For details, see <a href="https://www.tencentcloud.com/document/product/1552/110448?from_cn_redirect=1">Custom log output format</a>. If not specified, the default format is used. The default format logic is as follows: <ul><li>When TaskType is custom_endpoint, the default format is an array of multiple JSON objects, each of which is a log;</li><li>When TaskType is s3 or aws_s3, the default format is JSON Lines;</li></ul>In particular, when TaskType is cls or log_analysis, the value of LogFormat.FormatType can only be json, and other parameters in LogFormat will be ignored. It is recommended not to pass LogFormat.</p>
     */
    public $LogFormat;

    /**
     * @var CLSTopic <p>CLS configuration. This parameter is required when TaskType is cls.</p>
     */
    public $CLS;

    /**
     * @var CustomEndpoint <p>Configuration of the custom HTTP service. This parameter is required when TaskType is custom_endpoint.</p>
     */
    public $CustomEndpoint;

    /**
     * @var S3 <p>Configuration of the S3-compatible object storage (compatible with the SigV4 authentication algorithm). This parameter is required when TaskType is s3.</p>
     */
    public $S3;

    /**
     * @var AWSS3 <p>Configuration of the AWS S3 object storage. IAM role authorization is used, eliminating the need for long-term keys. This applies only to AWS native S3. This parameter is required when TaskType is aws_s3.</p>
     */
    public $AWSS3;

    /**
     * @var LogStoreDeliveryInfo <p>Configuration for delivering logs to the EdgeOne log store, which serves as the data source for <a href="https://www.tencentcloud.com/document/product/1552/124661?from_cn_redirect=1">EdgeOne log analysis</a>. This parameter is required when <code>TaskType</code> = <code>edgeone_logstore</code>.<br>The specified log store can be the log store of any site under the current account for which you have permissions. Cross-site log store delivery is allowed.<br>You can query the log stores you own through <code>DescribeLogStores</code>. Only log stores with the same <code>LogType</code> + <code>Area</code> as the current delivery task can be selected as the delivery target.<br>If no log store is available, create one through the <code>CreateLogStore</code> API first.</p>
     */
    public $LogStoreDeliveryInfo;

    /**
     * @param string $ZoneId <p>Site ID.</p>
     * @param string $Area <p>Data delivery region. Valid values: <ul><li>mainland: within the Chinese mainland;</li><li>overseas: global (excluding the Chinese mainland).</li></ul></p>
     * @param string $LogType <p>Data delivery type. Valid values: <ul><li>l7-access-logs: L7 access logs;</li><li>application: L4 proxy logs;</li><li>function: edge function runtime logs;</li><li>web-attack: managed rule logs;</li></ul>The following log types are merged into l7-access-logs and no longer support new additions:</p><ul><li>domain: site acceleration logs;</li><li>web-rateLiming: rate limiting and CC attack defense logs;</li><li>web-rule: custom rule logs;</li><li>web-bot: Bot management logs.</li></ul>
     * @param string $TaskName <p>Name of the real-time log shipping task. It can contain digits, letters, hyphens (-), and underscores (_), and can contain up to 200 characters.</p>
     * @param string $TaskType <p>Type of the real-time log shipping task. Valid values: <ul><li>cls: Push to Tencent Cloud CLS;</li><li>custom_endpoint: Push to a custom HTTP(S) endpoint;</li><li>s3: Push to an S3-compatible object storage endpoint (compatible with the SigV4 authentication algorithm). This task type is not supported when <code>LogType = web-attack</code>;</li><li>aws_s3: Push to an AWS S3 bucket endpoint, authorized through an IAM role without long-term credentials. This applies only to AWS native S3;</li><li>log_analysis: Push to EdgeOne log analysis. This is supported only when <code>LogType = l7-access-logs</code> or <code>web-attack</code>.</li></ul></p>
     * @param array $EntityList <p>List of entities corresponding to the real-time log shipping task. Valid value examples: <ul><li>L7 domain name: domain.example.com</li><li>L4 proxy instance: sid-2s69eb5wcms7</li><li>Edge function instance: test-zone-2mxigizoh9l9-1257626257</li></ul></p><p>For valid values, see <a href="https://www.tencentcloud.com/document/api/1552/103413?from_cn_redirect=1">DescribeL4Proxy</a></p>
     * @param array $Fields <p>List of preset fields to deliver. For valid values, see: <ul><li><a href="https://www.tencentcloud.com/document/product/1552/105791?from_cn_redirect=1">L7 access logs (site acceleration logs)</a></li><li><a href="https://www.tencentcloud.com/document/product/1552/105792?from_cn_redirect=1">L4 proxy logs</a></li><li><a href="https://www.tencentcloud.com/document/product/1552/115585?from_cn_redirect=1">Edge function runtime logs</a></li></ul></p><p>For valid values, see DescribeLogFields</p>
     * @param array $CustomFields <p>List of custom fields to deliver. You can extract specified content from HTTP request headers, response headers, cookies, and request bodies.<br>Custom field names cannot be duplicated. Custom fields can be added only for L7 access logs (LogType= l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to quota limits. If the quota is insufficient, [contact us](https://www.tencentcloud.com/zh/contact-us).</p>
     * @param array $CustomExpressionFields List of custom expression fields to deliver. You can customize the log field names and value expressions to deliver personalized real-time log content. For details, see [Custom log field expressions](https://www.tencentcloud.com/document/product/1552/105794?from_cn_redirect=1).<br>Custom fields can be added only for L7 access logs (LogType= l7-access-logs or domain).<br>The number of custom fields that can be configured is subject to quota limits. If the quota is insufficient, [contact us](https://www.tencentcloud.com/zh/contact-us).
**Note**: If a field in CustomExpressionFields has the same name as a field in Fields or CustomFields, the value in CustomExpressionFields prevails.</p>
     * @param array $DeliveryConditions <p>Filter criteria for log delivery. If not specified, all logs are delivered.</p>
     * @param integer $Sample <p>Sampling ratio in per mille. Valid values: 1-1000. For example, 605 indicates a sampling ratio of 60.5%. If not specified, the sampling ratio is 100%.</p>
     * @param LogFormat $LogFormat <p>Output format of log delivery. For details, see <a href="https://www.tencentcloud.com/document/product/1552/110448?from_cn_redirect=1">Custom log output format</a>. If not specified, the default format is used. The default format logic is as follows: <ul><li>When TaskType is custom_endpoint, the default format is an array of multiple JSON objects, each of which is a log;</li><li>When TaskType is s3 or aws_s3, the default format is JSON Lines;</li></ul>In particular, when TaskType is cls or log_analysis, the value of LogFormat.FormatType can only be json, and other parameters in LogFormat will be ignored. It is recommended not to pass LogFormat.</p>
     * @param CLSTopic $CLS <p>CLS configuration. This parameter is required when TaskType is cls.</p>
     * @param CustomEndpoint $CustomEndpoint <p>Configuration of the custom HTTP service. This parameter is required when TaskType is custom_endpoint.</p>
     * @param S3 $S3 <p>Configuration of the S3-compatible object storage (compatible with the SigV4 authentication algorithm). This parameter is required when TaskType is s3.</p>
     * @param AWSS3 $AWSS3 <p>Configuration of the AWS S3 object storage. IAM role authorization is used, eliminating the need for long-term keys. This applies only to AWS native S3. This parameter is required when TaskType is aws_s3.</p>
     * @param LogStoreDeliveryInfo $LogStoreDeliveryInfo <p>Configuration for delivering logs to the EdgeOne log store, which serves as the data source for <a href="https://www.tencentcloud.com/document/product/1552/124661?from_cn_redirect=1">EdgeOne log analysis</a>. This parameter is required when <code>TaskType</code> = <code>edgeone_logstore</code>.<br>The specified log store can be the log store of any site under the current account for which you have permissions. Cross-site log store delivery is allowed.<br>You can query the log stores you own through <code>DescribeLogStores</code>. Only log stores with the same <code>LogType</code> + <code>Area</code> as the current delivery task can be selected as the delivery target.<br>If no log store is available, create one through the <code>CreateLogStore</code> API first.</p>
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

        if (array_key_exists("Area",$param) and $param["Area"] !== null) {
            $this->Area = $param["Area"];
        }

        if (array_key_exists("LogType",$param) and $param["LogType"] !== null) {
            $this->LogType = $param["LogType"];
        }

        if (array_key_exists("TaskName",$param) and $param["TaskName"] !== null) {
            $this->TaskName = $param["TaskName"];
        }

        if (array_key_exists("TaskType",$param) and $param["TaskType"] !== null) {
            $this->TaskType = $param["TaskType"];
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

        if (array_key_exists("CLS",$param) and $param["CLS"] !== null) {
            $this->CLS = new CLSTopic();
            $this->CLS->deserialize($param["CLS"]);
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

        if (array_key_exists("LogStoreDeliveryInfo",$param) and $param["LogStoreDeliveryInfo"] !== null) {
            $this->LogStoreDeliveryInfo = new LogStoreDeliveryInfo();
            $this->LogStoreDeliveryInfo->deserialize($param["LogStoreDeliveryInfo"]);
        }
    }
}
