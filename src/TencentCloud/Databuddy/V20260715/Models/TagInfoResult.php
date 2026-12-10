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
 * Tag information result in GetTags output parameters.
 *
 * @method string getTagId() Obtain Tag ID; Corresponds to Items[].TagId returned by ListTags.
 * @method void setTagId(string $TagId) Set Tag ID; Corresponds to Items[].TagId returned by ListTags.
 * @method string getTagName() Obtain Tag name; Corresponds to Items[].TagName returned by ListTags.
 * @method void setTagName(string $TagName) Set Tag name; Corresponds to Items[].TagName returned by ListTags.
 * @method array getTagValues() Obtain List of tag value results under this tag; If TagValueIds is passed in the request, only the corresponding values are returned. If not, an empty list is returned.
 * @method void setTagValues(array $TagValues) Set List of tag value results under this tag; If TagValueIds is passed in the request, only the corresponding values are returned. If not, an empty list is returned.
 */
class TagInfoResult extends AbstractModel
{
    /**
     * @var string Tag ID; Corresponds to Items[].TagId returned by ListTags.
     */
    public $TagId;

    /**
     * @var string Tag name; Corresponds to Items[].TagName returned by ListTags.
     */
    public $TagName;

    /**
     * @var array List of tag value results under this tag; If TagValueIds is passed in the request, only the corresponding values are returned. If not, an empty list is returned.
     */
    public $TagValues;

    /**
     * @param string $TagId Tag ID; Corresponds to Items[].TagId returned by ListTags.
     * @param string $TagName Tag name; Corresponds to Items[].TagName returned by ListTags.
     * @param array $TagValues List of tag value results under this tag; If TagValueIds is passed in the request, only the corresponding values are returned. If not, an empty list is returned.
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

        if (array_key_exists("TagName",$param) and $param["TagName"] !== null) {
            $this->TagName = $param["TagName"];
        }

        if (array_key_exists("TagValues",$param) and $param["TagValues"] !== null) {
            $this->TagValues = [];
            foreach ($param["TagValues"] as $key => $value){
                $obj = new TagValueResultItem();
                $obj->deserialize($value);
                array_push($this->TagValues, $obj);
            }
        }
    }
}
