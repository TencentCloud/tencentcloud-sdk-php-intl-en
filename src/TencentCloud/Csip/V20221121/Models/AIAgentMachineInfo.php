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
 * Basic host information, including machine type, IP, tags, unique host ID, and region.
 *
 * @method string getMachineType() Obtain <p>Type of the zone to which the machine belongs.</p><p>Valid values:</p><ul><li>CVM: CVM</li><li>BM: BM</li><li>ECM: ECM</li><li>LH: LH</li><li>EKS-NATIVE: TKE native node</li><li>Other: Hybrid cloud zone</li></ul>
 * @method void setMachineType(string $MachineType) Set <p>Type of the zone to which the machine belongs.</p><p>Valid values:</p><ul><li>CVM: CVM</li><li>BM: BM</li><li>ECM: ECM</li><li>LH: LH</li><li>EKS-NATIVE: TKE native node</li><li>Other: Hybrid cloud zone</li></ul>
 * @method string getAgentStatus() Obtain <p>Host agent status.</p><p>Valid values:</p><ul><li>ONLINE: Online</li><li>OFFLINE: Offline</li><li>UNINSTALL: Not installed</li></ul>
 * @method void setAgentStatus(string $AgentStatus) Set <p>Host agent status.</p><p>Valid values:</p><ul><li>ONLINE: Online</li><li>OFFLINE: Offline</li><li>UNINSTALL: Not installed</li></ul>
 * @method string getWanIP() Obtain <p>Public IP.</p>
 * @method void setWanIP(string $WanIP) Set <p>Public IP.</p>
 * @method string getPrivateIP() Obtain <p>Private IP.</p>
 * @method void setPrivateIP(string $PrivateIP) Set <p>Private IP.</p>
 * @method array getTagItems() Obtain <p>List of asset tags, including tag ID, key-value pair, Chinese and English names, and color.</p>
 * @method void setTagItems(array $TagItems) Set <p>List of asset tags, including tag ID, key-value pair, Chinese and English names, and color.</p>
 * @method string getQuuid() Obtain <p>Unique CVM ID.</p>
 * @method void setQuuid(string $Quuid) Set <p>Unique CVM ID.</p>
 * @method integer getRegionId() Obtain <p>Region ID.</p>
 * @method void setRegionId(integer $RegionId) Set <p>Region ID.</p>
 */
class AIAgentMachineInfo extends AbstractModel
{
    /**
     * @var string <p>Type of the zone to which the machine belongs.</p><p>Valid values:</p><ul><li>CVM: CVM</li><li>BM: BM</li><li>ECM: ECM</li><li>LH: LH</li><li>EKS-NATIVE: TKE native node</li><li>Other: Hybrid cloud zone</li></ul>
     */
    public $MachineType;

    /**
     * @var string <p>Host agent status.</p><p>Valid values:</p><ul><li>ONLINE: Online</li><li>OFFLINE: Offline</li><li>UNINSTALL: Not installed</li></ul>
     */
    public $AgentStatus;

    /**
     * @var string <p>Public IP.</p>
     */
    public $WanIP;

    /**
     * @var string <p>Private IP.</p>
     */
    public $PrivateIP;

    /**
     * @var array <p>List of asset tags, including tag ID, key-value pair, Chinese and English names, and color.</p>
     */
    public $TagItems;

    /**
     * @var string <p>Unique CVM ID.</p>
     */
    public $Quuid;

    /**
     * @var integer <p>Region ID.</p>
     */
    public $RegionId;

    /**
     * @param string $MachineType <p>Type of the zone to which the machine belongs.</p><p>Valid values:</p><ul><li>CVM: CVM</li><li>BM: BM</li><li>ECM: ECM</li><li>LH: LH</li><li>EKS-NATIVE: TKE native node</li><li>Other: Hybrid cloud zone</li></ul>
     * @param string $AgentStatus <p>Host agent status.</p><p>Valid values:</p><ul><li>ONLINE: Online</li><li>OFFLINE: Offline</li><li>UNINSTALL: Not installed</li></ul>
     * @param string $WanIP <p>Public IP.</p>
     * @param string $PrivateIP <p>Private IP.</p>
     * @param array $TagItems <p>List of asset tags, including tag ID, key-value pair, Chinese and English names, and color.</p>
     * @param string $Quuid <p>Unique CVM ID.</p>
     * @param integer $RegionId <p>Region ID.</p>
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
        if (array_key_exists("MachineType",$param) and $param["MachineType"] !== null) {
            $this->MachineType = $param["MachineType"];
        }

        if (array_key_exists("AgentStatus",$param) and $param["AgentStatus"] !== null) {
            $this->AgentStatus = $param["AgentStatus"];
        }

        if (array_key_exists("WanIP",$param) and $param["WanIP"] !== null) {
            $this->WanIP = $param["WanIP"];
        }

        if (array_key_exists("PrivateIP",$param) and $param["PrivateIP"] !== null) {
            $this->PrivateIP = $param["PrivateIP"];
        }

        if (array_key_exists("TagItems",$param) and $param["TagItems"] !== null) {
            $this->TagItems = [];
            foreach ($param["TagItems"] as $key => $value){
                $obj = new MiniTagItem();
                $obj->deserialize($value);
                array_push($this->TagItems, $obj);
            }
        }

        if (array_key_exists("Quuid",$param) and $param["Quuid"] !== null) {
            $this->Quuid = $param["Quuid"];
        }

        if (array_key_exists("RegionId",$param) and $param["RegionId"] !== null) {
            $this->RegionId = $param["RegionId"];
        }
    }
}
