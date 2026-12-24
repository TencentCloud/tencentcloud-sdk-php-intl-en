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
 * MCP routing object.
 *
 * @method string getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p>
 * @method string getExpression() Obtain <p>Route expression.</p>
 * @method void setExpression(string $Expression) Set <p>Route expression.</p>
 * @method array getHeaderMatch() Obtain <p>Header matching rule.</p>
 * @method void setHeaderMatch(array $HeaderMatch) Set <p>Header matching rule.</p>
 * @method boolean getIsDefault() Obtain <p>Whether it is the default route.</p><p>Enumeration values:</p><ul><li>true: Yes</li><li>false: No</li></ul>
 * @method void setIsDefault(boolean $IsDefault) Set <p>Whether it is the default route.</p><p>Enumeration values:</p><ul><li>true: Yes</li><li>false: No</li></ul>
 * @method array getMethods() Obtain <p>http path</p>
 * @method void setMethods(array $Methods) Set <p>http path</p>
 * @method string getName() Obtain <p>Route name.</p>
 * @method void setName(string $Name) Set <p>Route name.</p>
 * @method string getPath() Obtain <p>Route path.</p>
 * @method void setPath(string $Path) Set <p>Route path.</p>
 * @method string getPathMatchType() Obtain <p>Path matching method.</p><p>Enumeration values:</p><ul><li>Exact</li><li>Prefix</li><li>Regex</li></ul>
 * @method void setPathMatchType(string $PathMatchType) Set <p>Path matching method.</p><p>Enumeration values:</p><ul><li>Exact</li><li>Prefix</li><li>Regex</li></ul>
 * @method integer getPriority() Obtain <p>Priority.</p>
 * @method void setPriority(integer $Priority) Set <p>Priority.</p>
 * @method string getRouteId() Obtain <p>Route ID.</p>
 * @method void setRouteId(string $RouteId) Set <p>Route ID.</p>
 * @method string getStatus() Obtain <p>Enablement/disablement status.</p><p>Enumeration values:</p><ul><li>Enabled: Enable</li><li>Disabled: Disable</li></ul>
 * @method void setStatus(string $Status) Set <p>Enablement/disablement status.</p><p>Enumeration values:</p><ul><li>Enabled: Enable</li><li>Disabled: Disable</li></ul>
 * @method boolean getPreserveHost() Obtain <p>Whether to enable the feature of retaining the original Host.</p>
 * @method void setPreserveHost(boolean $PreserveHost) Set <p>Whether to enable the feature of retaining the original Host.</p>
 * @method string getDescription() Obtain <p>Route description.</p>
 * @method void setDescription(string $Description) Set <p>Route description.</p>
 */
class AIGWMCPRoute extends AbstractModel
{
    /**
     * @var string <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Route expression.</p>
     */
    public $Expression;

    /**
     * @var array <p>Header matching rule.</p>
     */
    public $HeaderMatch;

    /**
     * @var boolean <p>Whether it is the default route.</p><p>Enumeration values:</p><ul><li>true: Yes</li><li>false: No</li></ul>
     */
    public $IsDefault;

    /**
     * @var array <p>http path</p>
     */
    public $Methods;

    /**
     * @var string <p>Route name.</p>
     */
    public $Name;

    /**
     * @var string <p>Route path.</p>
     */
    public $Path;

    /**
     * @var string <p>Path matching method.</p><p>Enumeration values:</p><ul><li>Exact</li><li>Prefix</li><li>Regex</li></ul>
     */
    public $PathMatchType;

    /**
     * @var integer <p>Priority.</p>
     */
    public $Priority;

    /**
     * @var string <p>Route ID.</p>
     */
    public $RouteId;

    /**
     * @var string <p>Enablement/disablement status.</p><p>Enumeration values:</p><ul><li>Enabled: Enable</li><li>Disabled: Disable</li></ul>
     */
    public $Status;

    /**
     * @var boolean <p>Whether to enable the feature of retaining the original Host.</p>
     */
    public $PreserveHost;

    /**
     * @var string <p>Route description.</p>
     */
    public $Description;

    /**
     * @param string $CreateTime <p>Creation time.</p>
     * @param string $Expression <p>Route expression.</p>
     * @param array $HeaderMatch <p>Header matching rule.</p>
     * @param boolean $IsDefault <p>Whether it is the default route.</p><p>Enumeration values:</p><ul><li>true: Yes</li><li>false: No</li></ul>
     * @param array $Methods <p>http path</p>
     * @param string $Name <p>Route name.</p>
     * @param string $Path <p>Route path.</p>
     * @param string $PathMatchType <p>Path matching method.</p><p>Enumeration values:</p><ul><li>Exact</li><li>Prefix</li><li>Regex</li></ul>
     * @param integer $Priority <p>Priority.</p>
     * @param string $RouteId <p>Route ID.</p>
     * @param string $Status <p>Enablement/disablement status.</p><p>Enumeration values:</p><ul><li>Enabled: Enable</li><li>Disabled: Disable</li></ul>
     * @param boolean $PreserveHost <p>Whether to enable the feature of retaining the original Host.</p>
     * @param string $Description <p>Route description.</p>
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
        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("Expression",$param) and $param["Expression"] !== null) {
            $this->Expression = $param["Expression"];
        }

        if (array_key_exists("HeaderMatch",$param) and $param["HeaderMatch"] !== null) {
            $this->HeaderMatch = [];
            foreach ($param["HeaderMatch"] as $key => $value){
                $obj = new AIGWHeaderRule();
                $obj->deserialize($value);
                array_push($this->HeaderMatch, $obj);
            }
        }

        if (array_key_exists("IsDefault",$param) and $param["IsDefault"] !== null) {
            $this->IsDefault = $param["IsDefault"];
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

        if (array_key_exists("RouteId",$param) and $param["RouteId"] !== null) {
            $this->RouteId = $param["RouteId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("PreserveHost",$param) and $param["PreserveHost"] !== null) {
            $this->PreserveHost = $param["PreserveHost"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }
    }
}
