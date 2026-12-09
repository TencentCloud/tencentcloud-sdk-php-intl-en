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
namespace TencentCloud\Wedata\V20210820\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Key-Value Pair
 *
 * @method string getKey() Obtain Key name
 * @method void setKey(string $Key) Set Key name
 * @method string getValue() Obtain Value.
 * @method void setValue(string $Value) Set Value.
 * @method string getDescription() Obtain Description.
 * @method void setDescription(string $Description) Set Description.
 */
class PairDto extends AbstractModel
{
    /**
     * @var string Key name
     */
    public $Key;

    /**
     * @var string Value.
     */
    public $Value;

    /**
     * @var string Description.
     */
    public $Description;

    /**
     * @param string $Key Key name
     * @param string $Value Value.
     * @param string $Description Description.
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

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }
    }
}
