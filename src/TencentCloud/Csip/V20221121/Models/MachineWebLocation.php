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
 * Host asset fingerprint - Web sites
 *
 * @method string getCommand() Obtain <p>Startup command.</p>
 * @method void setCommand(string $Command) Set <p>Startup command.</p>
 * @method integer getFirstTime() Obtain <p>First collection time (Unix timestamp).</p>
 * @method void setFirstTime(integer $FirstTime) Set <p>First collection time (Unix timestamp).</p>
 * @method string getIp() Obtain <p>IP binding</p>
 * @method void setIp(string $Ip) Set <p>IP binding</p>
 * @method integer getIsNew() Obtain <p>Whether to add</p>
 * @method void setIsNew(integer $IsNew) Set <p>Whether to add</p>
 * @method MachineBaseInfo getMachineInfo() Obtain <p>Host basic information</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) Set <p>Host basic information</p>
 * @method string getMainPath() Obtain <p>Main directory</p>
 * @method void setMainPath(string $MainPath) Set <p>Main directory</p>
 * @method string getMainPathOwner() Obtain <p>Home directory owner</p>
 * @method void setMainPathOwner(string $MainPathOwner) Set <p>Home directory owner</p>
 * @method string getName() Obtain <p>Domain name</p>
 * @method void setName(string $Name) Set <p>Domain name</p>
 * @method integer getPathCount() Obtain <p>Number of paths</p>
 * @method void setPathCount(integer $PathCount) Set <p>Number of paths</p>
 * @method string getPermission() Obtain <p>Owner permissions</p>
 * @method void setPermission(string $Permission) Set <p>Owner permissions</p>
 * @method string getPort() Obtain <p>Port.</p>
 * @method void setPort(string $Port) Set <p>Port.</p>
 * @method string getProto() Obtain <p>Protocol</p>
 * @method void setProto(string $Proto) Set <p>Protocol</p>
 * @method integer getSafeStatus() Obtain <p>Security module status. Value: 0: not enabled; 1: enabled; 999: null (nginx only)</p>
 * @method void setSafeStatus(integer $SafeStatus) Set <p>Security module status. Value: 0: not enabled; 1: enabled; 999: null (nginx only)</p>
 * @method string getServiceType() Obtain <p>Service type</p>
 * @method void setServiceType(string $ServiceType) Set <p>Service type</p>
 * @method integer getUpdateTime() Obtain <p>Data update time (Unix timestamp).</p>
 * @method void setUpdateTime(integer $UpdateTime) Set <p>Data update time (Unix timestamp).</p>
 * @method string getUser() Obtain <p>Running user.</p>
 * @method void setUser(string $User) Set <p>Running user.</p>
 * @method string getWebId() Obtain <p>Web site ID</p>
 * @method void setWebId(string $WebId) Set <p>Web site ID</p>
 */
class MachineWebLocation extends AbstractModel
{
    /**
     * @var string <p>Startup command.</p>
     */
    public $Command;

    /**
     * @var integer <p>First collection time (Unix timestamp).</p>
     */
    public $FirstTime;

    /**
     * @var string <p>IP binding</p>
     */
    public $Ip;

    /**
     * @var integer <p>Whether to add</p>
     */
    public $IsNew;

    /**
     * @var MachineBaseInfo <p>Host basic information</p>
     */
    public $MachineInfo;

    /**
     * @var string <p>Main directory</p>
     */
    public $MainPath;

    /**
     * @var string <p>Home directory owner</p>
     */
    public $MainPathOwner;

    /**
     * @var string <p>Domain name</p>
     */
    public $Name;

    /**
     * @var integer <p>Number of paths</p>
     */
    public $PathCount;

    /**
     * @var string <p>Owner permissions</p>
     */
    public $Permission;

    /**
     * @var string <p>Port.</p>
     */
    public $Port;

    /**
     * @var string <p>Protocol</p>
     */
    public $Proto;

    /**
     * @var integer <p>Security module status. Value: 0: not enabled; 1: enabled; 999: null (nginx only)</p>
     */
    public $SafeStatus;

    /**
     * @var string <p>Service type</p>
     */
    public $ServiceType;

    /**
     * @var integer <p>Data update time (Unix timestamp).</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>Running user.</p>
     */
    public $User;

    /**
     * @var string <p>Web site ID</p>
     */
    public $WebId;

    /**
     * @param string $Command <p>Startup command.</p>
     * @param integer $FirstTime <p>First collection time (Unix timestamp).</p>
     * @param string $Ip <p>IP binding</p>
     * @param integer $IsNew <p>Whether to add</p>
     * @param MachineBaseInfo $MachineInfo <p>Host basic information</p>
     * @param string $MainPath <p>Main directory</p>
     * @param string $MainPathOwner <p>Home directory owner</p>
     * @param string $Name <p>Domain name</p>
     * @param integer $PathCount <p>Number of paths</p>
     * @param string $Permission <p>Owner permissions</p>
     * @param string $Port <p>Port.</p>
     * @param string $Proto <p>Protocol</p>
     * @param integer $SafeStatus <p>Security module status. Value: 0: not enabled; 1: enabled; 999: null (nginx only)</p>
     * @param string $ServiceType <p>Service type</p>
     * @param integer $UpdateTime <p>Data update time (Unix timestamp).</p>
     * @param string $User <p>Running user.</p>
     * @param string $WebId <p>Web site ID</p>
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

        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("Ip",$param) and $param["Ip"] !== null) {
            $this->Ip = $param["Ip"];
        }

        if (array_key_exists("IsNew",$param) and $param["IsNew"] !== null) {
            $this->IsNew = $param["IsNew"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("MainPath",$param) and $param["MainPath"] !== null) {
            $this->MainPath = $param["MainPath"];
        }

        if (array_key_exists("MainPathOwner",$param) and $param["MainPathOwner"] !== null) {
            $this->MainPathOwner = $param["MainPathOwner"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("PathCount",$param) and $param["PathCount"] !== null) {
            $this->PathCount = $param["PathCount"];
        }

        if (array_key_exists("Permission",$param) and $param["Permission"] !== null) {
            $this->Permission = $param["Permission"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("Proto",$param) and $param["Proto"] !== null) {
            $this->Proto = $param["Proto"];
        }

        if (array_key_exists("SafeStatus",$param) and $param["SafeStatus"] !== null) {
            $this->SafeStatus = $param["SafeStatus"];
        }

        if (array_key_exists("ServiceType",$param) and $param["ServiceType"] !== null) {
            $this->ServiceType = $param["ServiceType"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }

        if (array_key_exists("WebId",$param) and $param["WebId"] !== null) {
            $this->WebId = $param["WebId"];
        }
    }
}
