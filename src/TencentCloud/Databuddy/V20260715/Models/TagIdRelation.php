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
 * Single result of tag creation (Tags[] element returned by CreateTags)
 *
 * @method string getTagId() Obtain ID of the created tag
 * @method void setTagId(string $TagId) Set ID of the created tag
 * @method array getTagValueIds() Obtain List of IDs of tag values created under this tag
 * @method void setTagValueIds(array $TagValueIds) Set List of IDs of tag values created under this tag
 */
class TagIdRelation extends AbstractModel
{
    /**
     * @var string ID of the created tag
     */
    public $TagId;

    /**
     * @var array List of IDs of tag values created under this tag
     */
    public $TagValueIds;

    /**
     * @param string $TagId ID of the created tag
     * @param array $TagValueIds List of IDs of tag values created under this tag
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
        if (array_key_exists("TagId",$param) and $param["TagId"] !== null) {
            $this->TagId = $param["TagId"];
        }

        if (array_key_exists("TagValueIds",$param) and $param["TagValueIds"] !== null) {
            $this->TagValueIds = $param["TagValueIds"];
        }
    }
}
