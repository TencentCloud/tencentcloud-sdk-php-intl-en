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
 * Container image scanning quota information of the account.
 *
 * @method integer getAppID() Obtain Account AppID.
 * @method void setAppID(integer $AppID) Set Account AppID.
 * @method string getUin() Obtain Account UIN. If the account is not a member of the organization, this parameter is an empty string.
 * @method void setUin(string $Uin) Set Account UIN. If the account is not a member of the organization, this parameter is an empty string.
 * @method string getNickName() Obtain Account nickname. If the account is not a member of the organization, this parameter is an empty string.
 * @method void setNickName(string $NickName) Set Account nickname. If the account is not a member of the organization, this parameter is an empty string.
 * @method integer getImageScanNum() Obtain Container image scanning quota of the corresponding order, in the unit of times. For a formal order, this parameter indicates the purchased quota. For a trial order, this parameter indicates the trial quota. If no quota is available, this parameter is 0.
 * @method void setImageScanNum(integer $ImageScanNum) Set Container image scanning quota of the corresponding order, in the unit of times. For a formal order, this parameter indicates the purchased quota. For a trial order, this parameter indicates the trial quota. If no quota is available, this parameter is 0.
 * @method integer getUsedCount() Obtain Quota used by the corresponding order in the current billing cycle, in the unit of times. This parameter is reset in each billing cycle. If no quota is available, this parameter is 0.
 * @method void setUsedCount(integer $UsedCount) Set Quota used by the corresponding order in the current billing cycle, in the unit of times. This parameter is reset in each billing cycle. If no quota is available, this parameter is 0.
 * @method integer getTrialStatus() Obtain Whether the corresponding order is a trial order.
Valid values:
0: Non-trial (formal order, isolated order, or no order)
1: Trial
The quota fields of trial orders and formal orders have the same semantics. The frontend uses this parameter to identify accounts in trial.
 * @method void setTrialStatus(integer $TrialStatus) Set Whether the corresponding order is a trial order.
Valid values:
0: Non-trial (formal order, isolated order, or no order)
1: Trial
The quota fields of trial orders and formal orders have the same semantics. The frontend uses this parameter to identify accounts in trial.
 * @method integer getIsShared() Obtain Whether the container image scanning quota is shared with other accounts.
Valid values:
1: Shared
2: Not shared
If the account has purchased the quota independently, this parameter is always 2.
 * @method void setIsShared(integer $IsShared) Set Whether the container image scanning quota is shared with other accounts.
Valid values:
1: Shared
2: Not shared
If the account has purchased the quota independently, this parameter is always 2.
 * @method integer getIsSelfBuy() Obtain Whether the container image scanning quota is purchased independently (including formal, isolated, and trial orders).
Valid values:
1: Purchased independently
2: Not purchased independently
 * @method void setIsSelfBuy(integer $IsSelfBuy) Set Whether the container image scanning quota is purchased independently (including formal, isolated, and trial orders).
Valid values:
1: Purchased independently
2: Not purchased independently
 * @method integer getShareFromAppID() Obtain AppID of the account to which the quota order belongs. If the quota is purchased independently, this parameter is the account itself. If the quota is shared, this parameter is the account that shares the quota. If there is no quota, this parameter is 0.
 * @method void setShareFromAppID(integer $ShareFromAppID) Set AppID of the account to which the quota order belongs. If the quota is purchased independently, this parameter is the account itself. If the quota is shared, this parameter is the account that shares the quota. If there is no quota, this parameter is 0.
 * @method string getShareFromNickName() Obtain Nickname of the account corresponding to ShareFromAppID. If there is no quota or the account is not a group member, this parameter is an empty string.
 * @method void setShareFromNickName(string $ShareFromNickName) Set Nickname of the account corresponding to ShareFromAppID. If there is no quota or the account is not a group member, this parameter is an empty string.
 * @method string getRole() Obtain Role of the account in the group
Valid values:
admin: Administrator
delegatedAdmin: Delegated administrator
member: Member
If the account is not a group member, this parameter is an empty string.
 * @method void setRole(string $Role) Set Role of the account in the group
Valid values:
admin: Administrator
delegatedAdmin: Delegated administrator
member: Member
If the account is not a group member, this parameter is an empty string.
 * @method string getDepartment() Obtain Department name of the account. If no department is set, this parameter is an empty string.
 * @method void setDepartment(string $Department) Set Department name of the account. If no department is set, this parameter is an empty string.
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
class UserImageScanInfo extends AbstractModel
{
    /**
     * @var integer Account AppID.
     */
    public $AppID;

    /**
     * @var string Account UIN. If the account is not a member of the organization, this parameter is an empty string.
     */
    public $Uin;

    /**
     * @var string Account nickname. If the account is not a member of the organization, this parameter is an empty string.
     */
    public $NickName;

    /**
     * @var integer Container image scanning quota of the corresponding order, in the unit of times. For a formal order, this parameter indicates the purchased quota. For a trial order, this parameter indicates the trial quota. If no quota is available, this parameter is 0.
     */
    public $ImageScanNum;

    /**
     * @var integer Quota used by the corresponding order in the current billing cycle, in the unit of times. This parameter is reset in each billing cycle. If no quota is available, this parameter is 0.
     */
    public $UsedCount;

    /**
     * @var integer Whether the corresponding order is a trial order.
Valid values:
0: Non-trial (formal order, isolated order, or no order)
1: Trial
The quota fields of trial orders and formal orders have the same semantics. The frontend uses this parameter to identify accounts in trial.
     */
    public $TrialStatus;

    /**
     * @var integer Whether the container image scanning quota is shared with other accounts.
Valid values:
1: Shared
2: Not shared
If the account has purchased the quota independently, this parameter is always 2.
     */
    public $IsShared;

    /**
     * @var integer Whether the container image scanning quota is purchased independently (including formal, isolated, and trial orders).
Valid values:
1: Purchased independently
2: Not purchased independently
     */
    public $IsSelfBuy;

    /**
     * @var integer AppID of the account to which the quota order belongs. If the quota is purchased independently, this parameter is the account itself. If the quota is shared, this parameter is the account that shares the quota. If there is no quota, this parameter is 0.
     */
    public $ShareFromAppID;

    /**
     * @var string Nickname of the account corresponding to ShareFromAppID. If there is no quota or the account is not a group member, this parameter is an empty string.
     */
    public $ShareFromNickName;

    /**
     * @var string Role of the account in the group
Valid values:
admin: Administrator
delegatedAdmin: Delegated administrator
member: Member
If the account is not a group member, this parameter is an empty string.
     */
    public $Role;

    /**
     * @var string Department name of the account. If no department is set, this parameter is an empty string.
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
     * @param string $Uin Account UIN. If the account is not a member of the organization, this parameter is an empty string.
     * @param string $NickName Account nickname. If the account is not a member of the organization, this parameter is an empty string.
     * @param integer $ImageScanNum Container image scanning quota of the corresponding order, in the unit of times. For a formal order, this parameter indicates the purchased quota. For a trial order, this parameter indicates the trial quota. If no quota is available, this parameter is 0.
     * @param integer $UsedCount Quota used by the corresponding order in the current billing cycle, in the unit of times. This parameter is reset in each billing cycle. If no quota is available, this parameter is 0.
     * @param integer $TrialStatus Whether the corresponding order is a trial order.
Valid values:
0: Non-trial (formal order, isolated order, or no order)
1: Trial
The quota fields of trial orders and formal orders have the same semantics. The frontend uses this parameter to identify accounts in trial.
     * @param integer $IsShared Whether the container image scanning quota is shared with other accounts.
Valid values:
1: Shared
2: Not shared
If the account has purchased the quota independently, this parameter is always 2.
     * @param integer $IsSelfBuy Whether the container image scanning quota is purchased independently (including formal, isolated, and trial orders).
Valid values:
1: Purchased independently
2: Not purchased independently
     * @param integer $ShareFromAppID AppID of the account to which the quota order belongs. If the quota is purchased independently, this parameter is the account itself. If the quota is shared, this parameter is the account that shares the quota. If there is no quota, this parameter is 0.
     * @param string $ShareFromNickName Nickname of the account corresponding to ShareFromAppID. If there is no quota or the account is not a group member, this parameter is an empty string.
     * @param string $Role Role of the account in the group
Valid values:
admin: Administrator
delegatedAdmin: Delegated administrator
member: Member
If the account is not a group member, this parameter is an empty string.
     * @param string $Department Department name of the account. If no department is set, this parameter is an empty string.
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

        if (array_key_exists("ImageScanNum",$param) and $param["ImageScanNum"] !== null) {
            $this->ImageScanNum = $param["ImageScanNum"];
        }

        if (array_key_exists("UsedCount",$param) and $param["UsedCount"] !== null) {
            $this->UsedCount = $param["UsedCount"];
        }

        if (array_key_exists("TrialStatus",$param) and $param["TrialStatus"] !== null) {
            $this->TrialStatus = $param["TrialStatus"];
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

        if (array_key_exists("ShareFromNickName",$param) and $param["ShareFromNickName"] !== null) {
            $this->ShareFromNickName = $param["ShareFromNickName"];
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
