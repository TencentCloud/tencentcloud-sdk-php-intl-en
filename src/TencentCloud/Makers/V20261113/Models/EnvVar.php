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
 * Environment variable. If Env is omitted or an empty array, it indicates global, and when written, it expands to all current environments of the project.
 *
 * @method string getKey() Obtain <p>Variable name, up to 255 characters</p>
 * @method void setKey(string $Key) Set <p>Variable name, up to 255 characters</p>
 * @method string getValue() Obtain <p>Variable value, up to 1000 characters</p>
 * @method void setValue(string $Value) Set <p>Variable value, up to 1000 characters</p>
 * @method integer getId() Obtain <p>Variable ID. Do not pass this parameter when creating.</p>
 * @method void setId(integer $Id) Set <p>Variable ID. Do not pass this parameter when creating.</p>
 * @method string getComment() Obtain <p>Remarks, up to 255 characters</p>
 * @method void setComment(string $Comment) Set <p>Remarks, up to 255 characters</p>
 * @method array getEnv() Obtain <p>slug of the environment where the variable takes effect, such as Production and Preview. Environments of multiple lines with the same Key cannot overlap.</p>
 * @method void setEnv(array $Env) Set <p>slug of the environment where the variable takes effect, such as Production and Preview. Environments of multiple lines with the same Key cannot overlap.</p>
 */
class EnvVar extends AbstractModel
{
    /**
     * @var string <p>Variable name, up to 255 characters</p>
     */
    public $Key;

    /**
     * @var string <p>Variable value, up to 1000 characters</p>
     */
    public $Value;

    /**
     * @var integer <p>Variable ID. Do not pass this parameter when creating.</p>
     */
    public $Id;

    /**
     * @var string <p>Remarks, up to 255 characters</p>
     */
    public $Comment;

    /**
     * @var array <p>slug of the environment where the variable takes effect, such as Production and Preview. Environments of multiple lines with the same Key cannot overlap.</p>
     */
    public $Env;

    /**
     * @param string $Key <p>Variable name, up to 255 characters</p>
     * @param string $Value <p>Variable value, up to 1000 characters</p>
     * @param integer $Id <p>Variable ID. Do not pass this parameter when creating.</p>
     * @param string $Comment <p>Remarks, up to 255 characters</p>
     * @param array $Env <p>slug of the environment where the variable takes effect, such as Production and Preview. Environments of multiple lines with the same Key cannot overlap.</p>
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("Env",$param) and $param["Env"] !== null) {
            $this->Env = $param["Env"];
        }
    }
}
