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
 * Response for obtaining the data catalog list
 *
 * @method array getItems() Obtain Data catalog list
 * @method void setItems(array $Items) Set Data catalog list
 * @method string getNextPageToken() Obtain Pagination token for the next page
 * @method void setNextPageToken(string $NextPageToken) Set Pagination token for the next page
 */
class ListCatalogsRsp extends AbstractModel
{
    /**
     * @var array Data catalog list
     */
    public $Items;

    /**
     * @var string Pagination token for the next page
     */
    public $NextPageToken;

    /**
     * @param array $Items Data catalog list
     * @param string $NextPageToken Pagination token for the next page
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
                $obj = new Catalog();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }

        if (array_key_exists("NextPageToken",$param) and $param["NextPageToken"] !== null) {
            $this->NextPageToken = $param["NextPageToken"];
        }
    }
}
