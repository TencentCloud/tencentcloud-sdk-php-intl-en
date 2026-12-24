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
 * Account security lake quantity information.
 *
 * @method integer getAppID() Obtain APPID
 * @method void setAppID(integer $AppID) Set APPID
 * @method string getUin() Obtain UIN
 * @method void setUin(string $Uin) Set UIN
 * @method string getNickName() Obtain Account nickname.
 * @method void setNickName(string $NickName) Set Account nickname.
 * @method string getNodeName() Obtain Affiliated department.
 * @method void setNodeName(string $NodeName) Set Affiliated department.
 * @method integer getLogIngestion() Obtain Log access volume under the account.
 * @method void setLogIngestion(integer $LogIngestion) Set Log access volume under the account.
 * @method integer getLogStorage() Obtain Log storage volume under the account.
 * @method void setLogStorage(integer $LogStorage) Set Log storage volume under the account.
 * @method integer getIsShared() Obtain Whether it is shared. 1: shared; 2: not shared.
 * @method void setIsShared(integer $IsShared) Set Whether it is shared. 1: shared; 2: not shared.
 * @method integer getIsSelfBuy() Obtain Whether it is purchased separately. 1-Purchased separately; 2-Not purchased separately.
 * @method void setIsSelfBuy(integer $IsSelfBuy) Set Whether it is purchased separately. 1-Purchased separately; 2-Not purchased separately.
 * @method integer getShareFromAppID() Obtain Quota source account.
 * @method void setShareFromAppID(integer $ShareFromAppID) Set Quota source account.
 * @method boolean getIsIsolating() Obtain Whether it is isolated.
 * @method void setIsIsolating(boolean $IsIsolating) Set Whether it is isolated.
 * @method boolean getIsDataCleaning() Obtain Whether it is being cleaned.
 * @method void setIsDataCleaning(boolean $IsDataCleaning) Set Whether it is being cleaned.
 * @method integer getCloudType() Obtain Cloud type.
 * @method void setCloudType(integer $CloudType) Set Cloud type.
 */
class UserSecurityLakeInfo extends AbstractModel
{
    /**
     * @var integer APPID
     */
    public $AppID;

    /**
     * @var string UIN
     */
    public $Uin;

    /**
     * @var string Account nickname.
     */
    public $NickName;

    /**
     * @var string Affiliated department.
     */
    public $NodeName;

    /**
     * @var integer Log access volume under the account.
     */
    public $LogIngestion;

    /**
     * @var integer Log storage volume under the account.
     */
    public $LogStorage;

    /**
     * @var integer Whether it is shared. 1: shared; 2: not shared.
     */
    public $IsShared;

    /**
     * @var integer Whether it is purchased separately. 1-Purchased separately; 2-Not purchased separately.
     */
    public $IsSelfBuy;

    /**
     * @var integer Quota source account.
     */
    public $ShareFromAppID;

    /**
     * @var boolean Whether it is isolated.
     */
    public $IsIsolating;

    /**
     * @var boolean Whether it is being cleaned.
     */
    public $IsDataCleaning;

    /**
     * @var integer Cloud type.
     */
    public $CloudType;

    /**
     * @param integer $AppID APPID
     * @param string $Uin UIN
     * @param string $NickName Account nickname.
     * @param string $NodeName Affiliated department.
     * @param integer $LogIngestion Log access volume under the account.
     * @param integer $LogStorage Log storage volume under the account.
     * @param integer $IsShared Whether it is shared. 1: shared; 2: not shared.
     * @param integer $IsSelfBuy Whether it is purchased separately. 1-Purchased separately; 2-Not purchased separately.
     * @param integer $ShareFromAppID Quota source account.
     * @param boolean $IsIsolating Whether it is isolated.
     * @param boolean $IsDataCleaning Whether it is being cleaned.
     * @param integer $CloudType Cloud type.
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

        if (array_key_exists("NodeName",$param) and $param["NodeName"] !== null) {
            $this->NodeName = $param["NodeName"];
        }

        if (array_key_exists("LogIngestion",$param) and $param["LogIngestion"] !== null) {
            $this->LogIngestion = $param["LogIngestion"];
        }

        if (array_key_exists("LogStorage",$param) and $param["LogStorage"] !== null) {
            $this->LogStorage = $param["LogStorage"];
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

        if (array_key_exists("IsIsolating",$param) and $param["IsIsolating"] !== null) {
            $this->IsIsolating = $param["IsIsolating"];
        }

        if (array_key_exists("IsDataCleaning",$param) and $param["IsDataCleaning"] !== null) {
            $this->IsDataCleaning = $param["IsDataCleaning"];
        }

        if (array_key_exists("CloudType",$param) and $param["CloudType"] !== null) {
            $this->CloudType = $param["CloudType"];
        }
    }
}
