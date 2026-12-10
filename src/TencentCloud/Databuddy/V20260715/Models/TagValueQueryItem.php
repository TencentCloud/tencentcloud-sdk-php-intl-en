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
 * Query item for tags and values. Element of the QueryItems list in the GetTags API (input parameter only).
 *
 * @method string getTagId() Obtain Tag ID (required). Source: Items[].TagId returned by ListTags.
 * @method void setTagId(string $TagId) Set Tag ID (required). Source: Items[].TagId returned by ListTags.
 * @method array getTagValueIds() Obtain List of tag value IDs to query under this tag (optional. If not passed, an empty list of TagValues is returned). Source: Items[].TagValues[].TagValueId returned by ListTags.
 * @method void setTagValueIds(array $TagValueIds) Set List of tag value IDs to query under this tag (optional. If not passed, an empty list of TagValues is returned). Source: Items[].TagValues[].TagValueId returned by ListTags.
 */
class TagValueQueryItem extends AbstractModel
{
    /**
     * @var string Tag ID (required). Source: Items[].TagId returned by ListTags.
     */
    public $TagId;

    /**
     * @var array List of tag value IDs to query under this tag (optional. If not passed, an empty list of TagValues is returned). Source: Items[].TagValues[].TagValueId returned by ListTags.
     */
    public $TagValueIds;

    /**
     * @param string $TagId Tag ID (required). Source: Items[].TagId returned by ListTags.
     * @param array $TagValueIds List of tag value IDs to query under this tag (optional. If not passed, an empty list of TagValues is returned). Source: Items[].TagValues[].TagValueId returned by ListTags.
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
