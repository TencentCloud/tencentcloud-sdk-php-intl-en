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
 * Host asset fingerprint - Software application
 *
 * @method string getBinPath() Obtain <p>Binary path</p>
 * @method void setBinPath(string $BinPath) Set <p>Binary path</p>
 * @method string getConfigPath() Obtain <p>Configuration path</p>
 * @method void setConfigPath(string $ConfigPath) Set <p>Configuration path</p>
 * @method string getDesc() Obtain <p>Description.</p>
 * @method void setDesc(string $Desc) Set <p>Description.</p>
 * @method integer getFirstTime() Obtain <p>First collection time (Unix timestamp)</p>
 * @method void setFirstTime(integer $FirstTime) Set <p>First collection time (Unix timestamp)</p>
 * @method integer getIsNew() Obtain <p>Whether to add</p>
 * @method void setIsNew(integer $IsNew) Set <p>Whether to add</p>
 * @method MachineBaseInfo getMachineInfo() Obtain <p>Host basic information</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) Set <p>Host basic information</p>
 * @method string getName() Obtain <p>Name.</p>
 * @method void setName(string $Name) Set <p>Name.</p>
 * @method integer getProcessCount() Obtain <p>Number of associated processes</p>
 * @method void setProcessCount(integer $ProcessCount) Set <p>Number of associated processes</p>
 * @method string getType() Obtain <p>Type.</p>
 * @method void setType(string $Type) Set <p>Type.</p>
 * @method integer getUpdateTime() Obtain <p>Data update time (Unix timestamp)</p>
 * @method void setUpdateTime(integer $UpdateTime) Set <p>Data update time (Unix timestamp)</p>
 * @method string getVersion() Obtain <p>Version.</p>
 * @method void setVersion(string $Version) Set <p>Version.</p>
 */
class MachineApp extends AbstractModel
{
    /**
     * @var string <p>Binary path</p>
     */
    public $BinPath;

    /**
     * @var string <p>Configuration path</p>
     */
    public $ConfigPath;

    /**
     * @var string <p>Description.</p>
     */
    public $Desc;

    /**
     * @var integer <p>First collection time (Unix timestamp)</p>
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
     * @var string <p>Name.</p>
     */
    public $Name;

    /**
     * @var integer <p>Number of associated processes</p>
     */
    public $ProcessCount;

    /**
     * @var string <p>Type.</p>
     */
    public $Type;

    /**
     * @var integer <p>Data update time (Unix timestamp)</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>Version.</p>
     */
    public $Version;

    /**
     * @param string $BinPath <p>Binary path</p>
     * @param string $ConfigPath <p>Configuration path</p>
     * @param string $Desc <p>Description.</p>
     * @param integer $FirstTime <p>First collection time (Unix timestamp)</p>
     * @param integer $IsNew <p>Whether to add</p>
     * @param MachineBaseInfo $MachineInfo <p>Host basic information</p>
     * @param string $Name <p>Name.</p>
     * @param integer $ProcessCount <p>Number of associated processes</p>
     * @param string $Type <p>Type.</p>
     * @param integer $UpdateTime <p>Data update time (Unix timestamp)</p>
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
        if (array_key_exists("BinPath",$param) and $param["BinPath"] !== null) {
            $this->BinPath = $param["BinPath"];
        }

        if (array_key_exists("ConfigPath",$param) and $param["ConfigPath"] !== null) {
            $this->ConfigPath = $param["ConfigPath"];
        }

        if (array_key_exists("Desc",$param) and $param["Desc"] !== null) {
            $this->Desc = $param["Desc"];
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ProcessCount",$param) and $param["ProcessCount"] !== null) {
            $this->ProcessCount = $param["ProcessCount"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }
    }
}
