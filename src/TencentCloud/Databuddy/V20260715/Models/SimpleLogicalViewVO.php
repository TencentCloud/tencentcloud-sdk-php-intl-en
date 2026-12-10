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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Brief logical view information.
 *
 * @method string getId() Obtain <p>Logical view ID.</p>
 * @method void setId(string $Id) Set <p>Logical view ID.</p>
 * @method string getName() Obtain <p>Logical view name.</p>
 * @method void setName(string $Name) Set <p>Logical view name.</p>
 * @method string getDescription() Obtain <p>Logical view description.</p>
 * @method void setDescription(string $Description) Set <p>Logical view description.</p>
 */
class SimpleLogicalViewVO extends AbstractModel
{
    /**
     * @var string <p>Logical view ID.</p>
     */
    public $Id;

    /**
     * @var string <p>Logical view name.</p>
     */
    public $Name;

    /**
     * @var string <p>Logical view description.</p>
     */
    public $Description;

    /**
     * @param string $Id <p>Logical view ID.</p>
     * @param string $Name <p>Logical view name.</p>
     * @param string $Description <p>Logical view description.</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }
    }
}
