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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Details of a single log analysis entitlement.
 *
 * @method string getItemType() Obtain Entitlement type. Valid values: paid: paid order; granted: granted entitlement.
 * @method void setItemType(string $ItemType) Set Entitlement type. Valid values: paid: paid order; granted: granted entitlement.
 * @method integer getLogStorage() Obtain Log storage capacity (GB).
 * @method void setLogStorage(integer $LogStorage) Set Log storage capacity (GB).
 * @method integer getLogIngestion() Obtain Log collection volume (GB).
 * @method void setLogIngestion(integer $LogIngestion) Set Log collection volume (GB).
 * @method string getBeginTime() Obtain Entitlement effective time.
 * @method void setBeginTime(string $BeginTime) Set Entitlement effective time.
 * @method string getEndTime() Obtain Entitlement expiration time.
 * @method void setEndTime(string $EndTime) Set Entitlement expiration time.
 * @method integer getOrderStatus() Obtain Order status. Valid values: 0: Not purchased; 1: Normal; 2: Isolated; 3: Destroyed.
 * @method void setOrderStatus(integer $OrderStatus) Set Order status. Valid values: 0: Not purchased; 1: Normal; 2: Isolated; 3: Destroyed.
 * @method integer getPayMode() Obtain Payment mode. Valid values: 0: postpaid; 1: prepaid.
 * @method void setPayMode(integer $PayMode) Set Payment mode. Valid values: 0: postpaid; 1: prepaid.
 * @method integer getAutoRenew() Obtain Auto-renewal flag. Valid values: 0: Not set; 1: Auto-renewal; 2: No auto-renewal (the value is always 0 for granted entitlements).
 * @method void setAutoRenew(integer $AutoRenew) Set Auto-renewal flag. Valid values: 0: Not set; 1: Auto-renewal; 2: No auto-renewal (the value is always 0 for granted entitlements).
 * @method integer getTimeSpan() Obtain Purchase duration.
 * @method void setTimeSpan(integer $TimeSpan) Set Purchase duration.
 * @method string getTimeUnit() Obtain Duration unit.
 * @method void setTimeUnit(string $TimeUnit) Set Duration unit.
 * @method string getResourceId() Obtain Resource ID
 * @method void setResourceId(string $ResourceId) Set Resource ID
 */
class LogAnalysisPayItem extends AbstractModel
{
    /**
     * @var string Entitlement type. Valid values: paid: paid order; granted: granted entitlement.
     */
    public $ItemType;

    /**
     * @var integer Log storage capacity (GB).
     */
    public $LogStorage;

    /**
     * @var integer Log collection volume (GB).
     */
    public $LogIngestion;

    /**
     * @var string Entitlement effective time.
     */
    public $BeginTime;

    /**
     * @var string Entitlement expiration time.
     */
    public $EndTime;

    /**
     * @var integer Order status. Valid values: 0: Not purchased; 1: Normal; 2: Isolated; 3: Destroyed.
     */
    public $OrderStatus;

    /**
     * @var integer Payment mode. Valid values: 0: postpaid; 1: prepaid.
     */
    public $PayMode;

    /**
     * @var integer Auto-renewal flag. Valid values: 0: Not set; 1: Auto-renewal; 2: No auto-renewal (the value is always 0 for granted entitlements).
     */
    public $AutoRenew;

    /**
     * @var integer Purchase duration.
     */
    public $TimeSpan;

    /**
     * @var string Duration unit.
     */
    public $TimeUnit;

    /**
     * @var string Resource ID
     */
    public $ResourceId;

    /**
     * @param string $ItemType Entitlement type. Valid values: paid: paid order; granted: granted entitlement.
     * @param integer $LogStorage Log storage capacity (GB).
     * @param integer $LogIngestion Log collection volume (GB).
     * @param string $BeginTime Entitlement effective time.
     * @param string $EndTime Entitlement expiration time.
     * @param integer $OrderStatus Order status. Valid values: 0: Not purchased; 1: Normal; 2: Isolated; 3: Destroyed.
     * @param integer $PayMode Payment mode. Valid values: 0: postpaid; 1: prepaid.
     * @param integer $AutoRenew Auto-renewal flag. Valid values: 0: Not set; 1: Auto-renewal; 2: No auto-renewal (the value is always 0 for granted entitlements).
     * @param integer $TimeSpan Purchase duration.
     * @param string $TimeUnit Duration unit.
     * @param string $ResourceId Resource ID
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
        if (array_key_exists("ItemType",$param) and $param["ItemType"] !== null) {
            $this->ItemType = $param["ItemType"];
        }

        if (array_key_exists("LogStorage",$param) and $param["LogStorage"] !== null) {
            $this->LogStorage = $param["LogStorage"];
        }

        if (array_key_exists("LogIngestion",$param) and $param["LogIngestion"] !== null) {
            $this->LogIngestion = $param["LogIngestion"];
        }

        if (array_key_exists("BeginTime",$param) and $param["BeginTime"] !== null) {
            $this->BeginTime = $param["BeginTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("OrderStatus",$param) and $param["OrderStatus"] !== null) {
            $this->OrderStatus = $param["OrderStatus"];
        }

        if (array_key_exists("PayMode",$param) and $param["PayMode"] !== null) {
            $this->PayMode = $param["PayMode"];
        }

        if (array_key_exists("AutoRenew",$param) and $param["AutoRenew"] !== null) {
            $this->AutoRenew = $param["AutoRenew"];
        }

        if (array_key_exists("TimeSpan",$param) and $param["TimeSpan"] !== null) {
            $this->TimeSpan = $param["TimeSpan"];
        }

        if (array_key_exists("TimeUnit",$param) and $param["TimeUnit"] !== null) {
            $this->TimeUnit = $param["TimeUnit"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }
    }
}
