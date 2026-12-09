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
 * Host asset fingerprint - Web application
 *
 * @method string getDesc() Obtain <p>Application description.</p>
 * @method void setDesc(string $Desc) Set <p>Application description.</p>
 * @method string getDomain() Obtain <p>Domain name.</p>
 * @method void setDomain(string $Domain) Set <p>Domain name.</p>
 * @method integer getFirstTime() Obtain <p>First collection time (Unix timestamp).</p>
 * @method void setFirstTime(integer $FirstTime) Set <p>First collection time (Unix timestamp).</p>
 * @method integer getIsNew() Obtain <p>Whether to add</p>
 * @method void setIsNew(integer $IsNew) Set <p>Whether to add</p>
 * @method MachineBaseInfo getMachineInfo() Obtain <p>Host basic information</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) Set <p>Host basic information</p>
 * @method string getName() Obtain <p>Name.</p>
 * @method void setName(string $Name) Set <p>Name.</p>
 * @method integer getPluginCount() Obtain <p>Number of plug-ins</p>
 * @method void setPluginCount(integer $PluginCount) Set <p>Number of plug-ins</p>
 * @method string getRootPath() Obtain <p>Root path</p>
 * @method void setRootPath(string $RootPath) Set <p>Root path</p>
 * @method string getServiceType() Obtain <p>Service type</p>
 * @method void setServiceType(string $ServiceType) Set <p>Service type</p>
 * @method integer getUpdateTime() Obtain <p>Data update time (Unix timestamp).</p>
 * @method void setUpdateTime(integer $UpdateTime) Set <p>Data update time (Unix timestamp).</p>
 * @method string getVersion() Obtain <p>Version.</p>
 * @method void setVersion(string $Version) Set <p>Version.</p>
 * @method string getVirtualPath() Obtain <p>Virtual path</p>
 * @method void setVirtualPath(string $VirtualPath) Set <p>Virtual path</p>
 */
class MachineWebApp extends AbstractModel
{
    /**
     * @var string <p>Application description.</p>
     */
    public $Desc;

    /**
     * @var string <p>Domain name.</p>
     */
    public $Domain;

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
     * @var string <p>Name.</p>
     */
    public $Name;

    /**
     * @var integer <p>Number of plug-ins</p>
     */
    public $PluginCount;

    /**
     * @var string <p>Root path</p>
     */
    public $RootPath;

    /**
     * @var string <p>Service type</p>
     */
    public $ServiceType;

    /**
     * @var integer <p>Data update time (Unix timestamp).</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>Version.</p>
     */
    public $Version;

    /**
     * @var string <p>Virtual path</p>
     */
    public $VirtualPath;

    /**
     * @param string $Desc <p>Application description.</p>
     * @param string $Domain <p>Domain name.</p>
     * @param integer $FirstTime <p>First collection time (Unix timestamp).</p>
     * @param integer $IsNew <p>Whether to add</p>
     * @param MachineBaseInfo $MachineInfo <p>Host basic information</p>
     * @param string $Name <p>Name.</p>
     * @param integer $PluginCount <p>Number of plug-ins</p>
     * @param string $RootPath <p>Root path</p>
     * @param string $ServiceType <p>Service type</p>
     * @param integer $UpdateTime <p>Data update time (Unix timestamp).</p>
     * @param string $Version <p>Version.</p>
     * @param string $VirtualPath <p>Virtual path</p>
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

        if (array_key_exists("Domain",$param) and $param["Domain"] !== null) {
            $this->Domain = $param["Domain"];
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

        if (array_key_exists("PluginCount",$param) and $param["PluginCount"] !== null) {
            $this->PluginCount = $param["PluginCount"];
        }

        if (array_key_exists("RootPath",$param) and $param["RootPath"] !== null) {
            $this->RootPath = $param["RootPath"];
        }

        if (array_key_exists("ServiceType",$param) and $param["ServiceType"] !== null) {
            $this->ServiceType = $param["ServiceType"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("VirtualPath",$param) and $param["VirtualPath"] !== null) {
            $this->VirtualPath = $param["VirtualPath"];
        }
    }
}
