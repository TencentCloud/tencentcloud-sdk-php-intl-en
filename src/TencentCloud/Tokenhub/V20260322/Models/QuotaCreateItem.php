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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Token quota configuration item (used when creating an API key)
 *
 * @method string getCycleUnit() Obtain <p>Quota cycle. Value: d (by day), m (by month), lifetime (total quota, no reset).</p>
 * @method void setCycleUnit(string $CycleUnit) Set <p>Quota cycle. Value: d (by day), m (by month), lifetime (total quota, no reset).</p>
 * @method string getCycleCredits() Obtain <p>Dimensional current quota total amount (number of tokens) cannot be greater than 10 trillion. Use a string to avoid precision loss for large numbers.</p>
 * @method void setCycleCredits(string $CycleCredits) Set <p>Dimensional current quota total amount (number of tokens) cannot be greater than 10 trillion. Use a string to avoid precision loss for large numbers.</p>
 * @method integer getMonthStartDay() Obtain <p>Monthly quota start date. Selectable when CycleUnit is m. Value range: 1-31. Default: 1. For shorter months (for example, February), the downstream automatically uses the last day of the month.</p>
 * @method void setMonthStartDay(integer $MonthStartDay) Set <p>Monthly quota start date. Selectable when CycleUnit is m. Value range: 1-31. Default: 1. For shorter months (for example, February), the downstream automatically uses the last day of the month.</p>
 */
class QuotaCreateItem extends AbstractModel
{
    /**
     * @var string <p>Quota cycle. Value: d (by day), m (by month), lifetime (total quota, no reset).</p>
     */
    public $CycleUnit;

    /**
     * @var string <p>Dimensional current quota total amount (number of tokens) cannot be greater than 10 trillion. Use a string to avoid precision loss for large numbers.</p>
     */
    public $CycleCredits;

    /**
     * @var integer <p>Monthly quota start date. Selectable when CycleUnit is m. Value range: 1-31. Default: 1. For shorter months (for example, February), the downstream automatically uses the last day of the month.</p>
     */
    public $MonthStartDay;

    /**
     * @param string $CycleUnit <p>Quota cycle. Value: d (by day), m (by month), lifetime (total quota, no reset).</p>
     * @param string $CycleCredits <p>Dimensional current quota total amount (number of tokens) cannot be greater than 10 trillion. Use a string to avoid precision loss for large numbers.</p>
     * @param integer $MonthStartDay <p>Monthly quota start date. Selectable when CycleUnit is m. Value range: 1-31. Default: 1. For shorter months (for example, February), the downstream automatically uses the last day of the month.</p>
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
        if (array_key_exists("CycleUnit",$param) and $param["CycleUnit"] !== null) {
            $this->CycleUnit = $param["CycleUnit"];
        }

        if (array_key_exists("CycleCredits",$param) and $param["CycleCredits"] !== null) {
            $this->CycleCredits = $param["CycleCredits"];
        }

        if (array_key_exists("MonthStartDay",$param) and $param["MonthStartDay"] !== null) {
            $this->MonthStartDay = $param["MonthStartDay"];
        }
    }
}
