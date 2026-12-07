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
 * DescribeAppReportOverviewTrendChart request structure.
 *
 * @method string getReportId() Obtain <p>Report ID.</p><p>Valid value: mnp_data_analysis.</p>
 * @method void setReportId(string $ReportId) Set <p>Report ID.</p><p>Valid value: mnp_data_analysis.</p>
 * @method array getIndexIds() Obtain <p>IDs of the metrics to query.</p><p>Valid values:</p><ul><li>app_overview_mau: Number of monthly active users (MAU)</li><li>app_overview_mnp_num: Number of created mini programs and mini games</li><li>app_overview_online_mnp_num: Number of released mini programs and mini games</li></ul><p>You can specify only one value per request.</p>
 * @method void setIndexIds(array $IndexIds) Set <p>IDs of the metrics to query.</p><p>Valid values:</p><ul><li>app_overview_mau: Number of monthly active users (MAU)</li><li>app_overview_mnp_num: Number of created mini programs and mini games</li><li>app_overview_online_mnp_num: Number of released mini programs and mini games</li></ul><p>You can specify only one value per request.</p>
 * @method string getQueryData() Obtain <p>Data query parameters. You must Base64-encode this parameter before passing it.</p><p>Example before Base64 encoding: {&quot;MNPEngineType&quot;:100,&quot;DataType&quot;:1}</p>
 * @method void setQueryData(string $QueryData) Set <p>Data query parameters. You must Base64-encode this parameter before passing it.</p><p>Example before Base64 encoding: {&quot;MNPEngineType&quot;:100,&quot;DataType&quot;:1}</p>
 * @method array getApplicationIds() Obtain <p>Superapp ID.</p><p>You can specify only one superapp ID per request.</p>
 * @method void setApplicationIds(array $ApplicationIds) Set <p>Superapp ID.</p><p>You can specify only one superapp ID per request.</p>
 * @method string getPlatformId() Obtain <p>Platform ID.</p>
 * @method void setPlatformId(string $PlatformId) Set <p>Platform ID.</p>
 */
class DescribeAppReportOverviewTrendChartRequest extends AbstractModel
{
    /**
     * @var string <p>Report ID.</p><p>Valid value: mnp_data_analysis.</p>
     */
    public $ReportId;

    /**
     * @var array <p>IDs of the metrics to query.</p><p>Valid values:</p><ul><li>app_overview_mau: Number of monthly active users (MAU)</li><li>app_overview_mnp_num: Number of created mini programs and mini games</li><li>app_overview_online_mnp_num: Number of released mini programs and mini games</li></ul><p>You can specify only one value per request.</p>
     */
    public $IndexIds;

    /**
     * @var string <p>Data query parameters. You must Base64-encode this parameter before passing it.</p><p>Example before Base64 encoding: {&quot;MNPEngineType&quot;:100,&quot;DataType&quot;:1}</p>
     */
    public $QueryData;

    /**
     * @var array <p>Superapp ID.</p><p>You can specify only one superapp ID per request.</p>
     */
    public $ApplicationIds;

    /**
     * @var string <p>Platform ID.</p>
     */
    public $PlatformId;

    /**
     * @param string $ReportId <p>Report ID.</p><p>Valid value: mnp_data_analysis.</p>
     * @param array $IndexIds <p>IDs of the metrics to query.</p><p>Valid values:</p><ul><li>app_overview_mau: Number of monthly active users (MAU)</li><li>app_overview_mnp_num: Number of created mini programs and mini games</li><li>app_overview_online_mnp_num: Number of released mini programs and mini games</li></ul><p>You can specify only one value per request.</p>
     * @param string $QueryData <p>Data query parameters. You must Base64-encode this parameter before passing it.</p><p>Example before Base64 encoding: {&quot;MNPEngineType&quot;:100,&quot;DataType&quot;:1}</p>
     * @param array $ApplicationIds <p>Superapp ID.</p><p>You can specify only one superapp ID per request.</p>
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
