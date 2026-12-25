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
 * DescribeVulIgnoreRuleList request structure.
 *
 * @method array getMemberId() Obtain <p>Group account member id</p>
 * @method void setMemberId(array $MemberId) Set <p>Group account member id</p>
 * @method array getFilters() Obtain <p>Filter criteria. The following Name is supported:</p><li>Keyword - vulnerability name/remark, fuzzy matching</li><li>Switch - switch state. Filter value: 0 (off)/1 (on)</li>
 * @method void setFilters(array $Filters) Set <p>Filter criteria. The following Name is supported:</p><li>Keyword - vulnerability name/remark, fuzzy matching</li><li>Switch - switch state. Filter value: 0 (off)/1 (on)</li>
 * @method integer getLimit() Obtain <p>Pagination size. Default: 10. Maximum: 100</p>
 * @method void setLimit(integer $Limit) Set <p>Pagination size. Default: 10. Maximum: 100</p>
 * @method integer getOffset() Obtain <p>Pagination offset, starts from 0</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination offset, starts from 0</p>
 * @method string getOrder() Obtain <p>Sorting order: asc (in ascending order) / desc (in descending order). Default value: desc</p>
 * @method void setOrder(string $Order) Set <p>Sorting order: asc (in ascending order) / desc (in descending order). Default value: desc</p>
 * @method string getBy() Obtain <p>Sorting field. By default, items are sorted by update time (UpdateTime)</p>
 * @method void setBy(string $By) Set <p>Sorting field. By default, items are sorted by update time (UpdateTime)</p>
 */
class DescribeVulIgnoreRuleListRequest extends AbstractModel
{
    /**
     * @var array <p>Group account member id</p>
     */
    public $MemberId;

    /**
     * @var array <p>Filter criteria. The following Name is supported:</p><li>Keyword - vulnerability name/remark, fuzzy matching</li><li>Switch - switch state. Filter value: 0 (off)/1 (on)</li>
     */
    public $Filters;

    /**
     * @var integer <p>Pagination size. Default: 10. Maximum: 100</p>
     */
    public $Limit;

    /**
     * @var integer <p>Pagination offset, starts from 0</p>
     */
    public $Offset;

    /**
     * @var string <p>Sorting order: asc (in ascending order) / desc (in descending order). Default value: desc</p>
     */
    public $Order;

    /**
     * @var string <p>Sorting field. By default, items are sorted by update time (UpdateTime)</p>
     */
    public $By;

    /**
     * @param array $MemberId <p>Group account member id</p>
     * @param array $Filters <p>Filter criteria. The following Name is supported:</p><li>Keyword - vulnerability name/remark, fuzzy matching</li><li>Switch - switch state. Filter value: 0 (off)/1 (on)</li>
     * @param integer $Limit <p>Pagination size. Default: 10. Maximum: 100</p>
     * @param integer $Offset <p>Pagination offset, starts from 0</p>
     * @param string $Order <p>Sorting order: asc (in ascending order) / desc (in descending order). Default value: desc</p>
     * @param string $By <p>Sorting field. By default, items are sorted by update time (UpdateTime)</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filters();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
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
    }
}
