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
 * Agent time series chart
 *
 * @method string getKey() Obtain <p>Chart ID</p>
 * @method void setKey(string $Key) Set <p>Chart ID</p>
 * @method string getTitle() Obtain <p>Chart title</p>
 * @method void setTitle(string $Title) Set <p>Chart title</p>
 * @method string getUnit() Obtain <p>Unit</p>
 * @method void setUnit(string $Unit) Set <p>Unit</p>
 * @method boolean getIsMultiLine() Obtain <p>Whether multiple curves are displayed</p>
 * @method void setIsMultiLine(boolean $IsMultiLine) Set <p>Whether multiple curves are displayed</p>
 * @method array getSeries() Obtain <p>List of time series data points</p>
 * @method void setSeries(array $Series) Set <p>List of time series data points</p>
 */
class AgentMetricChart extends AbstractModel
{
    /**
     * @var string <p>Chart ID</p>
     */
    public $Key;

    /**
     * @var string <p>Chart title</p>
     */
    public $Title;

    /**
     * @var string <p>Unit</p>
     */
    public $Unit;

    /**
     * @var boolean <p>Whether multiple curves are displayed</p>
     */
    public $IsMultiLine;

    /**
     * @var array <p>List of time series data points</p>
     */
    public $Series;

    /**
     * @param string $Key <p>Chart ID</p>
     * @param string $Title <p>Chart title</p>
     * @param string $Unit <p>Unit</p>
     * @param boolean $IsMultiLine <p>Whether multiple curves are displayed</p>
     * @param array $Series <p>List of time series data points</p>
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Title",$param) and $param["Title"] !== null) {
            $this->Title = $param["Title"];
        }

        if (array_key_exists("Unit",$param) and $param["Unit"] !== null) {
            $this->Unit = $param["Unit"];
        }

        if (array_key_exists("IsMultiLine",$param) and $param["IsMultiLine"] !== null) {
            $this->IsMultiLine = $param["IsMultiLine"];
        }

        if (array_key_exists("Series",$param) and $param["Series"] !== null) {
            $this->Series = [];
            foreach ($param["Series"] as $key => $value){
                $obj = new AgentMetricPoint();
                $obj->deserialize($value);
                array_push($this->Series, $obj);
            }
        }
    }
}
