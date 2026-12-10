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
 * Delete tag response
 *
 * @method string getMessage() Obtain Response message
 * @method void setMessage(string $Message) Set Response message
 * @method array getTagIds() Obtain List of tag IDs that are physically deleted successfully (governance tags converted to custom tags are not included in this list)
 * @method void setTagIds(array $TagIds) Set List of tag IDs that are physically deleted successfully (governance tags converted to custom tags are not included in this list)
 */
class DeleteTagsRsp extends AbstractModel
{
    /**
     * @var string Response message
     */
    public $Message;

    /**
     * @var array List of tag IDs that are physically deleted successfully (governance tags converted to custom tags are not included in this list)
     */
    public $TagIds;

    /**
     * @param string $Message Response message
     * @param array $TagIds List of tag IDs that are physically deleted successfully (governance tags converted to custom tags are not included in this list)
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
    }
}
