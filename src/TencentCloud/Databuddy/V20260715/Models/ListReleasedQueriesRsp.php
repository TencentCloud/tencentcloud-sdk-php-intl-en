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
 * Result of obtaining the list of published SQL scripts.
 *
 * @method array getItems() Obtain List of published SQL scripts.
 * @method void setItems(array $Items) Set List of published SQL scripts.
 * @method integer getPageNumber() Obtain Page number
 * @method void setPageNumber(integer $PageNumber) Set Page number
 * @method integer getPageSize() Obtain Number of entries per page.
 * @method void setPageSize(integer $PageSize) Set Number of entries per page.
 * @method string getTotalCount() Obtain Total number
 * @method void setTotalCount(string $TotalCount) Set Total number
 * @method string getTotalPageNumber() Obtain Total number of pages.
 * @method void setTotalPageNumber(string $TotalPageNumber) Set Total number of pages.
 */
class ListReleasedQueriesRsp extends AbstractModel
{
    /**
     * @var array List of published SQL scripts.
     */
    public $Items;

    /**
     * @var integer Page number
     */
    public $PageNumber;

    /**
     * @var integer Number of entries per page.
     */
    public $PageSize;

    /**
     * @var string Total number
     */
    public $TotalCount;

    /**
     * @var string Total number of pages.
     */
    public $TotalPageNumber;

    /**
     * @param array $Items List of published SQL scripts.
     * @param integer $PageNumber Page number
     * @param integer $PageSize Number of entries per page.
     * @param string $TotalCount Total number
     * @param string $TotalPageNumber Total number of pages.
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
        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new ReleasedQuery();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("TotalPageNumber",$param) and $param["TotalPageNumber"] !== null) {
            $this->TotalPageNumber = $param["TotalPageNumber"];
        }
    }
}
