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
 * Grouped time series curves (such as status code categories or execution statuses)
 *
 * @method string getType() Obtain <p>Group identifier, such as 1XX–5XX or total/ok/exception.</p>
 * @method void setType(string $Type) Set <p>Group identifier, such as 1XX–5XX or total/ok/exception.</p>
 * @method string getLegend() Obtain <p>Legend name of the curve.</p>
 * @method void setLegend(string $Legend) Set <p>Legend name of the curve.</p>
 * @method array getTypeValue() Obtain <p>List of metric time series in this group.</p>
 * @method void setTypeValue(array $TypeValue) Set <p>List of metric time series in this group.</p>
 */
class GroupedTypeValueItem extends AbstractModel
{
    /**
     * @var string <p>Group identifier, such as 1XX–5XX or total/ok/exception.</p>
     */
    public $Type;

    /**
     * @var string <p>Legend name of the curve.</p>
     */
    public $Legend;

    /**
     * @var array <p>List of metric time series in this group.</p>
     */
    public $TypeValue;

    /**
     * @param string $Type <p>Group identifier, such as 1XX–5XX or total/ok/exception.</p>
     * @param string $Legend <p>Legend name of the curve.</p>
     * @param array $TypeValue <p>List of metric time series in this group.</p>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Legend",$param) and $param["Legend"] !== null) {
            $this->Legend = $param["Legend"];
        }

        if (array_key_exists("TypeValue",$param) and $param["TypeValue"] !== null) {
            $this->TypeValue = [];
            foreach ($param["TypeValue"] as $key => $value){
                $obj = new MetricTypeValue();
                $obj->deserialize($value);
                array_push($this->TypeValue, $obj);
            }
        }
    }
}
