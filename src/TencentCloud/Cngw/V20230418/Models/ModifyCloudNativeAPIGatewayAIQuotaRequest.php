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
 * ModifyCloudNativeAPIGatewayAIQuota request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getId() Obtain <p>Quota id.</p>
 * @method void setId(string $Id) Set <p>Quota id.</p>
 * @method string getQuotaType() Obtain <p>Quota type.</p><p>Enumeration values:</p><ul><li>RequestCount: number of requests</li><li>TotalToken: number of tokens</li><li>Cost: cost</li></ul>
 * @method void setQuotaType(string $QuotaType) Set <p>Quota type.</p><p>Enumeration values:</p><ul><li>RequestCount: number of requests</li><li>TotalToken: number of tokens</li><li>Cost: cost</li></ul>
 * @method string getPeriodUnit() Obtain <p>Quota period unit.</p><p>Enumeration values:</p><ul><li>Day: day</li><li>Week: week</li><li>Month: month</li></ul>
 * @method void setPeriodUnit(string $PeriodUnit) Set <p>Quota period unit.</p><p>Enumeration values:</p><ul><li>Day: day</li><li>Week: week</li><li>Month: month</li></ul>
 * @method integer getQuotaLimit() Obtain <p>Quota.</p>
 * @method void setQuotaLimit(integer $QuotaLimit) Set <p>Quota.</p>
 * @method boolean getEnabled() Obtain <p>Enable.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Enable.</p>
 * @method string getExceedAction() Obtain <p>Quota exceeded behavior.</p><p>Enumeration values:</p><ul><li>Reject: rejects requests</li><li>AllowOverage: allows requests to exceed the quota</li></ul>
 * @method void setExceedAction(string $ExceedAction) Set <p>Quota exceeded behavior.</p><p>Enumeration values:</p><ul><li>Reject: rejects requests</li><li>AllowOverage: allows requests to exceed the quota</li></ul>
 * @method string getCacheHitStat() Obtain <p>Whether cache is counted.</p>
 * @method void setCacheHitStat(string $CacheHitStat) Set <p>Whether cache is counted.</p>
 * @method string getScope() Obtain <p>Sub-resource scope of a resource.</p><p>Enumeration values:</p><ul><li>All: all sub-resources of a resource</li><li>Specified: specified sub-resources of a resource</li></ul><p>Default value: All</p><p>Required when switching the scope (All/Specified). If not passed, the scope is not switched.</p>
 * @method void setScope(string $Scope) Set <p>Sub-resource scope of a resource.</p><p>Enumeration values:</p><ul><li>All: all sub-resources of a resource</li><li>Specified: specified sub-resources of a resource</li></ul><p>Default value: All</p><p>Required when switching the scope (All/Specified). If not passed, the scope is not switched.</p>
 * @method string getSubResourceType() Obtain <p>Resource name.</p><p>Enumeration values:</p><ul><li>ModelService: model service</li></ul>
 * @method void setSubResourceType(string $SubResourceType) Set <p>Resource name.</p><p>Enumeration values:</p><ul><li>ModelService: model service</li></ul>
 * @method array getSubResources() Obtain <p>Sub-resource information.</p>
 * @method void setSubResources(array $SubResources) Set <p>Sub-resource information.</p>
 * @method boolean getSetExceedPercentage() Obtain <p>Whether to set the overage percentage. This parameter is available only in the AllowOverage scenario for consumers. It must be set to false for Consumer groups.</p>
 * @method void setSetExceedPercentage(boolean $SetExceedPercentage) Set <p>Whether to set the overage percentage. This parameter is available only in the AllowOverage scenario for consumers. It must be set to false for Consumer groups.</p>
 * @method integer getExceedPercentage() Obtain <p>Overage percentage. This parameter is set only when SetExceedPercentage is enabled for consumers. Value range: 1–100. Consumer groups do not support overage percentage.</p>
 * @method void setExceedPercentage(integer $ExceedPercentage) Set <p>Overage percentage. This parameter is set only when SetExceedPercentage is enabled for consumers. Value range: 1–100. Consumer groups do not support overage percentage.</p>
 * @method boolean getQuotaCarryOverEnabled() Obtain <p>Monthly carryover switch. Default value: false. It can be set to true only when PeriodUnit is Month, ResourceType is Consumer, SubResourceType is ModelService, and Scope is All.</p>
 * @method void setQuotaCarryOverEnabled(boolean $QuotaCarryOverEnabled) Set <p>Monthly carryover switch. Default value: false. It can be set to true only when PeriodUnit is Month, ResourceType is Consumer, SubResourceType is ModelService, and Scope is All.</p>
 * @method integer getQuotaCarryOverLimit() Obtain <p>Monthly carryover switch. Default value: false. It can be set to true only when PeriodUnit is Month, ResourceType is Consumer, SubResourceType is ModelService, and Scope is All.</p>
 * @method void setQuotaCarryOverLimit(integer $QuotaCarryOverLimit) Set <p>Monthly carryover switch. Default value: false. It can be set to true only when PeriodUnit is Month, ResourceType is Consumer, SubResourceType is ModelService, and Scope is All.</p>
 */
class ModifyCloudNativeAPIGatewayAIQuotaRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Quota id.</p>
     */
    public $Id;

    /**
     * @var string <p>Quota type.</p><p>Enumeration values:</p><ul><li>RequestCount: number of requests</li><li>TotalToken: number of tokens</li><li>Cost: cost</li></ul>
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
     * @var string <p>Quota exceeded behavior.</p><p>Enumeration values:</p><ul><li>Reject: rejects requests</li><li>AllowOverage: allows requests to exceed the quota</li></ul>
     */
    public $ExceedAction;

    /**
     * @var string <p>Whether cache is counted.</p>
     */
    public $CacheHitStat;

    /**
     * @var string <p>Sub-resource scope of a resource.</p><p>Enumeration values:</p><ul><li>All: all sub-resources of a resource</li><li>Specified: specified sub-resources of a resource</li></ul><p>Default value: All</p><p>Required when switching the scope (All/Specified). If not passed, the scope is not switched.</p>
     */
    public $Scope;

    /**
     * @var string <p>Resource name.</p><p>Enumeration values:</p><ul><li>ModelService: model service</li></ul>
     */
    public $SubResourceType;

    /**
     * @var array <p>Sub-resource information.</p>
     */
    public $SubResources;

    /**
     * @var boolean <p>Whether to set the overage percentage. This parameter is available only in the AllowOverage scenario for consumers. It must be set to false for Consumer groups.</p>
     */
    public $SetExceedPercentage;

    /**
     * @var integer <p>Overage percentage. This parameter is set only when SetExceedPercentage is enabled for consumers. Value range: 1–100. Consumer groups do not support overage percentage.</p>
     */
    public $ExceedPercentage;

    /**
     * @var boolean <p>Monthly carryover switch. Default value: false. It can be set to true only when PeriodUnit is Month, ResourceType is Consumer, SubResourceType is ModelService, and Scope is All.</p>
     */
    public $QuotaCarryOverEnabled;

    /**
     * @var integer <p>Monthly carryover switch. Default value: false. It can be set to true only when PeriodUnit is Month, ResourceType is Consumer, SubResourceType is ModelService, and Scope is All.</p>
     */
    public $QuotaCarryOverLimit;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $Id <p>Quota id.</p>
     * @param string $QuotaType <p>Quota type.</p><p>Enumeration values:</p><ul><li>RequestCount: number of requests</li><li>TotalToken: number of tokens</li><li>Cost: cost</li></ul>
     * @param string $PeriodUnit <p>Quota period unit.</p><p>Enumeration values:</p><ul><li>Day: day</li><li>Week: week</li><li>Month: month</li></ul>
     * @param integer $QuotaLimit <p>Quota.</p>
     * @param boolean $Enabled <p>Enable.</p>
     * @param string $ExceedAction <p>Quota exceeded behavior.</p><p>Enumeration values:</p><ul><li>Reject: rejects requests</li><li>AllowOverage: allows requests to exceed the quota</li></ul>
     * @param string $CacheHitStat <p>Whether cache is counted.</p>
     * @param string $Scope <p>Sub-resource scope of a resource.</p><p>Enumeration values:</p><ul><li>All: all sub-resources of a resource</li><li>Specified: specified sub-resources of a resource</li></ul><p>Default value: All</p><p>Required when switching the scope (All/Specified). If not passed, the scope is not switched.</p>
     * @param string $SubResourceType <p>Resource name.</p><p>Enumeration values:</p><ul><li>ModelService: model service</li></ul>
     * @param array $SubResources <p>Sub-resource information.</p>
     * @param boolean $SetExceedPercentage <p>Whether to set the overage percentage. This parameter is available only in the AllowOverage scenario for consumers. It must be set to false for Consumer groups.</p>
     * @param integer $ExceedPercentage <p>Overage percentage. This parameter is set only when SetExceedPercentage is enabled for consumers. Value range: 1–100. Consumer groups do not support overage percentage.</p>
     * @param boolean $QuotaCarryOverEnabled <p>Monthly carryover switch. Default value: false. It can be set to true only when PeriodUnit is Month, ResourceType is Consumer, SubResourceType is ModelService, and Scope is All.</p>
     * @param integer $QuotaCarryOverLimit <p>Monthly carryover switch. Default value: false. It can be set to true only when PeriodUnit is Month, ResourceType is Consumer, SubResourceType is ModelService, and Scope is All.</p>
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

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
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

        if (array_key_exists("ExceedAction",$param) and $param["ExceedAction"] !== null) {
            $this->ExceedAction = $param["ExceedAction"];
        }

        if (array_key_exists("CacheHitStat",$param) and $param["CacheHitStat"] !== null) {
            $this->CacheHitStat = $param["CacheHitStat"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("SubResourceType",$param) and $param["SubResourceType"] !== null) {
            $this->SubResourceType = $param["SubResourceType"];
        }

        if (array_key_exists("SubResources",$param) and $param["SubResources"] !== null) {
            $this->SubResources = [];
            foreach ($param["SubResources"] as $key => $value){
                $obj = new AIGWQuotaSubItem();
                $obj->deserialize($value);
                array_push($this->SubResources, $obj);
            }
        }

        if (array_key_exists("SetExceedPercentage",$param) and $param["SetExceedPercentage"] !== null) {
            $this->SetExceedPercentage = $param["SetExceedPercentage"];
        }

        if (array_key_exists("ExceedPercentage",$param) and $param["ExceedPercentage"] !== null) {
            $this->ExceedPercentage = $param["ExceedPercentage"];
        }

        if (array_key_exists("QuotaCarryOverEnabled",$param) and $param["QuotaCarryOverEnabled"] !== null) {
            $this->QuotaCarryOverEnabled = $param["QuotaCarryOverEnabled"];
        }

        if (array_key_exists("QuotaCarryOverLimit",$param) and $param["QuotaCarryOverLimit"] !== null) {
            $this->QuotaCarryOverLimit = $param["QuotaCarryOverLimit"];
        }
    }
}
