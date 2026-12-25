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
 * Account dspm information
 *
 * @method integer getAppID() Obtain <p>APPID</p>
 * @method void setAppID(integer $AppID) Set <p>APPID</p>
 * @method string getUin() Obtain <p>UIN</p>
 * @method void setUin(string $Uin) Set <p>UIN</p>
 * @method string getNickName() Obtain <p>Account nickname.</p>
 * @method void setNickName(string $NickName) Set <p>Account nickname.</p>
 * @method integer getAssetNum() Obtain <p>Number of database assets under the account</p>
 * @method void setAssetNum(integer $AssetNum) Set <p>Number of database assets under the account</p>
 * @method integer getUsedAssetNum() Obtain <p>Number of security analysis database assets enabled under the account</p>
 * @method void setUsedAssetNum(integer $UsedAssetNum) Set <p>Number of security analysis database assets enabled under the account</p>
 * @method integer getIsShared() Obtain <p>Whether it is shared. 1: shared. 2: not shared.</p>
 * @method void setIsShared(integer $IsShared) Set <p>Whether it is shared. 1: shared. 2: not shared.</p>
 * @method integer getIsSelfBuy() Obtain <p>Whether to purchase separately. 1: purchased separately; 2: not purchased separately</p>
 * @method void setIsSelfBuy(integer $IsSelfBuy) Set <p>Whether to purchase separately. 1: purchased separately; 2: not purchased separately</p>
 * @method integer getShareFromAppID() Obtain <p>Quota source account</p>
 * @method void setShareFromAppID(integer $ShareFromAppID) Set <p>Quota source account</p>
 * @method integer getCloudType() Obtain <p>Cloud type (0: Tencent Cloud 1: Amazon Web Services 2: Microsoft Azure 3: Google Cloud 4: Alibaba Cloud 5: Huawei Cloud)</p>
 * @method void setCloudType(integer $CloudType) Set <p>Cloud type (0: Tencent Cloud 1: Amazon Web Services 2: Microsoft Azure 3: Google Cloud 4: Alibaba Cloud 5: Huawei Cloud)</p>
 * @method boolean getIsIsolating() Obtain <p>Whether the account is isolated</p>
 * @method void setIsIsolating(boolean $IsIsolating) Set <p>Whether the account is isolated</p>
 * @method boolean getIsDataCleaning() Obtain <p>Whether data clearing is underway</p>
 * @method void setIsDataCleaning(boolean $IsDataCleaning) Set <p>Whether data clearing is underway</p>
 * @method string getRole() Obtain <p>Group account role (member-ordinary member/admin-admin/delegatedAdmin-delegated admin). It is empty for non-group accounts.</p>
 * @method void setRole(string $Role) Set <p>Group account role (member-ordinary member/admin-admin/delegatedAdmin-delegated admin). It is empty for non-group accounts.</p>
 * @method string getNodeName() Obtain <p>Department name, empty for unassigned departments or non-group accounts</p>
 * @method void setNodeName(string $NodeName) Set <p>Department name, empty for unassigned departments or non-group accounts</p>
 */
class UserDspmInfo extends AbstractModel
{
    /**
     * @var integer <p>APPID</p>
     */
    public $AppID;

    /**
     * @var string <p>UIN</p>
     */
    public $Uin;

    /**
     * @var string <p>Account nickname.</p>
     */
    public $NickName;

    /**
     * @var integer <p>Number of database assets under the account</p>
     */
    public $AssetNum;

    /**
     * @var integer <p>Number of security analysis database assets enabled under the account</p>
     */
    public $UsedAssetNum;

    /**
     * @var integer <p>Whether it is shared. 1: shared. 2: not shared.</p>
     */
    public $IsShared;

    /**
     * @var integer <p>Whether to purchase separately. 1: purchased separately; 2: not purchased separately</p>
     */
    public $IsSelfBuy;

    /**
     * @var integer <p>Quota source account</p>
     */
    public $ShareFromAppID;

    /**
     * @var integer <p>Cloud type (0: Tencent Cloud 1: Amazon Web Services 2: Microsoft Azure 3: Google Cloud 4: Alibaba Cloud 5: Huawei Cloud)</p>
     */
    public $CloudType;

    /**
     * @var boolean <p>Whether the account is isolated</p>
     */
    public $IsIsolating;

    /**
     * @var boolean <p>Whether data clearing is underway</p>
     */
    public $IsDataCleaning;

    /**
     * @var string <p>Group account role (member-ordinary member/admin-admin/delegatedAdmin-delegated admin). It is empty for non-group accounts.</p>
     */
    public $Role;

    /**
     * @var string <p>Department name, empty for unassigned departments or non-group accounts</p>
     */
    public $NodeName;

    /**
     * @param integer $AppID <p>APPID</p>
     * @param string $Uin <p>UIN</p>
     * @param string $NickName <p>Account nickname.</p>
     * @param integer $AssetNum <p>Number of database assets under the account</p>
     * @param integer $UsedAssetNum <p>Number of security analysis database assets enabled under the account</p>
     * @param integer $IsShared <p>Whether it is shared. 1: shared. 2: not shared.</p>
     * @param integer $IsSelfBuy <p>Whether to purchase separately. 1: purchased separately; 2: not purchased separately</p>
     * @param integer $ShareFromAppID <p>Quota source account</p>
     * @param integer $CloudType <p>Cloud type (0: Tencent Cloud 1: Amazon Web Services 2: Microsoft Azure 3: Google Cloud 4: Alibaba Cloud 5: Huawei Cloud)</p>
     * @param boolean $IsIsolating <p>Whether the account is isolated</p>
     * @param boolean $IsDataCleaning <p>Whether data clearing is underway</p>
     * @param string $Role <p>Group account role (member-ordinary member/admin-admin/delegatedAdmin-delegated admin). It is empty for non-group accounts.</p>
     * @param string $NodeName <p>Department name, empty for unassigned departments or non-group accounts</p>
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

        if (array_key_exists("AssetNum",$param) and $param["AssetNum"] !== null) {
            $this->AssetNum = $param["AssetNum"];
        }

        if (array_key_exists("UsedAssetNum",$param) and $param["UsedAssetNum"] !== null) {
            $this->UsedAssetNum = $param["UsedAssetNum"];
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

        if (array_key_exists("CloudType",$param) and $param["CloudType"] !== null) {
            $this->CloudType = $param["CloudType"];
        }

        if (array_key_exists("IsIsolating",$param) and $param["IsIsolating"] !== null) {
            $this->IsIsolating = $param["IsIsolating"];
        }

        if (array_key_exists("IsDataCleaning",$param) and $param["IsDataCleaning"] !== null) {
            $this->IsDataCleaning = $param["IsDataCleaning"];
        }

        if (array_key_exists("Role",$param) and $param["Role"] !== null) {
            $this->Role = $param["Role"];
        }

        if (array_key_exists("NodeName",$param) and $param["NodeName"] !== null) {
            $this->NodeName = $param["NodeName"];
        }
    }
}
