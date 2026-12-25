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
 * Periodic schedule in the risk center
 *
 * @method integer getID() Obtain Scan plan ID
 * @method void setID(integer $ID) Set Scan plan ID
 * @method integer getCreateAppID() Obtain Plan creator appid.
 * @method void setCreateAppID(integer $CreateAppID) Set Plan creator appid.
 * @method string getScanPlanName() Obtain Scan plan name
 * @method void setScanPlanName(string $ScanPlanName) Set Scan plan name
 * @method string getScanPlanContent() Obtain Scanning schedule expression
 * @method void setScanPlanContent(string $ScanPlanContent) Set Scanning schedule expression
 * @method integer getScanModule() Obtain Scan module (1: Network Scan; 2: agentless scan)
 * @method void setScanModule(integer $ScanModule) Set Scan module (1: Network Scan; 2: agentless scan)
 * @method string getScanItem() Obtain Scan items
 * @method void setScanItem(string $ScanItem) Set Scan items
 * @method integer getScanAssetType() Obtain Asset scan type (0: all assets; 1: removed assets; 2: custom assets; 3: core assets)
 * @method void setScanAssetType(integer $ScanAssetType) Set Asset scan type (0: all assets; 1: removed assets; 2: custom assets; 3: core assets)
 * @method integer getTargetAppIDCount() Obtain Number of scanned specified accounts
 * @method void setTargetAppIDCount(integer $TargetAppIDCount) Set Number of scanned specified accounts
 * @method integer getAssetCount() Obtain Number of scanned assets
 * @method void setAssetCount(integer $AssetCount) Set Number of scanned assets
 * @method integer getExcludeAssetCount() Obtain Number of removed assets
 * @method void setExcludeAssetCount(integer $ExcludeAssetCount) Set Number of removed assets
 * @method string getScanPlanStatus() Obtain Scanning plan enabled status
 * @method void setScanPlanStatus(string $ScanPlanStatus) Set Scanning plan enabled status
 * @method integer getTaskCount() Obtain Number of executed tasks in the plan
 * @method void setTaskCount(integer $TaskCount) Set Number of executed tasks in the plan
 * @method string getScanPlanTimezone() Obtain Time zone
 * @method void setScanPlanTimezone(string $ScanPlanTimezone) Set Time zone
 */
class RiskCenterScanPlanItem extends AbstractModel
{
    /**
     * @var integer Scan plan ID
     */
    public $ID;

    /**
     * @var integer Plan creator appid.
     */
    public $CreateAppID;

    /**
     * @var string Scan plan name
     */
    public $ScanPlanName;

    /**
     * @var string Scanning schedule expression
     */
    public $ScanPlanContent;

    /**
     * @var integer Scan module (1: Network Scan; 2: agentless scan)
     */
    public $ScanModule;

    /**
     * @var string Scan items
     */
    public $ScanItem;

    /**
     * @var integer Asset scan type (0: all assets; 1: removed assets; 2: custom assets; 3: core assets)
     */
    public $ScanAssetType;

    /**
     * @var integer Number of scanned specified accounts
     */
    public $TargetAppIDCount;

    /**
     * @var integer Number of scanned assets
     */
    public $AssetCount;

    /**
     * @var integer Number of removed assets
     */
    public $ExcludeAssetCount;

    /**
     * @var string Scanning plan enabled status
     */
    public $ScanPlanStatus;

    /**
     * @var integer Number of executed tasks in the plan
     */
    public $TaskCount;

    /**
     * @var string Time zone
     */
    public $ScanPlanTimezone;

    /**
     * @param integer $ID Scan plan ID
     * @param integer $CreateAppID Plan creator appid.
     * @param string $ScanPlanName Scan plan name
     * @param string $ScanPlanContent Scanning schedule expression
     * @param integer $ScanModule Scan module (1: Network Scan; 2: agentless scan)
     * @param string $ScanItem Scan items
     * @param integer $ScanAssetType Asset scan type (0: all assets; 1: removed assets; 2: custom assets; 3: core assets)
     * @param integer $TargetAppIDCount Number of scanned specified accounts
     * @param integer $AssetCount Number of scanned assets
     * @param integer $ExcludeAssetCount Number of removed assets
     * @param string $ScanPlanStatus Scanning plan enabled status
     * @param integer $TaskCount Number of executed tasks in the plan
     * @param string $ScanPlanTimezone Time zone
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
        if (array_key_exists("ID",$param) and $param["ID"] !== null) {
            $this->ID = $param["ID"];
        }

        if (array_key_exists("CreateAppID",$param) and $param["CreateAppID"] !== null) {
            $this->CreateAppID = $param["CreateAppID"];
        }

        if (array_key_exists("ScanPlanName",$param) and $param["ScanPlanName"] !== null) {
            $this->ScanPlanName = $param["ScanPlanName"];
        }

        if (array_key_exists("ScanPlanContent",$param) and $param["ScanPlanContent"] !== null) {
            $this->ScanPlanContent = $param["ScanPlanContent"];
        }

        if (array_key_exists("ScanModule",$param) and $param["ScanModule"] !== null) {
            $this->ScanModule = $param["ScanModule"];
        }

        if (array_key_exists("ScanItem",$param) and $param["ScanItem"] !== null) {
            $this->ScanItem = $param["ScanItem"];
        }

        if (array_key_exists("ScanAssetType",$param) and $param["ScanAssetType"] !== null) {
            $this->ScanAssetType = $param["ScanAssetType"];
        }

        if (array_key_exists("TargetAppIDCount",$param) and $param["TargetAppIDCount"] !== null) {
            $this->TargetAppIDCount = $param["TargetAppIDCount"];
        }

        if (array_key_exists("AssetCount",$param) and $param["AssetCount"] !== null) {
            $this->AssetCount = $param["AssetCount"];
        }

        if (array_key_exists("ExcludeAssetCount",$param) and $param["ExcludeAssetCount"] !== null) {
            $this->ExcludeAssetCount = $param["ExcludeAssetCount"];
        }

        if (array_key_exists("ScanPlanStatus",$param) and $param["ScanPlanStatus"] !== null) {
            $this->ScanPlanStatus = $param["ScanPlanStatus"];
        }

        if (array_key_exists("TaskCount",$param) and $param["TaskCount"] !== null) {
            $this->TaskCount = $param["TaskCount"];
        }

        if (array_key_exists("ScanPlanTimezone",$param) and $param["ScanPlanTimezone"] !== null) {
            $this->ScanPlanTimezone = $param["ScanPlanTimezone"];
        }
    }
}
