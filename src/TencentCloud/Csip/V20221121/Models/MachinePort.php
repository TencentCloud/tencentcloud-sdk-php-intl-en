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
 * Host asset fingerprint - Port
 *
 * @method string getBindIp() Obtain <p>IP binding</p>
 * @method void setBindIp(string $BindIp) Set <p>IP binding</p>
 * @method integer getFirstTime() Obtain <p>First collection time (Unix timestamp).</p>
 * @method void setFirstTime(integer $FirstTime) Set <p>First collection time (Unix timestamp).</p>
 * @method string getGroupName() Obtain <p>Associated group</p>
 * @method void setGroupName(string $GroupName) Set <p>Associated group</p>
 * @method integer getIsNew() Obtain <p>Whether to add</p>
 * @method void setIsNew(integer $IsNew) Set <p>Whether to add</p>
 * @method MachineBaseInfo getMachineInfo() Obtain <p>Host basic information</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) Set <p>Host basic information</p>
 * @method string getMd5() Obtain <p>Process MD5</p>
 * @method void setMd5(string $Md5) Set <p>Process MD5</p>
 * @method string getParam() Obtain <p>Startup parameters</p>
 * @method void setParam(string $Param) Set <p>Startup parameters</p>
 * @method string getParentProcessName() Obtain <p>Parent process name.</p>
 * @method void setParentProcessName(string $ParentProcessName) Set <p>Parent process name.</p>
 * @method string getPid() Obtain <p>Process ID</p>
 * @method void setPid(string $Pid) Set <p>Process ID</p>
 * @method string getPort() Obtain <p>Port.</p>
 * @method void setPort(string $Port) Set <p>Port.</p>
 * @method string getPpid() Obtain <p>Parent process PID.</p>
 * @method void setPpid(string $Ppid) Set <p>Parent process PID.</p>
 * @method string getProcessName() Obtain <p>Process name.</p>
 * @method void setProcessName(string $ProcessName) Set <p>Process name.</p>
 * @method string getProcessPath() Obtain <p>Process path.</p>
 * @method void setProcessPath(string $ProcessPath) Set <p>Process path.</p>
 * @method string getProcessVersion() Obtain <p>Process version</p>
 * @method void setProcessVersion(string $ProcessVersion) Set <p>Process version</p>
 * @method string getProto() Obtain <p>Protocol</p>
 * @method void setProto(string $Proto) Set <p>Protocol</p>
 * @method integer getStartTime() Obtain <p>Startup time (Unix timestamp).</p>
 * @method void setStartTime(integer $StartTime) Set <p>Startup time (Unix timestamp).</p>
 * @method string getTeletype() Obtain <p>TTY</p>
 * @method void setTeletype(string $Teletype) Set <p>TTY</p>
 * @method integer getUpdateTime() Obtain <p>Data update time (Unix timestamp).</p>
 * @method void setUpdateTime(integer $UpdateTime) Set <p>Data update time (Unix timestamp).</p>
 * @method string getUser() Obtain <p>Running user</p>
 * @method void setUser(string $User) Set <p>Running user</p>
 */
class MachinePort extends AbstractModel
{
    /**
     * @var string <p>IP binding</p>
     */
    public $BindIp;

    /**
     * @var integer <p>First collection time (Unix timestamp).</p>
     */
    public $FirstTime;

    /**
     * @var string <p>Associated group</p>
     */
    public $GroupName;

    /**
     * @var integer <p>Whether to add</p>
     */
    public $IsNew;

    /**
     * @var MachineBaseInfo <p>Host basic information</p>
     */
    public $MachineInfo;

    /**
     * @var string <p>Process MD5</p>
     */
    public $Md5;

    /**
     * @var string <p>Startup parameters</p>
     */
    public $Param;

    /**
     * @var string <p>Parent process name.</p>
     */
    public $ParentProcessName;

    /**
     * @var string <p>Process ID</p>
     */
    public $Pid;

    /**
     * @var string <p>Port.</p>
     */
    public $Port;

    /**
     * @var string <p>Parent process PID.</p>
     */
    public $Ppid;

    /**
     * @var string <p>Process name.</p>
     */
    public $ProcessName;

    /**
     * @var string <p>Process path.</p>
     */
    public $ProcessPath;

    /**
     * @var string <p>Process version</p>
     */
    public $ProcessVersion;

    /**
     * @var string <p>Protocol</p>
     */
    public $Proto;

    /**
     * @var integer <p>Startup time (Unix timestamp).</p>
     */
    public $StartTime;

    /**
     * @var string <p>TTY</p>
     */
    public $Teletype;

    /**
     * @var integer <p>Data update time (Unix timestamp).</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>Running user</p>
     */
    public $User;

    /**
     * @param string $BindIp <p>IP binding</p>
     * @param integer $FirstTime <p>First collection time (Unix timestamp).</p>
     * @param string $GroupName <p>Associated group</p>
     * @param integer $IsNew <p>Whether to add</p>
     * @param MachineBaseInfo $MachineInfo <p>Host basic information</p>
     * @param string $Md5 <p>Process MD5</p>
     * @param string $Param <p>Startup parameters</p>
     * @param string $ParentProcessName <p>Parent process name.</p>
     * @param string $Pid <p>Process ID</p>
     * @param string $Port <p>Port.</p>
     * @param string $Ppid <p>Parent process PID.</p>
     * @param string $ProcessName <p>Process name.</p>
     * @param string $ProcessPath <p>Process path.</p>
     * @param string $ProcessVersion <p>Process version</p>
     * @param string $Proto <p>Protocol</p>
     * @param integer $StartTime <p>Startup time (Unix timestamp).</p>
     * @param string $Teletype <p>TTY</p>
     * @param integer $UpdateTime <p>Data update time (Unix timestamp).</p>
     * @param string $User <p>Running user</p>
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
        if (array_key_exists("BindIp",$param) and $param["BindIp"] !== null) {
            $this->BindIp = $param["BindIp"];
        }

        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("IsNew",$param) and $param["IsNew"] !== null) {
            $this->IsNew = $param["IsNew"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("Md5",$param) and $param["Md5"] !== null) {
            $this->Md5 = $param["Md5"];
        }

        if (array_key_exists("Param",$param) and $param["Param"] !== null) {
            $this->Param = $param["Param"];
        }

        if (array_key_exists("ParentProcessName",$param) and $param["ParentProcessName"] !== null) {
            $this->ParentProcessName = $param["ParentProcessName"];
        }

        if (array_key_exists("Pid",$param) and $param["Pid"] !== null) {
            $this->Pid = $param["Pid"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("Ppid",$param) and $param["Ppid"] !== null) {
            $this->Ppid = $param["Ppid"];
        }

        if (array_key_exists("ProcessName",$param) and $param["ProcessName"] !== null) {
            $this->ProcessName = $param["ProcessName"];
        }

        if (array_key_exists("ProcessPath",$param) and $param["ProcessPath"] !== null) {
            $this->ProcessPath = $param["ProcessPath"];
        }

        if (array_key_exists("ProcessVersion",$param) and $param["ProcessVersion"] !== null) {
            $this->ProcessVersion = $param["ProcessVersion"];
        }

        if (array_key_exists("Proto",$param) and $param["Proto"] !== null) {
            $this->Proto = $param["Proto"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("Teletype",$param) and $param["Teletype"] !== null) {
            $this->Teletype = $param["Teletype"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }
    }
}
