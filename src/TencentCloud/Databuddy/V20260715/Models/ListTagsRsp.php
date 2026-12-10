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
 * Response to querying the tag list.
 *
 * @method string getMessage() Obtain Response message.
 * @method void setMessage(string $Message) Set Response message.
 * @method array getItems() Obtain Tag list.
 * @method void setItems(array $Items) Set Tag list.
 * @method integer getTotalCount() Obtain Total number of data entries that meet the query criteria.
 * @method void setTotalCount(integer $TotalCount) Set Total number of data entries that meet the query criteria.
 * @method integer getPageNumber() Obtain Number of data pages in the current request.
 * @method void setPageNumber(integer $PageNumber) Set Number of data pages in the current request.
 * @method integer getPageSize() Obtain Number of data entries per page in the current request.
 * @method void setPageSize(integer $PageSize) Set Number of data entries per page in the current request.
 * @method integer getTotalPageNumber() Obtain Total number of data pages that meet the query criteria.
 * @method void setTotalPageNumber(integer $TotalPageNumber) Set Total number of data pages that meet the query criteria.
 */
class ListTagsRsp extends AbstractModel
{
    /**
     * @var string Response message.
     */
    public $Message;

    /**
     * @var array Tag list.
     */
    public $Items;

    /**
     * @var integer Total number of data entries that meet the query criteria.
     */
    public $TotalCount;

    /**
     * @var integer Number of data pages in the current request.
     */
    public $PageNumber;

    /**
     * @var integer Number of data entries per page in the current request.
     */
    public $PageSize;

    /**
     * @var integer Total number of data pages that meet the query criteria.
     */
    public $TotalPageNumber;

    /**
     * @param string $Message Response message.
     * @param array $Items Tag list.
     * @param integer $TotalCount Total number of data entries that meet the query criteria.
     * @param integer $PageNumber Number of data pages in the current request.
     * @param integer $PageSize Number of data entries per page in the current request.
     * @param integer $TotalPageNumber Total number of data pages that meet the query criteria.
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
        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new TagItem();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("TotalPageNumber",$param) and $param["TotalPageNumber"] !== null) {
            $this->TotalPageNumber = $param["TotalPageNumber"];
        }
    }
}
