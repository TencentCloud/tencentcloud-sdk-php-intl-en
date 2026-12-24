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
 * CreateCloudNativeAPIGatewayMCPRoute request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway ID.</p>
 * @method string getServerId() Obtain <p>MCP Server ID</p>
 * @method void setServerId(string $ServerId) Set <p>MCP Server ID</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method array getHeaderMatch() Obtain <p>Header matching rule.</p>
 * @method void setHeaderMatch(array $HeaderMatch) Set <p>Header matching rule.</p>
 * @method array getMethods() Obtain <p>http method</p>
 * @method void setMethods(array $Methods) Set <p>http method</p>
 * @method string getName() Obtain <p>Route name.</p>
 * @method void setName(string $Name) Set <p>Route name.</p>
 * @method string getPath() Obtain <p>Path.</p>
 * @method void setPath(string $Path) Set <p>Path.</p>
 * @method string getPathMatchType() Obtain <p>Path matching rule.</p><p>Enumeration values:</p><ul><li>Exact</li><li>Prefix</li><li>Regex</li></ul>
 * @method void setPathMatchType(string $PathMatchType) Set <p>Path matching rule.</p><p>Enumeration values:</p><ul><li>Exact</li><li>Prefix</li><li>Regex</li></ul>
 * @method integer getPriority() Obtain <p>route priority.</p>
 * @method void setPriority(integer $Priority) Set <p>route priority.</p>
 */
class CreateCloudNativeAPIGatewayMCPRouteRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MCP Server ID</p>
     */
    public $ServerId;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var array <p>Header matching rule.</p>
     */
    public $HeaderMatch;

    /**
     * @var array <p>http method</p>
     */
    public $Methods;

    /**
     * @var string <p>Route name.</p>
     */
    public $Name;

    /**
     * @var string <p>Path.</p>
     */
    public $Path;

    /**
     * @var string <p>Path matching rule.</p><p>Enumeration values:</p><ul><li>Exact</li><li>Prefix</li><li>Regex</li></ul>
     */
    public $PathMatchType;

    /**
     * @var integer <p>route priority.</p>
     */
    public $Priority;

    /**
     * @param string $GatewayId <p>Gateway ID.</p>
     * @param string $ServerId <p>MCP Server ID</p>
     * @param string $Description <p>Description.</p>
     * @param array $HeaderMatch <p>Header matching rule.</p>
     * @param array $Methods <p>http method</p>
     * @param string $Name <p>Route name.</p>
     * @param string $Path <p>Path.</p>
     * @param string $PathMatchType <p>Path matching rule.</p><p>Enumeration values:</p><ul><li>Exact</li><li>Prefix</li><li>Regex</li></ul>
     * @param integer $Priority <p>route priority.</p>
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

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("HeaderMatch",$param) and $param["HeaderMatch"] !== null) {
            $this->HeaderMatch = [];
            foreach ($param["HeaderMatch"] as $key => $value){
                $obj = new AIGWHeaderRule();
                $obj->deserialize($value);
                array_push($this->HeaderMatch, $obj);
            }
        }

        if (array_key_exists("Methods",$param) and $param["Methods"] !== null) {
            $this->Methods = $param["Methods"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("PathMatchType",$param) and $param["PathMatchType"] !== null) {
            $this->PathMatchType = $param["PathMatchType"];
        }

        if (array_key_exists("Priority",$param) and $param["Priority"] !== null) {
            $this->Priority = $param["Priority"];
        }
    }
}
