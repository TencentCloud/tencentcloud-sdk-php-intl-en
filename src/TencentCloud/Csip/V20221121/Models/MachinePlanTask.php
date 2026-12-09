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
 * Scheduled tasks of host asset fingerprints
 *
 * @method string getCommand() Obtain <p>Command</p>
 * @method void setCommand(string $Command) Set <p>Command</p>
 * @method string getConfigPath() Obtain <p>Configuration path</p>
 * @method void setConfigPath(string $ConfigPath) Set <p>Configuration path</p>
 * @method string getCycle() Obtain <p>Execution cycle</p>
 * @method void setCycle(string $Cycle) Set <p>Execution cycle</p>
 * @method integer getFirstTime() Obtain <p>First collection time (Unix timestamp).</p>
 * @method void setFirstTime(integer $FirstTime) Set <p>First collection time (Unix timestamp).</p>
 * @method integer getIsNew() Obtain <p>Whether to add</p>
 * @method void setIsNew(integer $IsNew) Set <p>Whether to add</p>
 * @method MachineBaseInfo getMachineInfo() Obtain <p>Host basic information</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) Set <p>Host basic information</p>
 * @method string getStatus() Obtain <p>Enablement status. Valid values: 0 (disabled), 1 (enabled).</p>
 * @method void setStatus(string $Status) Set <p>Enablement status. Valid values: 0 (disabled), 1 (enabled).</p>
 * @method integer getUpdateTime() Obtain <p>Data update time (Unix timestamp).</p>
 * @method void setUpdateTime(integer $UpdateTime) Set <p>Data update time (Unix timestamp).</p>
 * @method string getUser() Obtain <p>User</p>
 * @method void setUser(string $User) Set <p>User</p>
 */
class MachinePlanTask extends AbstractModel
{
    /**
     * @var string <p>Command</p>
     */
    public $Command;

    /**
     * @var string <p>Configuration path</p>
     */
    public $ConfigPath;

    /**
     * @var string <p>Execution cycle</p>
     */
    public $Cycle;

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
     * @var string <p>Enablement status. Valid values: 0 (disabled), 1 (enabled).</p>
     */
    public $Status;

    /**
     * @var integer <p>Data update time (Unix timestamp).</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>User</p>
     */
    public $User;

    /**
     * @param string $Command <p>Command</p>
     * @param string $ConfigPath <p>Configuration path</p>
     * @param string $Cycle <p>Execution cycle</p>
     * @param integer $FirstTime <p>First collection time (Unix timestamp).</p>
     * @param integer $IsNew <p>Whether to add</p>
     * @param MachineBaseInfo $MachineInfo <p>Host basic information</p>
     * @param string $Status <p>Enablement status. Valid values: 0 (disabled), 1 (enabled).</p>
     * @param integer $UpdateTime <p>Data update time (Unix timestamp).</p>
     * @param string $User <p>User</p>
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
        if (array_key_exists("Command",$param) and $param["Command"] !== null) {
            $this->Command = $param["Command"];
        }

        if (array_key_exists("ConfigPath",$param) and $param["ConfigPath"] !== null) {
            $this->ConfigPath = $param["ConfigPath"];
        }

        if (array_key_exists("Cycle",$param) and $param["Cycle"] !== null) {
            $this->Cycle = $param["Cycle"];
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

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }
    }
}
