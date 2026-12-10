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
 * Response to obtaining the list of data directory names.
 *
 * @method array getItems() Obtain List of data directory names.
 * @method void setItems(array $Items) Set List of data directory names.
 * @method string getNextPageToken() Obtain Pagination token for the next page (Base64-encoded, containing offset, snapshotId, and other information).
 * @method void setNextPageToken(string $NextPageToken) Set Pagination token for the next page (Base64-encoded, containing offset, snapshotId, and other information).
 */
class ListCatalogNamesRsp extends AbstractModel
{
    /**
     * @var array List of data directory names.
     */
    public $Items;

    /**
     * @var string Pagination token for the next page (Base64-encoded, containing offset, snapshotId, and other information).
     */
    public $NextPageToken;

    /**
     * @param array $Items List of data directory names.
     * @param string $NextPageToken Pagination token for the next page (Base64-encoded, containing offset, snapshotId, and other information).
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
                $obj = new NameIdentifier();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }

        if (array_key_exists("NextPageToken",$param) and $param["NextPageToken"] !== null) {
            $this->NextPageToken = $param["NextPageToken"];
        }
    }
}
