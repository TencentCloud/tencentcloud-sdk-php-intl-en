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
namespace TencentCloud\Tcsas\V20250106\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Data point of an ad metric.
 *
 * @method string getDataTime() Obtain <p>Date.</p><p>Format: YYYYMMDD.</p>
 * @method void setDataTime(string $DataTime) Set <p>Date.</p><p>Format: YYYYMMDD.</p>
 * @method string getNumber() Obtain <p>Value of the metric on the specified date.</p>
 * @method void setNumber(string $Number) Set <p>Value of the metric on the specified date.</p>
 */
class AnalysisDataData extends AbstractModel
{
    /**
     * @var string <p>Date.</p><p>Format: YYYYMMDD.</p>
     */
    public $DataTime;

    /**
     * @var string <p>Value of the metric on the specified date.</p>
     */
    public $Number;

    /**
     * @param string $DataTime <p>Date.</p><p>Format: YYYYMMDD.</p>
     * @param string $Number <p>Value of the metric on the specified date.</p>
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
        if (array_key_exists("DataTime",$param) and $param["DataTime"] !== null) {
            $this->DataTime = $param["DataTime"];
        }

        if (array_key_exists("Number",$param) and $param["Number"] !== null) {
            $this->Number = $param["Number"];
        }
    }
}
