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
 * Time series data point.
 *
 * @method integer getTimestamp() Obtain <p>Unix timestamp in seconds.</p>
 * @method void setTimestamp(integer $Timestamp) Set <p>Unix timestamp in seconds.</p>
 * @method float getValue() Obtain <p>Metric value at the time point.</p>
 * @method void setValue(float $Value) Set <p>Metric value at the time point.</p>
 */
class TimingDetail extends AbstractModel
{
    /**
     * @var integer <p>Unix timestamp in seconds.</p>
     */
    public $Timestamp;

    /**
     * @var float <p>Metric value at the time point.</p>
     */
    public $Value;

    /**
     * @param integer $Timestamp <p>Unix timestamp in seconds.</p>
     * @param float $Value <p>Metric value at the time point.</p>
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
        if (array_key_exists("Timestamp",$param) and $param["Timestamp"] !== null) {
            $this->Timestamp = $param["Timestamp"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }
    }
}
