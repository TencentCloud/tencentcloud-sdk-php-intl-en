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
 * Offset window.
 *
 * @method string getOffsetWindowValue() Obtain Offset window value.
 * @method void setOffsetWindowValue(string $OffsetWindowValue) Set Offset window value.
 * @method integer getOffsetWindowUnit() Obtain Time unit: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW.
 * @method void setOffsetWindowUnit(integer $OffsetWindowUnit) Set Time unit: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW.
 */
class OffsetWindowVO extends AbstractModel
{
    /**
     * @var string Offset window value.
     */
    public $OffsetWindowValue;

    /**
     * @var integer Time unit: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW.
     */
    public $OffsetWindowUnit;

    /**
     * @param string $OffsetWindowValue Offset window value.
     * @param integer $OffsetWindowUnit Time unit: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW.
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
        if (array_key_exists("OffsetWindowValue",$param) and $param["OffsetWindowValue"] !== null) {
            $this->OffsetWindowValue = $param["OffsetWindowValue"];
        }

        if (array_key_exists("OffsetWindowUnit",$param) and $param["OffsetWindowUnit"] !== null) {
            $this->OffsetWindowUnit = $param["OffsetWindowUnit"];
        }
    }
}
