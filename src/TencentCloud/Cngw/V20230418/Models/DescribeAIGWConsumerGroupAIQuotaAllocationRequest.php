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
 * DescribeAIGWConsumerGroupAIQuotaAllocation request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getConsumerGroupId() Obtain <p>Organization UUID of the current consumer group, which is the same as ResourceId of the quota with ResourceType=ConsumerGroup.</p>
 * @method void setConsumerGroupId(string $ConsumerGroupId) Set <p>Organization UUID of the current consumer group, which is the same as ResourceId of the quota with ResourceType=ConsumerGroup.</p>
 * @method string getQuotaType() Obtain <p>Quota type: RequestCount, TotalToken, Cost.</p>
 * @method void setQuotaType(string $QuotaType) Set <p>Quota type: RequestCount, TotalToken, Cost.</p>
 * @method string getPeriodUnit() Obtain <p>Quota period: Day, Week, Month, Year, or Unlimit (not reset by period; does not mean unlimited quota).</p>
 * @method void setPeriodUnit(string $PeriodUnit) Set <p>Quota period: Day, Week, Month, Year, or Unlimit (not reset by period; does not mean unlimited quota).</p>
 */
class DescribeAIGWConsumerGroupAIQuotaAllocationRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Organization UUID of the current consumer group, which is the same as ResourceId of the quota with ResourceType=ConsumerGroup.</p>
     */
    public $ConsumerGroupId;

    /**
     * @var string <p>Quota type: RequestCount, TotalToken, Cost.</p>
     */
    public $QuotaType;

    /**
     * @var string <p>Quota period: Day, Week, Month, Year, or Unlimit (not reset by period; does not mean unlimited quota).</p>
     */
    public $PeriodUnit;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $ConsumerGroupId <p>Organization UUID of the current consumer group, which is the same as ResourceId of the quota with ResourceType=ConsumerGroup.</p>
     * @param string $QuotaType <p>Quota type: RequestCount, TotalToken, Cost.</p>
     * @param string $PeriodUnit <p>Quota period: Day, Week, Month, Year, or Unlimit (not reset by period; does not mean unlimited quota).</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("ConsumerGroupId",$param) and $param["ConsumerGroupId"] !== null) {
            $this->ConsumerGroupId = $param["ConsumerGroupId"];
        }

        if (array_key_exists("QuotaType",$param) and $param["QuotaType"] !== null) {
            $this->QuotaType = $param["QuotaType"];
        }

        if (array_key_exists("PeriodUnit",$param) and $param["PeriodUnit"] !== null) {
            $this->PeriodUnit = $param["PeriodUnit"];
        }
    }
}
