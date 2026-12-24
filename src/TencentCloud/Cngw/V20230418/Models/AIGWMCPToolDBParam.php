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
 * AI gateway database MCP tool execution parameter
 *
 * @method string getName() Obtain <p>Parameter name.</p>
 * @method void setName(string $Name) Set <p>Parameter name.</p>
 * @method string getType() Obtain <p>Parameter data type.</p>
 * @method void setType(string $Type) Set <p>Parameter data type.</p>
 * @method string getSlot() Obtain <p>Parameter slot type.</p>
 * @method void setSlot(string $Slot) Set <p>Parameter slot type.</p>
 * @method integer getOrdinal() Obtain <p>Placeholder order.</p>
 * @method void setOrdinal(integer $Ordinal) Set <p>Placeholder order.</p>
 * @method integer getDefault() Obtain <p>Default value of the limit slot.</p>
 * @method void setDefault(integer $Default) Set <p>Default value of the limit slot.</p>
 */
class AIGWMCPToolDBParam extends AbstractModel
{
    /**
     * @var string <p>Parameter name.</p>
     */
    public $Name;

    /**
     * @var string <p>Parameter data type.</p>
     */
    public $Type;

    /**
     * @var string <p>Parameter slot type.</p>
     */
    public $Slot;

    /**
     * @var integer <p>Placeholder order.</p>
     */
    public $Ordinal;

    /**
     * @var integer <p>Default value of the limit slot.</p>
     */
    public $Default;

    /**
     * @param string $Name <p>Parameter name.</p>
     * @param string $Type <p>Parameter data type.</p>
     * @param string $Slot <p>Parameter slot type.</p>
     * @param integer $Ordinal <p>Placeholder order.</p>
     * @param integer $Default <p>Default value of the limit slot.</p>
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

        if (array_key_exists("Slot",$param) and $param["Slot"] !== null) {
            $this->Slot = $param["Slot"];
        }

        if (array_key_exists("Ordinal",$param) and $param["Ordinal"] !== null) {
            $this->Ordinal = $param["Ordinal"];
        }

        if (array_key_exists("Default",$param) and $param["Default"] !== null) {
            $this->Default = $param["Default"];
        }
    }
}
