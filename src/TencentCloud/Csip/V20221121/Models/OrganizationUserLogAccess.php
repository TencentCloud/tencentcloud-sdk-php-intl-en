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
 * Log storage status of organization members.
 *
 * @method integer getAppId() Obtain <p>Account AppID.</p>
 * @method void setAppId(integer $AppId) Set <p>Account AppID.</p>
 * @method string getUin() Obtain <p>Account Uin information.</p>
 * @method void setUin(string $Uin) Set <p>Account Uin information.</p>
 * @method string getNickName() Obtain <p>Nickname.</p>
 * @method void setNickName(string $NickName) Set <p>Nickname.</p>
 * @method string getNodeName() Obtain <p>Department.</p>
 * @method void setNodeName(string $NodeName) Set <p>Department.</p>
 * @method string getJoinType() Obtain <p>Join method.</p>
 * @method void setJoinType(string $JoinType) Set <p>Join method.</p>
 * @method array getProductList() Obtain <p>List of enabled products.</p>
 * @method void setProductList(array $ProductList) Set <p>List of enabled products.</p>
 * @method integer getCloudType() Obtain <p>Cloud account type.</p>
 * @method void setCloudType(integer $CloudType) Set <p>Cloud account type.</p>
 * @method string getMemberId() Obtain <p>Member ID.</p>
 * @method void setMemberId(string $MemberId) Set <p>Member ID.</p>
 * @method integer getIsShared() Obtain <p>Whether it is shared: 1 indicates shared, and 2 indicates not shared.</p>
 * @method void setIsShared(integer $IsShared) Set <p>Whether it is shared: 1 indicates shared, and 2 indicates not shared.</p>
 * @method integer getIsSelfBuy() Obtain <p>Whether it is self-purchased: 1 indicates self-purchased, and 2 indicates not self-purchased.</p>
 * @method void setIsSelfBuy(integer $IsSelfBuy) Set <p>Whether it is self-purchased: 1 indicates self-purchased, and 2 indicates not self-purchased.</p>
 * @method string getVersion() Obtain <p>Version of the currently written log format. If no version is recorded, it is V1.</p>Valid values: V1: old version; V2: new version.
 * @method void setVersion(string $Version) Set <p>Version of the currently written log format. If no version is recorded, it is V1.</p>Valid values: V1: old version; V2: new version.
 * @method string getMigrationPhase() Obtain <p>Upgrade phase. If this parameter is empty, no upgrade is in progress, and the version during upgrade remains the current write version.</p>Valid values: Empty: Not upgrading; PREPARING: Creating resources of the new version; HANDOVER: Switching.
 * @method void setMigrationPhase(string $MigrationPhase) Set <p>Upgrade phase. If this parameter is empty, no upgrade is in progress, and the version during upgrade remains the current write version.</p>Valid values: Empty: Not upgrading; PREPARING: Creating resources of the new version; HANDOVER: Switching.
 */
class OrganizationUserLogAccess extends AbstractModel
{
    /**
     * @var integer <p>Account AppID.</p>
     */
    public $AppId;

    /**
     * @var string <p>Account Uin information.</p>
     */
    public $Uin;

    /**
     * @var string <p>Nickname.</p>
     */
    public $NickName;

    /**
     * @var string <p>Department.</p>
     */
    public $NodeName;

    /**
     * @var string <p>Join method.</p>
     */
    public $JoinType;

    /**
     * @var array <p>List of enabled products.</p>
     */
    public $ProductList;

    /**
     * @var integer <p>Cloud account type.</p>
     */
    public $CloudType;

    /**
     * @var string <p>Member ID.</p>
     */
    public $MemberId;

    /**
     * @var integer <p>Whether it is shared: 1 indicates shared, and 2 indicates not shared.</p>
     */
    public $IsShared;

    /**
     * @var integer <p>Whether it is self-purchased: 1 indicates self-purchased, and 2 indicates not self-purchased.</p>
     */
    public $IsSelfBuy;

    /**
     * @var string <p>Version of the currently written log format. If no version is recorded, it is V1.</p>Valid values: V1: old version; V2: new version.
     */
    public $Version;

    /**
     * @var string <p>Upgrade phase. If this parameter is empty, no upgrade is in progress, and the version during upgrade remains the current write version.</p>Valid values: Empty: Not upgrading; PREPARING: Creating resources of the new version; HANDOVER: Switching.
     */
    public $MigrationPhase;

    /**
     * @param integer $AppId <p>Account AppID.</p>
     * @param string $Uin <p>Account Uin information.</p>
     * @param string $NickName <p>Nickname.</p>
     * @param string $NodeName <p>Department.</p>
     * @param string $JoinType <p>Join method.</p>
     * @param array $ProductList <p>List of enabled products.</p>
     * @param integer $CloudType <p>Cloud account type.</p>
     * @param string $MemberId <p>Member ID.</p>
     * @param integer $IsShared <p>Whether it is shared: 1 indicates shared, and 2 indicates not shared.</p>
     * @param integer $IsSelfBuy <p>Whether it is self-purchased: 1 indicates self-purchased, and 2 indicates not self-purchased.</p>
     * @param string $Version <p>Version of the currently written log format. If no version is recorded, it is V1.</p>Valid values: V1: old version; V2: new version.
     * @param string $MigrationPhase <p>Upgrade phase. If this parameter is empty, no upgrade is in progress, and the version during upgrade remains the current write version.</p>Valid values: Empty: Not upgrading; PREPARING: Creating resources of the new version; HANDOVER: Switching.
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
        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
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

        if (array_key_exists("JoinType",$param) and $param["JoinType"] !== null) {
            $this->JoinType = $param["JoinType"];
        }

        if (array_key_exists("ProductList",$param) and $param["ProductList"] !== null) {
            $this->ProductList = $param["ProductList"];
        }

        if (array_key_exists("CloudType",$param) and $param["CloudType"] !== null) {
            $this->CloudType = $param["CloudType"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("IsShared",$param) and $param["IsShared"] !== null) {
            $this->IsShared = $param["IsShared"];
        }

        if (array_key_exists("IsSelfBuy",$param) and $param["IsSelfBuy"] !== null) {
            $this->IsSelfBuy = $param["IsSelfBuy"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("MigrationPhase",$param) and $param["MigrationPhase"] !== null) {
            $this->MigrationPhase = $param["MigrationPhase"];
        }
    }
}
