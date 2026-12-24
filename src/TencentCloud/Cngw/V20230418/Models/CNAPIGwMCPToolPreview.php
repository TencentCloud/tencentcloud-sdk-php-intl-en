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
 * Preview content of MCP tools imported through an OpenAPI file.
 *
 * @method string getContentType() Obtain <p>ContentType of MCP Tool input parameters.</p><p>Enumeration values:</p><ul><li>application/json: json format</li><li>application/x-www-form-urlencoded: form format</li></ul>
 * @method void setContentType(string $ContentType) Set <p>ContentType of MCP Tool input parameters.</p><p>Enumeration values:</p><ul><li>application/json: json format</li><li>application/x-www-form-urlencoded: form format</li></ul>
 * @method string getDescription() Obtain <p>Description of the MCP Tool.</p>
 * @method void setDescription(string $Description) Set <p>Description of the MCP Tool.</p>
 * @method array getInputParams() Obtain <p>Parameters of the MCP Tool.</p>
 * @method void setInputParams(array $InputParams) Set <p>Parameters of the MCP Tool.</p>
 * @method string getMethod() Obtain <p>Request method of the MCP Tool.</p>
 * @method void setMethod(string $Method) Set <p>Request method of the MCP Tool.</p>
 * @method string getName() Obtain <p>MCP Tool name.</p>
 * @method void setName(string $Name) Set <p>MCP Tool name.</p>
 * @method string getPath() Obtain <p>Request path of the MCP Tool.</p>
 * @method void setPath(string $Path) Set <p>Request path of the MCP Tool.</p>
 * @method string getStatus() Obtain <p>Status of the MCP Tool.</p><p>Enumeration values:</p><ul><li>Valid: importable</li><li>Invalid: not importable</li></ul>
 * @method void setStatus(string $Status) Set <p>Status of the MCP Tool.</p><p>Enumeration values:</p><ul><li>Valid: importable</li><li>Invalid: not importable</li></ul>
 * @method string getStatusMessage() Obtain <p>Reason why the import is not possible.</p>
 * @method void setStatusMessage(string $StatusMessage) Set <p>Reason why the import is not possible.</p>
 * @method string getUpstreamUrl() Obtain <p>Full url path of the tools of the virtual MCP Server.</p>
 * @method void setUpstreamUrl(string $UpstreamUrl) Set <p>Full url path of the tools of the virtual MCP Server.</p>
 */
class CNAPIGwMCPToolPreview extends AbstractModel
{
    /**
     * @var string <p>ContentType of MCP Tool input parameters.</p><p>Enumeration values:</p><ul><li>application/json: json format</li><li>application/x-www-form-urlencoded: form format</li></ul>
     */
    public $ContentType;

    /**
     * @var string <p>Description of the MCP Tool.</p>
     */
    public $Description;

    /**
     * @var array <p>Parameters of the MCP Tool.</p>
     */
    public $InputParams;

    /**
     * @var string <p>Request method of the MCP Tool.</p>
     */
    public $Method;

    /**
     * @var string <p>MCP Tool name.</p>
     */
    public $Name;

    /**
     * @var string <p>Request path of the MCP Tool.</p>
     */
    public $Path;

    /**
     * @var string <p>Status of the MCP Tool.</p><p>Enumeration values:</p><ul><li>Valid: importable</li><li>Invalid: not importable</li></ul>
     */
    public $Status;

    /**
     * @var string <p>Reason why the import is not possible.</p>
     */
    public $StatusMessage;

    /**
     * @var string <p>Full url path of the tools of the virtual MCP Server.</p>
     */
    public $UpstreamUrl;

    /**
     * @param string $ContentType <p>ContentType of MCP Tool input parameters.</p><p>Enumeration values:</p><ul><li>application/json: json format</li><li>application/x-www-form-urlencoded: form format</li></ul>
     * @param string $Description <p>Description of the MCP Tool.</p>
     * @param array $InputParams <p>Parameters of the MCP Tool.</p>
     * @param string $Method <p>Request method of the MCP Tool.</p>
     * @param string $Name <p>MCP Tool name.</p>
     * @param string $Path <p>Request path of the MCP Tool.</p>
     * @param string $Status <p>Status of the MCP Tool.</p><p>Enumeration values:</p><ul><li>Valid: importable</li><li>Invalid: not importable</li></ul>
     * @param string $StatusMessage <p>Reason why the import is not possible.</p>
     * @param string $UpstreamUrl <p>Full url path of the tools of the virtual MCP Server.</p>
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
        if (array_key_exists("ContentType",$param) and $param["ContentType"] !== null) {
            $this->ContentType = $param["ContentType"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("InputParams",$param) and $param["InputParams"] !== null) {
            $this->InputParams = [];
            foreach ($param["InputParams"] as $key => $value){
                $obj = new CNAPIGwMCPToolParam();
                $obj->deserialize($value);
                array_push($this->InputParams, $obj);
            }
        }

        if (array_key_exists("Method",$param) and $param["Method"] !== null) {
            $this->Method = $param["Method"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("StatusMessage",$param) and $param["StatusMessage"] !== null) {
            $this->StatusMessage = $param["StatusMessage"];
        }

        if (array_key_exists("UpstreamUrl",$param) and $param["UpstreamUrl"] !== null) {
            $this->UpstreamUrl = $param["UpstreamUrl"];
        }
    }
}
