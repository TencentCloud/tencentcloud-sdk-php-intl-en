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
 * Agent chart data point
 *
 * @method integer getName() Obtain <p>Unix timestamp in seconds</p>
 * @method void setName(integer $Name) Set <p>Unix timestamp in seconds</p>
 * @method float getData() Obtain <p>Metric value</p>
 * @method void setData(float $Data) Set <p>Metric value</p>
 * @method string getType() Obtain <p>Series name in multi-curve scenarios</p>
 * @method void setType(string $Type) Set <p>Series name in multi-curve scenarios</p>
 */
class AgentMetricPoint extends AbstractModel
{
    /**
     * @var integer <p>Unix timestamp in seconds</p>
     */
    public $Name;

    /**
     * @var float <p>Metric value</p>
     */
    public $Data;

    /**
     * @var string <p>Series name in multi-curve scenarios</p>
     */
    public $Type;

    /**
     * @param integer $Name <p>Unix timestamp in seconds</p>
     * @param float $Data <p>Metric value</p>
     * @param string $Type <p>Series name in multi-curve scenarios</p>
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

        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = $param["Data"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
