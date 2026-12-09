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
namespace TencentCloud\Thpc\V20230321\Models;
use TencentCloud\Common\AbstractModel;

/**
 * >Describes key-value pair filters used for conditional filtering queries, such as filtering by ID, name, status, etc.
> * If multiple `Filter` parameters exist, the relationship between them is logical AND (`AND`).
> * If multiple `Values` exist for the same `Filter`, the relationship between the `Values` under the same `Filter` is logical OR (`OR`).
 *
 * @method string getName() Obtain Fields to be filtered.
 * @method void setName(string $Name) Set Fields to be filtered.
 * @method array getValues() Obtain Filter value of the field.
 * @method void setValues(array $Values) Set Filter value of the field.
 */
class Filter extends AbstractModel
{
    /**
     * @var string Fields to be filtered.
     */
    public $Name;

    /**
     * @var array Filter value of the field.
     */
    public $Values;

    /**
     * @param string $Name Fields to be filtered.
     * @param array $Values Filter value of the field.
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

        if (array_key_exists("Values",$param) and $param["Values"] !== null) {
            $this->Values = $param["Values"];
        }
    }
}
