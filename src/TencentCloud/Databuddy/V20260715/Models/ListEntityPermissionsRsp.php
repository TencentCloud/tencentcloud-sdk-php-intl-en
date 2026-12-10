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
 * Response to querying the list of authorized entities.
 *
 * @method array getItems() Obtain List of granted permissions.
 * @method void setItems(array $Items) Set List of granted permissions.
 * @method integer getPageNumber() Obtain Current page
 * @method void setPageNumber(integer $PageNumber) Set Current page
 * @method integer getPageSize() Obtain Entries Per Page
 * @method void setPageSize(integer $PageSize) Set Entries Per Page
 * @method integer getTotalCount() Obtain Total number of entries.
 * @method void setTotalCount(integer $TotalCount) Set Total number of entries.
 * @method integer getTotalPageNumber() Obtain Total pages
 * @method void setTotalPageNumber(integer $TotalPageNumber) Set Total pages
 */
class ListEntityPermissionsRsp extends AbstractModel
{
    /**
     * @var array List of granted permissions.
     */
    public $Items;

    /**
     * @var integer Current page
     */
    public $PageNumber;

    /**
     * @var integer Entries Per Page
     */
    public $PageSize;

    /**
     * @var integer Total number of entries.
     */
    public $TotalCount;

    /**
     * @var integer Total pages
     */
    public $TotalPageNumber;

    /**
     * @param array $Items List of granted permissions.
     * @param integer $PageNumber Current page
     * @param integer $PageSize Entries Per Page
     * @param integer $TotalCount Total number of entries.
     * @param integer $TotalPageNumber Total pages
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
                $obj = new PermissionGrant();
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
