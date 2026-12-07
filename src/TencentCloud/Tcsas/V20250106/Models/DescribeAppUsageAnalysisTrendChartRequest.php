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
namespace TencentCloud\Tcsas\V20250106\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAppUsageAnalysisTrendChart request structure.
 *
 * @method string getReportId() Obtain <p>Report ID.</p><p>Set this parameter to mnp_data_analysis.</p>
 * @method void setReportId(string $ReportId) Set <p>Report ID.</p><p>Set this parameter to mnp_data_analysis.</p>
 * @method array getIndexIds() Obtain <p>IDs of the metrics to query.</p><p>Valid values:</p><ul><li>app_active_device_num_v2: Number of active devices</li><li>app_new_device_num_v2: Number of new devices</li><li>app_open_num: Number of mini program and mini game launches</li><li>app_avg_user_visit_duration: Average usage duration per user</li></ul><p>You can specify only one metric ID per request.</p>
 * @method void setIndexIds(array $IndexIds) Set <p>IDs of the metrics to query.</p><p>Valid values:</p><ul><li>app_active_device_num_v2: Number of active devices</li><li>app_new_device_num_v2: Number of new devices</li><li>app_open_num: Number of mini program and mini game launches</li><li>app_avg_user_visit_duration: Average usage duration per user</li></ul><p>You can specify only one metric ID per request.</p>
 * @method string getQueryData() Obtain <p>Query conditions. Convert the query conditions from JSON format to a Base64-encoded string before you pass them in.</p><p>Example of the query conditions before Base64 encoding: {&quot;BeginDate&quot;:&quot;20261027&quot;,&quot;EndDate&quot;:&quot;20261102&quot;,&quot;MNPEngineType&quot;:100,&quot;DataType&quot;:1}</p>
 * @method void setQueryData(string $QueryData) Set <p>Query conditions. Convert the query conditions from JSON format to a Base64-encoded string before you pass them in.</p><p>Example of the query conditions before Base64 encoding: {&quot;BeginDate&quot;:&quot;20261027&quot;,&quot;EndDate&quot;:&quot;20261102&quot;,&quot;MNPEngineType&quot;:100,&quot;DataType&quot;:1}</p>
 * @method array getApplicationIds() Obtain <p>Superapp IDs.</p><p>You can specify only one superapp ID per request.</p>
 * @method void setApplicationIds(array $ApplicationIds) Set <p>Superapp IDs.</p><p>You can specify only one superapp ID per request.</p>
 * @method string getPlatformId() Obtain <p>Platform ID.</p>
 * @method void setPlatformId(string $PlatformId) Set <p>Platform ID.</p>
 */
class DescribeAppUsageAnalysisTrendChartRequest extends AbstractModel
{
    /**
     * @var string <p>Report ID.</p><p>Set this parameter to mnp_data_analysis.</p>
     */
    public $ReportId;

    /**
     * @var array <p>IDs of the metrics to query.</p><p>Valid values:</p><ul><li>app_active_device_num_v2: Number of active devices</li><li>app_new_device_num_v2: Number of new devices</li><li>app_open_num: Number of mini program and mini game launches</li><li>app_avg_user_visit_duration: Average usage duration per user</li></ul><p>You can specify only one metric ID per request.</p>
     */
    public $IndexIds;

    /**
     * @var string <p>Query conditions. Convert the query conditions from JSON format to a Base64-encoded string before you pass them in.</p><p>Example of the query conditions before Base64 encoding: {&quot;BeginDate&quot;:&quot;20261027&quot;,&quot;EndDate&quot;:&quot;20261102&quot;,&quot;MNPEngineType&quot;:100,&quot;DataType&quot;:1}</p>
     */
    public $QueryData;

    /**
     * @var array <p>Superapp IDs.</p><p>You can specify only one superapp ID per request.</p>
     */
    public $ApplicationIds;

    /**
     * @var string <p>Platform ID.</p>
     */
    public $PlatformId;

    /**
     * @param string $ReportId <p>Report ID.</p><p>Set this parameter to mnp_data_analysis.</p>
     * @param array $IndexIds <p>IDs of the metrics to query.</p><p>Valid values:</p><ul><li>app_active_device_num_v2: Number of active devices</li><li>app_new_device_num_v2: Number of new devices</li><li>app_open_num: Number of mini program and mini game launches</li><li>app_avg_user_visit_duration: Average usage duration per user</li></ul><p>You can specify only one metric ID per request.</p>
     * @param string $QueryData <p>Query conditions. Convert the query conditions from JSON format to a Base64-encoded string before you pass them in.</p><p>Example of the query conditions before Base64 encoding: {&quot;BeginDate&quot;:&quot;20261027&quot;,&quot;EndDate&quot;:&quot;20261102&quot;,&quot;MNPEngineType&quot;:100,&quot;DataType&quot;:1}</p>
     * @param array $ApplicationIds <p>Superapp IDs.</p><p>You can specify only one superapp ID per request.</p>
     * @param string $PlatformId <p>Platform ID.</p>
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
        if (array_key_exists("ReportId",$param) and $param["ReportId"] !== null) {
            $this->ReportId = $param["ReportId"];
        }

        if (array_key_exists("IndexIds",$param) and $param["IndexIds"] !== null) {
            $this->IndexIds = $param["IndexIds"];
        }

        if (array_key_exists("QueryData",$param) and $param["QueryData"] !== null) {
            $this->QueryData = $param["QueryData"];
        }

        if (array_key_exists("ApplicationIds",$param) and $param["ApplicationIds"] !== null) {
            $this->ApplicationIds = $param["ApplicationIds"];
        }

        if (array_key_exists("PlatformId",$param) and $param["PlatformId"] !== null) {
            $this->PlatformId = $param["PlatformId"];
        }
    }
}
