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
 * Cross-service downgrade configuration.
 *
 * @method array getTriggerConditions() Obtain <p>Trigger condition.</p><p>Enumeration values:</p><ul><li>ServiceUnavailable: service unavailable</li><li>ConnectionTimeout: connection timed out</li><li>RateLimited: rate limited</li></ul>
 * @method void setTriggerConditions(array $TriggerConditions) Set <p>Trigger condition.</p><p>Enumeration values:</p><ul><li>ServiceUnavailable: service unavailable</li><li>ConnectionTimeout: connection timed out</li><li>RateLimited: rate limited</li></ul>
 * @method array getFallbackServiceChain() Obtain <p>Fallback service chain.</p>
 * @method void setFallbackServiceChain(array $FallbackServiceChain) Set <p>Fallback service chain.</p>
 * @method AIGWLLMQuotaFallbackTrigger getQuotaFallbackTrigger() Obtain <p>Quota downgrade trigger configuration.</p>
 * @method void setQuotaFallbackTrigger(AIGWLLMQuotaFallbackTrigger $QuotaFallbackTrigger) Set <p>Quota downgrade trigger configuration.</p>
 */
class AIGWCrossServiceFallbackConfig extends AbstractModel
{
    /**
     * @var array <p>Trigger condition.</p><p>Enumeration values:</p><ul><li>ServiceUnavailable: service unavailable</li><li>ConnectionTimeout: connection timed out</li><li>RateLimited: rate limited</li></ul>
     */
    public $TriggerConditions;

    /**
     * @var array <p>Fallback service chain.</p>
     */
    public $FallbackServiceChain;

    /**
     * @var AIGWLLMQuotaFallbackTrigger <p>Quota downgrade trigger configuration.</p>
     */
    public $QuotaFallbackTrigger;

    /**
     * @param array $TriggerConditions <p>Trigger condition.</p><p>Enumeration values:</p><ul><li>ServiceUnavailable: service unavailable</li><li>ConnectionTimeout: connection timed out</li><li>RateLimited: rate limited</li></ul>
     * @param array $FallbackServiceChain <p>Fallback service chain.</p>
     * @param AIGWLLMQuotaFallbackTrigger $QuotaFallbackTrigger <p>Quota downgrade trigger configuration.</p>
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
        if (array_key_exists("TriggerConditions",$param) and $param["TriggerConditions"] !== null) {
            $this->TriggerConditions = $param["TriggerConditions"];
        }

        if (array_key_exists("FallbackServiceChain",$param) and $param["FallbackServiceChain"] !== null) {
            $this->FallbackServiceChain = [];
            foreach ($param["FallbackServiceChain"] as $key => $value){
                $obj = new AIGWFallbackServiceItem();
                $obj->deserialize($value);
                array_push($this->FallbackServiceChain, $obj);
            }
        }

        if (array_key_exists("QuotaFallbackTrigger",$param) and $param["QuotaFallbackTrigger"] !== null) {
            $this->QuotaFallbackTrigger = new AIGWLLMQuotaFallbackTrigger();
            $this->QuotaFallbackTrigger->deserialize($param["QuotaFallbackTrigger"]);
        }
    }
}
