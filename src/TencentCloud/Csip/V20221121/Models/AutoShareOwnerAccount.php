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
 * Optional order account information
 *
 * @method integer getAppID() Obtain Account AppID.
 * @method void setAppID(integer $AppID) Set Account AppID.
 * @method string getUin() Obtain Account UIN.
 * @method void setUin(string $Uin) Set Account UIN.
 * @method string getNickName() Obtain Account nickname. For multi-cloud accounts, the identifier name set by the account is returned first.
 * @method void setNickName(string $NickName) Set Account nickname. For multi-cloud accounts, the identifier name set by the account is returned first.
 * @method integer getCloudType() Obtain Cloud type of the account
Valid values:
0: Tencent Cloud
1: AWS
2: Microsoft Azure
3: Google Cloud
4: Alibaba Cloud
5: Huawei Cloud
 * @method void setCloudType(integer $CloudType) Set Cloud type of the account
Valid values:
0: Tencent Cloud
1: AWS
2: Microsoft Azure
3: Google Cloud
4: Alibaba Cloud
5: Huawei Cloud
 * @method boolean getManageAllMembers() Obtain Indicates whether the account can manage all group members. true: Can manage all members; false: A delegated administrator that can manage only some members and cannot be saved as an order account.
 * @method void setManageAllMembers(boolean $ManageAllMembers) Set Indicates whether the account can manage all group members. true: Can manage all members; false: A delegated administrator that can manage only some members and cannot be saved as an order account.
 */
class AutoShareOwnerAccount extends AbstractModel
{
    /**
     * @var integer Account AppID.
     */
    public $AppID;

    /**
     * @var string Account UIN.
     */
    public $Uin;

    /**
     * @var string Account nickname. For multi-cloud accounts, the identifier name set by the account is returned first.
     */
    public $NickName;

    /**
     * @var integer Cloud type of the account
Valid values:
0: Tencent Cloud
1: AWS
2: Microsoft Azure
3: Google Cloud
4: Alibaba Cloud
5: Huawei Cloud
     */
    public $CloudType;

    /**
     * @var boolean Indicates whether the account can manage all group members. true: Can manage all members; false: A delegated administrator that can manage only some members and cannot be saved as an order account.
     */
    public $ManageAllMembers;

    /**
     * @param integer $AppID Account AppID.
     * @param string $Uin Account UIN.
     * @param string $NickName Account nickname. For multi-cloud accounts, the identifier name set by the account is returned first.
     * @param integer $CloudType Cloud type of the account
Valid values:
0: Tencent Cloud
1: AWS
2: Microsoft Azure
3: Google Cloud
4: Alibaba Cloud
5: Huawei Cloud
     * @param boolean $ManageAllMembers Indicates whether the account can manage all group members. true: Can manage all members; false: A delegated administrator that can manage only some members and cannot be saved as an order account.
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

        if (array_key_exists("CloudType",$param) and $param["CloudType"] !== null) {
            $this->CloudType = $param["CloudType"];
        }

        if (array_key_exists("ManageAllMembers",$param) and $param["ManageAllMembers"] !== null) {
            $this->ManageAllMembers = $param["ManageAllMembers"];
        }
    }
}
