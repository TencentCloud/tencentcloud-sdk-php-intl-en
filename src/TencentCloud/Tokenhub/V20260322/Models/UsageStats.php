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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Statistics aggregated value within a time period. The actual return value is based on `MetricKeys`. See the top-level `MetricKeys` field in the response.
 *
 * @method integer getTotalToken() Obtain <p>[tokens / apikey_usage family] Total tokens within a time period.</p>
 * @method void setTotalToken(integer $TotalToken) Set <p>[tokens / apikey_usage family] Total tokens within a time period.</p>
 * @method integer getInputTotalToken() Obtain <p>[tokens / apikey_usage family] Total input tokens within a time period.</p>
 * @method void setInputTotalToken(integer $InputTotalToken) Set <p>[tokens / apikey_usage family] Total input tokens within a time period.</p>
 * @method integer getOutputTotalToken() Obtain <p>[tokens / apikey_usage family] Total output tokens within a time period.</p>
 * @method void setOutputTotalToken(integer $OutputTotalToken) Set <p>[tokens / apikey_usage family] Total output tokens within a time period.</p>
 * @method integer getCacheTotalToken() Obtain <p>[tokens / apikey_usage family] Cumulative read cache tokens within a time period (cache hit part). Note: CacheTotalToken is a subset of InputTotalToken (included).</p>
 * @method void setCacheTotalToken(integer $CacheTotalToken) Set <p>[tokens / apikey_usage family] Cumulative read cache tokens within a time period (cache hit part). Note: CacheTotalToken is a subset of InputTotalToken (included).</p>
 * @method integer getSearchRequestCount() Obtain <p>Cumulative online search requests within a time period [search family]</p>
 * @method void setSearchRequestCount(integer $SearchRequestCount) Set <p>Cumulative online search requests within a time period [search family]</p>
 * @method integer getSearchCount() Obtain <p>Cumulative search engine call count within a time period</p>
 * @method void setSearchCount(integer $SearchCount) Set <p>Cumulative search engine call count within a time period</p>
 * @method integer getRequestCount() Obtain <p>Cumulative request count within a time period [apikey_usage family]</p>
 * @method void setRequestCount(integer $RequestCount) Set <p>Cumulative request count within a time period [apikey_usage family]</p>
 * @method integer getRequestFailCount() Obtain <p>Cumulative failed requests within a time period [apikey_usage family]</p>
 * @method void setRequestFailCount(integer $RequestFailCount) Set <p>Cumulative failed requests within a time period [apikey_usage family]</p>
 */
class UsageStats extends AbstractModel
{
    /**
     * @var integer <p>[tokens / apikey_usage family] Total tokens within a time period.</p>
     */
    public $TotalToken;

    /**
     * @var integer <p>[tokens / apikey_usage family] Total input tokens within a time period.</p>
     */
    public $InputTotalToken;

    /**
     * @var integer <p>[tokens / apikey_usage family] Total output tokens within a time period.</p>
     */
    public $OutputTotalToken;

    /**
     * @var integer <p>[tokens / apikey_usage family] Cumulative read cache tokens within a time period (cache hit part). Note: CacheTotalToken is a subset of InputTotalToken (included).</p>
     */
    public $CacheTotalToken;

    /**
     * @var integer <p>Cumulative online search requests within a time period [search family]</p>
     */
    public $SearchRequestCount;

    /**
     * @var integer <p>Cumulative search engine call count within a time period</p>
     */
    public $SearchCount;

    /**
     * @var integer <p>Cumulative request count within a time period [apikey_usage family]</p>
     */
    public $RequestCount;

    /**
     * @var integer <p>Cumulative failed requests within a time period [apikey_usage family]</p>
     */
    public $RequestFailCount;

    /**
     * @param integer $TotalToken <p>[tokens / apikey_usage family] Total tokens within a time period.</p>
     * @param integer $InputTotalToken <p>[tokens / apikey_usage family] Total input tokens within a time period.</p>
     * @param integer $OutputTotalToken <p>[tokens / apikey_usage family] Total output tokens within a time period.</p>
     * @param integer $CacheTotalToken <p>[tokens / apikey_usage family] Cumulative read cache tokens within a time period (cache hit part). Note: CacheTotalToken is a subset of InputTotalToken (included).</p>
     * @param integer $SearchRequestCount <p>Cumulative online search requests within a time period [search family]</p>
     * @param integer $SearchCount <p>Cumulative search engine call count within a time period</p>
     * @param integer $RequestCount <p>Cumulative request count within a time period [apikey_usage family]</p>
     * @param integer $RequestFailCount <p>Cumulative failed requests within a time period [apikey_usage family]</p>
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
        if (array_key_exists("TotalToken",$param) and $param["TotalToken"] !== null) {
            $this->TotalToken = $param["TotalToken"];
        }

        if (array_key_exists("InputTotalToken",$param) and $param["InputTotalToken"] !== null) {
            $this->InputTotalToken = $param["InputTotalToken"];
        }

        if (array_key_exists("OutputTotalToken",$param) and $param["OutputTotalToken"] !== null) {
            $this->OutputTotalToken = $param["OutputTotalToken"];
        }

        if (array_key_exists("CacheTotalToken",$param) and $param["CacheTotalToken"] !== null) {
            $this->CacheTotalToken = $param["CacheTotalToken"];
        }

        if (array_key_exists("SearchRequestCount",$param) and $param["SearchRequestCount"] !== null) {
            $this->SearchRequestCount = $param["SearchRequestCount"];
        }

        if (array_key_exists("SearchCount",$param) and $param["SearchCount"] !== null) {
            $this->SearchCount = $param["SearchCount"];
        }

        if (array_key_exists("RequestCount",$param) and $param["RequestCount"] !== null) {
            $this->RequestCount = $param["RequestCount"];
        }

        if (array_key_exists("RequestFailCount",$param) and $param["RequestFailCount"] !== null) {
            $this->RequestFailCount = $param["RequestFailCount"];
        }
    }
}
