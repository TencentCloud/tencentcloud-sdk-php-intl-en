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
 * Input parameters for modifying tag values
 *
 * @method integer getTagValueId() Obtain Tag value ID (required). 0 indicates a new tag value. Source: TagValueId in Items[].TagValues[] returned by ListTags.
 * @method void setTagValueId(integer $TagValueId) Set Tag value ID (required). 0 indicates a new tag value. Source: TagValueId in Items[].TagValues[] returned by ListTags.
 * @method string getTagValue() Obtain Tag value content (optional; if not passed, the original value is retained).
 * @method void setTagValue(string $TagValue) Set Tag value content (optional; if not passed, the original value is retained).
 * @method integer getWeight() Obtain Tag value weight (optional; if not passed, the original value is retained).
 * @method void setWeight(integer $Weight) Set Tag value weight (optional; if not passed, the original value is retained).
 * @method boolean getDeleteFlag() Obtain Deletion flag: true - Deletes the tag value, false - Retains it.
 * @method void setDeleteFlag(boolean $DeleteFlag) Set Deletion flag: true - Deletes the tag value, false - Retains it.
 */
class UpdateTagValueInfo extends AbstractModel
{
    /**
     * @var integer Tag value ID (required). 0 indicates a new tag value. Source: TagValueId in Items[].TagValues[] returned by ListTags.
     */
    public $TagValueId;

    /**
     * @var string Tag value content (optional; if not passed, the original value is retained).
     */
    public $TagValue;

    /**
     * @var integer Tag value weight (optional; if not passed, the original value is retained).
     */
    public $Weight;

    /**
     * @var boolean Deletion flag: true - Deletes the tag value, false - Retains it.
     */
    public $DeleteFlag;

    /**
     * @param integer $TagValueId Tag value ID (required). 0 indicates a new tag value. Source: TagValueId in Items[].TagValues[] returned by ListTags.
     * @param string $TagValue Tag value content (optional; if not passed, the original value is retained).
     * @param integer $Weight Tag value weight (optional; if not passed, the original value is retained).
     * @param boolean $DeleteFlag Deletion flag: true - Deletes the tag value, false - Retains it.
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

        if (array_key_exists("Weight",$param) and $param["Weight"] !== null) {
            $this->Weight = $param["Weight"];
        }

        if (array_key_exists("DeleteFlag",$param) and $param["DeleteFlag"] !== null) {
            $this->DeleteFlag = $param["DeleteFlag"];
        }
    }
}
