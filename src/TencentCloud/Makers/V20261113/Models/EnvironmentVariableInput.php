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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Environment-specific environment variables
 *
 * @method integer getId() Obtain <p>Environment variable ID. Only used by ModifyEnvironment: Passing the ID of an existing variable modifies the variable by ID (the Key can be changed). CreateEnvironment ignores this field</p>
 * @method void setId(integer $Id) Set <p>Environment variable ID. Only used by ModifyEnvironment: Passing the ID of an existing variable modifies the variable by ID (the Key can be changed). CreateEnvironment ignores this field</p>
 * @method string getKey() Obtain <p>Variable name, up to 255 characters, and must be unique within the same request</p>
 * @method void setKey(string $Key) Set <p>Variable name, up to 255 characters, and must be unique within the same request</p>
 * @method string getValue() Obtain <p>Variable value, up to 1,000 characters</p>
 * @method void setValue(string $Value) Set <p>Variable value, up to 1,000 characters</p>
 * @method string getComment() Obtain <p>Remarks, up to 255 characters</p>
 * @method void setComment(string $Comment) Set <p>Remarks, up to 255 characters</p>
 */
class EnvironmentVariableInput extends AbstractModel
{
    /**
     * @var integer <p>Environment variable ID. Only used by ModifyEnvironment: Passing the ID of an existing variable modifies the variable by ID (the Key can be changed). CreateEnvironment ignores this field</p>
     */
    public $Id;

    /**
     * @var string <p>Variable name, up to 255 characters, and must be unique within the same request</p>
     */
    public $Key;

    /**
     * @var string <p>Variable value, up to 1,000 characters</p>
     */
    public $Value;

    /**
     * @var string <p>Remarks, up to 255 characters</p>
     */
    public $Comment;

    /**
     * @param integer $Id <p>Environment variable ID. Only used by ModifyEnvironment: Passing the ID of an existing variable modifies the variable by ID (the Key can be changed). CreateEnvironment ignores this field</p>
     * @param string $Key <p>Variable name, up to 255 characters, and must be unique within the same request</p>
     * @param string $Value <p>Variable value, up to 1,000 characters</p>
     * @param string $Comment <p>Remarks, up to 255 characters</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }
    }
}
