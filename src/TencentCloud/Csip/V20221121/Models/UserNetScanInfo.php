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
 * Network risk scan quota information of the account
 *
 * @method integer getAppID() Obtain Account AppID.
 * @method void setAppID(integer $AppID) Set Account AppID.
 * @method string getUin() Obtain Account UIN. If the account is not a group member, this parameter is an empty string.
 * @method void setUin(string $Uin) Set Account UIN. If the account is not a group member, this parameter is an empty string.
 * @method string getNickName() Obtain Account nickname. If the account is not a group member, this parameter is an empty string.
 * @method void setNickName(string $NickName) Set Account nickname. If the account is not a group member, this parameter is an empty string.
 * @method integer getNetScanNum() Obtain Network risk scan quota of the order to which the account belongs, in the unit of times. For a trial order, this parameter is the trial quota. If there is no quota, this parameter is 0.
 * @method void setNetScanNum(integer $NetScanNum) Set Network risk scan quota of the order to which the account belongs, in the unit of times. For a trial order, this parameter is the trial quota. If there is no quota, this parameter is 0.
 * @method integer getUsedCount() Obtain Quota used by the order to which the account belongs in the current billing cycle, in the unit of times. It is reset by billing cycle and includes the consumption of shared accounts. If there is no quota, this parameter is 0.
 * @method void setUsedCount(integer $UsedCount) Set Quota used by the order to which the account belongs in the current billing cycle, in the unit of times. It is reset by billing cycle and includes the consumption of shared accounts. If there is no quota, this parameter is 0.
 * @method integer getIsShared() Obtain Indicates whether the network risk scan quota is shared by other accounts
Valid values:
1: Shared
2: Not shared
If the account has purchased the quota independently, this parameter is always 2.
 * @method void setIsShared(integer $IsShared) Set Indicates whether the network risk scan quota is shared by other accounts
Valid values:
1: Shared
2: Not shared
If the account has purchased the quota independently, this parameter is always 2.
 * @method integer getIsSelfBuy() Obtain Indicates whether the account has purchased the network risk scan quota independently (including orders in the official, isolated, and trial states)
Valid values:
1: Purchased independently
2: Not purchased independently
 * @method void setIsSelfBuy(integer $IsSelfBuy) Set Indicates whether the account has purchased the network risk scan quota independently (including orders in the official, isolated, and trial states)
Valid values:
1: Purchased independently
2: Not purchased independently
 * @method integer getShareFromAppID() Obtain AppID of the account to which the quota belongs. If the quota is purchased independently, this parameter is the account itself. If the quota is shared, this parameter is the account that shares the quota. If there is no quota, this parameter is 0.
 * @method void setShareFromAppID(integer $ShareFromAppID) Set AppID of the account to which the quota belongs. If the quota is purchased independently, this parameter is the account itself. If the quota is shared, this parameter is the account that shares the quota. If there is no quota, this parameter is 0.
 * @method string getRole() Obtain Role of the account in the group
Valid values:
admin: administrator
delegatedAdmin: delegated administrator
member: member
If the account is not a member of the group, this parameter is an empty string.
 * @method void setRole(string $Role) Set Role of the account in the group
Valid values:
admin: administrator
delegatedAdmin: delegated administrator
member: member
If the account is not a member of the group, this parameter is an empty string.
 * @method string getDepartment() Obtain Name of the department to which the account belongs. If no department is set, this parameter is an empty string.
 * @method void setDepartment(string $Department) Set Name of the department to which the account belongs. If no department is set, this parameter is an empty string.
 * @method integer getCloudType() Obtain Cloud type of the account
Valid values:
0: Tencent Cloud
1: Amazon Web Services
2: Microsoft Azure
3: Google Cloud
4: Alibaba Cloud
5: Huawei Cloud
6: Tencent Private Cloud
 * @method void setCloudType(integer $CloudType) Set Cloud type of the account
Valid values:
0: Tencent Cloud
1: Amazon Web Services
2: Microsoft Azure
3: Google Cloud
4: Alibaba Cloud
5: Huawei Cloud
6: Tencent Private Cloud
 */
class UserNetScanInfo extends AbstractModel
{
    /**
     * @var integer Account AppID.
     */
    public $AppID;

    /**
     * @var string Account UIN. If the account is not a group member, this parameter is an empty string.
     */
    public $Uin;

    /**
     * @var string Account nickname. If the account is not a group member, this parameter is an empty string.
     */
    public $NickName;

    /**
     * @var integer Network risk scan quota of the order to which the account belongs, in the unit of times. For a trial order, this parameter is the trial quota. If there is no quota, this parameter is 0.
     */
    public $NetScanNum;

    /**
     * @var integer Quota used by the order to which the account belongs in the current billing cycle, in the unit of times. It is reset by billing cycle and includes the consumption of shared accounts. If there is no quota, this parameter is 0.
     */
    public $UsedCount;

    /**
     * @var integer Indicates whether the network risk scan quota is shared by other accounts
Valid values:
1: Shared
2: Not shared
If the account has purchased the quota independently, this parameter is always 2.
     */
    public $IsShared;

    /**
     * @var integer Indicates whether the account has purchased the network risk scan quota independently (including orders in the official, isolated, and trial states)
Valid values:
1: Purchased independently
2: Not purchased independently
     */
    public $IsSelfBuy;

    /**
     * @var integer AppID of the account to which the quota belongs. If the quota is purchased independently, this parameter is the account itself. If the quota is shared, this parameter is the account that shares the quota. If there is no quota, this parameter is 0.
     */
    public $ShareFromAppID;

    /**
     * @var string Role of the account in the group
Valid values:
admin: administrator
delegatedAdmin: delegated administrator
member: member
If the account is not a member of the group, this parameter is an empty string.
     */
    public $Role;

    /**
     * @var string Name of the department to which the account belongs. If no department is set, this parameter is an empty string.
     */
    public $Department;

    /**
     * @var integer Cloud type of the account
Valid values:
0: Tencent Cloud
1: Amazon Web Services
2: Microsoft Azure
3: Google Cloud
4: Alibaba Cloud
5: Huawei Cloud
6: Tencent Private Cloud
     */
    public $CloudType;

    /**
     * @param integer $AppID Account AppID.
     * @param string $Uin Account UIN. If the account is not a group member, this parameter is an empty string.
     * @param string $NickName Account nickname. If the account is not a group member, this parameter is an empty string.
     * @param integer $NetScanNum Network risk scan quota of the order to which the account belongs, in the unit of times. For a trial order, this parameter is the trial quota. If there is no quota, this parameter is 0.
     * @param integer $UsedCount Quota used by the order to which the account belongs in the current billing cycle, in the unit of times. It is reset by billing cycle and includes the consumption of shared accounts. If there is no quota, this parameter is 0.
     * @param integer $IsShared Indicates whether the network risk scan quota is shared by other accounts
Valid values:
1: Shared
2: Not shared
If the account has purchased the quota independently, this parameter is always 2.
     * @param integer $IsSelfBuy Indicates whether the account has purchased the network risk scan quota independently (including orders in the official, isolated, and trial states)
Valid values:
1: Purchased independently
2: Not purchased independently
     * @param integer $ShareFromAppID AppID of the account to which the quota belongs. If the quota is purchased independently, this parameter is the account itself. If the quota is shared, this parameter is the account that shares the quota. If there is no quota, this parameter is 0.
     * @param string $Role Role of the account in the group
Valid values:
admin: administrator
delegatedAdmin: delegated administrator
member: member
If the account is not a member of the group, this parameter is an empty string.
     * @param string $Department Name of the department to which the account belongs. If no department is set, this parameter is an empty string.
     * @param integer $CloudType Cloud type of the account
Valid values:
0: Tencent Cloud
1: Amazon Web Services
2: Microsoft Azure
3: Google Cloud
4: Alibaba Cloud
5: Huawei Cloud
6: Tencent Private Cloud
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
        if (array_key_exists("AppID",$param) and $param["AppID"] !== null) {
            $this->AppID = $param["AppID"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("NickName",$param) and $param["NickName"] !== null) {
            $this->NickName = $param["NickName"];
        }

        if (array_key_exists("NetScanNum",$param) and $param["NetScanNum"] !== null) {
            $this->NetScanNum = $param["NetScanNum"];
        }

        if (array_key_exists("UsedCount",$param) and $param["UsedCount"] !== null) {
            $this->UsedCount = $param["UsedCount"];
        }

        if (array_key_exists("IsShared",$param) and $param["IsShared"] !== null) {
            $this->IsShared = $param["IsShared"];
        }

        if (array_key_exists("IsSelfBuy",$param) and $param["IsSelfBuy"] !== null) {
            $this->IsSelfBuy = $param["IsSelfBuy"];
        }

        if (array_key_exists("ShareFromAppID",$param) and $param["ShareFromAppID"] !== null) {
            $this->ShareFromAppID = $param["ShareFromAppID"];
        }

        if (array_key_exists("Role",$param) and $param["Role"] !== null) {
            $this->Role = $param["Role"];
        }

        if (array_key_exists("Department",$param) and $param["Department"] !== null) {
            $this->Department = $param["Department"];
        }

        if (array_key_exists("CloudType",$param) and $param["CloudType"] !== null) {
            $this->CloudType = $param["CloudType"];
        }
    }
}
