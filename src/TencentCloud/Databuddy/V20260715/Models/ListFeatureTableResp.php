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
 * ListFeatureTableResp response parameters structure.
 *
 * @method string getTotalCount() Obtain Total number.
 * @method void setTotalCount(string $TotalCount) Set Total number.
 * @method array getItems() Obtain List of returned results.
 * @method void setItems(array $Items) Set List of returned results.
 * @method string getNextPageToken() Obtain token for the next page. If it is empty, there is no more data.
 * @method void setNextPageToken(string $NextPageToken) Set token for the next page. If it is empty, there is no more data.
 */
class ListFeatureTableResp extends AbstractModel
{
    /**
     * @var string Total number.
     */
    public $TotalCount;

    /**
     * @var array List of returned results.
     */
    public $Items;

    /**
     * @var string token for the next page. If it is empty, there is no more data.
     */
    public $NextPageToken;

    /**
     * @param string $TotalCount Total number.
     * @param array $Items List of returned results.
     * @param string $NextPageToken token for the next page. If it is empty, there is no more data.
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
        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new FeatureTable();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }

        if (array_key_exists("NextPageToken",$param) and $param["NextPageToken"] !== null) {
            $this->NextPageToken = $param["NextPageToken"];
        }
    }
}
