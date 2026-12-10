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
 * Dictionary dimension information associated with the field. Only dimension associations of the DICT (dictionary dimension) type are returned.
 *
 * @method string getDictCodeId() Obtain Associated standard dictionary code ID.
 * @method void setDictCodeId(string $DictCodeId) Set Associated standard dictionary code ID.
 * @method array getDictItems() Obtain List of dictionary items (key-value mapping).
 * @method void setDictItems(array $DictItems) Set List of dictionary items (key-value mapping).
 */
class DictDimensionInfo extends AbstractModel
{
    /**
     * @var string Associated standard dictionary code ID.
     */
    public $DictCodeId;

    /**
     * @var array List of dictionary items (key-value mapping).
     */
    public $DictItems;

    /**
     * @param string $DictCodeId Associated standard dictionary code ID.
     * @param array $DictItems List of dictionary items (key-value mapping).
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
        if (array_key_exists("DictCodeId",$param) and $param["DictCodeId"] !== null) {
            $this->DictCodeId = $param["DictCodeId"];
        }

        if (array_key_exists("DictItems",$param) and $param["DictItems"] !== null) {
            $this->DictItems = [];
            foreach ($param["DictItems"] as $key => $value){
                $obj = new DictItem();
                $obj->deserialize($value);
                array_push($this->DictItems, $obj);
            }
        }
    }
}
