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
 * DescribeVulItemList request structure.
 *
 * @method array getFilters() Obtain <p>Filter criteria array. Multiple criteria are in an AND relationship with each other<br>Supported Filter.Name:<br>Keyword: keyword fuzzy search (fuzzy matching on vulnerability name/CVE/VulID)<br>Category: vulnerability category (LINUX/WINDOWS/WEB_CMS/APPLICATION/EMERGENCY)<br>Level: threat level<br>VPRLevel: VPR rating<br>Label: risk tag<br>CheckMethod: detection mode (VERSION_COMPARE/POC/VERSION_COMPARE_POC)<br>DefendStatus: vulnerability defense status (ENABLED/NOT_SUPPORTED/NOT_ENABLED)<br>SupportFix: whether one-click repair is supported (true/false)<br>Emergency: query emergency vulnerabilities (0/1)<br>Top5HotVul: top 5 hotspot vulnerabilities (0/1)</p>
 * @method void setFilters(array $Filters) Set <p>Filter criteria array. Multiple criteria are in an AND relationship with each other<br>Supported Filter.Name:<br>Keyword: keyword fuzzy search (fuzzy matching on vulnerability name/CVE/VulID)<br>Category: vulnerability category (LINUX/WINDOWS/WEB_CMS/APPLICATION/EMERGENCY)<br>Level: threat level<br>VPRLevel: VPR rating<br>Label: risk tag<br>CheckMethod: detection mode (VERSION_COMPARE/POC/VERSION_COMPARE_POC)<br>DefendStatus: vulnerability defense status (ENABLED/NOT_SUPPORTED/NOT_ENABLED)<br>SupportFix: whether one-click repair is supported (true/false)<br>Emergency: query emergency vulnerabilities (0/1)<br>Top5HotVul: top 5 hotspot vulnerabilities (0/1)</p>
 * @method integer getLimit() Obtain <p>Number of results per page<br>Value range: [1, 100]<br>Default value: 10</p>
 * @method void setLimit(integer $Limit) Set <p>Number of results per page<br>Value range: [1, 100]<br>Default value: 10</p>
 * @method integer getOffset() Obtain <p>Paging offset<br>Value range: [0, +∞)<br>Default value: 0</p>
 * @method void setOffset(integer $Offset) Set <p>Paging offset<br>Value range: [0, +∞)<br>Default value: 0</p>
 * @method string getOrder() Obtain <p>Sorting order<br>Enumeration values:<br>ASC: in ascending order<br>DESC: in descending order<br>Default value: DESC</p>
 * @method void setOrder(string $Order) Set <p>Sorting order<br>Enumeration values:<br>ASC: in ascending order<br>DESC: in descending order<br>Default value: DESC</p>
 * @method string getBy() Obtain <p>Sorting field<br>Enumeration values:<br>PublishTime: vulnerability disclosure time<br>Default value: PublishTime</p>
 * @method void setBy(string $By) Set <p>Sorting field<br>Enumeration values:<br>PublishTime: vulnerability disclosure time<br>Default value: PublishTime</p>
 */
class DescribeVulItemListRequest extends AbstractModel
{
    /**
     * @var array <p>Filter criteria array. Multiple criteria are in an AND relationship with each other<br>Supported Filter.Name:<br>Keyword: keyword fuzzy search (fuzzy matching on vulnerability name/CVE/VulID)<br>Category: vulnerability category (LINUX/WINDOWS/WEB_CMS/APPLICATION/EMERGENCY)<br>Level: threat level<br>VPRLevel: VPR rating<br>Label: risk tag<br>CheckMethod: detection mode (VERSION_COMPARE/POC/VERSION_COMPARE_POC)<br>DefendStatus: vulnerability defense status (ENABLED/NOT_SUPPORTED/NOT_ENABLED)<br>SupportFix: whether one-click repair is supported (true/false)<br>Emergency: query emergency vulnerabilities (0/1)<br>Top5HotVul: top 5 hotspot vulnerabilities (0/1)</p>
     */
    public $Filters;

    /**
     * @var integer <p>Number of results per page<br>Value range: [1, 100]<br>Default value: 10</p>
     */
    public $Limit;

    /**
     * @var integer <p>Paging offset<br>Value range: [0, +∞)<br>Default value: 0</p>
     */
    public $Offset;

    /**
     * @var string <p>Sorting order<br>Enumeration values:<br>ASC: in ascending order<br>DESC: in descending order<br>Default value: DESC</p>
     */
    public $Order;

    /**
     * @var string <p>Sorting field<br>Enumeration values:<br>PublishTime: vulnerability disclosure time<br>Default value: PublishTime</p>
     */
    public $By;

    /**
     * @param array $Filters <p>Filter criteria array. Multiple criteria are in an AND relationship with each other<br>Supported Filter.Name:<br>Keyword: keyword fuzzy search (fuzzy matching on vulnerability name/CVE/VulID)<br>Category: vulnerability category (LINUX/WINDOWS/WEB_CMS/APPLICATION/EMERGENCY)<br>Level: threat level<br>VPRLevel: VPR rating<br>Label: risk tag<br>CheckMethod: detection mode (VERSION_COMPARE/POC/VERSION_COMPARE_POC)<br>DefendStatus: vulnerability defense status (ENABLED/NOT_SUPPORTED/NOT_ENABLED)<br>SupportFix: whether one-click repair is supported (true/false)<br>Emergency: query emergency vulnerabilities (0/1)<br>Top5HotVul: top 5 hotspot vulnerabilities (0/1)</p>
     * @param integer $Limit <p>Number of results per page<br>Value range: [1, 100]<br>Default value: 10</p>
     * @param integer $Offset <p>Paging offset<br>Value range: [0, +∞)<br>Default value: 0</p>
     * @param string $Order <p>Sorting order<br>Enumeration values:<br>ASC: in ascending order<br>DESC: in descending order<br>Default value: DESC</p>
     * @param string $By <p>Sorting field<br>Enumeration values:<br>PublishTime: vulnerability disclosure time<br>Default value: PublishTime</p>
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
