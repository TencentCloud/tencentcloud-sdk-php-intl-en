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
 * Tables or views under public.
 *
 * @method string getName() Obtain <p>Table name.</p>
 * @method void setName(string $Name) Set <p>Table name.</p>
 * @method string getType() Obtain <p>BASE TABLE, VIEW, etc.</p>
 * @method void setType(string $Type) Set <p>BASE TABLE, VIEW, etc.</p>
 */
class DatabaseTable extends AbstractModel
{
    /**
     * @var string <p>Table name.</p>
     */
    public $Name;

    /**
     * @var string <p>BASE TABLE, VIEW, etc.</p>
     */
    public $Type;

    /**
     * @param string $Name <p>Table name.</p>
     * @param string $Type <p>BASE TABLE, VIEW, etc.</p>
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

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
