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
 * MCP tool parameters.
 *
 * @method string getName() Obtain <p>Name.</p>
 * @method void setName(string $Name) Set <p>Name.</p>
 * @method string getType() Obtain <p>Parameter type.</p><p>Valid values:</p><ul><li>string: String</li><li>number: Number</li><li>boolean: Boolean</li><li>array: Array</li><li>object: Object</li></ul>
 * @method void setType(string $Type) Set <p>Parameter type.</p><p>Valid values:</p><ul><li>string: String</li><li>number: Number</li><li>boolean: Boolean</li><li>array: Array</li><li>object: Object</li></ul>
 * @method boolean getRequired() Obtain <p>Required.</p>
 * @method void setRequired(boolean $Required) Set <p>Required.</p>
 * @method string getPosition() Obtain <p>Location.</p><p>Enumeration values:</p><ul><li>query</li><li>path</li><li>header</li><li>body</li></ul>
 * @method void setPosition(string $Position) Set <p>Location.</p><p>Enumeration values:</p><ul><li>query</li><li>path</li><li>header</li><li>body</li></ul>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method string getDefault() Obtain <p>Default value.</p>
 * @method void setDefault(string $Default) Set <p>Default value.</p>
 * @method CNAPIGwMCPToolParam getItems() Obtain <p>Array elements.</p>
 * @method void setItems(CNAPIGwMCPToolParam $Items) Set <p>Array elements.</p>
 * @method array getProperties() Obtain <p>Object properties.</p>
 * @method void setProperties(array $Properties) Set <p>Object properties.</p>
 * @method string getBackendName() Obtain <p>Name for forwarding to the backend.</p><p>If not specified, the original name is used.</p>
 * @method void setBackendName(string $BackendName) Set <p>Name for forwarding to the backend.</p><p>If not specified, the original name is used.</p>
 */
class CNAPIGwMCPToolParam extends AbstractModel
{
    /**
     * @var string <p>Name.</p>
     */
    public $Name;

    /**
     * @var string <p>Parameter type.</p><p>Valid values:</p><ul><li>string: String</li><li>number: Number</li><li>boolean: Boolean</li><li>array: Array</li><li>object: Object</li></ul>
     */
    public $Type;

    /**
     * @var boolean <p>Required.</p>
     */
    public $Required;

    /**
     * @var string <p>Location.</p><p>Enumeration values:</p><ul><li>query</li><li>path</li><li>header</li><li>body</li></ul>
     */
    public $Position;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var string <p>Default value.</p>
     */
    public $Default;

    /**
     * @var CNAPIGwMCPToolParam <p>Array elements.</p>
     */
    public $Items;

    /**
     * @var array <p>Object properties.</p>
     */
    public $Properties;

    /**
     * @var string <p>Name for forwarding to the backend.</p><p>If not specified, the original name is used.</p>
     */
    public $BackendName;

    /**
     * @param string $Name <p>Name.</p>
     * @param string $Type <p>Parameter type.</p><p>Valid values:</p><ul><li>string: String</li><li>number: Number</li><li>boolean: Boolean</li><li>array: Array</li><li>object: Object</li></ul>
     * @param boolean $Required <p>Required.</p>
     * @param string $Position <p>Location.</p><p>Enumeration values:</p><ul><li>query</li><li>path</li><li>header</li><li>body</li></ul>
     * @param string $Description <p>Description.</p>
     * @param string $Default <p>Default value.</p>
     * @param CNAPIGwMCPToolParam $Items <p>Array elements.</p>
     * @param array $Properties <p>Object properties.</p>
     * @param string $BackendName <p>Name for forwarding to the backend.</p><p>If not specified, the original name is used.</p>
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

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Required",$param) and $param["Required"] !== null) {
            $this->Required = $param["Required"];
        }

        if (array_key_exists("Position",$param) and $param["Position"] !== null) {
            $this->Position = $param["Position"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Default",$param) and $param["Default"] !== null) {
            $this->Default = $param["Default"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = new CNAPIGwMCPToolParam();
            $this->Items->deserialize($param["Items"]);
        }

        if (array_key_exists("Properties",$param) and $param["Properties"] !== null) {
            $this->Properties = [];
            foreach ($param["Properties"] as $key => $value){
                $obj = new CNAPIGwMCPToolParam();
                $obj->deserialize($value);
                array_push($this->Properties, $obj);
            }
        }

        if (array_key_exists("BackendName",$param) and $param["BackendName"] !== null) {
            $this->BackendName = $param["BackendName"];
        }
    }
}
