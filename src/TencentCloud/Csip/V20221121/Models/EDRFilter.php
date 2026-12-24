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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Describes key-value pair filters used for conditional filtering queries, such as filtering by ID, name, status, etc.

If multiple filters exist, the relationship between them is logical AND.
If the same Filter has multiple Values, the relationship between the Values under the same Filter is logical OR.

* A maximum of 5 Filters is allowed.
* If the same Filter has multiple Values, the number of Values cannot exceed 5.

 *
 * @method string getName() Obtain <p>Name of the filter key.</p>
 * @method void setName(string $Name) Set <p>Name of the filter key.</p>
 * @method array getValues() Obtain <p>One or more filter values.</p>
 * @method void setValues(array $Values) Set <p>One or more filter values.</p>
 * @method boolean getExactMatch() Obtain <p>Fuzzy search</p>
 * @method void setExactMatch(boolean $ExactMatch) Set <p>Fuzzy search</p>
 */
class EDRFilter extends AbstractModel
{
    /**
     * @var string <p>Name of the filter key.</p>
     */
    public $Name;

    /**
     * @var array <p>One or more filter values.</p>
     */
    public $Values;

    /**
     * @var boolean <p>Fuzzy search</p>
     */
    public $ExactMatch;

    /**
     * @param string $Name <p>Name of the filter key.</p>
     * @param array $Values <p>One or more filter values.</p>
     * @param boolean $ExactMatch <p>Fuzzy search</p>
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

        if (array_key_exists("ExactMatch",$param) and $param["ExactMatch"] !== null) {
            $this->ExactMatch = $param["ExactMatch"];
        }
    }
}
