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
 * ModifyLocalImageTimedScanTaskConfig request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the group account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the group account.</p>
 * @method integer getId() Obtain <p>Task ID.</p>
 * @method void setId(integer $Id) Set <p>Task ID.</p>
 * @method string getName() Obtain <p>Task name.</p>
 * @method void setName(string $Name) Set <p>Task name.</p>
 * @method boolean getEnable() Obtain <p>Whether to enable.</p>
 * @method void setEnable(boolean $Enable) Set <p>Whether to enable.</p>
 * @method array getScanType() Obtain <p>Scan category.</p><p>Valid values:</p><ul><li>CVE: Vulnerability</li><li>RISK: Risk</li><li>VIRUS: Trojan</li></ul>
 * @method void setScanType(array $ScanType) Set <p>Scan category.</p><p>Valid values:</p><ul><li>CVE: Vulnerability</li><li>RISK: Risk</li><li>VIRUS: Trojan</li></ul>
 * @method ImageScanScheduleConfig getSchedule() Obtain <p>Scheduled task scheduling configuration.</p>
 * @method void setSchedule(ImageScanScheduleConfig $Schedule) Set <p>Scheduled task scheduling configuration.</p>
 * @method ImageScanAssetTarget getTarget() Obtain <p>Scan target image filter configuration.</p>
 * @method void setTarget(ImageScanAssetTarget $Target) Set <p>Scan target image filter configuration.</p>
 * @method ImageScanRegistryFilter getFilter() Obtain <p>Image filter configuration.</p>
 * @method void setFilter(ImageScanRegistryFilter $Filter) Set <p>Image filter configuration.</p>
 * @method integer getTimeout() Obtain <p>Timeout period, in seconds.</p>
 * @method void setTimeout(integer $Timeout) Set <p>Timeout period, in seconds.</p>
 */
class ModifyLocalImageTimedScanTaskConfigRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the group account.</p>
     */
    public $MemberId;

    /**
     * @var integer <p>Task ID.</p>
     */
    public $Id;

    /**
     * @var string <p>Task name.</p>
     */
    public $Name;

    /**
     * @var boolean <p>Whether to enable.</p>
     */
    public $Enable;

    /**
     * @var array <p>Scan category.</p><p>Valid values:</p><ul><li>CVE: Vulnerability</li><li>RISK: Risk</li><li>VIRUS: Trojan</li></ul>
     */
    public $ScanType;

    /**
     * @var ImageScanScheduleConfig <p>Scheduled task scheduling configuration.</p>
     */
    public $Schedule;

    /**
     * @var ImageScanAssetTarget <p>Scan target image filter configuration.</p>
     */
    public $Target;

    /**
     * @var ImageScanRegistryFilter <p>Image filter configuration.</p>
     */
    public $Filter;

    /**
     * @var integer <p>Timeout period, in seconds.</p>
     */
    public $Timeout;

    /**
     * @param array $MemberId <p>Member id of the group account.</p>
     * @param integer $Id <p>Task ID.</p>
     * @param string $Name <p>Task name.</p>
     * @param boolean $Enable <p>Whether to enable.</p>
     * @param array $ScanType <p>Scan category.</p><p>Valid values:</p><ul><li>CVE: Vulnerability</li><li>RISK: Risk</li><li>VIRUS: Trojan</li></ul>
     * @param ImageScanScheduleConfig $Schedule <p>Scheduled task scheduling configuration.</p>
     * @param ImageScanAssetTarget $Target <p>Scan target image filter configuration.</p>
     * @param ImageScanRegistryFilter $Filter <p>Image filter configuration.</p>
     * @param integer $Timeout <p>Timeout period, in seconds.</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("ScanType",$param) and $param["ScanType"] !== null) {
            $this->ScanType = $param["ScanType"];
        }

        if (array_key_exists("Schedule",$param) and $param["Schedule"] !== null) {
            $this->Schedule = new ImageScanScheduleConfig();
            $this->Schedule->deserialize($param["Schedule"]);
        }

        if (array_key_exists("Target",$param) and $param["Target"] !== null) {
            $this->Target = new ImageScanAssetTarget();
            $this->Target->deserialize($param["Target"]);
        }

        if (array_key_exists("Filter",$param) and $param["Filter"] !== null) {
            $this->Filter = new ImageScanRegistryFilter();
            $this->Filter->deserialize($param["Filter"]);
        }

        if (array_key_exists("Timeout",$param) and $param["Timeout"] !== null) {
            $this->Timeout = $param["Timeout"];
        }
    }
}
