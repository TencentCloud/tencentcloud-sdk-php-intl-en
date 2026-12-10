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
 * CreateTag response
 *
 * @method string getMessage() Obtain Response message
 * @method void setMessage(string $Message) Set Response message
 * @method array getTagIds() Obtain List of IDs of successfully created tags
 * @method void setTagIds(array $TagIds) Set List of IDs of successfully created tags
 * @method array getTags() Obtain List of associations between tags and tag values
 * @method void setTags(array $Tags) Set List of associations between tags and tag values
 * @method array getItems() Obtain Creation result of each tag (in the same order as the requested Tags[])
 * @method void setItems(array $Items) Set Creation result of each tag (in the same order as the requested Tags[])
 */
class CreateTagsRsp extends AbstractModel
{
    /**
     * @var string Response message
     */
    public $Message;

    /**
     * @var array List of IDs of successfully created tags
     */
    public $TagIds;

    /**
     * @var array List of associations between tags and tag values
     */
    public $Tags;

    /**
     * @var array Creation result of each tag (in the same order as the requested Tags[])
     */
    public $Items;

    /**
     * @param string $Message Response message
     * @param array $TagIds List of IDs of successfully created tags
     * @param array $Tags List of associations between tags and tag values
     * @param array $Items Creation result of each tag (in the same order as the requested Tags[])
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

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagIdRelation();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new CreateTagResultItem();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }
    }
}
