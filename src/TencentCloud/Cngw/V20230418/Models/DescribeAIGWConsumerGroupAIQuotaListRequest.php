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
 * DescribeAIGWConsumerGroupAIQuotaList request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getConsumerGroupId() Obtain <p>Organization UUID of the current consumer group, which is the same as ResourceId of the quota with ResourceType=ConsumerGroup.</p>
 * @method void setConsumerGroupId(string $ConsumerGroupId) Set <p>Organization UUID of the current consumer group, which is the same as ResourceId of the quota with ResourceType=ConsumerGroup.</p>
 * @method string getRelationType() Obtain <p>Relationship scope. CurrentAndAncestors: the current group and all ancestors reachable along parent edges. DescendantsAndDirectConsumers: all descendant groups reachable along child edges, and all direct consumers of the current group that exist and are not soft-deleted, excluding members of descendant groups. Neither custom nor synchronized organizations are filtered by IsPrimary. Duplicate resources are deduplicated by type and UUID.</p>
 * @method void setRelationType(string $RelationType) Set <p>Relationship scope. CurrentAndAncestors: the current group and all ancestors reachable along parent edges. DescendantsAndDirectConsumers: all descendant groups reachable along child edges, and all direct consumers of the current group that exist and are not soft-deleted, excluding members of descendant groups. Neither custom nor synchronized organizations are filtered by IsPrimary. Duplicate resources are deduplicated by type and UUID.</p>
 * @method integer getLimit() Obtain <p>Number of rules per page. This parameter is required. Value range: 1–100.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of rules per page. This parameter is required. Value range: 1–100.</p>
 * @method string getQuotaType() Obtain <p>Optional. Valid values: RequestCount, TotalToken, Cost. If omitted, all types are queried.</p>
 * @method void setQuotaType(string $QuotaType) Set <p>Optional. Valid values: RequestCount, TotalToken, Cost. If omitted, all types are queried.</p>
 * @method string getPeriodUnit() Obtain <p>Quota period: Day, Week, Month, Year, or Unlimit (not reset by period; does not mean unlimited quota). Optional. If omitted, all periods are queried.</p>
 * @method void setPeriodUnit(string $PeriodUnit) Set <p>Quota period: Day, Week, Month, Year, or Unlimit (not reset by period; does not mean unlimited quota). Optional. If omitted, all periods are queried.</p>
 * @method array getAlarmLevels() Obtain <p>Filter by alarm level. Optional. Valid values: Normal, Warning, NearLimit, Exceeded. Up to 4 items. This only filters the list and does not affect the full-range AlarmStatistics.</p>
 * @method void setAlarmLevels(array $AlarmLevels) Set <p>Filter by alarm level. Optional. Valid values: Normal, Warning, NearLimit, Exceeded. Up to 4 items. This only filters the list and does not affect the full-range AlarmStatistics.</p>
 * @method integer getOffset() Obtain <p>Pagination offset. Optional. Default value: 0. The value cannot be less than 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination offset. Optional. Default value: 0. The value cannot be less than 0.</p>
 */
class DescribeAIGWConsumerGroupAIQuotaListRequest extends AbstractModel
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
     * @var string <p>Relationship scope. CurrentAndAncestors: the current group and all ancestors reachable along parent edges. DescendantsAndDirectConsumers: all descendant groups reachable along child edges, and all direct consumers of the current group that exist and are not soft-deleted, excluding members of descendant groups. Neither custom nor synchronized organizations are filtered by IsPrimary. Duplicate resources are deduplicated by type and UUID.</p>
     */
    public $RelationType;

    /**
     * @var integer <p>Number of rules per page. This parameter is required. Value range: 1–100.</p>
     */
    public $Limit;

    /**
     * @var string <p>Optional. Valid values: RequestCount, TotalToken, Cost. If omitted, all types are queried.</p>
     */
    public $QuotaType;

    /**
     * @var string <p>Quota period: Day, Week, Month, Year, or Unlimit (not reset by period; does not mean unlimited quota). Optional. If omitted, all periods are queried.</p>
     */
    public $PeriodUnit;

    /**
     * @var array <p>Filter by alarm level. Optional. Valid values: Normal, Warning, NearLimit, Exceeded. Up to 4 items. This only filters the list and does not affect the full-range AlarmStatistics.</p>
     */
    public $AlarmLevels;

    /**
     * @var integer <p>Pagination offset. Optional. Default value: 0. The value cannot be less than 0.</p>
     */
    public $Offset;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $ConsumerGroupId <p>Organization UUID of the current consumer group, which is the same as ResourceId of the quota with ResourceType=ConsumerGroup.</p>
     * @param string $RelationType <p>Relationship scope. CurrentAndAncestors: the current group and all ancestors reachable along parent edges. DescendantsAndDirectConsumers: all descendant groups reachable along child edges, and all direct consumers of the current group that exist and are not soft-deleted, excluding members of descendant groups. Neither custom nor synchronized organizations are filtered by IsPrimary. Duplicate resources are deduplicated by type and UUID.</p>
     * @param integer $Limit <p>Number of rules per page. This parameter is required. Value range: 1–100.</p>
     * @param string $QuotaType <p>Optional. Valid values: RequestCount, TotalToken, Cost. If omitted, all types are queried.</p>
     * @param string $PeriodUnit <p>Quota period: Day, Week, Month, Year, or Unlimit (not reset by period; does not mean unlimited quota). Optional. If omitted, all periods are queried.</p>
     * @param array $AlarmLevels <p>Filter by alarm level. Optional. Valid values: Normal, Warning, NearLimit, Exceeded. Up to 4 items. This only filters the list and does not affect the full-range AlarmStatistics.</p>
     * @param integer $Offset <p>Pagination offset. Optional. Default value: 0. The value cannot be less than 0.</p>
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

        if (array_key_exists("RelationType",$param) and $param["RelationType"] !== null) {
            $this->RelationType = $param["RelationType"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("QuotaType",$param) and $param["QuotaType"] !== null) {
            $this->QuotaType = $param["QuotaType"];
        }

        if (array_key_exists("PeriodUnit",$param) and $param["PeriodUnit"] !== null) {
            $this->PeriodUnit = $param["PeriodUnit"];
        }

        if (array_key_exists("AlarmLevels",$param) and $param["AlarmLevels"] !== null) {
            $this->AlarmLevels = $param["AlarmLevels"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }
    }
}
