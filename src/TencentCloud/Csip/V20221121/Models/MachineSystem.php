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
 * Host asset fingerprint - resource monitoring
 *
 * @method string getCpu() Obtain <p>CPU information</p>
 * @method void setCpu(string $Cpu) Set <p>CPU information</p>
 * @method string getCpuLoad() Obtain <p>CPU usage rate</p>
 * @method void setCpuLoad(string $CpuLoad) Set <p>CPU usage rate</p>
 * @method string getCpuLoadNum() Obtain <p>CPU load metric</p>
 * @method void setCpuLoadNum(string $CpuLoadNum) Set <p>CPU load metric</p>
 * @method integer getCpuSize() Obtain <p>CPU cores.</p>
 * @method void setCpuSize(integer $CpuSize) Set <p>CPU cores.</p>
 * @method string getDiskLoad() Obtain <p>Disk utilization rate</p>
 * @method void setDiskLoad(string $DiskLoad) Set <p>Disk utilization rate</p>
 * @method integer getDiskSize() Obtain <p>Disk size (MB)</p>
 * @method void setDiskSize(integer $DiskSize) Set <p>Disk size (MB)</p>
 * @method integer getFirstTime() Obtain <p>First collection time (Unix timestamp).</p>
 * @method void setFirstTime(integer $FirstTime) Set <p>First collection time (Unix timestamp).</p>
 * @method integer getIsNew() Obtain <p>Whether to add</p>
 * @method void setIsNew(integer $IsNew) Set <p>Whether to add</p>
 * @method MachineBaseInfo getMachineInfo() Obtain <p>Host basic information</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) Set <p>Host basic information</p>
 * @method string getMemLoad() Obtain <p>Memory usage rate</p>
 * @method void setMemLoad(string $MemLoad) Set <p>Memory usage rate</p>
 * @method integer getMemSize() Obtain <p>Memory size (MB)</p>
 * @method void setMemSize(integer $MemSize) Set <p>Memory size (MB)</p>
 * @method integer getPartitionCount() Obtain <p>Number of partitions</p>
 * @method void setPartitionCount(integer $PartitionCount) Set <p>Number of partitions</p>
 * @method integer getUpdateTime() Obtain <p>Data update time (Unix timestamp)</p>
 * @method void setUpdateTime(integer $UpdateTime) Set <p>Data update time (Unix timestamp)</p>
 */
class MachineSystem extends AbstractModel
{
    /**
     * @var string <p>CPU information</p>
     */
    public $Cpu;

    /**
     * @var string <p>CPU usage rate</p>
     */
    public $CpuLoad;

    /**
     * @var string <p>CPU load metric</p>
     */
    public $CpuLoadNum;

    /**
     * @var integer <p>CPU cores.</p>
     */
    public $CpuSize;

    /**
     * @var string <p>Disk utilization rate</p>
     */
    public $DiskLoad;

    /**
     * @var integer <p>Disk size (MB)</p>
     */
    public $DiskSize;

    /**
     * @var integer <p>First collection time (Unix timestamp).</p>
     */
    public $FirstTime;

    /**
     * @var integer <p>Whether to add</p>
     */
    public $IsNew;

    /**
     * @var MachineBaseInfo <p>Host basic information</p>
     */
    public $MachineInfo;

    /**
     * @var string <p>Memory usage rate</p>
     */
    public $MemLoad;

    /**
     * @var integer <p>Memory size (MB)</p>
     */
    public $MemSize;

    /**
     * @var integer <p>Number of partitions</p>
     */
    public $PartitionCount;

    /**
     * @var integer <p>Data update time (Unix timestamp)</p>
     */
    public $UpdateTime;

    /**
     * @param string $Cpu <p>CPU information</p>
     * @param string $CpuLoad <p>CPU usage rate</p>
     * @param string $CpuLoadNum <p>CPU load metric</p>
     * @param integer $CpuSize <p>CPU cores.</p>
     * @param string $DiskLoad <p>Disk utilization rate</p>
     * @param integer $DiskSize <p>Disk size (MB)</p>
     * @param integer $FirstTime <p>First collection time (Unix timestamp).</p>
     * @param integer $IsNew <p>Whether to add</p>
     * @param MachineBaseInfo $MachineInfo <p>Host basic information</p>
     * @param string $MemLoad <p>Memory usage rate</p>
     * @param integer $MemSize <p>Memory size (MB)</p>
     * @param integer $PartitionCount <p>Number of partitions</p>
     * @param integer $UpdateTime <p>Data update time (Unix timestamp)</p>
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
        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("CpuLoad",$param) and $param["CpuLoad"] !== null) {
            $this->CpuLoad = $param["CpuLoad"];
        }

        if (array_key_exists("CpuLoadNum",$param) and $param["CpuLoadNum"] !== null) {
            $this->CpuLoadNum = $param["CpuLoadNum"];
        }

        if (array_key_exists("CpuSize",$param) and $param["CpuSize"] !== null) {
            $this->CpuSize = $param["CpuSize"];
        }

        if (array_key_exists("DiskLoad",$param) and $param["DiskLoad"] !== null) {
            $this->DiskLoad = $param["DiskLoad"];
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("IsNew",$param) and $param["IsNew"] !== null) {
            $this->IsNew = $param["IsNew"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("MemLoad",$param) and $param["MemLoad"] !== null) {
            $this->MemLoad = $param["MemLoad"];
        }

        if (array_key_exists("MemSize",$param) and $param["MemSize"] !== null) {
            $this->MemSize = $param["MemSize"];
        }

        if (array_key_exists("PartitionCount",$param) and $param["PartitionCount"] !== null) {
            $this->PartitionCount = $param["PartitionCount"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
