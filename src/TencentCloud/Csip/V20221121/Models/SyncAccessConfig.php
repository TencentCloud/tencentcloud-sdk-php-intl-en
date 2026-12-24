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
 * A governed account whose log access configuration can be synced.
 *
 * @method integer getAppId() Obtain <p>Account AppId.</p>
 * @method void setAppId(integer $AppId) Set <p>Account AppId.</p>
 * @method string getUin() Obtain <p>Account UIN.</p>
 * @method void setUin(string $Uin) Set <p>Account UIN.</p>
 * @method string getNickName() Obtain <p>Account nickname.</p>
 * @method void setNickName(string $NickName) Set <p>Account nickname.</p>
 * @method string getMemberId() Obtain <p>ID of the group member that the account belongs to.</p>
 * @method void setMemberId(string $MemberId) Set <p>ID of the group member that the account belongs to.</p>
 * @method integer getIsConfig() Obtain <p>Indicates whether log access is configured. It is considered configured if any product is configured.</p>Valid values: 0: Not configured; 1: Configured.
 * @method void setIsConfig(integer $IsConfig) Set <p>Indicates whether log access is configured. It is considered configured if any product is configured.</p>Valid values: 0: Not configured; 1: Configured.
 * @method integer getExistCreating() Obtain <p>Indicates whether there is a topic being created. A change in the retention period is not considered as creation in progress.</p>Valid values: 0: No; 1: Yes.
 * @method void setExistCreating(integer $ExistCreating) Set <p>Indicates whether there is a topic being created. A change in the retention period is not considered as creation in progress.</p>Valid values: 0: No; 1: Yes.
 * @method array getProductAccessStatus() Obtain <p>Access configuration status by product. The product scope includes products that appear in this result.</p>
 * @method void setProductAccessStatus(array $ProductAccessStatus) Set <p>Access configuration status by product. The product scope includes products that appear in this result.</p>
 * @method boolean getIsSameRegion() Obtain <p>Indicates whether the region is the same as that of the current account. Currently, this parameter always returns true.</p>
 * @method void setIsSameRegion(boolean $IsSameRegion) Set <p>Indicates whether the region is the same as that of the current account. Currently, this parameter always returns true.</p>
 * @method string getVersion() Obtain <p>Version of the log format currently written. If no version is recorded, it is V1.</p>Valid values: V1: Legacy; V2: New.
 * @method void setVersion(string $Version) Set <p>Version of the log format currently written. If no version is recorded, it is V1.</p>Valid values: V1: Legacy; V2: New.
 * @method string getMigrationPhase() Obtain <p>Upgrade phase. If empty, no upgrade is in progress. During the upgrade, the version remains the current write version.</p>Valid values: Empty: No upgrade in progress; PREPARING: Creating resources of the new version; HANDOVER: Switching.
 * @method void setMigrationPhase(string $MigrationPhase) Set <p>Upgrade phase. If empty, no upgrade is in progress. During the upgrade, the version remains the current write version.</p>Valid values: Empty: No upgrade in progress; PREPARING: Creating resources of the new version; HANDOVER: Switching.
 */
class SyncAccessConfig extends AbstractModel
{
    /**
     * @var integer <p>Account AppId.</p>
     */
    public $AppId;

    /**
     * @var string <p>Account UIN.</p>
     */
    public $Uin;

    /**
     * @var string <p>Account nickname.</p>
     */
    public $NickName;

    /**
     * @var string <p>ID of the group member that the account belongs to.</p>
     */
    public $MemberId;

    /**
     * @var integer <p>Indicates whether log access is configured. It is considered configured if any product is configured.</p>Valid values: 0: Not configured; 1: Configured.
     */
    public $IsConfig;

    /**
     * @var integer <p>Indicates whether there is a topic being created. A change in the retention period is not considered as creation in progress.</p>Valid values: 0: No; 1: Yes.
     */
    public $ExistCreating;

    /**
     * @var array <p>Access configuration status by product. The product scope includes products that appear in this result.</p>
     */
    public $ProductAccessStatus;

    /**
     * @var boolean <p>Indicates whether the region is the same as that of the current account. Currently, this parameter always returns true.</p>
     */
    public $IsSameRegion;

    /**
     * @var string <p>Version of the log format currently written. If no version is recorded, it is V1.</p>Valid values: V1: Legacy; V2: New.
     */
    public $Version;

    /**
     * @var string <p>Upgrade phase. If empty, no upgrade is in progress. During the upgrade, the version remains the current write version.</p>Valid values: Empty: No upgrade in progress; PREPARING: Creating resources of the new version; HANDOVER: Switching.
     */
    public $MigrationPhase;

    /**
     * @param integer $AppId <p>Account AppId.</p>
     * @param string $Uin <p>Account UIN.</p>
     * @param string $NickName <p>Account nickname.</p>
     * @param string $MemberId <p>ID of the group member that the account belongs to.</p>
     * @param integer $IsConfig <p>Indicates whether log access is configured. It is considered configured if any product is configured.</p>Valid values: 0: Not configured; 1: Configured.
     * @param integer $ExistCreating <p>Indicates whether there is a topic being created. A change in the retention period is not considered as creation in progress.</p>Valid values: 0: No; 1: Yes.
     * @param array $ProductAccessStatus <p>Access configuration status by product. The product scope includes products that appear in this result.</p>
     * @param boolean $IsSameRegion <p>Indicates whether the region is the same as that of the current account. Currently, this parameter always returns true.</p>
     * @param string $Version <p>Version of the log format currently written. If no version is recorded, it is V1.</p>Valid values: V1: Legacy; V2: New.
     * @param string $MigrationPhase <p>Upgrade phase. If empty, no upgrade is in progress. During the upgrade, the version remains the current write version.</p>Valid values: Empty: No upgrade in progress; PREPARING: Creating resources of the new version; HANDOVER: Switching.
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

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("IsConfig",$param) and $param["IsConfig"] !== null) {
            $this->IsConfig = $param["IsConfig"];
        }

        if (array_key_exists("ExistCreating",$param) and $param["ExistCreating"] !== null) {
            $this->ExistCreating = $param["ExistCreating"];
        }

        if (array_key_exists("ProductAccessStatus",$param) and $param["ProductAccessStatus"] !== null) {
            $this->ProductAccessStatus = [];
            foreach ($param["ProductAccessStatus"] as $key => $value){
                $obj = new ProductAccessStatus();
                $obj->deserialize($value);
                array_push($this->ProductAccessStatus, $obj);
            }
        }

        if (array_key_exists("IsSameRegion",$param) and $param["IsSameRegion"] !== null) {
            $this->IsSameRegion = $param["IsSameRegion"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("MigrationPhase",$param) and $param["MigrationPhase"] !== null) {
            $this->MigrationPhase = $param["MigrationPhase"];
        }
    }
}
