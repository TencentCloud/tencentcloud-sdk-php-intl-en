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
 * Import result of MCP Tools.
 *
 * @method string getFailedMessage() Obtain <p>Reason for the import failure.</p>
 * @method void setFailedMessage(string $FailedMessage) Set <p>Reason for the import failure.</p>
 * @method string getMethod() Obtain <p>Request method.</p>
 * @method void setMethod(string $Method) Set <p>Request method.</p>
 * @method string getName() Obtain <p>MCP Tool name.</p>
 * @method void setName(string $Name) Set <p>MCP Tool name.</p>
 * @method string getPath() Obtain <p>Request path of the MCP Tool.</p>
 * @method void setPath(string $Path) Set <p>Request path of the MCP Tool.</p>
 * @method string getStatus() Obtain <p>Import result.</p><p>Enumeration values:</p><ul><li>Waiting: Pending import</li><li>Success: Imported successfully</li><li>Failed: Failed to import</li></ul>
 * @method void setStatus(string $Status) Set <p>Import result.</p><p>Enumeration values:</p><ul><li>Waiting: Pending import</li><li>Success: Imported successfully</li><li>Failed: Failed to import</li></ul>
 * @method string getUpstreamUrl() Obtain <p>Full backend address of the Tool of the virtual MCP Server.</p>
 * @method void setUpstreamUrl(string $UpstreamUrl) Set <p>Full backend address of the Tool of the virtual MCP Server.</p>
 */
class CNAPIGwMCPToolImportResult extends AbstractModel
{
    /**
     * @var string <p>Reason for the import failure.</p>
     */
    public $FailedMessage;

    /**
     * @var string <p>Request method.</p>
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
     * @var string <p>Import result.</p><p>Enumeration values:</p><ul><li>Waiting: Pending import</li><li>Success: Imported successfully</li><li>Failed: Failed to import</li></ul>
     */
    public $Status;

    /**
     * @var string <p>Full backend address of the Tool of the virtual MCP Server.</p>
     */
    public $UpstreamUrl;

    /**
     * @param string $FailedMessage <p>Reason for the import failure.</p>
     * @param string $Method <p>Request method.</p>
     * @param string $Name <p>MCP Tool name.</p>
     * @param string $Path <p>Request path of the MCP Tool.</p>
     * @param string $Status <p>Import result.</p><p>Enumeration values:</p><ul><li>Waiting: Pending import</li><li>Success: Imported successfully</li><li>Failed: Failed to import</li></ul>
     * @param string $UpstreamUrl <p>Full backend address of the Tool of the virtual MCP Server.</p>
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
        if (array_key_exists("FailedMessage",$param) and $param["FailedMessage"] !== null) {
            $this->FailedMessage = $param["FailedMessage"];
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

        if (array_key_exists("UpstreamUrl",$param) and $param["UpstreamUrl"] !== null) {
            $this->UpstreamUrl = $param["UpstreamUrl"];
        }
    }
}
