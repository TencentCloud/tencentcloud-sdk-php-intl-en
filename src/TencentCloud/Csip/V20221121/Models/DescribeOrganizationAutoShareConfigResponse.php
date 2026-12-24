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
 * DescribeOrganizationAutoShareConfig response structure.
 *
 * @method boolean getEnabled() Obtain Auto share switch. true indicates that auto share is enabled, and false indicates that it is disabled. If no configuration has been saved, false is returned.
 * @method void setEnabled(boolean $Enabled) Set Auto share switch. true indicates that auto share is enabled, and false indicates that it is disabled. If no configuration has been saved, false is returned.
 * @method integer getOwnerAppID() Obtain AppID of the order account that serves as the share source. If no configuration has been saved, the AppID of the current account is returned.
 * @method void setOwnerAppID(integer $OwnerAppID) Set AppID of the order account that serves as the share source. If no configuration has been saved, the AppID of the current account is returned.
 * @method string getOwnerInvalidReason() Obtain Reason why the saved order account is invalid. An empty string indicates that the account is normal or no configuration has been saved.
Valid values:
OWNER_LEFT_ORGANIZATION: The order account has left the organization.
OWNER_NOT_ADMIN: The order account is still in the organization but is no longer an admin or delegated admin.
Note: During the invalidity period, auto share is suspended, the original configuration is still displayed, and you need to select an order account again and save it.
 * @method void setOwnerInvalidReason(string $OwnerInvalidReason) Set Reason why the saved order account is invalid. An empty string indicates that the account is normal or no configuration has been saved.
Valid values:
OWNER_LEFT_ORGANIZATION: The order account has left the organization.
OWNER_NOT_ADMIN: The order account is still in the organization but is no longer an admin or delegated admin.
Note: During the invalidity period, auto share is suspended, the original configuration is still displayed, and you need to select an order account again and save it.
 * @method boolean getOwnerManageAllMembers() Obtain Indicates whether the order account can manage all organization members. true indicates that the order account can manage all members, and false indicates that the order account can manage only some members or has become invalid.
Note: If OwnerInvalidReason is empty and this field is false, the order account manages only some members. Auto share is still executed based on its management scope, but you need to select an order account that can manage all organization members before saving again.
 * @method void setOwnerManageAllMembers(boolean $OwnerManageAllMembers) Set Indicates whether the order account can manage all organization members. true indicates that the order account can manage all members, and false indicates that the order account can manage only some members or has become invalid.
Note: If OwnerInvalidReason is empty and this field is false, the order account manages only some members. Auto share is still executed based on its management scope, but you need to select an order account that can manage all organization members before saving again.
 * @method string getAccountScope() Obtain Account scope of auto share
Valid values:
ALL: All organization accounts
ADMIN: Admin and delegated admin
Note: An empty string is returned if no configuration has been saved.
 * @method void setAccountScope(string $AccountScope) Set Account scope of auto share
Valid values:
ALL: All organization accounts
ADMIN: Admin and delegated admin
Note: An empty string is returned if no configuration has been saved.
 * @method array getModuleList() Obtain Auto share configuration of the unified share billing module, returned in ascending order by module enum values. There are 8 modules in total, excluding COS audit. Enabled indicates whether auto share is enabled for the module. To share COS audit, use the ModifyCosAuditMonitorAccount API.
 * @method void setModuleList(array $ModuleList) Set Auto share configuration of the unified share billing module, returned in ascending order by module enum values. There are 8 modules in total, excluding COS audit. Enabled indicates whether auto share is enabled for the module. To share COS audit, use the ModifyCosAuditMonitorAccount API.
 * @method array getOwnerAccountList() Obtain List of account information that can be used as the source order account for sharing. It includes the current account itself or accounts within its management scope among the current organization admins and delegated admins. Delegated admins that manage only some members are also returned, and are distinguished by ManageAllMembers. Such accounts cannot be saved as order accounts. If a saved order account is not in the list, select an order account from the list again and save it.
 * @method void setOwnerAccountList(array $OwnerAccountList) Set List of account information that can be used as the source order account for sharing. It includes the current account itself or accounts within its management scope among the current organization admins and delegated admins. Delegated admins that manage only some members are also returned, and are distinguished by ManageAllMembers. Such accounts cannot be saved as order accounts. If a saved order account is not in the list, select an order account from the list again and save it.
 * @method string getRequestId() Obtain The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
 * @method void setRequestId(string $RequestId) Set The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
 */
class DescribeOrganizationAutoShareConfigResponse extends AbstractModel
{
    /**
     * @var boolean Auto share switch. true indicates that auto share is enabled, and false indicates that it is disabled. If no configuration has been saved, false is returned.
     */
    public $Enabled;

    /**
     * @var integer AppID of the order account that serves as the share source. If no configuration has been saved, the AppID of the current account is returned.
     */
    public $OwnerAppID;

    /**
     * @var string Reason why the saved order account is invalid. An empty string indicates that the account is normal or no configuration has been saved.
Valid values:
OWNER_LEFT_ORGANIZATION: The order account has left the organization.
OWNER_NOT_ADMIN: The order account is still in the organization but is no longer an admin or delegated admin.
Note: During the invalidity period, auto share is suspended, the original configuration is still displayed, and you need to select an order account again and save it.
     */
    public $OwnerInvalidReason;

    /**
     * @var boolean Indicates whether the order account can manage all organization members. true indicates that the order account can manage all members, and false indicates that the order account can manage only some members or has become invalid.
Note: If OwnerInvalidReason is empty and this field is false, the order account manages only some members. Auto share is still executed based on its management scope, but you need to select an order account that can manage all organization members before saving again.
     */
    public $OwnerManageAllMembers;

    /**
     * @var string Account scope of auto share
Valid values:
ALL: All organization accounts
ADMIN: Admin and delegated admin
Note: An empty string is returned if no configuration has been saved.
     */
    public $AccountScope;

    /**
     * @var array Auto share configuration of the unified share billing module, returned in ascending order by module enum values. There are 8 modules in total, excluding COS audit. Enabled indicates whether auto share is enabled for the module. To share COS audit, use the ModifyCosAuditMonitorAccount API.
     */
    public $ModuleList;

    /**
     * @var array List of account information that can be used as the source order account for sharing. It includes the current account itself or accounts within its management scope among the current organization admins and delegated admins. Delegated admins that manage only some members are also returned, and are distinguished by ManageAllMembers. Such accounts cannot be saved as order accounts. If a saved order account is not in the list, select an order account from the list again and save it.
     */
    public $OwnerAccountList;

    /**
     * @var string The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
     */
    public $RequestId;

    /**
     * @param boolean $Enabled Auto share switch. true indicates that auto share is enabled, and false indicates that it is disabled. If no configuration has been saved, false is returned.
     * @param integer $OwnerAppID AppID of the order account that serves as the share source. If no configuration has been saved, the AppID of the current account is returned.
     * @param string $OwnerInvalidReason Reason why the saved order account is invalid. An empty string indicates that the account is normal or no configuration has been saved.
Valid values:
OWNER_LEFT_ORGANIZATION: The order account has left the organization.
OWNER_NOT_ADMIN: The order account is still in the organization but is no longer an admin or delegated admin.
Note: During the invalidity period, auto share is suspended, the original configuration is still displayed, and you need to select an order account again and save it.
     * @param boolean $OwnerManageAllMembers Indicates whether the order account can manage all organization members. true indicates that the order account can manage all members, and false indicates that the order account can manage only some members or has become invalid.
Note: If OwnerInvalidReason is empty and this field is false, the order account manages only some members. Auto share is still executed based on its management scope, but you need to select an order account that can manage all organization members before saving again.
     * @param string $AccountScope Account scope of auto share
Valid values:
ALL: All organization accounts
ADMIN: Admin and delegated admin
Note: An empty string is returned if no configuration has been saved.
     * @param array $ModuleList Auto share configuration of the unified share billing module, returned in ascending order by module enum values. There are 8 modules in total, excluding COS audit. Enabled indicates whether auto share is enabled for the module. To share COS audit, use the ModifyCosAuditMonitorAccount API.
     * @param array $OwnerAccountList List of account information that can be used as the source order account for sharing. It includes the current account itself or accounts within its management scope among the current organization admins and delegated admins. Delegated admins that manage only some members are also returned, and are distinguished by ManageAllMembers. Such accounts cannot be saved as order accounts. If a saved order account is not in the list, select an order account from the list again and save it.
     * @param string $RequestId The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("OwnerAppID",$param) and $param["OwnerAppID"] !== null) {
            $this->OwnerAppID = $param["OwnerAppID"];
        }

        if (array_key_exists("OwnerInvalidReason",$param) and $param["OwnerInvalidReason"] !== null) {
            $this->OwnerInvalidReason = $param["OwnerInvalidReason"];
        }

        if (array_key_exists("OwnerManageAllMembers",$param) and $param["OwnerManageAllMembers"] !== null) {
            $this->OwnerManageAllMembers = $param["OwnerManageAllMembers"];
        }

        if (array_key_exists("AccountScope",$param) and $param["AccountScope"] !== null) {
            $this->AccountScope = $param["AccountScope"];
        }

        if (array_key_exists("ModuleList",$param) and $param["ModuleList"] !== null) {
            $this->ModuleList = [];
            foreach ($param["ModuleList"] as $key => $value){
                $obj = new AutoShareModule();
                $obj->deserialize($value);
                array_push($this->ModuleList, $obj);
            }
        }

        if (array_key_exists("OwnerAccountList",$param) and $param["OwnerAccountList"] !== null) {
            $this->OwnerAccountList = [];
            foreach ($param["OwnerAccountList"] as $key => $value){
                $obj = new AutoShareOwnerAccount();
                $obj->deserialize($value);
                array_push($this->OwnerAccountList, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
