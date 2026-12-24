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
 * Key-value pair.
 *
 * @method string getKey() Obtain Key of the key-value mapping.
 * @method void setKey(string $Key) Set Key of the key-value mapping.
 * @method string getValue() Obtain Value of the key-value mapping.
 * @method void setValue(string $Value) Set Value of the key-value mapping.
 */
class KVMapping extends AbstractModel
{
    /**
     * @var string Key of the key-value mapping.
     */
    public $Key;

    /**
     * @var string Value of the key-value mapping.
     */
    public $Value;

    /**
     * @param string $Key Key of the key-value mapping.
     * @param string $Value Value of the key-value mapping.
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
    }
}
