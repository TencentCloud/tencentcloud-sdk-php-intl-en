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
 * Asset-level tag information.
 *
 * @method string getTagId() Obtain Tag ID.
 * @method void setTagId(string $TagId) Set Tag ID.
 * @method string getTagName() Obtain Tag name.
 * @method void setTagName(string $TagName) Set Tag name.
 * @method string getTagValueId() Obtain Tag value ID. It can be 0 for attribute tags. This parameter is optional when TagType=4.
 * @method void setTagValueId(string $TagValueId) Set Tag value ID. It can be 0 for attribute tags. This parameter is optional when TagType=4.
 * @method string getTagValue() Obtain Tag value. This parameter is optional when TagType=4.
 * @method void setTagValue(string $TagValue) Set Tag value. This parameter is optional when TagType=4.
 * @method boolean getIsDeleted() Obtain Indicates whether the tag has been deleted (true = deleted, and the frontend can display it in gray based on this).
 * @method void setIsDeleted(boolean $IsDeleted) Set Indicates whether the tag has been deleted (true = deleted, and the frontend can display it in gray based on this).
 * @method integer getType() Obtain Tag type. Valid values: 1-governance tag, 2-custom tag, 3-attribute tag, 4-desensitization tag.
 * @method void setType(integer $Type) Set Tag type. Valid values: 1-governance tag, 2-custom tag, 3-attribute tag, 4-desensitization tag.
 */
class AssetTagInfo extends AbstractModel
{
    /**
     * @var string Tag ID.
     */
    public $TagId;

    /**
     * @var string Tag name.
     */
    public $TagName;

    /**
     * @var string Tag value ID. It can be 0 for attribute tags. This parameter is optional when TagType=4.
     */
    public $TagValueId;

    /**
     * @var string Tag value. This parameter is optional when TagType=4.
     */
    public $TagValue;

    /**
     * @var boolean Indicates whether the tag has been deleted (true = deleted, and the frontend can display it in gray based on this).
     */
    public $IsDeleted;

    /**
     * @var integer Tag type. Valid values: 1-governance tag, 2-custom tag, 3-attribute tag, 4-desensitization tag.
     */
    public $Type;

    /**
     * @param string $TagId Tag ID.
     * @param string $TagName Tag name.
     * @param string $TagValueId Tag value ID. It can be 0 for attribute tags. This parameter is optional when TagType=4.
     * @param string $TagValue Tag value. This parameter is optional when TagType=4.
     * @param boolean $IsDeleted Indicates whether the tag has been deleted (true = deleted, and the frontend can display it in gray based on this).
     * @param integer $Type Tag type. Valid values: 1-governance tag, 2-custom tag, 3-attribute tag, 4-desensitization tag.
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

        if (array_key_exists("TagValueId",$param) and $param["TagValueId"] !== null) {
            $this->TagValueId = $param["TagValueId"];
        }

        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }

        if (array_key_exists("IsDeleted",$param) and $param["IsDeleted"] !== null) {
            $this->IsDeleted = $param["IsDeleted"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
