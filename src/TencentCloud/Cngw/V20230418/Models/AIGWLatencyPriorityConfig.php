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
 * Latency-first routing configuration
 *
 * @method array getRules() Obtain <p>List of route rules.</p>
 * @method void setRules(array $Rules) Set <p>List of route rules.</p>
 * @method string getLatencyMetric() Obtain <p>Latency metrics.</p><p>Enumeration values:</p><ul><li>LLMLatency: LLM latency</li><li>NetworkLatency: network latency</li></ul>
 * @method void setLatencyMetric(string $LatencyMetric) Set <p>Latency metrics.</p><p>Enumeration values:</p><ul><li>LLMLatency: LLM latency</li><li>NetworkLatency: network latency</li></ul>
 * @method string getRouteMode() Obtain <p>Routing policy.</p><p>Valid values:</p><ul><li>FastMode: fast mode</li><li>BalanceMode: balanced mode</li></ul>
 * @method void setRouteMode(string $RouteMode) Set <p>Routing policy.</p><p>Valid values:</p><ul><li>FastMode: fast mode</li><li>BalanceMode: balanced mode</li></ul>
 */
class AIGWLatencyPriorityConfig extends AbstractModel
{
    /**
     * @var array <p>List of route rules.</p>
     */
    public $Rules;

    /**
     * @var string <p>Latency metrics.</p><p>Enumeration values:</p><ul><li>LLMLatency: LLM latency</li><li>NetworkLatency: network latency</li></ul>
     */
    public $LatencyMetric;

    /**
     * @var string <p>Routing policy.</p><p>Valid values:</p><ul><li>FastMode: fast mode</li><li>BalanceMode: balanced mode</li></ul>
     */
    public $RouteMode;

    /**
     * @param array $Rules <p>List of route rules.</p>
     * @param string $LatencyMetric <p>Latency metrics.</p><p>Enumeration values:</p><ul><li>LLMLatency: LLM latency</li><li>NetworkLatency: network latency</li></ul>
     * @param string $RouteMode <p>Routing policy.</p><p>Valid values:</p><ul><li>FastMode: fast mode</li><li>BalanceMode: balanced mode</li></ul>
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
        if (array_key_exists("Rules",$param) and $param["Rules"] !== null) {
            $this->Rules = [];
            foreach ($param["Rules"] as $key => $value){
                $obj = new AIGWLatencyPriorityRouteRule();
                $obj->deserialize($value);
                array_push($this->Rules, $obj);
            }
        }

        if (array_key_exists("LatencyMetric",$param) and $param["LatencyMetric"] !== null) {
            $this->LatencyMetric = $param["LatencyMetric"];
        }

        if (array_key_exists("RouteMode",$param) and $param["RouteMode"] !== null) {
            $this->RouteMode = $param["RouteMode"];
        }
    }
}
