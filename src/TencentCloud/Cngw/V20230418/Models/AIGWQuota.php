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
 * AI gateway quota.
 *
 * @method string getId() Obtain <p>Id</p>
 * @method void setId(string $Id) Set <p>Id</p>
 * @method string getResourceType() Obtain <p>Resource type.</p><p>Enumeration values:</p><ul><li>Consumer: Consumer</li></ul>
 * @method void setResourceType(string $ResourceType) Set <p>Resource type.</p><p>Enumeration values:</p><ul><li>Consumer: Consumer</li></ul>
 * @method string getResourceId() Obtain <p>Resource id.</p>
 * @method void setResourceId(string $ResourceId) Set <p>Resource id.</p>
 * @method string getResourceName() Obtain <p>Resource name.</p><p>For example, the consumer name.</p>
 * @method void setResourceName(string $ResourceName) Set <p>Resource name.</p><p>For example, the consumer name.</p>
 * @method string getQuotaType() Obtain <p>Quota type.</p><p>Enumeration values:</p><ul><li>RequestCount: number of requests</li><li>TotalToken: total tokens</li><li>Cost: cost</li></ul>
 * @method void setQuotaType(string $QuotaType) Set <p>Quota type.</p><p>Enumeration values:</p><ul><li>RequestCount: number of requests</li><li>TotalToken: total tokens</li><li>Cost: cost</li></ul>
 * @method string getPeriodUnit() Obtain <p>Quota period unit.</p><p>Enumeration values:</p><ul><li>Day: day</li><li>Week: week</li><li>Month: month</li></ul>
 * @method void setPeriodUnit(string $PeriodUnit) Set <p>Quota period unit.</p><p>Enumeration values:</p><ul><li>Day: day</li><li>Week: week</li><li>Month: month</li></ul>
 * @method integer getQuotaLimit() Obtain <p>Quota.</p>
 * @method void setQuotaLimit(integer $QuotaLimit) Set <p>Quota.</p>
 * @method boolean getEnabled() Obtain <p>Enable.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Enable.</p>
 * @method string getCreateTime() Obtain <p>Creation time.</p><p>Format: YYYY-MM-DD hh:mm:ss.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p><p>Format: YYYY-MM-DD hh:mm:ss.</p>
 * @method string getModifyTime() Obtain <p>Update time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setModifyTime(string $ModifyTime) Set <p>Update time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method string getSource() Obtain <p>Quota type: Manual quota or default quota.</p>
 * @method void setSource(string $Source) Set <p>Quota type: Manual quota or default quota.</p>
 * @method string getExceedAction() Obtain <p>Quota exceeded behavior.</p><p>Enumeration values:</p><ul><li>Reject: rejects requests</li><li>AllowOverage: allows requests to exceed the quota</li></ul>
 * @method void setExceedAction(string $ExceedAction) Set <p>Quota exceeded behavior.</p><p>Enumeration values:</p><ul><li>Reject: rejects requests</li><li>AllowOverage: allows requests to exceed the quota</li></ul>
 * @method string getCacheHitStat() Obtain <p>Whether cache is counted into the quota.</p><p>Enumeration values:</p><ul><li>Full: Fully counted</li><li>Exclude: Cache hits at the gateway are not counted</li></ul>
 * @method void setCacheHitStat(string $CacheHitStat) Set <p>Whether cache is counted into the quota.</p><p>Enumeration values:</p><ul><li>Full: Fully counted</li><li>Exclude: Cache hits at the gateway are not counted</li></ul>
 * @method integer getExceedPercentage() Obtain <p>Overage ratio.</p>
 * @method void setExceedPercentage(integer $ExceedPercentage) Set <p>Overage ratio.</p>
 * @method boolean getSetExceedPercentage() Obtain <p>Set overage.</p>
 * @method void setSetExceedPercentage(boolean $SetExceedPercentage) Set <p>Set overage.</p>
 * @method string getScope() Obtain <p>Quota scope of a resource object at the Consumer granularity. Valid values: all model services (All) or specified model services (Specified).</p><p>Enumeration values:</p><ul><li>All: all</li><li>Specified: specified</li></ul><p>Default value: All</p>
 * @method void setScope(string $Scope) Set <p>Quota scope of a resource object at the Consumer granularity. Valid values: all model services (All) or specified model services (Specified).</p><p>Enumeration values:</p><ul><li>All: all</li><li>Specified: specified</li></ul><p>Default value: All</p>
 * @method string getSubResourceType() Obtain <p>Resource type of the quota at the Consumer granularity, such as "model service".</p><p>Enumeration values:</p><ul><li>ModelService: model service</li></ul><p>Default value: ModelService</p>
 * @method void setSubResourceType(string $SubResourceType) Set <p>Resource type of the quota at the Consumer granularity, such as "model service".</p><p>Enumeration values:</p><ul><li>ModelService: model service</li></ul><p>Default value: ModelService</p>
 * @method integer getSubResourceCount() Obtain <p>If the Consumer granularity quota supports specified sub-resource quotas, this item is the number of sub-resource quotas.</p>
 * @method void setSubResourceCount(integer $SubResourceCount) Set <p>If the Consumer granularity quota supports specified sub-resource quotas, this item is the number of sub-resource quotas.</p>
 * @method string getConsumerGroupPath() Obtain <p>Full hierarchical path of the Consumer group. This parameter is returned only when ResourceType is ConsumerGroup. If the path is unknown, an empty string is returned. This parameter is omitted for consumers.</p>
 * @method void setConsumerGroupPath(string $ConsumerGroupPath) Set <p>Full hierarchical path of the Consumer group. This parameter is returned only when ResourceType is ConsumerGroup. If the path is unknown, an empty string is returned. This parameter is omitted for consumers.</p>
 * @method boolean getConsumerGroupActive() Obtain <p>Whether the Consumer group is valid. This parameter is returned only when ResourceType is ConsumerGroup. If the group does not exist or is not active, the value is false. This parameter is different from the quota rule Enabled field. An omitted field and a false value have different meanings.</p>
 * @method void setConsumerGroupActive(boolean $ConsumerGroupActive) Set <p>Whether the Consumer group is valid. This parameter is returned only when ResourceType is ConsumerGroup. If the group does not exist or is not active, the value is false. This parameter is different from the quota rule Enabled field. An omitted field and a false value have different meanings.</p>
 * @method integer getUsed() Obtain <p>Compatible usage field. For Cost, the value is rounded down to the nearest integer yuan. For TotalToken, the unit is token. For RequestCount, the unit is count. For precise display, use UsedExact first.</p> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
 * @method void setUsed(integer $Used) Set <p>Compatible usage field. For Cost, the value is rounded down to the nearest integer yuan. For TotalToken, the unit is token. For RequestCount, the unit is count. For precise display, use UsedExact first.</p> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
 * @method float getUsedExact() Obtain <p>Precise usage. For Cost, the unit is yuan, with a precision of 1e-7 yuan. For TotalToken, the unit is token. For RequestCount, the unit is count. This field is omitted if the legacy plugin does not provide a precise value, and the caller can fall back to Used. This value is already converted to the business unit, so do not divide it by ValueScale.</p> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
 * @method void setUsedExact(float $UsedExact) Set <p>Precise usage. For Cost, the unit is yuan, with a precision of 1e-7 yuan. For TotalToken, the unit is token. For RequestCount, the unit is count. This field is omitted if the legacy plugin does not provide a precise value, and the caller can fall back to Used. This value is already converted to the business unit, so do not divide it by ValueScale.</p> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
 * @method float getUsageRate() Obtain <p>Utilization.</p> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
 * @method void setUsageRate(float $UsageRate) Set <p>Utilization.</p> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
 * @method string getAlarmLevel() Obtain <p>Alert level.</p><p>Enumeration values:</p><ul><li>Normal: normal</li><li>Warning: warning</li><li>NearLimit: near limit</li><li>Exceeded: limit exceeded</li></ul> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
 * @method void setAlarmLevel(string $AlarmLevel) Set <p>Alert level.</p><p>Enumeration values:</p><ul><li>Normal: normal</li><li>Warning: warning</li><li>NearLimit: near limit</li><li>Exceeded: limit exceeded</li></ul> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
 * @method integer getSecretKeyCount() Obtain <p>Number of associated consumer keys. This value is fixed at 0 for Consumer group rules.</p>
 * @method void setSecretKeyCount(integer $SecretKeyCount) Set <p>Number of associated consumer keys. This value is fixed at 0 for Consumer group rules.</p>
 * @method boolean getQuotaCarryOverEnabled() Obtain <p>Monthly carryover switch. Default value: false. It can be set to true only when PeriodUnit is Month, ResourceType is Consumer, SubResourceType is ModelService, and Scope is All.</p>
 * @method void setQuotaCarryOverEnabled(boolean $QuotaCarryOverEnabled) Set <p>Monthly carryover switch. Default value: false. It can be set to true only when PeriodUnit is Month, ResourceType is Consumer, SubResourceType is ModelService, and Scope is All.</p>
 * @method integer getQuotaCarryOverLimit() Obtain <p>Maximum carryover quota at the end of the month. This field is required when QuotaCarryOverEnabled=true, and the value must be &gt;0 and ≤ QuotaLimit. This field is ignored when QuotaCarryOverEnabled=false.</p>
 * @method void setQuotaCarryOverLimit(integer $QuotaCarryOverLimit) Set <p>Maximum carryover quota at the end of the month. This field is required when QuotaCarryOverEnabled=true, and the value must be &gt;0 and ≤ QuotaLimit. This field is ignored when QuotaCarryOverEnabled=false.</p>
 * @method integer getQuotaCarryInAmount() Obtain <p>Quota carried over to the current period. The value is 0 if carryover is not enabled, no quota is carried over in the current period, or the dimension does not support carryover.</p>
 * @method void setQuotaCarryInAmount(integer $QuotaCarryInAmount) Set <p>Quota carried over to the current period. The value is 0 if carryover is not enabled, no quota is carried over in the current period, or the dimension does not support carryover.</p>
 * @method integer getEffectiveLimit() Obtain <p>Effective quota for the current period, = QuotaLimit + QuotaCarryInAmount (in the AllowOverage scenario, the overage percentage is also applied). When carryover is not enabled, EffectiveLimit degrades to the effective hard limit under the current logic and is not affected.</p>
 * @method void setEffectiveLimit(integer $EffectiveLimit) Set <p>Effective quota for the current period, = QuotaLimit + QuotaCarryInAmount (in the AllowOverage scenario, the overage percentage is also applied). When carryover is not enabled, EffectiveLimit degrades to the effective hard limit under the current logic and is not affected.</p>
 * @method string getUsageStatus() Obtain <p>Usage status of the user quota. Available indicates that the usage of the specified user can be read. Unavailable indicates that the usage cannot be read temporarily. NotApplicable indicates that a per-user template does not have a single usage value. Returned only for user quotas.</p>
 * @method void setUsageStatus(string $UsageStatus) Set <p>Usage status of the user quota. Available indicates that the usage of the specified user can be read. Unavailable indicates that the usage cannot be read temporarily. NotApplicable indicates that a per-user template does not have a single usage value. Returned only for user quotas.</p>
 * @method string getUserScope() Obtain <p>User scope. Each indicates that each user is metered independently. Specified indicates a specified user. Returned only for user quotas.</p>
 * @method void setUserScope(string $UserScope) Set <p>User scope. Each indicates that each user is metered independently. Specified indicates a specified user. Returned only for user quotas.</p>
 * @method string getUserId() Obtain <p>Normalized user ID, which is case-sensitive. Returned only for quotas of specified users.</p>
 * @method void setUserId(string $UserId) Set <p>Normalized user ID, which is case-sensitive. Returned only for quotas of specified users.</p>
 */
class AIGWQuota extends AbstractModel
{
    /**
     * @var string <p>Id</p>
     */
    public $Id;

    /**
     * @var string <p>Resource type.</p><p>Enumeration values:</p><ul><li>Consumer: Consumer</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>Resource id.</p>
     */
    public $ResourceId;

    /**
     * @var string <p>Resource name.</p><p>For example, the consumer name.</p>
     */
    public $ResourceName;

    /**
     * @var string <p>Quota type.</p><p>Enumeration values:</p><ul><li>RequestCount: number of requests</li><li>TotalToken: total tokens</li><li>Cost: cost</li></ul>
     */
    public $QuotaType;

    /**
     * @var string <p>Quota period unit.</p><p>Enumeration values:</p><ul><li>Day: day</li><li>Week: week</li><li>Month: month</li></ul>
     */
    public $PeriodUnit;

    /**
     * @var integer <p>Quota.</p>
     */
    public $QuotaLimit;

    /**
     * @var boolean <p>Enable.</p>
     */
    public $Enabled;

    /**
     * @var string <p>Creation time.</p><p>Format: YYYY-MM-DD hh:mm:ss.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Update time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $ModifyTime;

    /**
     * @var string <p>Quota type: Manual quota or default quota.</p>
     */
    public $Source;

    /**
     * @var string <p>Quota exceeded behavior.</p><p>Enumeration values:</p><ul><li>Reject: rejects requests</li><li>AllowOverage: allows requests to exceed the quota</li></ul>
     */
    public $ExceedAction;

    /**
     * @var string <p>Whether cache is counted into the quota.</p><p>Enumeration values:</p><ul><li>Full: Fully counted</li><li>Exclude: Cache hits at the gateway are not counted</li></ul>
     */
    public $CacheHitStat;

    /**
     * @var integer <p>Overage ratio.</p>
     */
    public $ExceedPercentage;

    /**
     * @var boolean <p>Set overage.</p>
     */
    public $SetExceedPercentage;

    /**
     * @var string <p>Quota scope of a resource object at the Consumer granularity. Valid values: all model services (All) or specified model services (Specified).</p><p>Enumeration values:</p><ul><li>All: all</li><li>Specified: specified</li></ul><p>Default value: All</p>
     */
    public $Scope;

    /**
     * @var string <p>Resource type of the quota at the Consumer granularity, such as "model service".</p><p>Enumeration values:</p><ul><li>ModelService: model service</li></ul><p>Default value: ModelService</p>
     */
    public $SubResourceType;

    /**
     * @var integer <p>If the Consumer granularity quota supports specified sub-resource quotas, this item is the number of sub-resource quotas.</p>
     */
    public $SubResourceCount;

    /**
     * @var string <p>Full hierarchical path of the Consumer group. This parameter is returned only when ResourceType is ConsumerGroup. If the path is unknown, an empty string is returned. This parameter is omitted for consumers.</p>
     */
    public $ConsumerGroupPath;

    /**
     * @var boolean <p>Whether the Consumer group is valid. This parameter is returned only when ResourceType is ConsumerGroup. If the group does not exist or is not active, the value is false. This parameter is different from the quota rule Enabled field. An omitted field and a false value have different meanings.</p>
     */
    public $ConsumerGroupActive;

    /**
     * @var integer <p>Compatible usage field. For Cost, the value is rounded down to the nearest integer yuan. For TotalToken, the unit is token. For RequestCount, the unit is count. For precise display, use UsedExact first.</p> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
     */
    public $Used;

    /**
     * @var float <p>Precise usage. For Cost, the unit is yuan, with a precision of 1e-7 yuan. For TotalToken, the unit is token. For RequestCount, the unit is count. This field is omitted if the legacy plugin does not provide a precise value, and the caller can fall back to Used. This value is already converted to the business unit, so do not divide it by ValueScale.</p> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
     */
    public $UsedExact;

    /**
     * @var float <p>Utilization.</p> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
     */
    public $UsageRate;

    /**
     * @var string <p>Alert level.</p><p>Enumeration values:</p><ul><li>Normal: normal</li><li>Warning: warning</li><li>NearLimit: near limit</li><li>Exceeded: limit exceeded</li></ul> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
     */
    public $AlarmLevel;

    /**
     * @var integer <p>Number of associated consumer keys. This value is fixed at 0 for Consumer group rules.</p>
     */
    public $SecretKeyCount;

    /**
     * @var boolean <p>Monthly carryover switch. Default value: false. It can be set to true only when PeriodUnit is Month, ResourceType is Consumer, SubResourceType is ModelService, and Scope is All.</p>
     */
    public $QuotaCarryOverEnabled;

    /**
     * @var integer <p>Maximum carryover quota at the end of the month. This field is required when QuotaCarryOverEnabled=true, and the value must be &gt;0 and ≤ QuotaLimit. This field is ignored when QuotaCarryOverEnabled=false.</p>
     */
    public $QuotaCarryOverLimit;

    /**
     * @var integer <p>Quota carried over to the current period. The value is 0 if carryover is not enabled, no quota is carried over in the current period, or the dimension does not support carryover.</p>
     */
    public $QuotaCarryInAmount;

    /**
     * @var integer <p>Effective quota for the current period, = QuotaLimit + QuotaCarryInAmount (in the AllowOverage scenario, the overage percentage is also applied). When carryover is not enabled, EffectiveLimit degrades to the effective hard limit under the current logic and is not affected.</p>
     */
    public $EffectiveLimit;

    /**
     * @var string <p>Usage status of the user quota. Available indicates that the usage of the specified user can be read. Unavailable indicates that the usage cannot be read temporarily. NotApplicable indicates that a per-user template does not have a single usage value. Returned only for user quotas.</p>
     */
    public $UsageStatus;

    /**
     * @var string <p>User scope. Each indicates that each user is metered independently. Specified indicates a specified user. Returned only for user quotas.</p>
     */
    public $UserScope;

    /**
     * @var string <p>Normalized user ID, which is case-sensitive. Returned only for quotas of specified users.</p>
     */
    public $UserId;

    /**
     * @param string $Id <p>Id</p>
     * @param string $ResourceType <p>Resource type.</p><p>Enumeration values:</p><ul><li>Consumer: Consumer</li></ul>
     * @param string $ResourceId <p>Resource id.</p>
     * @param string $ResourceName <p>Resource name.</p><p>For example, the consumer name.</p>
     * @param string $QuotaType <p>Quota type.</p><p>Enumeration values:</p><ul><li>RequestCount: number of requests</li><li>TotalToken: total tokens</li><li>Cost: cost</li></ul>
     * @param string $PeriodUnit <p>Quota period unit.</p><p>Enumeration values:</p><ul><li>Day: day</li><li>Week: week</li><li>Month: month</li></ul>
     * @param integer $QuotaLimit <p>Quota.</p>
     * @param boolean $Enabled <p>Enable.</p>
     * @param string $CreateTime <p>Creation time.</p><p>Format: YYYY-MM-DD hh:mm:ss.</p>
     * @param string $ModifyTime <p>Update time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     * @param string $Source <p>Quota type: Manual quota or default quota.</p>
     * @param string $ExceedAction <p>Quota exceeded behavior.</p><p>Enumeration values:</p><ul><li>Reject: rejects requests</li><li>AllowOverage: allows requests to exceed the quota</li></ul>
     * @param string $CacheHitStat <p>Whether cache is counted into the quota.</p><p>Enumeration values:</p><ul><li>Full: Fully counted</li><li>Exclude: Cache hits at the gateway are not counted</li></ul>
     * @param integer $ExceedPercentage <p>Overage ratio.</p>
     * @param boolean $SetExceedPercentage <p>Set overage.</p>
     * @param string $Scope <p>Quota scope of a resource object at the Consumer granularity. Valid values: all model services (All) or specified model services (Specified).</p><p>Enumeration values:</p><ul><li>All: all</li><li>Specified: specified</li></ul><p>Default value: All</p>
     * @param string $SubResourceType <p>Resource type of the quota at the Consumer granularity, such as "model service".</p><p>Enumeration values:</p><ul><li>ModelService: model service</li></ul><p>Default value: ModelService</p>
     * @param integer $SubResourceCount <p>If the Consumer granularity quota supports specified sub-resource quotas, this item is the number of sub-resource quotas.</p>
     * @param string $ConsumerGroupPath <p>Full hierarchical path of the Consumer group. This parameter is returned only when ResourceType is ConsumerGroup. If the path is unknown, an empty string is returned. This parameter is omitted for consumers.</p>
     * @param boolean $ConsumerGroupActive <p>Whether the Consumer group is valid. This parameter is returned only when ResourceType is ConsumerGroup. If the group does not exist or is not active, the value is false. This parameter is different from the quota rule Enabled field. An omitted field and a false value have different meanings.</p>
     * @param integer $Used <p>Compatible usage field. For Cost, the value is rounded down to the nearest integer yuan. For TotalToken, the unit is token. For RequestCount, the unit is count. For precise display, use UsedExact first.</p> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
     * @param float $UsedExact <p>Precise usage. For Cost, the unit is yuan, with a precision of 1e-7 yuan. For TotalToken, the unit is token. For RequestCount, the unit is count. This field is omitted if the legacy plugin does not provide a precise value, and the caller can fall back to Used. This value is already converted to the business unit, so do not divide it by ValueScale.</p> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
     * @param float $UsageRate <p>Utilization.</p> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
     * @param string $AlarmLevel <p>Alert level.</p><p>Enumeration values:</p><ul><li>Normal: normal</li><li>Warning: warning</li><li>NearLimit: near limit</li><li>Exceeded: limit exceeded</li></ul> Returned only for actual rules that support usage query. This field can be omitted for legacy Consumer gateways and DefaultPolicy templates.
     * @param integer $SecretKeyCount <p>Number of associated consumer keys. This value is fixed at 0 for Consumer group rules.</p>
     * @param boolean $QuotaCarryOverEnabled <p>Monthly carryover switch. Default value: false. It can be set to true only when PeriodUnit is Month, ResourceType is Consumer, SubResourceType is ModelService, and Scope is All.</p>
     * @param integer $QuotaCarryOverLimit <p>Maximum carryover quota at the end of the month. This field is required when QuotaCarryOverEnabled=true, and the value must be &gt;0 and ≤ QuotaLimit. This field is ignored when QuotaCarryOverEnabled=false.</p>
     * @param integer $QuotaCarryInAmount <p>Quota carried over to the current period. The value is 0 if carryover is not enabled, no quota is carried over in the current period, or the dimension does not support carryover.</p>
     * @param integer $EffectiveLimit <p>Effective quota for the current period, = QuotaLimit + QuotaCarryInAmount (in the AllowOverage scenario, the overage percentage is also applied). When carryover is not enabled, EffectiveLimit degrades to the effective hard limit under the current logic and is not affected.</p>
     * @param string $UsageStatus <p>Usage status of the user quota. Available indicates that the usage of the specified user can be read. Unavailable indicates that the usage cannot be read temporarily. NotApplicable indicates that a per-user template does not have a single usage value. Returned only for user quotas.</p>
     * @param string $UserScope <p>User scope. Each indicates that each user is metered independently. Specified indicates a specified user. Returned only for user quotas.</p>
     * @param string $UserId <p>Normalized user ID, which is case-sensitive. Returned only for quotas of specified users.</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ResourceName",$param) and $param["ResourceName"] !== null) {
            $this->ResourceName = $param["ResourceName"];
        }

        if (array_key_exists("QuotaType",$param) and $param["QuotaType"] !== null) {
            $this->QuotaType = $param["QuotaType"];
        }

        if (array_key_exists("PeriodUnit",$param) and $param["PeriodUnit"] !== null) {
            $this->PeriodUnit = $param["PeriodUnit"];
        }

        if (array_key_exists("QuotaLimit",$param) and $param["QuotaLimit"] !== null) {
            $this->QuotaLimit = $param["QuotaLimit"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("ExceedAction",$param) and $param["ExceedAction"] !== null) {
            $this->ExceedAction = $param["ExceedAction"];
        }

        if (array_key_exists("CacheHitStat",$param) and $param["CacheHitStat"] !== null) {
            $this->CacheHitStat = $param["CacheHitStat"];
        }

        if (array_key_exists("ExceedPercentage",$param) and $param["ExceedPercentage"] !== null) {
            $this->ExceedPercentage = $param["ExceedPercentage"];
        }

        if (array_key_exists("SetExceedPercentage",$param) and $param["SetExceedPercentage"] !== null) {
            $this->SetExceedPercentage = $param["SetExceedPercentage"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("SubResourceType",$param) and $param["SubResourceType"] !== null) {
            $this->SubResourceType = $param["SubResourceType"];
        }

        if (array_key_exists("SubResourceCount",$param) and $param["SubResourceCount"] !== null) {
            $this->SubResourceCount = $param["SubResourceCount"];
        }

        if (array_key_exists("ConsumerGroupPath",$param) and $param["ConsumerGroupPath"] !== null) {
            $this->ConsumerGroupPath = $param["ConsumerGroupPath"];
        }

        if (array_key_exists("ConsumerGroupActive",$param) and $param["ConsumerGroupActive"] !== null) {
            $this->ConsumerGroupActive = $param["ConsumerGroupActive"];
        }

        if (array_key_exists("Used",$param) and $param["Used"] !== null) {
            $this->Used = $param["Used"];
        }

        if (array_key_exists("UsedExact",$param) and $param["UsedExact"] !== null) {
            $this->UsedExact = $param["UsedExact"];
        }

        if (array_key_exists("UsageRate",$param) and $param["UsageRate"] !== null) {
            $this->UsageRate = $param["UsageRate"];
        }

        if (array_key_exists("AlarmLevel",$param) and $param["AlarmLevel"] !== null) {
            $this->AlarmLevel = $param["AlarmLevel"];
        }

        if (array_key_exists("SecretKeyCount",$param) and $param["SecretKeyCount"] !== null) {
            $this->SecretKeyCount = $param["SecretKeyCount"];
        }

        if (array_key_exists("QuotaCarryOverEnabled",$param) and $param["QuotaCarryOverEnabled"] !== null) {
            $this->QuotaCarryOverEnabled = $param["QuotaCarryOverEnabled"];
        }

        if (array_key_exists("QuotaCarryOverLimit",$param) and $param["QuotaCarryOverLimit"] !== null) {
            $this->QuotaCarryOverLimit = $param["QuotaCarryOverLimit"];
        }

        if (array_key_exists("QuotaCarryInAmount",$param) and $param["QuotaCarryInAmount"] !== null) {
            $this->QuotaCarryInAmount = $param["QuotaCarryInAmount"];
        }

        if (array_key_exists("EffectiveLimit",$param) and $param["EffectiveLimit"] !== null) {
            $this->EffectiveLimit = $param["EffectiveLimit"];
        }

        if (array_key_exists("UsageStatus",$param) and $param["UsageStatus"] !== null) {
            $this->UsageStatus = $param["UsageStatus"];
        }

        if (array_key_exists("UserScope",$param) and $param["UserScope"] !== null) {
            $this->UserScope = $param["UserScope"];
        }

        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }
    }
}
