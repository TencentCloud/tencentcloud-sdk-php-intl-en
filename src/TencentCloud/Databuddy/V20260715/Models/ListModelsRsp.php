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
 * Model list response.
 *
 * @method array getItems() Obtain This API is used to obtain the model list.
 * @method void setItems(array $Items) Set This API is used to obtain the model list.
 * @method string getTotalCount() Obtain Total number.
 * @method void setTotalCount(string $TotalCount) Set Total number.
 * @method string getNextPageToken() Obtain Pagination token.
 * @method void setNextPageToken(string $NextPageToken) Set Pagination token.
 */
class ListModelsRsp extends AbstractModel
{
    /**
     * @var array This API is used to obtain the model list.
     */
    public $Items;

    /**
     * @var string Total number.
     */
    public $TotalCount;

    /**
     * @var string Pagination token.
     */
    public $NextPageToken;

    /**
     * @param array $Items This API is used to obtain the model list.
     * @param string $TotalCount Total number.
     * @param string $NextPageToken Pagination token.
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
                $obj = new ModelInfo();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("NextPageToken",$param) and $param["NextPageToken"] !== null) {
            $this->NextPageToken = $param["NextPageToken"];
        }
    }
}
