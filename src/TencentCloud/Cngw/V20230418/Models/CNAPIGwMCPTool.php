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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * MCP Tool information.
 *
 * @method string getName() Obtain <p>Name.</p>
 * @method void setName(string $Name) Set <p>Name.</p>
 * @method string getDisplayName() Obtain <p>Display name.</p>
 * @method void setDisplayName(string $DisplayName) Set <p>Display name.</p>
 * @method string getMethod() Obtain <p>Method.</p><p>Enumeration values:</p><ul><li>GET</li><li>POST</li><li>PUT</li><li>DELETE</li><li>PATCH</li></ul>
 * @method void setMethod(string $Method) Set <p>Method.</p><p>Enumeration values:</p><ul><li>GET</li><li>POST</li><li>PUT</li><li>DELETE</li><li>PATCH</li></ul>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method string getToolId() Obtain <p>Tool id.</p>
 * @method void setToolId(string $ToolId) Set <p>Tool id.</p>
 * @method string getContentType() Obtain <p>Message format.</p>
 * @method void setContentType(string $ContentType) Set <p>Message format.</p>
 * @method string getServiceId() Obtain <p>Service id.</p>
 * @method void setServiceId(string $ServiceId) Set <p>Service id.</p>
 * @method string getPath() Obtain <p>Path.</p>
 * @method void setPath(string $Path) Set <p>Path.</p>
 * @method array getInputParams() Obtain <p>Parameter.</p>
 * @method void setInputParams(array $InputParams) Set <p>Parameter.</p>
 * @method string getCreateTime() Obtain <p>Creation time.</p><p>Format: yyyy-MM-dd hh:mm:ss.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p><p>Format: yyyy-MM-dd hh:mm:ss.</p>
 * @method string getUpdateTime() Obtain <p>Update time.</p><p>Parameter format: yyyy-MM-dd hh:mm:ss</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Update time.</p><p>Parameter format: yyyy-MM-dd hh:mm:ss</p>
 * @method string getStatus() Obtain <p>tool status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li><li>Frozen: Frozen due to insufficient quota</li></ul>
 * @method void setStatus(string $Status) Set <p>tool status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li><li>Frozen: Frozen due to insufficient quota</li></ul>
 * @method string getCurrentVersion() Obtain <p>Current version number.</p>
 * @method void setCurrentVersion(string $CurrentVersion) Set <p>Current version number.</p>
 * @method string getType() Obtain <p>Tool type.</p>
 * @method void setType(string $Type) Set <p>Tool type.</p>
 * @method AIGWMCPToolDBConfig getDatabaseConfig() Obtain <p>Database configuration.</p>
 * @method void setDatabaseConfig(AIGWMCPToolDBConfig $DatabaseConfig) Set <p>Database configuration.</p>
 */
class CNAPIGwMCPTool extends AbstractModel
{
    /**
     * @var string <p>Name.</p>
     */
    public $Name;

    /**
     * @var string <p>Display name.</p>
     */
    public $DisplayName;

    /**
     * @var string <p>Method.</p><p>Enumeration values:</p><ul><li>GET</li><li>POST</li><li>PUT</li><li>DELETE</li><li>PATCH</li></ul>
     */
    public $Method;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var string <p>Tool id.</p>
     */
    public $ToolId;

    /**
     * @var string <p>Message format.</p>
     */
    public $ContentType;

    /**
     * @var string <p>Service id.</p>
     */
    public $ServiceId;

    /**
     * @var string <p>Path.</p>
     */
    public $Path;

    /**
     * @var array <p>Parameter.</p>
     */
    public $InputParams;

    /**
     * @var string <p>Creation time.</p><p>Format: yyyy-MM-dd hh:mm:ss.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Update time.</p><p>Parameter format: yyyy-MM-dd hh:mm:ss</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>tool status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li><li>Frozen: Frozen due to insufficient quota</li></ul>
     */
    public $Status;

    /**
     * @var string <p>Current version number.</p>
     */
    public $CurrentVersion;

    /**
     * @var string <p>Tool type.</p>
     */
    public $Type;

    /**
     * @var AIGWMCPToolDBConfig <p>Database configuration.</p>
     */
    public $DatabaseConfig;

    /**
     * @param string $Name <p>Name.</p>
     * @param string $DisplayName <p>Display name.</p>
     * @param string $Method <p>Method.</p><p>Enumeration values:</p><ul><li>GET</li><li>POST</li><li>PUT</li><li>DELETE</li><li>PATCH</li></ul>
     * @param string $Description <p>Description.</p>
     * @param string $ToolId <p>Tool id.</p>
     * @param string $ContentType <p>Message format.</p>
     * @param string $ServiceId <p>Service id.</p>
     * @param string $Path <p>Path.</p>
     * @param array $InputParams <p>Parameter.</p>
     * @param string $CreateTime <p>Creation time.</p><p>Format: yyyy-MM-dd hh:mm:ss.</p>
     * @param string $UpdateTime <p>Update time.</p><p>Parameter format: yyyy-MM-dd hh:mm:ss</p>
     * @param string $Status <p>tool status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li><li>Frozen: Frozen due to insufficient quota</li></ul>
     * @param string $CurrentVersion <p>Current version number.</p>
     * @param string $Type <p>Tool type.</p>
     * @param AIGWMCPToolDBConfig $DatabaseConfig <p>Database configuration.</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("Method",$param) and $param["Method"] !== null) {
            $this->Method = $param["Method"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ToolId",$param) and $param["ToolId"] !== null) {
            $this->ToolId = $param["ToolId"];
        }

        if (array_key_exists("ContentType",$param) and $param["ContentType"] !== null) {
            $this->ContentType = $param["ContentType"];
        }

        if (array_key_exists("ServiceId",$param) and $param["ServiceId"] !== null) {
            $this->ServiceId = $param["ServiceId"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("InputParams",$param) and $param["InputParams"] !== null) {
            $this->InputParams = [];
            foreach ($param["InputParams"] as $key => $value){
                $obj = new CNAPIGwMCPToolParam();
                $obj->deserialize($value);
                array_push($this->InputParams, $obj);
            }
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("CurrentVersion",$param) and $param["CurrentVersion"] !== null) {
            $this->CurrentVersion = $param["CurrentVersion"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("DatabaseConfig",$param) and $param["DatabaseConfig"] !== null) {
            $this->DatabaseConfig = new AIGWMCPToolDBConfig();
            $this->DatabaseConfig->deserialize($param["DatabaseConfig"]);
        }
    }
}
