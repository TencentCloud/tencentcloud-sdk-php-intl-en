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
 * Cluster defense quota pool. The quota is purchased by the order account and shared by the order account and all shared accounts.
 *
 * @method boolean getHasOrder() Obtain Indicates whether there is a valid order. true indicates that there is a valid order (including normal, isolated, and trial orders). false indicates that there is no valid order, in which case the other numeric fields are 0 and SharedAppList is an empty array.
 * @method void setHasOrder(boolean $HasOrder) Set Indicates whether there is a valid order. true indicates that there is a valid order (including normal, isolated, and trial orders). false indicates that there is no valid order, in which case the other numeric fields are 0 and SharedAppList is an empty array.
 * @method boolean getIsTrial() Obtain Indicates whether the quota comes from a trial order. true indicates that the order is in trial, in which case the quota cannot be shared or directly scaled out, and will expire after the trial period.
 * @method void setIsTrial(boolean $IsTrial) Set Indicates whether the quota comes from a trial order. true indicates that the order is in trial, in which case the quota cannot be shared or directly scaled out, and will expire after the trial period.
 * @method boolean getElasticEnabled() Obtain Indicates whether elastic scale-out is enabled for the quota pool order, regardless of the billing mode. For the host pool, this field reflects the order's general automatic scale-out switch (enabled when either the prepaid automatic additional purchase mode or the postpaid elastic mode is enabled). For the container pool, this field reflects the container elastic scale-out switch. true indicates that elastic scale-out is enabled for the order. false indicates that it is not enabled, and is also returned when there is no valid order. This field only reflects the order switch. Whether the excess quota can continue to be used and whether it is billed on a pay-as-you-go basis also depends on the order status, expiration time, and activation of postpaid resources, which are determined by the quota validation and billing process when protection is enabled.
 * @method void setElasticEnabled(boolean $ElasticEnabled) Set Indicates whether elastic scale-out is enabled for the quota pool order, regardless of the billing mode. For the host pool, this field reflects the order's general automatic scale-out switch (enabled when either the prepaid automatic additional purchase mode or the postpaid elastic mode is enabled). For the container pool, this field reflects the container elastic scale-out switch. true indicates that elastic scale-out is enabled for the order. false indicates that it is not enabled, and is also returned when there is no valid order. This field only reflects the order switch. Whether the excess quota can continue to be used and whether it is billed on a pay-as-you-go basis also depends on the order status, expiration time, and activation of postpaid resources, which are determined by the quota validation and billing process when protection is enabled.
 * @method integer getOwnerAppID() Obtain AppID of the order account. 0 when there is no valid order.
 * @method void setOwnerAppID(integer $OwnerAppID) Set AppID of the order account. 0 when there is no valid order.
 * @method string getOwnerUin() Obtain UIN of the order account. Empty string when there is no valid order.
 * @method void setOwnerUin(string $OwnerUin) Set UIN of the order account. Empty string when there is no valid order.
 * @method string getOwnerNickName() Obtain Nickname of the order account. Empty string when there is no valid order.
 * @method void setOwnerNickName(string $OwnerNickName) Set Nickname of the order account. Empty string when there is no valid order.
 * @method boolean getCanExpand() Obtain Indicates whether the quota can be directly scaled out. true indicates that the current logged-in account is the order account and the order is not a trial order. false indicates that scale-out must be performed from the order account, or that a trial order must be converted to a standard order first.
 * @method void setCanExpand(boolean $CanExpand) Set Indicates whether the quota can be directly scaled out. true indicates that the current logged-in account is the order account and the order is not a trial order. false indicates that scale-out must be performed from the order account, or that a trial order must be converted to a standard order first.
 * @method integer getTotal() Obtain Purchase quantity. The unit is license for the host flagship edition, and core for container protection cores.
 * @method void setTotal(integer $Total) Set Purchase quantity. The unit is license for the host flagship edition, and core for container protection cores.
 * @method integer getUsed() Obtain Usage, which is the total usage of the order account and all shared accounts. For the host flagship edition, it is the number of bound licenses, in the unit of license. For container protection cores, it is the sum of billable cores of clusters with protection enabled (rounded up), in the unit of core.
 * @method void setUsed(integer $Used) Set Usage, which is the total usage of the order account and all shared accounts. For the host flagship edition, it is the number of bound licenses, in the unit of license. For container protection cores, it is the sum of billable cores of clusters with protection enabled (rounded up), in the unit of core.
 * @method integer getRemain() Obtain Remaining quantity, which equals the purchase quantity minus the usage, with a minimum value of 0.
 * @method void setRemain(integer $Remain) Set Remaining quantity, which equals the purchase quantity minus the usage, with a minimum value of 0.
 * @method array getSharedAppList() Obtain List of shared accounts, excluding the order account, with no duplicates. Empty array when there are no shared accounts or no valid order.
 * @method void setSharedAppList(array $SharedAppList) Set List of shared accounts, excluding the order account, with no duplicates. Empty array when there are no shared accounts or no valid order.
 */
class ClusterDefendQuotaPool extends AbstractModel
{
    /**
     * @var boolean Indicates whether there is a valid order. true indicates that there is a valid order (including normal, isolated, and trial orders). false indicates that there is no valid order, in which case the other numeric fields are 0 and SharedAppList is an empty array.
     */
    public $HasOrder;

    /**
     * @var boolean Indicates whether the quota comes from a trial order. true indicates that the order is in trial, in which case the quota cannot be shared or directly scaled out, and will expire after the trial period.
     */
    public $IsTrial;

    /**
     * @var boolean Indicates whether elastic scale-out is enabled for the quota pool order, regardless of the billing mode. For the host pool, this field reflects the order's general automatic scale-out switch (enabled when either the prepaid automatic additional purchase mode or the postpaid elastic mode is enabled). For the container pool, this field reflects the container elastic scale-out switch. true indicates that elastic scale-out is enabled for the order. false indicates that it is not enabled, and is also returned when there is no valid order. This field only reflects the order switch. Whether the excess quota can continue to be used and whether it is billed on a pay-as-you-go basis also depends on the order status, expiration time, and activation of postpaid resources, which are determined by the quota validation and billing process when protection is enabled.
     */
    public $ElasticEnabled;

    /**
     * @var integer AppID of the order account. 0 when there is no valid order.
     */
    public $OwnerAppID;

    /**
     * @var string UIN of the order account. Empty string when there is no valid order.
     */
    public $OwnerUin;

    /**
     * @var string Nickname of the order account. Empty string when there is no valid order.
     */
    public $OwnerNickName;

    /**
     * @var boolean Indicates whether the quota can be directly scaled out. true indicates that the current logged-in account is the order account and the order is not a trial order. false indicates that scale-out must be performed from the order account, or that a trial order must be converted to a standard order first.
     */
    public $CanExpand;

    /**
     * @var integer Purchase quantity. The unit is license for the host flagship edition, and core for container protection cores.
     */
    public $Total;

    /**
     * @var integer Usage, which is the total usage of the order account and all shared accounts. For the host flagship edition, it is the number of bound licenses, in the unit of license. For container protection cores, it is the sum of billable cores of clusters with protection enabled (rounded up), in the unit of core.
     */
    public $Used;

    /**
     * @var integer Remaining quantity, which equals the purchase quantity minus the usage, with a minimum value of 0.
     */
    public $Remain;

    /**
     * @var array List of shared accounts, excluding the order account, with no duplicates. Empty array when there are no shared accounts or no valid order.
     */
    public $SharedAppList;

    /**
     * @param boolean $HasOrder Indicates whether there is a valid order. true indicates that there is a valid order (including normal, isolated, and trial orders). false indicates that there is no valid order, in which case the other numeric fields are 0 and SharedAppList is an empty array.
     * @param boolean $IsTrial Indicates whether the quota comes from a trial order. true indicates that the order is in trial, in which case the quota cannot be shared or directly scaled out, and will expire after the trial period.
     * @param boolean $ElasticEnabled Indicates whether elastic scale-out is enabled for the quota pool order, regardless of the billing mode. For the host pool, this field reflects the order's general automatic scale-out switch (enabled when either the prepaid automatic additional purchase mode or the postpaid elastic mode is enabled). For the container pool, this field reflects the container elastic scale-out switch. true indicates that elastic scale-out is enabled for the order. false indicates that it is not enabled, and is also returned when there is no valid order. This field only reflects the order switch. Whether the excess quota can continue to be used and whether it is billed on a pay-as-you-go basis also depends on the order status, expiration time, and activation of postpaid resources, which are determined by the quota validation and billing process when protection is enabled.
     * @param integer $OwnerAppID AppID of the order account. 0 when there is no valid order.
     * @param string $OwnerUin UIN of the order account. Empty string when there is no valid order.
     * @param string $OwnerNickName Nickname of the order account. Empty string when there is no valid order.
     * @param boolean $CanExpand Indicates whether the quota can be directly scaled out. true indicates that the current logged-in account is the order account and the order is not a trial order. false indicates that scale-out must be performed from the order account, or that a trial order must be converted to a standard order first.
     * @param integer $Total Purchase quantity. The unit is license for the host flagship edition, and core for container protection cores.
     * @param integer $Used Usage, which is the total usage of the order account and all shared accounts. For the host flagship edition, it is the number of bound licenses, in the unit of license. For container protection cores, it is the sum of billable cores of clusters with protection enabled (rounded up), in the unit of core.
     * @param integer $Remain Remaining quantity, which equals the purchase quantity minus the usage, with a minimum value of 0.
     * @param array $SharedAppList List of shared accounts, excluding the order account, with no duplicates. Empty array when there are no shared accounts or no valid order.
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
        if (array_key_exists("HasOrder",$param) and $param["HasOrder"] !== null) {
            $this->HasOrder = $param["HasOrder"];
        }

        if (array_key_exists("IsTrial",$param) and $param["IsTrial"] !== null) {
            $this->IsTrial = $param["IsTrial"];
        }

        if (array_key_exists("ElasticEnabled",$param) and $param["ElasticEnabled"] !== null) {
            $this->ElasticEnabled = $param["ElasticEnabled"];
        }

        if (array_key_exists("OwnerAppID",$param) and $param["OwnerAppID"] !== null) {
            $this->OwnerAppID = $param["OwnerAppID"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("OwnerNickName",$param) and $param["OwnerNickName"] !== null) {
            $this->OwnerNickName = $param["OwnerNickName"];
        }

        if (array_key_exists("CanExpand",$param) and $param["CanExpand"] !== null) {
            $this->CanExpand = $param["CanExpand"];
        }

        if (array_key_exists("Total",$param) and $param["Total"] !== null) {
            $this->Total = $param["Total"];
        }

        if (array_key_exists("Used",$param) and $param["Used"] !== null) {
            $this->Used = $param["Used"];
        }

        if (array_key_exists("Remain",$param) and $param["Remain"] !== null) {
            $this->Remain = $param["Remain"];
        }

        if (array_key_exists("SharedAppList",$param) and $param["SharedAppList"] !== null) {
            $this->SharedAppList = [];
            foreach ($param["SharedAppList"] as $key => $value){
                $obj = new ClusterDefendQuotaShareApp();
                $obj->deserialize($value);
                array_push($this->SharedAppList, $obj);
            }
        }
    }
}
