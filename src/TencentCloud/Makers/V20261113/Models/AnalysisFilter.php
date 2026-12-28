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
 * Analysis query filter conditions.
 *
 * @method string getKey() Obtain <p>Filter field name, such as domain, host, and functionName.</p>
 * @method void setKey(string $Key) Set <p>Filter field name, such as domain, host, and functionName.</p>
 * @method string getOperator() Obtain <p>Operator: equals, notEquals, include, notInclude, startWith, notStartWith, endWith, notEndWith.</p>
 * @method void setOperator(string $Operator) Set <p>Operator: equals, notEquals, include, notInclude, startWith, notStartWith, endWith, notEndWith.</p>
 * @method array getValue() Obtain <p>List of filter values.</p>
 * @method void setValue(array $Value) Set <p>List of filter values.</p>
 */
class AnalysisFilter extends AbstractModel
{
    /**
     * @var string <p>Filter field name, such as domain, host, and functionName.</p>
     */
    public $Key;

    /**
     * @var string <p>Operator: equals, notEquals, include, notInclude, startWith, notStartWith, endWith, notEndWith.</p>
     */
    public $Operator;

    /**
     * @var array <p>List of filter values.</p>
     */
    public $Value;

    /**
     * @param string $Key <p>Filter field name, such as domain, host, and functionName.</p>
     * @param string $Operator <p>Operator: equals, notEquals, include, notInclude, startWith, notStartWith, endWith, notEndWith.</p>
     * @param array $Value <p>List of filter values.</p>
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
