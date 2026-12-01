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
namespace TencentCloud\Antiddos\V20250903\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Used to filter query results by specified fields, such as protection instance ID, name, and status. Multiple filters are combined with a logical AND relationship. Multiple Values within the same Filter are combined with a logical OR relationship.
 *
 * @method string getName() Obtain <p>Name of the field to filter by.</p>
 * @method void setName(string $Name) Set <p>Name of the field to filter by.</p>
 * @method array getValues() Obtain <p>Filter value of the corresponding field.</p>
 * @method void setValues(array $Values) Set <p>Filter value of the corresponding field.</p>
 * @method boolean getFuzzy() Obtain <p>Whether to enable fuzzy query.</p>
 * @method void setFuzzy(boolean $Fuzzy) Set <p>Whether to enable fuzzy query.</p>
 */
class ProtectionFilter extends AbstractModel
{
    /**
     * @var string <p>Name of the field to filter by.</p>
     */
    public $Name;

    /**
     * @var array <p>Filter value of the corresponding field.</p>
     */
    public $Values;

    /**
     * @var boolean <p>Whether to enable fuzzy query.</p>
     */
    public $Fuzzy;

    /**
     * @param string $Name <p>Name of the field to filter by.</p>
     * @param array $Values <p>Filter value of the corresponding field.</p>
     * @param boolean $Fuzzy <p>Whether to enable fuzzy query.</p>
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

        if (array_key_exists("Fuzzy",$param) and $param["Fuzzy"] !== null) {
            $this->Fuzzy = $param["Fuzzy"];
        }
    }
}
