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
 * Vulnerability items that can be consolidated for fixing
 *
 * @method integer getVulId() Obtain Vulnerability ID
 * @method void setVulId(integer $VulId) Set Vulnerability ID
 * @method string getVulName() Obtain Vulnerability name
 * @method void setVulName(string $VulName) Set Vulnerability name
 * @method string getCveId() Obtain CVE ID
 * @method void setCveId(string $CveId) Set CVE ID
 * @method boolean getIsCurrent() Obtain Indicates whether it is the current vulnerability to be fixed.
When true, the frontend displays the "current vulnerability" label, and this row cannot be deselected
 * @method void setIsCurrent(boolean $IsCurrent) Set Indicates whether it is the current vulnerability to be fixed.
When true, the frontend displays the "current vulnerability" label, and this row cannot be deselected
 * @method integer getAffectedHostCount() Obtain Number of affected hosts, intersected with the request parameter InstanceIds
 * @method void setAffectedHostCount(integer $AffectedHostCount) Set Number of affected hosts, intersected with the request parameter InstanceIds
 * @method integer getAffectedComponentCount() Obtain Number of affected components, limited to the component scope of the current vulnerability
 * @method void setAffectedComponentCount(integer $AffectedComponentCount) Set Number of affected components, limited to the component scope of the current vulnerability
 * @method array getInstanceIds() Obtain List of affected host instance IDs, intersected with the request parameter InstanceIds. It can be directly used as the fix asset scope for this vulnerability when calling CreateVulFixTask
 * @method void setInstanceIds(array $InstanceIds) Set List of affected host instance IDs, intersected with the request parameter InstanceIds. It can be directly used as the fix asset scope for this vulnerability when calling CreateVulFixTask
 * @method array getComponents() Obtain List of affected component names, limited to the component scope of the current vulnerability
 * @method void setComponents(array $Components) Set List of affected component names, limited to the component scope of the current vulnerability
 * @method boolean getNeedReboot() Obtain Indicates whether a system restart is required after the fix
 * @method void setNeedReboot(boolean $NeedReboot) Set Indicates whether a system restart is required after the fix
 */
class VulFixRecommendItem extends AbstractModel
{
    /**
     * @var integer Vulnerability ID
     */
    public $VulId;

    /**
     * @var string Vulnerability name
     */
    public $VulName;

    /**
     * @var string CVE ID
     */
    public $CveId;

    /**
     * @var boolean Indicates whether it is the current vulnerability to be fixed.
When true, the frontend displays the "current vulnerability" label, and this row cannot be deselected
     */
    public $IsCurrent;

    /**
     * @var integer Number of affected hosts, intersected with the request parameter InstanceIds
     */
    public $AffectedHostCount;

    /**
     * @var integer Number of affected components, limited to the component scope of the current vulnerability
     */
    public $AffectedComponentCount;

    /**
     * @var array List of affected host instance IDs, intersected with the request parameter InstanceIds. It can be directly used as the fix asset scope for this vulnerability when calling CreateVulFixTask
     */
    public $InstanceIds;

    /**
     * @var array List of affected component names, limited to the component scope of the current vulnerability
     */
    public $Components;

    /**
     * @var boolean Indicates whether a system restart is required after the fix
     */
    public $NeedReboot;

    /**
     * @param integer $VulId Vulnerability ID
     * @param string $VulName Vulnerability name
     * @param string $CveId CVE ID
     * @param boolean $IsCurrent Indicates whether it is the current vulnerability to be fixed.
When true, the frontend displays the "current vulnerability" label, and this row cannot be deselected
     * @param integer $AffectedHostCount Number of affected hosts, intersected with the request parameter InstanceIds
     * @param integer $AffectedComponentCount Number of affected components, limited to the component scope of the current vulnerability
     * @param array $InstanceIds List of affected host instance IDs, intersected with the request parameter InstanceIds. It can be directly used as the fix asset scope for this vulnerability when calling CreateVulFixTask
     * @param array $Components List of affected component names, limited to the component scope of the current vulnerability
     * @param boolean $NeedReboot Indicates whether a system restart is required after the fix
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
        if (array_key_exists("VulId",$param) and $param["VulId"] !== null) {
            $this->VulId = $param["VulId"];
        }

        if (array_key_exists("VulName",$param) and $param["VulName"] !== null) {
            $this->VulName = $param["VulName"];
        }

        if (array_key_exists("CveId",$param) and $param["CveId"] !== null) {
            $this->CveId = $param["CveId"];
        }

        if (array_key_exists("IsCurrent",$param) and $param["IsCurrent"] !== null) {
            $this->IsCurrent = $param["IsCurrent"];
        }

        if (array_key_exists("AffectedHostCount",$param) and $param["AffectedHostCount"] !== null) {
            $this->AffectedHostCount = $param["AffectedHostCount"];
        }

        if (array_key_exists("AffectedComponentCount",$param) and $param["AffectedComponentCount"] !== null) {
            $this->AffectedComponentCount = $param["AffectedComponentCount"];
        }

        if (array_key_exists("InstanceIds",$param) and $param["InstanceIds"] !== null) {
            $this->InstanceIds = $param["InstanceIds"];
        }

        if (array_key_exists("Components",$param) and $param["Components"] !== null) {
            $this->Components = $param["Components"];
        }

        if (array_key_exists("NeedReboot",$param) and $param["NeedReboot"] !== null) {
            $this->NeedReboot = $param["NeedReboot"];
        }
    }
}
