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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Query conditions
 *
 * @method string getKey() Obtain <p>key of the filter condition.</p>
 * @method void setKey(string $Key) Set <p>key of the filter condition.</p>
 * @method string getOperator() Obtain <p>Filter condition operator. Valid operator types:</p><li>equals: equal to</li><li>notEquals: not equal to</li><li>include: includes</li><li>notInclude: does not include</li><li>startWith: starts with the value</li><li>notStartWith: does not start with the value</li><li>endWith: ends with the value</li><li>notEndWith: does not end with the value</li>
 * @method void setOperator(string $Operator) Set <p>Filter condition operator. Valid operator types:</p><li>equals: equal to</li><li>notEquals: not equal to</li><li>include: includes</li><li>notInclude: does not include</li><li>startWith: starts with the value</li><li>notStartWith: does not start with the value</li><li>endWith: ends with the value</li><li>notEndWith: does not end with the value</li>
 * @method array getValue() Obtain <p>Value of the filter condition.</p>
 * @method void setValue(array $Value) Set <p>Value of the filter condition.</p>
 */
class QueryCondition extends AbstractModel
{
    /**
     * @var string <p>key of the filter condition.</p>
     */
    public $Key;

    /**
     * @var string <p>Filter condition operator. Valid operator types:</p><li>equals: equal to</li><li>notEquals: not equal to</li><li>include: includes</li><li>notInclude: does not include</li><li>startWith: starts with the value</li><li>notStartWith: does not start with the value</li><li>endWith: ends with the value</li><li>notEndWith: does not end with the value</li>
     */
    public $Operator;

    /**
     * @var array <p>Value of the filter condition.</p>
     */
    public $Value;

    /**
     * @param string $Key <p>key of the filter condition.</p>
     * @param string $Operator <p>Filter condition operator. Valid operator types:</p><li>equals: equal to</li><li>notEquals: not equal to</li><li>include: includes</li><li>notInclude: does not include</li><li>startWith: starts with the value</li><li>notStartWith: does not start with the value</li><li>endWith: ends with the value</li><li>notEndWith: does not end with the value</li>
     * @param array $Value <p>Value of the filter condition.</p>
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

        if (array_key_exists("Operator",$param) and $param["Operator"] !== null) {
            $this->Operator = $param["Operator"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }
    }
}
