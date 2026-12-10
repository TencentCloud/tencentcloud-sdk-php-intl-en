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
 * Index structure
 *
 * @method string getType() Obtain Field key type.
 * @method void setType(string $Type) Set Field key type.
 * @method string getName() Obtain Name.
 * @method void setName(string $Name) Set Name.
 * @method array getFieldNames() Obtain Field name.
 * @method void setFieldNames(array $FieldNames) Set Field name.
 * @method string getIndexType() Obtain Field key type.
 * @method void setIndexType(string $IndexType) Set Field key type.
 */
class Index extends AbstractModel
{
    /**
     * @var string Field key type.
     */
    public $Type;

    /**
     * @var string Name.
     */
    public $Name;

    /**
     * @var array Field name.
     */
    public $FieldNames;

    /**
     * @var string Field key type.
     */
    public $IndexType;

    /**
     * @param string $Type Field key type.
     * @param string $Name Name.
     * @param array $FieldNames Field name.
     * @param string $IndexType Field key type.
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("FieldNames",$param) and $param["FieldNames"] !== null) {
            $this->FieldNames = $param["FieldNames"];
        }

        if (array_key_exists("IndexType",$param) and $param["IndexType"] !== null) {
            $this->IndexType = $param["IndexType"];
        }
    }
}
