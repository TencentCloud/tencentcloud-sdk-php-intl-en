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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Tag.
 *
 * @method string getName() Obtain Name.
 * @method void setName(string $Name) Set Name.
 * @method string getValue() Obtain Value.
 * @method void setValue(string $Value) Set Value.
 * @method integer getType() Obtain Tag type. Refer to the LabelType enum: 0=Unknown, 1=Governance tag, 2=Custom tag, 3=Attribute tag, 4=Desensitization tag.
 * @method void setType(integer $Type) Set Tag type. Refer to the LabelType enum: 0=Unknown, 1=Governance tag, 2=Custom tag, 3=Attribute tag, 4=Desensitization tag.
 */
class Tag extends AbstractModel
{
    /**
     * @var string Name.
     */
    public $Name;

    /**
     * @var string Value.
     */
    public $Value;

    /**
     * @var integer Tag type. Refer to the LabelType enum: 0=Unknown, 1=Governance tag, 2=Custom tag, 3=Attribute tag, 4=Desensitization tag.
     */
    public $Type;

    /**
     * @param string $Name Name.
     * @param string $Value Value.
     * @param integer $Type Tag type. Refer to the LabelType enum: 0=Unknown, 1=Governance tag, 2=Custom tag, 3=Attribute tag, 4=Desensitization tag.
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

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
