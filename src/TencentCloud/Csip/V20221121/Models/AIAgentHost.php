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
 * AI Agent host information.
 *
 * @method string getUUID() Obtain <p>Host UUID.</p>
 * @method void setUUID(string $UUID) Set <p>Host UUID.</p>
 * @method string getInstanceID() Obtain <p>Instance ID.</p>
 * @method void setInstanceID(string $InstanceID) Set <p>Instance ID.</p>
 * @method string getInstanceName() Obtain <p>Instance name.</p>
 * @method void setInstanceName(string $InstanceName) Set <p>Instance name.</p>
 * @method array getAgentList() Obtain <p>List of AI Agents on the host.</p>
 * @method void setAgentList(array $AgentList) Set <p>List of AI Agents on the host.</p>
 * @method array getMetadataRiskList() Obtain <p>List of host metadata risks. A risk is counted if any Agent on the host is hit.</p><p>Valid values:</p><ul><li>AK_TMP: Temporary keys can be obtained from metadata.</li><li>USER_DATA: User data can be obtained from metadata.</li></ul>
 * @method void setMetadataRiskList(array $MetadataRiskList) Set <p>List of host metadata risks. A risk is counted if any Agent on the host is hit.</p><p>Valid values:</p><ul><li>AK_TMP: Temporary keys can be obtained from metadata.</li><li>USER_DATA: User data can be obtained from metadata.</li></ul>
 * @method string getIdentityTimeFirst() Obtain <p>First detection time.</p>
 * @method void setIdentityTimeFirst(string $IdentityTimeFirst) Set <p>First detection time.</p>
 * @method string getIdentityTimeLast() Obtain <p>Last detection time.</p>
 * @method void setIdentityTimeLast(string $IdentityTimeLast) Set <p>Last detection time.</p>
 * @method string getIdentityMethod() Obtain <p>Asset identification method.</p><p>Valid values:</p><ul><li>ASSET: Asset identification</li><li>NETWORK: Network identification</li></ul>
 * @method void setIdentityMethod(string $IdentityMethod) Set <p>Asset identification method.</p><p>Valid values:</p><ul><li>ASSET: Asset identification</li><li>NETWORK: Network identification</li></ul>
 * @method AIAgentHostSandbox getSandboxStat() Obtain <p>Sandbox information of the host: Traffic/command sandbox plugin status and statistics of each module.</p>
 * @method void setSandboxStat(AIAgentHostSandbox $SandboxStat) Set <p>Sandbox information of the host: Traffic/command sandbox plugin status and statistics of each module.</p>
 * @method SkillHostStat getSkillStat() Obtain <p>Skill scan statistics of the host.</p>
 * @method void setSkillStat(SkillHostStat $SkillStat) Set <p>Skill scan statistics of the host.</p>
 * @method string getPayStatus() Obtain <p>Host paid edition.</p><p>Valid values:</p><ul><li>Empty (unknown paid edition: CVM information missing)</li><li>BASIC: Basic</li><li>PRO: Pro</li><li>ULTIMATE: Ultimate</li><li>CHEAP_PRO: Inclusive Pro</li></ul>
 * @method void setPayStatus(string $PayStatus) Set <p>Host paid edition.</p><p>Valid values:</p><ul><li>Empty (unknown paid edition: CVM information missing)</li><li>BASIC: Basic</li><li>PRO: Pro</li><li>ULTIMATE: Ultimate</li><li>CHEAP_PRO: Inclusive Pro</li></ul>
 * @method AIAgentMachineInfo getMachineInfo() Obtain <p>Basic host information, including machine type, IP, tags, unique host ID, and region.</p>
 * @method void setMachineInfo(AIAgentMachineInfo $MachineInfo) Set <p>Basic host information, including machine type, IP, tags, unique host ID, and region.</p>
 */
class AIAgentHost extends AbstractModel
{
    /**
     * @var string <p>Host UUID.</p>
     */
    public $UUID;

    /**
     * @var string <p>Instance ID.</p>
     */
    public $InstanceID;

    /**
     * @var string <p>Instance name.</p>
     */
    public $InstanceName;

    /**
     * @var array <p>List of AI Agents on the host.</p>
     */
    public $AgentList;

    /**
     * @var array <p>List of host metadata risks. A risk is counted if any Agent on the host is hit.</p><p>Valid values:</p><ul><li>AK_TMP: Temporary keys can be obtained from metadata.</li><li>USER_DATA: User data can be obtained from metadata.</li></ul>
     */
    public $MetadataRiskList;

    /**
     * @var string <p>First detection time.</p>
     */
    public $IdentityTimeFirst;

    /**
     * @var string <p>Last detection time.</p>
     */
    public $IdentityTimeLast;

    /**
     * @var string <p>Asset identification method.</p><p>Valid values:</p><ul><li>ASSET: Asset identification</li><li>NETWORK: Network identification</li></ul>
     */
    public $IdentityMethod;

    /**
     * @var AIAgentHostSandbox <p>Sandbox information of the host: Traffic/command sandbox plugin status and statistics of each module.</p>
     */
    public $SandboxStat;

    /**
     * @var SkillHostStat <p>Skill scan statistics of the host.</p>
     */
    public $SkillStat;

    /**
     * @var string <p>Host paid edition.</p><p>Valid values:</p><ul><li>Empty (unknown paid edition: CVM information missing)</li><li>BASIC: Basic</li><li>PRO: Pro</li><li>ULTIMATE: Ultimate</li><li>CHEAP_PRO: Inclusive Pro</li></ul>
     */
    public $PayStatus;

    /**
     * @var AIAgentMachineInfo <p>Basic host information, including machine type, IP, tags, unique host ID, and region.</p>
     */
    public $MachineInfo;

    /**
     * @param string $UUID <p>Host UUID.</p>
     * @param string $InstanceID <p>Instance ID.</p>
     * @param string $InstanceName <p>Instance name.</p>
     * @param array $AgentList <p>List of AI Agents on the host.</p>
     * @param array $MetadataRiskList <p>List of host metadata risks. A risk is counted if any Agent on the host is hit.</p><p>Valid values:</p><ul><li>AK_TMP: Temporary keys can be obtained from metadata.</li><li>USER_DATA: User data can be obtained from metadata.</li></ul>
     * @param string $IdentityTimeFirst <p>First detection time.</p>
     * @param string $IdentityTimeLast <p>Last detection time.</p>
     * @param string $IdentityMethod <p>Asset identification method.</p><p>Valid values:</p><ul><li>ASSET: Asset identification</li><li>NETWORK: Network identification</li></ul>
     * @param AIAgentHostSandbox $SandboxStat <p>Sandbox information of the host: Traffic/command sandbox plugin status and statistics of each module.</p>
     * @param SkillHostStat $SkillStat <p>Skill scan statistics of the host.</p>
     * @param string $PayStatus <p>Host paid edition.</p><p>Valid values:</p><ul><li>Empty (unknown paid edition: CVM information missing)</li><li>BASIC: Basic</li><li>PRO: Pro</li><li>ULTIMATE: Ultimate</li><li>CHEAP_PRO: Inclusive Pro</li></ul>
     * @param AIAgentMachineInfo $MachineInfo <p>Basic host information, including machine type, IP, tags, unique host ID, and region.</p>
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
        if (array_key_exists("UUID",$param) and $param["UUID"] !== null) {
            $this->UUID = $param["UUID"];
        }

        if (array_key_exists("InstanceID",$param) and $param["InstanceID"] !== null) {
            $this->InstanceID = $param["InstanceID"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("AgentList",$param) and $param["AgentList"] !== null) {
            $this->AgentList = [];
            foreach ($param["AgentList"] as $key => $value){
                $obj = new AIAgentAgentInfo();
                $obj->deserialize($value);
                array_push($this->AgentList, $obj);
            }
        }

        if (array_key_exists("MetadataRiskList",$param) and $param["MetadataRiskList"] !== null) {
            $this->MetadataRiskList = $param["MetadataRiskList"];
        }

        if (array_key_exists("IdentityTimeFirst",$param) and $param["IdentityTimeFirst"] !== null) {
            $this->IdentityTimeFirst = $param["IdentityTimeFirst"];
        }

        if (array_key_exists("IdentityTimeLast",$param) and $param["IdentityTimeLast"] !== null) {
            $this->IdentityTimeLast = $param["IdentityTimeLast"];
        }

        if (array_key_exists("IdentityMethod",$param) and $param["IdentityMethod"] !== null) {
            $this->IdentityMethod = $param["IdentityMethod"];
        }

        if (array_key_exists("SandboxStat",$param) and $param["SandboxStat"] !== null) {
            $this->SandboxStat = new AIAgentHostSandbox();
            $this->SandboxStat->deserialize($param["SandboxStat"]);
        }

        if (array_key_exists("SkillStat",$param) and $param["SkillStat"] !== null) {
            $this->SkillStat = new SkillHostStat();
            $this->SkillStat->deserialize($param["SkillStat"]);
        }

        if (array_key_exists("PayStatus",$param) and $param["PayStatus"] !== null) {
            $this->PayStatus = $param["PayStatus"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new AIAgentMachineInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }
    }
}
