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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AI gateway token consumption statistics summary response result
 *
 * @method integer getTotalRequestCount() Obtain <p>Total number of requests within the query time range.</p>
 * @method void setTotalRequestCount(integer $TotalRequestCount) Set <p>Total number of requests within the query time range.</p>
 * @method integer getTotalInputTokens() Obtain <p>Total number of input tokens within the query time range (including cached tokens).</p>
 * @method void setTotalInputTokens(integer $TotalInputTokens) Set <p>Total number of input tokens within the query time range (including cached tokens).</p>
 * @method integer getTotalOutputTokens() Obtain <p>Total number of output tokens within the query time range.</p>
 * @method void setTotalOutputTokens(integer $TotalOutputTokens) Set <p>Total number of output tokens within the query time range.</p>
 * @method integer getTotalCachedReadInputTokens() Obtain <p>Total number of cached input tokens within the query time range.</p>
 * @method void setTotalCachedReadInputTokens(integer $TotalCachedReadInputTokens) Set <p>Total number of cached input tokens within the query time range.</p>
 * @method string getTotalCost() Obtain <p>Total cost within the query time range.</p>
 * @method void setTotalCost(string $TotalCost) Set <p>Total cost within the query time range.</p>
 * @method string getCurrency() Obtain <p>Currency unit of the cost.</p>
 * @method void setCurrency(string $Currency) Set <p>Currency unit of the cost.</p>
 * @method array getTopConsumers() Obtain <p>Consumer with the highest cost within the query time range.</p>
 * @method void setTopConsumers(array $TopConsumers) Set <p>Consumer with the highest cost within the query time range.</p>
 * @method integer getTotalTokens() Obtain <p>Cumulative raw total_tokens within the query time range.</p>
 * @method void setTotalTokens(integer $TotalTokens) Set <p>Cumulative raw total_tokens within the query time range.</p>
 * @method boolean getOrgAttributionIncomplete() Obtain <p>Indicates whether the organization attribution is incomplete. Returned when the gateway version is 3.9.8 or later and the ConsumerGroup dimension or ConsumerGroupId/ConsumerGroupName filter is used. Omitted for other requests. true indicates that logs with unknown group attribution exist within the time and business filter range. The check is not affected by group filter conditions and is performed even when the result is empty. Group-scoped statistics include only attributable logs.</p>
 * @method void setOrgAttributionIncomplete(boolean $OrgAttributionIncomplete) Set <p>Indicates whether the organization attribution is incomplete. Returned when the gateway version is 3.9.8 or later and the ConsumerGroup dimension or ConsumerGroupId/ConsumerGroupName filter is used. Omitted for other requests. true indicates that logs with unknown group attribution exist within the time and business filter range. The check is not affected by group filter conditions and is performed even when the result is empty. Group-scoped statistics include only attributable logs.</p>
 */
class AIGWLLMTokenUsageStatisticsResult extends AbstractModel
{
    /**
     * @var integer <p>Total number of requests within the query time range.</p>
     */
    public $TotalRequestCount;

    /**
     * @var integer <p>Total number of input tokens within the query time range (including cached tokens).</p>
     */
    public $TotalInputTokens;

    /**
     * @var integer <p>Total number of output tokens within the query time range.</p>
     */
    public $TotalOutputTokens;

    /**
     * @var integer <p>Total number of cached input tokens within the query time range.</p>
     */
    public $TotalCachedReadInputTokens;

    /**
     * @var string <p>Total cost within the query time range.</p>
     */
    public $TotalCost;

    /**
     * @var string <p>Currency unit of the cost.</p>
     */
    public $Currency;

    /**
     * @var array <p>Consumer with the highest cost within the query time range.</p>
     */
    public $TopConsumers;

    /**
     * @var integer <p>Cumulative raw total_tokens within the query time range.</p>
     */
    public $TotalTokens;

    /**
     * @var boolean <p>Indicates whether the organization attribution is incomplete. Returned when the gateway version is 3.9.8 or later and the ConsumerGroup dimension or ConsumerGroupId/ConsumerGroupName filter is used. Omitted for other requests. true indicates that logs with unknown group attribution exist within the time and business filter range. The check is not affected by group filter conditions and is performed even when the result is empty. Group-scoped statistics include only attributable logs.</p>
     */
    public $OrgAttributionIncomplete;

    /**
     * @param integer $TotalRequestCount <p>Total number of requests within the query time range.</p>
     * @param integer $TotalInputTokens <p>Total number of input tokens within the query time range (including cached tokens).</p>
     * @param integer $TotalOutputTokens <p>Total number of output tokens within the query time range.</p>
     * @param integer $TotalCachedReadInputTokens <p>Total number of cached input tokens within the query time range.</p>
     * @param string $TotalCost <p>Total cost within the query time range.</p>
     * @param string $Currency <p>Currency unit of the cost.</p>
     * @param array $TopConsumers <p>Consumer with the highest cost within the query time range.</p>
     * @param integer $TotalTokens <p>Cumulative raw total_tokens within the query time range.</p>
     * @param boolean $OrgAttributionIncomplete <p>Indicates whether the organization attribution is incomplete. Returned when the gateway version is 3.9.8 or later and the ConsumerGroup dimension or ConsumerGroupId/ConsumerGroupName filter is used. Omitted for other requests. true indicates that logs with unknown group attribution exist within the time and business filter range. The check is not affected by group filter conditions and is performed even when the result is empty. Group-scoped statistics include only attributable logs.</p>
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
        if (array_key_exists("TotalRequestCount",$param) and $param["TotalRequestCount"] !== null) {
            $this->TotalRequestCount = $param["TotalRequestCount"];
        }

        if (array_key_exists("TotalInputTokens",$param) and $param["TotalInputTokens"] !== null) {
            $this->TotalInputTokens = $param["TotalInputTokens"];
        }

        if (array_key_exists("TotalOutputTokens",$param) and $param["TotalOutputTokens"] !== null) {
            $this->TotalOutputTokens = $param["TotalOutputTokens"];
        }

        if (array_key_exists("TotalCachedReadInputTokens",$param) and $param["TotalCachedReadInputTokens"] !== null) {
            $this->TotalCachedReadInputTokens = $param["TotalCachedReadInputTokens"];
        }

        if (array_key_exists("TotalCost",$param) and $param["TotalCost"] !== null) {
            $this->TotalCost = $param["TotalCost"];
        }

        if (array_key_exists("Currency",$param) and $param["Currency"] !== null) {
            $this->Currency = $param["Currency"];
        }

        if (array_key_exists("TopConsumers",$param) and $param["TopConsumers"] !== null) {
            $this->TopConsumers = [];
            foreach ($param["TopConsumers"] as $key => $value){
                $obj = new AIGWTopConsumersItem();
                $obj->deserialize($value);
                array_push($this->TopConsumers, $obj);
            }
        }

        if (array_key_exists("TotalTokens",$param) and $param["TotalTokens"] !== null) {
            $this->TotalTokens = $param["TotalTokens"];
        }

        if (array_key_exists("OrgAttributionIncomplete",$param) and $param["OrgAttributionIncomplete"] !== null) {
            $this->OrgAttributionIncomplete = $param["OrgAttributionIncomplete"];
        }
    }
}
