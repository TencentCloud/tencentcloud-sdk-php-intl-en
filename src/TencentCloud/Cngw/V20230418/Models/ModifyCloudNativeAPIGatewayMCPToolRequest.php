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
 * ModifyCloudNativeAPIGatewayMCPTool request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance id.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance id.</p>
 * @method string getServerId() Obtain <p>MCPserverId</p>
 * @method void setServerId(string $ServerId) Set <p>MCPserverId</p>
 * @method string getToolId() Obtain <p>Tool id.</p>
 * @method void setToolId(string $ToolId) Set <p>Tool id.</p>
 * @method string getName() Obtain <p>Tool name.</p>
 * @method void setName(string $Name) Set <p>Tool name.</p>
 * @method string getPath() Obtain <p>Path.</p>
 * @method void setPath(string $Path) Set <p>Path.</p>
 * @method string getContentType() Obtain <p>Message format.</p>
 * @method void setContentType(string $ContentType) Set <p>Message format.</p>
 * @method string getMethod() Obtain <p>Request method.</p><p>Enumeration values:</p><ul><li>GET</li><li>PUT</li><li>POST</li><li>DELETE</li><li>PATCH</li></ul>
 * @method void setMethod(string $Method) Set <p>Request method.</p><p>Enumeration values:</p><ul><li>GET</li><li>PUT</li><li>POST</li><li>DELETE</li><li>PATCH</li></ul>
 * @method string getDisplayName() Obtain <p>Display.</p>
 * @method void setDisplayName(string $DisplayName) Set <p>Display.</p>
 * @method array getInputParams() Obtain <p>Input parameters.</p>
 * @method void setInputParams(array $InputParams) Set <p>Input parameters.</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method string getToolVersion() Obtain <p>tool version.</p>
 * @method void setToolVersion(string $ToolVersion) Set <p>tool version.</p>
 */
class ModifyCloudNativeAPIGatewayMCPToolRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance id.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MCPserverId</p>
     */
    public $ServerId;

    /**
     * @var string <p>Tool id.</p>
     */
    public $ToolId;

    /**
     * @var string <p>Tool name.</p>
     */
    public $Name;

    /**
     * @var string <p>Path.</p>
     */
    public $Path;

    /**
     * @var string <p>Message format.</p>
     */
    public $ContentType;

    /**
     * @var string <p>Request method.</p><p>Enumeration values:</p><ul><li>GET</li><li>PUT</li><li>POST</li><li>DELETE</li><li>PATCH</li></ul>
     */
    public $Method;

    /**
     * @var string <p>Display.</p>
     */
    public $DisplayName;

    /**
     * @var array <p>Input parameters.</p>
     */
    public $InputParams;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var string <p>tool version.</p>
     */
    public $ToolVersion;

    /**
     * @param string $GatewayId <p>Gateway instance id.</p>
     * @param string $ServerId <p>MCPserverId</p>
     * @param string $ToolId <p>Tool id.</p>
     * @param string $Name <p>Tool name.</p>
     * @param string $Path <p>Path.</p>
     * @param string $ContentType <p>Message format.</p>
     * @param string $Method <p>Request method.</p><p>Enumeration values:</p><ul><li>GET</li><li>PUT</li><li>POST</li><li>DELETE</li><li>PATCH</li></ul>
     * @param string $DisplayName <p>Display.</p>
     * @param array $InputParams <p>Input parameters.</p>
     * @param string $Description <p>Description.</p>
     * @param string $ToolVersion <p>tool version.</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("ServerId",$param) and $param["ServerId"] !== null) {
            $this->ServerId = $param["ServerId"];
        }

        if (array_key_exists("ToolId",$param) and $param["ToolId"] !== null) {
            $this->ToolId = $param["ToolId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("ContentType",$param) and $param["ContentType"] !== null) {
            $this->ContentType = $param["ContentType"];
        }

        if (array_key_exists("Method",$param) and $param["Method"] !== null) {
            $this->Method = $param["Method"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("InputParams",$param) and $param["InputParams"] !== null) {
            $this->InputParams = [];
            foreach ($param["InputParams"] as $key => $value){
                $obj = new CNAPIGwMCPToolParam();
                $obj->deserialize($value);
                array_push($this->InputParams, $obj);
            }
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ToolVersion",$param) and $param["ToolVersion"] !== null) {
            $this->ToolVersion = $param["ToolVersion"];
        }
    }
}
