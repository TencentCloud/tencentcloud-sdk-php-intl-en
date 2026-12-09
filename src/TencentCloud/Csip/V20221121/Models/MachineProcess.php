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
 * Host asset fingerprint - process
 *
 * @method string getDesc() Obtain <p>Process description</p>
 * @method void setDesc(string $Desc) Set <p>Process description</p>
 * @method integer getFirstTime() Obtain <p>First collection time (Unix timestamp).</p>
 * @method void setFirstTime(integer $FirstTime) Set <p>First collection time (Unix timestamp).</p>
 * @method string getGroupName() Obtain <p>Associated group</p>
 * @method void setGroupName(string $GroupName) Set <p>Associated group</p>
 * @method integer getHasSign() Obtain <p>Digital signature. Parameter value: 0 - none, 1 - present</p>
 * @method void setHasSign(integer $HasSign) Set <p>Digital signature. Parameter value: 0 - none, 1 - present</p>
 * @method integer getInstallByPackage() Obtain <p>Whether to install via a package. Valid values: 0 (no) and 1 (yes).</p>
 * @method void setInstallByPackage(integer $InstallByPackage) Set <p>Whether to install via a package. Valid values: 0 (no) and 1 (yes).</p>
 * @method integer getIsNew() Obtain <p>Whether to add</p>
 * @method void setIsNew(integer $IsNew) Set <p>Whether to add</p>
 * @method MachineBaseInfo getMachineInfo() Obtain <p>Host basic information</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) Set <p>Host basic information</p>
 * @method string getMd5() Obtain <p>Process MD5</p>
 * @method void setMd5(string $Md5) Set <p>Process MD5</p>
 * @method string getName() Obtain <p>Name.</p>
 * @method void setName(string $Name) Set <p>Name.</p>
 * @method string getPackageName() Obtain <p>Software package name</p>
 * @method void setPackageName(string $PackageName) Set <p>Software package name</p>
 * @method string getParam() Obtain <p>Startup parameter</p>
 * @method void setParam(string $Param) Set <p>Startup parameter</p>
 * @method string getParentProcessName() Obtain <p>Parent process name</p>
 * @method void setParentProcessName(string $ParentProcessName) Set <p>Parent process name</p>
 * @method string getPath() Obtain <p>Path.</p>
 * @method void setPath(string $Path) Set <p>Path.</p>
 * @method string getPid() Obtain <p>Process ID</p>
 * @method void setPid(string $Pid) Set <p>Process ID</p>
 * @method string getPpid() Obtain <p>Parent process PID</p>
 * @method void setPpid(string $Ppid) Set <p>Parent process PID</p>
 * @method integer getStartTime() Obtain <p>Startup time (Unix timestamp).</p>
 * @method void setStartTime(integer $StartTime) Set <p>Startup time (Unix timestamp).</p>
 * @method string getTty() Obtain <p>TTY</p>
 * @method void setTty(string $Tty) Set <p>TTY</p>
 * @method string getType() Obtain <p>Process status</p>
 * @method void setType(string $Type) Set <p>Process status</p>
 * @method integer getUpdateTime() Obtain <p>Data update time (Unix timestamp)</p>
 * @method void setUpdateTime(integer $UpdateTime) Set <p>Data update time (Unix timestamp)</p>
 * @method string getUser() Obtain <p>User</p>
 * @method void setUser(string $User) Set <p>User</p>
 * @method string getVersion() Obtain <p>Version.</p>
 * @method void setVersion(string $Version) Set <p>Version.</p>
 */
class MachineProcess extends AbstractModel
{
    /**
     * @var string <p>Process description</p>
     */
    public $Desc;

    /**
     * @var integer <p>First collection time (Unix timestamp).</p>
     */
    public $FirstTime;

    /**
     * @var string <p>Associated group</p>
     */
    public $GroupName;

    /**
     * @var integer <p>Digital signature. Parameter value: 0 - none, 1 - present</p>
     */
    public $HasSign;

    /**
     * @var integer <p>Whether to install via a package. Valid values: 0 (no) and 1 (yes).</p>
     */
    public $InstallByPackage;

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
     * @var string <p>Name.</p>
     */
    public $Name;

    /**
     * @var string <p>Software package name</p>
     */
    public $PackageName;

    /**
     * @var string <p>Startup parameter</p>
     */
    public $Param;

    /**
     * @var string <p>Parent process name</p>
     */
    public $ParentProcessName;

    /**
     * @var string <p>Path.</p>
     */
    public $Path;

    /**
     * @var string <p>Process ID</p>
     */
    public $Pid;

    /**
     * @var string <p>Parent process PID</p>
     */
    public $Ppid;

    /**
     * @var integer <p>Startup time (Unix timestamp).</p>
     */
    public $StartTime;

    /**
     * @var string <p>TTY</p>
     */
    public $Tty;

    /**
     * @var string <p>Process status</p>
     */
    public $Type;

    /**
     * @var integer <p>Data update time (Unix timestamp)</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>User</p>
     */
    public $User;

    /**
     * @var string <p>Version.</p>
     */
    public $Version;

    /**
     * @param string $Desc <p>Process description</p>
     * @param integer $FirstTime <p>First collection time (Unix timestamp).</p>
     * @param string $GroupName <p>Associated group</p>
     * @param integer $HasSign <p>Digital signature. Parameter value: 0 - none, 1 - present</p>
     * @param integer $InstallByPackage <p>Whether to install via a package. Valid values: 0 (no) and 1 (yes).</p>
     * @param integer $IsNew <p>Whether to add</p>
     * @param MachineBaseInfo $MachineInfo <p>Host basic information</p>
     * @param string $Md5 <p>Process MD5</p>
     * @param string $Name <p>Name.</p>
     * @param string $PackageName <p>Software package name</p>
     * @param string $Param <p>Startup parameter</p>
     * @param string $ParentProcessName <p>Parent process name</p>
     * @param string $Path <p>Path.</p>
     * @param string $Pid <p>Process ID</p>
     * @param string $Ppid <p>Parent process PID</p>
     * @param integer $StartTime <p>Startup time (Unix timestamp).</p>
     * @param string $Tty <p>TTY</p>
     * @param string $Type <p>Process status</p>
     * @param integer $UpdateTime <p>Data update time (Unix timestamp)</p>
     * @param string $User <p>User</p>
     * @param string $Version <p>Version.</p>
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
        if (array_key_exists("Desc",$param) and $param["Desc"] !== null) {
            $this->Desc = $param["Desc"];
        }

        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("HasSign",$param) and $param["HasSign"] !== null) {
            $this->HasSign = $param["HasSign"];
        }

        if (array_key_exists("InstallByPackage",$param) and $param["InstallByPackage"] !== null) {
            $this->InstallByPackage = $param["InstallByPackage"];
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("PackageName",$param) and $param["PackageName"] !== null) {
            $this->PackageName = $param["PackageName"];
        }

        if (array_key_exists("Param",$param) and $param["Param"] !== null) {
            $this->Param = $param["Param"];
        }

        if (array_key_exists("ParentProcessName",$param) and $param["ParentProcessName"] !== null) {
            $this->ParentProcessName = $param["ParentProcessName"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Pid",$param) and $param["Pid"] !== null) {
            $this->Pid = $param["Pid"];
        }

        if (array_key_exists("Ppid",$param) and $param["Ppid"] !== null) {
            $this->Ppid = $param["Ppid"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("Tty",$param) and $param["Tty"] !== null) {
            $this->Tty = $param["Tty"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }
    }
}
