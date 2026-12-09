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
 * Multi-cloud host asset statistics
 *
 * @method string getCloudFromEnum() Obtain <p>Cloud vendor enumeration.</p>
 * @method void setCloudFromEnum(string $CloudFromEnum) Set <p>Cloud vendor enumeration.</p>
 * @method integer getCount() Obtain <p>Number of hosts.</p>
 * @method void setCount(integer $Count) Set <p>Number of hosts.</p>
 */
class CloudMachineInfo extends AbstractModel
{
    /**
     * @var string <p>Cloud vendor enumeration.</p>
     */
    public $CloudFromEnum;

    /**
     * @var integer <p>Number of hosts.</p>
     */
    public $Count;

    /**
     * @param string $CloudFromEnum <p>Cloud vendor enumeration.</p>
     * @param integer $Count <p>Number of hosts.</p>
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
        if (array_key_exists("CloudFromEnum",$param) and $param["CloudFromEnum"] !== null) {
            $this->CloudFromEnum = $param["CloudFromEnum"];
        }

        if (array_key_exists("Count",$param) and $param["Count"] !== null) {
            $this->Count = $param["Count"];
        }
    }
}
