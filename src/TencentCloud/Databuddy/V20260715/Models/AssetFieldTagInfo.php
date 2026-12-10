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
 * Field-level tag item.
 *
 * @method integer getTagId() Obtain Tag ID. Special value: -1 indicates clearing the tag, and the server clears all field tags under this FieldName.
 * @method void setTagId(integer $TagId) Set Tag ID. Special value: -1 indicates clearing the tag, and the server clears all field tags under this FieldName.
 * @method string getTagName() Obtain Tag name.
 * @method void setTagName(string $TagName) Set Tag name.
 * @method integer getType() Obtain Tag type. Valid values: 1-governance tag, 2-custom tag, 3-attribute tag, 4-desensitization tag.
 * @method void setType(integer $Type) Set Tag type. Valid values: 1-governance tag, 2-custom tag, 3-attribute tag, 4-desensitization tag.
 * @method string getFieldName() Obtain Field name.
 * @method void setFieldName(string $FieldName) Set Field name.
 * @method string getFieldType() Obtain Field type, such as string and int.
 * @method void setFieldType(string $FieldType) Set Field type, such as string and int.
 * @method integer getTagValueId() Obtain Tag value ID. For attribute tags, it can be 0.
 * @method void setTagValueId(integer $TagValueId) Set Tag value ID. For attribute tags, it can be 0.
 * @method string getTagValue() Obtain Tag value. Required for non-desensitization tags.
 * @method void setTagValue(string $TagValue) Set Tag value. Required for non-desensitization tags.
 */
class AssetFieldTagInfo extends AbstractModel
{
    /**
     * @var integer Tag ID. Special value: -1 indicates clearing the tag, and the server clears all field tags under this FieldName.
     */
    public $TagId;

    /**
     * @var string Tag name.
     */
    public $TagName;

    /**
     * @var integer Tag type. Valid values: 1-governance tag, 2-custom tag, 3-attribute tag, 4-desensitization tag.
     */
    public $Type;

    /**
     * @var string Field name.
     */
    public $FieldName;

    /**
     * @var string Field type, such as string and int.
     */
    public $FieldType;

    /**
     * @var integer Tag value ID. For attribute tags, it can be 0.
     */
    public $TagValueId;

    /**
     * @var string Tag value. Required for non-desensitization tags.
     */
    public $TagValue;

    /**
     * @param integer $TagId Tag ID. Special value: -1 indicates clearing the tag, and the server clears all field tags under this FieldName.
     * @param string $TagName Tag name.
     * @param integer $Type Tag type. Valid values: 1-governance tag, 2-custom tag, 3-attribute tag, 4-desensitization tag.
     * @param string $FieldName Field name.
     * @param string $FieldType Field type, such as string and int.
     * @param integer $TagValueId Tag value ID. For attribute tags, it can be 0.
     * @param string $TagValue Tag value. Required for non-desensitization tags.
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

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("FieldName",$param) and $param["FieldName"] !== null) {
            $this->FieldName = $param["FieldName"];
        }

        if (array_key_exists("FieldType",$param) and $param["FieldType"] !== null) {
            $this->FieldType = $param["FieldType"];
        }

        if (array_key_exists("TagValueId",$param) and $param["TagValueId"] !== null) {
            $this->TagValueId = $param["TagValueId"];
        }

        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }
    }
}
