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
 * Host asset fingerprint - database
 *
 * @method string getBindIp() Obtain <p>IP binding</p>
 * @method void setBindIp(string $BindIp) Set <p>IP binding</p>
 * @method string getConfigPath() Obtain <p>Configuration file path</p>
 * @method void setConfigPath(string $ConfigPath) Set <p>Configuration file path</p>
 * @method string getDataPath() Obtain <p>Data path</p>
 * @method void setDataPath(string $DataPath) Set <p>Data path</p>
 * @method string getDatabaseId() Obtain <p>Database ID</p>
 * @method void setDatabaseId(string $DatabaseId) Set <p>Database ID</p>
 * @method integer getFirstTime() Obtain <p>First collection time (Unix timestamp).</p>
 * @method void setFirstTime(integer $FirstTime) Set <p>First collection time (Unix timestamp).</p>
 * @method string getGroupName() Obtain <p>Associated group</p>
 * @method void setGroupName(string $GroupName) Set <p>Associated group</p>
 * @method integer getIsNew() Obtain <p>Whether to add</p>
 * @method void setIsNew(integer $IsNew) Set <p>Whether to add</p>
 * @method string getLogPath() Obtain <p>Log file path</p>
 * @method void setLogPath(string $LogPath) Set <p>Log file path</p>
 * @method MachineBaseInfo getMachineInfo() Obtain <p>Host basic information</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) Set <p>Host basic information</p>
 * @method string getName() Obtain <p>Name.</p>
 * @method void setName(string $Name) Set <p>Name.</p>
 * @method string getPort() Obtain <p>Port</p>
 * @method void setPort(string $Port) Set <p>Port</p>
 * @method string getProto() Obtain <p>Protocol</p>
 * @method void setProto(string $Proto) Set <p>Protocol</p>
 * @method integer getUpdateTime() Obtain <p>Data update time (Unix timestamp).</p>
 * @method void setUpdateTime(integer $UpdateTime) Set <p>Data update time (Unix timestamp).</p>
 * @method string getUser() Obtain <p>Running user</p>
 * @method void setUser(string $User) Set <p>Running user</p>
 * @method string getVersion() Obtain <p>Version.</p>
 * @method void setVersion(string $Version) Set <p>Version.</p>
 */
class MachineDatabase extends AbstractModel
{
    /**
     * @var string <p>IP binding</p>
     */
    public $BindIp;

    /**
     * @var string <p>Configuration file path</p>
     */
    public $ConfigPath;

    /**
     * @var string <p>Data path</p>
     */
    public $DataPath;

    /**
     * @var string <p>Database ID</p>
     */
    public $DatabaseId;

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
     * @var string <p>Log file path</p>
     */
    public $LogPath;

    /**
     * @var MachineBaseInfo <p>Host basic information</p>
     */
    public $MachineInfo;

    /**
     * @var string <p>Name.</p>
     */
    public $Name;

    /**
     * @var string <p>Port</p>
     */
    public $Port;

    /**
     * @var string <p>Protocol</p>
     */
    public $Proto;

    /**
     * @var integer <p>Data update time (Unix timestamp).</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>Running user</p>
     */
    public $User;

    /**
     * @var string <p>Version.</p>
     */
    public $Version;

    /**
     * @param string $BindIp <p>IP binding</p>
     * @param string $ConfigPath <p>Configuration file path</p>
     * @param string $DataPath <p>Data path</p>
     * @param string $DatabaseId <p>Database ID</p>
     * @param integer $FirstTime <p>First collection time (Unix timestamp).</p>
     * @param string $GroupName <p>Associated group</p>
     * @param integer $IsNew <p>Whether to add</p>
     * @param string $LogPath <p>Log file path</p>
     * @param MachineBaseInfo $MachineInfo <p>Host basic information</p>
     * @param string $Name <p>Name.</p>
     * @param string $Port <p>Port</p>
     * @param string $Proto <p>Protocol</p>
     * @param integer $UpdateTime <p>Data update time (Unix timestamp).</p>
     * @param string $User <p>Running user</p>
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
        if (array_key_exists("BindIp",$param) and $param["BindIp"] !== null) {
            $this->BindIp = $param["BindIp"];
        }

        if (array_key_exists("ConfigPath",$param) and $param["ConfigPath"] !== null) {
            $this->ConfigPath = $param["ConfigPath"];
        }

        if (array_key_exists("DataPath",$param) and $param["DataPath"] !== null) {
            $this->DataPath = $param["DataPath"];
        }

        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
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

        if (array_key_exists("LogPath",$param) and $param["LogPath"] !== null) {
            $this->LogPath = $param["LogPath"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("Proto",$param) and $param["Proto"] !== null) {
            $this->Proto = $param["Proto"];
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
