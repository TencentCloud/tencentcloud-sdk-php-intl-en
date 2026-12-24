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
 * ModifyVulScanPeriodic request structure.
 *
 * @method integer getStatus() Obtain <p>Periodic scan switch. Valid values: 0 (off) and 1 (on).</p>
 * @method void setStatus(integer $Status) Set <p>Periodic scan switch. Valid values: 0 (off) and 1 (on).</p>
 * @method array getVulCategory() Obtain <p>Vulnerability type.</p><p>Valid values:</p><ul><li>LINUX: Linux software vulnerability</li><li>WINDOWS: Windows system patch</li><li>WEB_CMS: Web-CMS vulnerability</li><li>APPLICATION: Application vulnerability</li><li>EMERGENCY: Emergency vulnerability</li></ul>
 * @method void setVulCategory(array $VulCategory) Set <p>Vulnerability type.</p><p>Valid values:</p><ul><li>LINUX: Linux software vulnerability</li><li>WINDOWS: Windows system patch</li><li>WEB_CMS: Web-CMS vulnerability</li><li>APPLICATION: Application vulnerability</li><li>EMERGENCY: Emergency vulnerability</li></ul>
 * @method array getLevel() Obtain <p>Vulnerability severity.</p><p>Valid values:</p><ul><li>LOW: Low</li><li>MEDIUM: Medium</li><li>HIGH: High</li><li>CRITICAL: Critical</li></ul>
 * @method void setLevel(array $Level) Set <p>Vulnerability severity.</p><p>Valid values:</p><ul><li>LOW: Low</li><li>MEDIUM: Medium</li><li>HIGH: High</li><li>CRITICAL: Critical</li></ul>
 * @method string getMethod() Obtain <p>Scan mode. Valid values: VersionCompare (version comparison), POC (POC detection), and VersionComparePOC (version comparison + POC detection).</p>
 * @method void setMethod(string $Method) Set <p>Scan mode. Valid values: VersionCompare (version comparison), POC (POC detection), and VersionComparePOC (version comparison + POC detection).</p>
 * @method string getStartTime() Obtain <p>Start time (09:00:00).</p>
 * @method void setStartTime(string $StartTime) Set <p>Start time (09:00:00).</p>
 * @method string getEndTime() Obtain <p>End time (18:00:00).</p>
 * @method void setEndTime(string $EndTime) Set <p>End time (18:00:00).</p>
 * @method integer getAssetRange() Obtain <p>Asset scope. Valid values: 0 (all assets), 1 (selected assets), 2 (excluded assets), and 3 (automatic asset matching).</p>
 * @method void setAssetRange(integer $AssetRange) Set <p>Asset scope. Valid values: 0 (all assets), 1 (selected assets), 2 (excluded assets), and 3 (automatic asset matching).</p>
 * @method integer getCycleType() Obtain <p>Periodic scan type.</p><p>Valid values:</p><ul><li>1: Daily</li><li>2: Weekly</li><li>3: Monthly</li></ul>
 * @method void setCycleType(integer $CycleType) Set <p>Periodic scan type.</p><p>Valid values:</p><ul><li>1: Daily</li><li>2: Weekly</li><li>3: Monthly</li></ul>
 * @method integer getTimeout() Obtain <p>Scan timeout period.</p><p>Unit: Seconds.</p>
 * @method void setTimeout(integer $Timeout) Set <p>Scan timeout period.</p><p>Unit: Seconds.</p>
 * @method array getCycleValue() Obtain <p>Periodic value.</p><p>Valid range: [1, 31].</p><p>Unit: Day of the week or day of the month.</p>
 * @method void setCycleValue(array $CycleValue) Set <p>Periodic value.</p><p>Valid range: [1, 31].</p><p>Unit: Day of the week or day of the month.</p>
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method array getAssetList() Obtain <p>Asset list (list of instance_id).</p>
 * @method void setAssetList(array $AssetList) Set <p>Asset list (list of instance_id).</p>
 * @method integer getAllowSync() Obtain <p>Whether to run the synchronized configuration. Valid values: 0 (not allowed) and 1 (allowed).</p>
 * @method void setAllowSync(integer $AllowSync) Set <p>Whether to run the synchronized configuration. Valid values: 0 (not allowed) and 1 (allowed).</p>
 * @method integer getEnableSync() Obtain <p>Whether the administrator account has enabled automatic configuration synchronization. Valid values: 0 (disabled) and 1 (enabled).</p>
 * @method void setEnableSync(integer $EnableSync) Set <p>Whether the administrator account has enabled automatic configuration synchronization. Valid values: 0 (disabled) and 1 (enabled).</p>
 * @method array getSyncTo() Obtain <p>AppIDs of the accounts to which the configuration is synchronized.</p>
 * @method void setSyncTo(array $SyncTo) Set <p>AppIDs of the accounts to which the configuration is synchronized.</p>
 * @method array getTagIds() Obtain <p>Tag ID.</p>
 * @method void setTagIds(array $TagIds) Set <p>Tag ID.</p>
 * @method boolean getPreferCloudSource() Obtain <p>Prioritize the use of Tencent Cloud software sources.</p>
 * @method void setPreferCloudSource(boolean $PreferCloudSource) Set <p>Prioritize the use of Tencent Cloud software sources.</p>
 */
class ModifyVulScanPeriodicRequest extends AbstractModel
{
    /**
     * @var integer <p>Periodic scan switch. Valid values: 0 (off) and 1 (on).</p>
     */
    public $Status;

    /**
     * @var array <p>Vulnerability type.</p><p>Valid values:</p><ul><li>LINUX: Linux software vulnerability</li><li>WINDOWS: Windows system patch</li><li>WEB_CMS: Web-CMS vulnerability</li><li>APPLICATION: Application vulnerability</li><li>EMERGENCY: Emergency vulnerability</li></ul>
     */
    public $VulCategory;

    /**
     * @var array <p>Vulnerability severity.</p><p>Valid values:</p><ul><li>LOW: Low</li><li>MEDIUM: Medium</li><li>HIGH: High</li><li>CRITICAL: Critical</li></ul>
     */
    public $Level;

    /**
     * @var string <p>Scan mode. Valid values: VersionCompare (version comparison), POC (POC detection), and VersionComparePOC (version comparison + POC detection).</p>
     */
    public $Method;

    /**
     * @var string <p>Start time (09:00:00).</p>
     */
    public $StartTime;

    /**
     * @var string <p>End time (18:00:00).</p>
     */
    public $EndTime;

    /**
     * @var integer <p>Asset scope. Valid values: 0 (all assets), 1 (selected assets), 2 (excluded assets), and 3 (automatic asset matching).</p>
     */
    public $AssetRange;

    /**
     * @var integer <p>Periodic scan type.</p><p>Valid values:</p><ul><li>1: Daily</li><li>2: Weekly</li><li>3: Monthly</li></ul>
     */
    public $CycleType;

    /**
     * @var integer <p>Scan timeout period.</p><p>Unit: Seconds.</p>
     */
    public $Timeout;

    /**
     * @var array <p>Periodic value.</p><p>Valid range: [1, 31].</p><p>Unit: Day of the week or day of the month.</p>
     */
    public $CycleValue;

    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var array <p>Asset list (list of instance_id).</p>
     */
    public $AssetList;

    /**
     * @var integer <p>Whether to run the synchronized configuration. Valid values: 0 (not allowed) and 1 (allowed).</p>
     */
    public $AllowSync;

    /**
     * @var integer <p>Whether the administrator account has enabled automatic configuration synchronization. Valid values: 0 (disabled) and 1 (enabled).</p>
     */
    public $EnableSync;

    /**
     * @var array <p>AppIDs of the accounts to which the configuration is synchronized.</p>
     */
    public $SyncTo;

    /**
     * @var array <p>Tag ID.</p>
     */
    public $TagIds;

    /**
     * @var boolean <p>Prioritize the use of Tencent Cloud software sources.</p>
     */
    public $PreferCloudSource;

    /**
     * @param integer $Status <p>Periodic scan switch. Valid values: 0 (off) and 1 (on).</p>
     * @param array $VulCategory <p>Vulnerability type.</p><p>Valid values:</p><ul><li>LINUX: Linux software vulnerability</li><li>WINDOWS: Windows system patch</li><li>WEB_CMS: Web-CMS vulnerability</li><li>APPLICATION: Application vulnerability</li><li>EMERGENCY: Emergency vulnerability</li></ul>
     * @param array $Level <p>Vulnerability severity.</p><p>Valid values:</p><ul><li>LOW: Low</li><li>MEDIUM: Medium</li><li>HIGH: High</li><li>CRITICAL: Critical</li></ul>
     * @param string $Method <p>Scan mode. Valid values: VersionCompare (version comparison), POC (POC detection), and VersionComparePOC (version comparison + POC detection).</p>
     * @param string $StartTime <p>Start time (09:00:00).</p>
     * @param string $EndTime <p>End time (18:00:00).</p>
     * @param integer $AssetRange <p>Asset scope. Valid values: 0 (all assets), 1 (selected assets), 2 (excluded assets), and 3 (automatic asset matching).</p>
     * @param integer $CycleType <p>Periodic scan type.</p><p>Valid values:</p><ul><li>1: Daily</li><li>2: Weekly</li><li>3: Monthly</li></ul>
     * @param integer $Timeout <p>Scan timeout period.</p><p>Unit: Seconds.</p>
     * @param array $CycleValue <p>Periodic value.</p><p>Valid range: [1, 31].</p><p>Unit: Day of the week or day of the month.</p>
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param array $AssetList <p>Asset list (list of instance_id).</p>
     * @param integer $AllowSync <p>Whether to run the synchronized configuration. Valid values: 0 (not allowed) and 1 (allowed).</p>
     * @param integer $EnableSync <p>Whether the administrator account has enabled automatic configuration synchronization. Valid values: 0 (disabled) and 1 (enabled).</p>
     * @param array $SyncTo <p>AppIDs of the accounts to which the configuration is synchronized.</p>
     * @param array $TagIds <p>Tag ID.</p>
     * @param boolean $PreferCloudSource <p>Prioritize the use of Tencent Cloud software sources.</p>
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
        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("VulCategory",$param) and $param["VulCategory"] !== null) {
            $this->VulCategory = $param["VulCategory"];
        }

        if (array_key_exists("Level",$param) and $param["Level"] !== null) {
            $this->Level = $param["Level"];
        }

        if (array_key_exists("Method",$param) and $param["Method"] !== null) {
            $this->Method = $param["Method"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("AssetRange",$param) and $param["AssetRange"] !== null) {
            $this->AssetRange = $param["AssetRange"];
        }

        if (array_key_exists("CycleType",$param) and $param["CycleType"] !== null) {
            $this->CycleType = $param["CycleType"];
        }

        if (array_key_exists("Timeout",$param) and $param["Timeout"] !== null) {
            $this->Timeout = $param["Timeout"];
        }

        if (array_key_exists("CycleValue",$param) and $param["CycleValue"] !== null) {
            $this->CycleValue = $param["CycleValue"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("AssetList",$param) and $param["AssetList"] !== null) {
            $this->AssetList = $param["AssetList"];
        }

        if (array_key_exists("AllowSync",$param) and $param["AllowSync"] !== null) {
            $this->AllowSync = $param["AllowSync"];
        }

        if (array_key_exists("EnableSync",$param) and $param["EnableSync"] !== null) {
            $this->EnableSync = $param["EnableSync"];
        }

        if (array_key_exists("SyncTo",$param) and $param["SyncTo"] !== null) {
            $this->SyncTo = $param["SyncTo"];
        }

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }

        if (array_key_exists("PreferCloudSource",$param) and $param["PreferCloudSource"] !== null) {
            $this->PreferCloudSource = $param["PreferCloudSource"];
        }
    }
}
