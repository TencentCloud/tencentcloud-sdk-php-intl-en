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
 * Response to batch query of tag names and values
 *
 * @method string getMessage() Obtain Response message
 * @method void setMessage(string $Message) Set Response message
 * @method array getItems() Obtain List of tag information results, corresponding to the order of the request parameter QueryItems.
 * @method void setItems(array $Items) Set List of tag information results, corresponding to the order of the request parameter QueryItems.
 */
class GetTagsRsp extends AbstractModel
{
    /**
     * @var string Response message
     */
    public $Message;

    /**
     * @var array List of tag information results, corresponding to the order of the request parameter QueryItems.
     */
    public $Items;

    /**
     * @param string $Message Response message
     * @param array $Items List of tag information results, corresponding to the order of the request parameter QueryItems.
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
                $obj = new TagInfoResult();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }
    }
}
