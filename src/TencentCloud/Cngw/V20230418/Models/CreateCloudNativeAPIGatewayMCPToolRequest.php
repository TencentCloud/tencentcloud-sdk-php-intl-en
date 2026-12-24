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
 * CreateCloudNativeAPIGatewayMCPTool request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance id.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance id.</p>
 * @method string getServerId() Obtain <p>MCP Server Id</p>
 * @method void setServerId(string $ServerId) Set <p>MCP Server Id</p>
 * @method string getContentType() Obtain <p>Content type.</p>
 * @method void setContentType(string $ContentType) Set <p>Content type.</p>
 * @method string getName() Obtain <p>Name.</p>
 * @method void setName(string $Name) Set <p>Name.</p>
 * @method string getMethod() Obtain <p>Method.</p><p>Enumeration values:</p><ul><li>GET</li><li>POST</li><li>PUT</li><li>DELETE</li><li>PATCH</li></ul>
 * @method void setMethod(string $Method) Set <p>Method.</p><p>Enumeration values:</p><ul><li>GET</li><li>POST</li><li>PUT</li><li>DELETE</li><li>PATCH</li></ul>
 * @method string getPath() Obtain <p>Path.</p>
 * @method void setPath(string $Path) Set <p>Path.</p>
 * @method string getDisplayName() Obtain <p>Display name.</p>
 * @method void setDisplayName(string $DisplayName) Set <p>Display name.</p>
 * @method string getServiceId() Obtain <p>Service id.</p>
 * @method void setServiceId(string $ServiceId) Set <p>Service id.</p>
 * @method array getInputParams() Obtain <p>Input.</p>
 * @method void setInputParams(array $InputParams) Set <p>Input.</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 */
class CreateCloudNativeAPIGatewayMCPToolRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance id.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MCP Server Id</p>
     */
    public $ServerId;

    /**
     * @var string <p>Content type.</p>
     */
    public $ContentType;

    /**
     * @var string <p>Name.</p>
     */
    public $Name;

    /**
     * @var string <p>Method.</p><p>Enumeration values:</p><ul><li>GET</li><li>POST</li><li>PUT</li><li>DELETE</li><li>PATCH</li></ul>
     */
    public $Method;

    /**
     * @var string <p>Path.</p>
     */
    public $Path;

    /**
     * @var string <p>Display name.</p>
     */
    public $DisplayName;

    /**
     * @var string <p>Service id.</p>
     */
    public $ServiceId;

    /**
     * @var array <p>Input.</p>
     */
    public $InputParams;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @param string $GatewayId <p>Gateway instance id.</p>
     * @param string $ServerId <p>MCP Server Id</p>
     * @param string $ContentType <p>Content type.</p>
     * @param string $Name <p>Name.</p>
     * @param string $Method <p>Method.</p><p>Enumeration values:</p><ul><li>GET</li><li>POST</li><li>PUT</li><li>DELETE</li><li>PATCH</li></ul>
     * @param string $Path <p>Path.</p>
     * @param string $DisplayName <p>Display name.</p>
     * @param string $ServiceId <p>Service id.</p>
     * @param array $InputParams <p>Input.</p>
     * @param string $Description <p>Description.</p>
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

        if (array_key_exists("ContentType",$param) and $param["ContentType"] !== null) {
            $this->ContentType = $param["ContentType"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Method",$param) and $param["Method"] !== null) {
            $this->Method = $param["Method"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("ServiceId",$param) and $param["ServiceId"] !== null) {
            $this->ServiceId = $param["ServiceId"];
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
    }
}
