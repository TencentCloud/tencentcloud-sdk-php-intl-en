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
 * The list query API adopts the new filter API, which is directly passed to the backend for query filtering.
 *
 * @method integer getLimit() Obtain <p>Maximum number of results to return.</p>
 * @method void setLimit(integer $Limit) Set <p>Maximum number of results to return.</p>
 * @method integer getOffset() Obtain <p>Query offset.</p>
 * @method void setOffset(integer $Offset) Set <p>Query offset.</p>
 * @method string getOrder() Obtain <p>Whether to sort in ascending or descending order. asc: ascending, desc: descending.</p>
 * @method void setOrder(string $Order) Set <p>Whether to sort in ascending or descending order. asc: ascending, desc: descending.</p>
 * @method string getBy() Obtain <p>Field to sort by.</p>
 * @method void setBy(string $By) Set <p>Field to sort by.</p>
 * @method array getFilters() Obtain <p>Columns and content to filter.</p>
 * @method void setFilters(array $Filters) Set <p>Columns and content to filter.</p>
 * @method string getStartTime() Obtain <p>Can be left empty. The log query time is used.</p>
 * @method void setStartTime(string $StartTime) Set <p>Can be left empty. The log query time is used.</p>
 * @method string getEndTime() Obtain <p>Can be left empty. The log query time is used.</p>
 * @method void setEndTime(string $EndTime) Set <p>Can be left empty. The log query time is used.</p>
 */
class Filter extends AbstractModel
{
    /**
     * @var integer <p>Maximum number of results to return.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Query offset.</p>
     */
    public $Offset;

    /**
     * @var string <p>Whether to sort in ascending or descending order. asc: ascending, desc: descending.</p>
     */
    public $Order;

    /**
     * @var string <p>Field to sort by.</p>
     */
    public $By;

    /**
     * @var array <p>Columns and content to filter.</p>
     */
    public $Filters;

    /**
     * @var string <p>Can be left empty. The log query time is used.</p>
     */
    public $StartTime;

    /**
     * @var string <p>Can be left empty. The log query time is used.</p>
     */
    public $EndTime;

    /**
     * @param integer $Limit <p>Maximum number of results to return.</p>
     * @param integer $Offset <p>Query offset.</p>
     * @param string $Order <p>Whether to sort in ascending or descending order. asc: ascending, desc: descending.</p>
     * @param string $By <p>Field to sort by.</p>
     * @param array $Filters <p>Columns and content to filter.</p>
     * @param string $StartTime <p>Can be left empty. The log query time is used.</p>
     * @param string $EndTime <p>Can be left empty. The log query time is used.</p>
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
        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("By",$param) and $param["By"] !== null) {
            $this->By = $param["By"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new WhereFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }
    }
}
