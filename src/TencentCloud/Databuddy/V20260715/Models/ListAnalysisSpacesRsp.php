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
 * Response to the query of analysis space list. Pagination metadata comes first.
 *
 * @method integer getPageNumber() Obtain Current page
 * @method void setPageNumber(integer $PageNumber) Set Current page
 * @method integer getPageSize() Obtain Current page size
 * @method void setPageSize(integer $PageSize) Set Current page size
 * @method integer getTotalCount() Obtain Total number of entries that meet the condition.
 * @method void setTotalCount(integer $TotalCount) Set Total number of entries that meet the condition.
 * @method integer getTotalPageNumber() Obtain Total pages
 * @method void setTotalPageNumber(integer $TotalPageNumber) Set Total pages
 * @method array getItems() Obtain Analysis space list
 * @method void setItems(array $Items) Set Analysis space list
 */
class ListAnalysisSpacesRsp extends AbstractModel
{
    /**
     * @var integer Current page
     */
    public $PageNumber;

    /**
     * @var integer Current page size
     */
    public $PageSize;

    /**
     * @var integer Total number of entries that meet the condition.
     */
    public $TotalCount;

    /**
     * @var integer Total pages
     */
    public $TotalPageNumber;

    /**
     * @var array Analysis space list
     */
    public $Items;

    /**
     * @param integer $PageNumber Current page
     * @param integer $PageSize Current page size
     * @param integer $TotalCount Total number of entries that meet the condition.
     * @param integer $TotalPageNumber Total pages
     * @param array $Items Analysis space list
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

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new AnalysisSpaceListItem();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }
    }
}
