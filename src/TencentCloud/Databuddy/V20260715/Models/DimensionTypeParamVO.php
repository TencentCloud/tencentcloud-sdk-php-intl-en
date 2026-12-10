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
 * Dimension type parameter
 *
 * @method integer getWindowUnit() Obtain Time unit: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW
 * @method void setWindowUnit(integer $WindowUnit) Set Time unit: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW
 * @method string getTimeFormat() Obtain Time format
 * @method void setTimeFormat(string $TimeFormat) Set Time format
 * @method integer getTimePrecision() Obtain Time precision: 1-YEAR 2-MONTH 3-DAY 4-HOUR 5-MINUTE 6-SECOND 7-MILLISECOND 8-WEEK 9-QUARTER -999-UNKNOW
 * @method void setTimePrecision(integer $TimePrecision) Set Time precision: 1-YEAR 2-MONTH 3-DAY 4-HOUR 5-MINUTE 6-SECOND 7-MILLISECOND 8-WEEK 9-QUARTER -999-UNKNOW
 * @method string getDictCodeId() Obtain Dictionary ID
 * @method void setDictCodeId(string $DictCodeId) Set Dictionary ID
 * @method boolean getIsStart() Obtain Whether it is the start time
 * @method void setIsStart(boolean $IsStart) Set Whether it is the start time
 * @method boolean getIsEnd() Obtain Whether it is the end time
 * @method void setIsEnd(boolean $IsEnd) Set Whether it is the end time
 * @method array getDictItems() Obtain List of dictionary entries
 * @method void setDictItems(array $DictItems) Set List of dictionary entries
 */
class DimensionTypeParamVO extends AbstractModel
{
    /**
     * @var integer Time unit: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW
     */
    public $WindowUnit;

    /**
     * @var string Time format
     */
    public $TimeFormat;

    /**
     * @var integer Time precision: 1-YEAR 2-MONTH 3-DAY 4-HOUR 5-MINUTE 6-SECOND 7-MILLISECOND 8-WEEK 9-QUARTER -999-UNKNOW
     */
    public $TimePrecision;

    /**
     * @var string Dictionary ID
     */
    public $DictCodeId;

    /**
     * @var boolean Whether it is the start time
     */
    public $IsStart;

    /**
     * @var boolean Whether it is the end time
     */
    public $IsEnd;

    /**
     * @var array List of dictionary entries
     */
    public $DictItems;

    /**
     * @param integer $WindowUnit Time unit: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW
     * @param string $TimeFormat Time format
     * @param integer $TimePrecision Time precision: 1-YEAR 2-MONTH 3-DAY 4-HOUR 5-MINUTE 6-SECOND 7-MILLISECOND 8-WEEK 9-QUARTER -999-UNKNOW
     * @param string $DictCodeId Dictionary ID
     * @param boolean $IsStart Whether it is the start time
     * @param boolean $IsEnd Whether it is the end time
     * @param array $DictItems List of dictionary entries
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
        if (array_key_exists("WindowUnit",$param) and $param["WindowUnit"] !== null) {
            $this->WindowUnit = $param["WindowUnit"];
        }

        if (array_key_exists("TimeFormat",$param) and $param["TimeFormat"] !== null) {
            $this->TimeFormat = $param["TimeFormat"];
        }

        if (array_key_exists("TimePrecision",$param) and $param["TimePrecision"] !== null) {
            $this->TimePrecision = $param["TimePrecision"];
        }

        if (array_key_exists("DictCodeId",$param) and $param["DictCodeId"] !== null) {
            $this->DictCodeId = $param["DictCodeId"];
        }

        if (array_key_exists("IsStart",$param) and $param["IsStart"] !== null) {
            $this->IsStart = $param["IsStart"];
        }

        if (array_key_exists("IsEnd",$param) and $param["IsEnd"] !== null) {
            $this->IsEnd = $param["IsEnd"];
        }

        if (array_key_exists("DictItems",$param) and $param["DictItems"] !== null) {
            $this->DictItems = [];
            foreach ($param["DictItems"] as $key => $value){
                $obj = new DictItemVO();
                $obj->deserialize($value);
                array_push($this->DictItems, $obj);
            }
        }
    }
}
