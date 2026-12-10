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
 * Tag value result item in GetTags output parameters
 *
 * @method string getTagValueId() Obtain Tag value ID, corresponding to Items[].TagValues[].TagValueId returned by ListTags.
 * @method void setTagValueId(string $TagValueId) Set Tag value ID, corresponding to Items[].TagValues[].TagValueId returned by ListTags.
 * @method string getTagValue() Obtain Tag value content, corresponding to Items[].TagValues[].TagValue returned by ListTags.
 * @method void setTagValue(string $TagValue) Set Tag value content, corresponding to Items[].TagValues[].TagValue returned by ListTags.
 */
class TagValueResultItem extends AbstractModel
{
    /**
     * @var string Tag value ID, corresponding to Items[].TagValues[].TagValueId returned by ListTags.
     */
    public $TagValueId;

    /**
     * @var string Tag value content, corresponding to Items[].TagValues[].TagValue returned by ListTags.
     */
    public $TagValue;

    /**
     * @param string $TagValueId Tag value ID, corresponding to Items[].TagValues[].TagValueId returned by ListTags.
     * @param string $TagValue Tag value content, corresponding to Items[].TagValues[].TagValue returned by ListTags.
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
        if (array_key_exists("TagValueId",$param) and $param["TagValueId"] !== null) {
            $this->TagValueId = $param["TagValueId"];
        }

        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }
    }
}
