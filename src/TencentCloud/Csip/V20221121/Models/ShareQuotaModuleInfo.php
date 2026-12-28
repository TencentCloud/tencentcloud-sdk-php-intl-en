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
 * Shared quota information of the billing module
 *
 * @method string getModule() Obtain <p>Billing module<br>Valid values:<br>AKSK: Cloud API anomaly monitoring<br>DNS: DNS threat monitoring<br>SDL: Log analysis<br>DSPM: Data security posture management<br>CSPM: Cloud security posture management<br>CWP: Host security<br>IMAGE_SCAN: Container image scan<br>CONTAINER: Container security<br>NET_SCAN: Network vulnerability scan</p>
 * @method void setModule(string $Module) Set <p>Billing module<br>Valid values:<br>AKSK: Cloud API anomaly monitoring<br>DNS: DNS threat monitoring<br>SDL: Log analysis<br>DSPM: Data security posture management<br>CSPM: Cloud security posture management<br>CWP: Host security<br>IMAGE_SCAN: Container image scan<br>CONTAINER: Container security<br>NET_SCAN: Network vulnerability scan</p>
 * @method boolean getHasOrder() Obtain <p>Whether the module has a valid order. true indicates that there is a valid order and it can be shared; false indicates that there is no valid order and it cannot be shared.</p>
 * @method void setHasOrder(boolean $HasOrder) Set <p>Whether the module has a valid order. true indicates that there is a valid order and it can be shared; false indicates that there is no valid order and it cannot be shared.</p>
 * @method array getSharedAppIDList() Obtain <p>List of AppIDs of accounts with which the module is currently shared. The maximum number is the number of organization members, and duplicates are not supported. An empty array is returned when there is no valid order.</p>
 * @method void setSharedAppIDList(array $SharedAppIDList) Set <p>List of AppIDs of accounts with which the module is currently shared. The maximum number is the number of organization members, and duplicates are not supported. An empty array is returned when there is no valid order.</p>
 * @method array getShareableAppIDList() Obtain <p>List of AppIDs of target accounts with which the module can be shared. The maximum number is the number of organization members, excluding the operator, accounts that have already purchased the module quota, and accounts with which the module quota has been shared by other accounts. An empty array is returned when the operator has no valid order.</p>
 * @method void setShareableAppIDList(array $ShareableAppIDList) Set <p>List of AppIDs of target accounts with which the module can be shared. The maximum number is the number of organization members, excluding the operator, accounts that have already purchased the module quota, and accounts with which the module quota has been shared by other accounts. An empty array is returned when the operator has no valid order.</p>
 * @method string getNonShareableReason() Obtain <p>Reason why the module cannot be shared. Returned only when the target account is a single member. An empty string is returned when the module can be shared. When the module cannot be shared, the value is the same as the exclusion reason of the ModifyShareQuota API:<br>SELF: The target account is the operator.<br>SELF_BOUGHT: The target account has already purchased the module quota.<br>SHARED_BY_OTHER: The module quota has been shared with the target account by another account.<br>NO_ORDER: The operator has no valid order for the module.<br>When the target account consists of multiple members, this parameter is always an empty string. Determine the shareable accounts through ShareableAppIDList.</p>
 * @method void setNonShareableReason(string $NonShareableReason) Set <p>Reason why the module cannot be shared. Returned only when the target account is a single member. An empty string is returned when the module can be shared. When the module cannot be shared, the value is the same as the exclusion reason of the ModifyShareQuota API:<br>SELF: The target account is the operator.<br>SELF_BOUGHT: The target account has already purchased the module quota.<br>SHARED_BY_OTHER: The module quota has been shared with the target account by another account.<br>NO_ORDER: The operator has no valid order for the module.<br>When the target account consists of multiple members, this parameter is always an empty string. Determine the shareable accounts through ShareableAppIDList.</p>
 */
class ShareQuotaModuleInfo extends AbstractModel
{
    /**
     * @var string <p>Billing module<br>Valid values:<br>AKSK: Cloud API anomaly monitoring<br>DNS: DNS threat monitoring<br>SDL: Log analysis<br>DSPM: Data security posture management<br>CSPM: Cloud security posture management<br>CWP: Host security<br>IMAGE_SCAN: Container image scan<br>CONTAINER: Container security<br>NET_SCAN: Network vulnerability scan</p>
     */
    public $Module;

    /**
     * @var boolean <p>Whether the module has a valid order. true indicates that there is a valid order and it can be shared; false indicates that there is no valid order and it cannot be shared.</p>
     */
    public $HasOrder;

    /**
     * @var array <p>List of AppIDs of accounts with which the module is currently shared. The maximum number is the number of organization members, and duplicates are not supported. An empty array is returned when there is no valid order.</p>
     */
    public $SharedAppIDList;

    /**
     * @var array <p>List of AppIDs of target accounts with which the module can be shared. The maximum number is the number of organization members, excluding the operator, accounts that have already purchased the module quota, and accounts with which the module quota has been shared by other accounts. An empty array is returned when the operator has no valid order.</p>
     */
    public $ShareableAppIDList;

    /**
     * @var string <p>Reason why the module cannot be shared. Returned only when the target account is a single member. An empty string is returned when the module can be shared. When the module cannot be shared, the value is the same as the exclusion reason of the ModifyShareQuota API:<br>SELF: The target account is the operator.<br>SELF_BOUGHT: The target account has already purchased the module quota.<br>SHARED_BY_OTHER: The module quota has been shared with the target account by another account.<br>NO_ORDER: The operator has no valid order for the module.<br>When the target account consists of multiple members, this parameter is always an empty string. Determine the shareable accounts through ShareableAppIDList.</p>
     */
    public $NonShareableReason;

    /**
     * @param string $Module <p>Billing module<br>Valid values:<br>AKSK: Cloud API anomaly monitoring<br>DNS: DNS threat monitoring<br>SDL: Log analysis<br>DSPM: Data security posture management<br>CSPM: Cloud security posture management<br>CWP: Host security<br>IMAGE_SCAN: Container image scan<br>CONTAINER: Container security<br>NET_SCAN: Network vulnerability scan</p>
     * @param boolean $HasOrder <p>Whether the module has a valid order. true indicates that there is a valid order and it can be shared; false indicates that there is no valid order and it cannot be shared.</p>
     * @param array $SharedAppIDList <p>List of AppIDs of accounts with which the module is currently shared. The maximum number is the number of organization members, and duplicates are not supported. An empty array is returned when there is no valid order.</p>
     * @param array $ShareableAppIDList <p>List of AppIDs of target accounts with which the module can be shared. The maximum number is the number of organization members, excluding the operator, accounts that have already purchased the module quota, and accounts with which the module quota has been shared by other accounts. An empty array is returned when the operator has no valid order.</p>
     * @param string $NonShareableReason <p>Reason why the module cannot be shared. Returned only when the target account is a single member. An empty string is returned when the module can be shared. When the module cannot be shared, the value is the same as the exclusion reason of the ModifyShareQuota API:<br>SELF: The target account is the operator.<br>SELF_BOUGHT: The target account has already purchased the module quota.<br>SHARED_BY_OTHER: The module quota has been shared with the target account by another account.<br>NO_ORDER: The operator has no valid order for the module.<br>When the target account consists of multiple members, this parameter is always an empty string. Determine the shareable accounts through ShareableAppIDList.</p>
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
        if (array_key_exists("Module",$param) and $param["Module"] !== null) {
            $this->Module = $param["Module"];
        }

        if (array_key_exists("HasOrder",$param) and $param["HasOrder"] !== null) {
            $this->HasOrder = $param["HasOrder"];
        }

        if (array_key_exists("SharedAppIDList",$param) and $param["SharedAppIDList"] !== null) {
            $this->SharedAppIDList = $param["SharedAppIDList"];
        }

        if (array_key_exists("ShareableAppIDList",$param) and $param["ShareableAppIDList"] !== null) {
            $this->ShareableAppIDList = $param["ShareableAppIDList"];
        }

        if (array_key_exists("NonShareableReason",$param) and $param["NonShareableReason"] !== null) {
            $this->NonShareableReason = $param["NonShareableReason"];
        }
    }
}
