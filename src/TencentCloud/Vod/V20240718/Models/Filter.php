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
namespace TencentCloud\Vod\V20240718\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Key-value pair filter, used for conditional filtering queries. For example, filter by ID, name, or status.
If there are multiple Filters, the logical relationship between them is AND.
If there are multiple Values in the same Filter, the relationship between the Values under the same Filter is logical OR.

Filter fields are all exact matches.
 *
 * @method string getName() Obtain Fields that need to be filtered.
 * @method void setName(string $Name) Set Fields that need to be filtered.
 * @method array getValues() Obtain Filter value of the field.
 * @method void setValues(array $Values) Set Filter value of the field.
 */
class Filter extends AbstractModel
{
    /**
     * @var string Fields that need to be filtered.
     */
    public $Name;

    /**
     * @var array Filter value of the field.
     */
    public $Values;

    /**
     * @param string $Name Fields that need to be filtered.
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
