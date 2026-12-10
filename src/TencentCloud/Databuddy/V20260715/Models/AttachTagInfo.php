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
 * Asset-level tag item (an element in the Tags list of the BatchAttachAssetTag API)
 *
 * @method integer getTagId() Obtain <p>Tag ID (required). Source: Items[].TagId returned by ListTags. When Type=2 (custom tag) and CreateCustomTag=true, you can pass 0, and the server will automatically create a tag based on TagName.</p>
 * @method void setTagId(integer $TagId) Set <p>Tag ID (required). Source: Items[].TagId returned by ListTags. When Type=2 (custom tag) and CreateCustomTag=true, you can pass 0, and the server will automatically create a tag based on TagName.</p>
 * @method string getTagName() Obtain <p>Tag name. Required when Type=2 and CreateCustomTag=true. The server will find or create a tag by this name. For other types, this parameter is optional and is used only for logging/display.</p>
 * @method void setTagName(string $TagName) Set <p>Tag name. Required when Type=2 and CreateCustomTag=true. The server will find or create a tag by this name. For other types, this parameter is optional and is used only for logging/display.</p>
 * @method integer getTagValueId() Obtain <p>Tag value ID. Source: Items[].TagValues[].TagValueId returned by ListTags. For Type=1, it must already exist. For Type=2, you can pass 0 (a tag value is automatically created based on TagValue, and only one is created at a time). For Type=3, it can be 0. For Type=4, pass 0.</p>
 * @method void setTagValueId(integer $TagValueId) Set <p>Tag value ID. Source: Items[].TagValues[].TagValueId returned by ListTags. For Type=1, it must already exist. For Type=2, you can pass 0 (a tag value is automatically created based on TagValue, and only one is created at a time). For Type=3, it can be 0. For Type=4, pass 0.</p>
 * @method string getTagValue() Obtain <p>Tag value content. For Type=1, it must already exist. For Type=2, if it is not empty, the corresponding tag value is automatically created. For Type=3, it can be empty. For Type=4, leave it empty.</p>
 * @method void setTagValue(string $TagValue) Set <p>Tag value content. For Type=1, it must already exist. For Type=2, if it is not empty, the corresponding tag value is automatically created. For Type=3, it can be empty. For Type=4, leave it empty.</p>
 * @method integer getType() Obtain <p>Tag type (required). Valid values: 1 - Governance tag (both the tag and tag value must already exist), 2 - Custom tag (automatically created when CreateCustomTag=true), 3 - Attribute tag (only the tag is verified to exist), 4 - Masking tag (only the tag is verified to exist, with no tag value).</p>
 * @method void setType(integer $Type) Set <p>Tag type (required). Valid values: 1 - Governance tag (both the tag and tag value must already exist), 2 - Custom tag (automatically created when CreateCustomTag=true), 3 - Attribute tag (only the tag is verified to exist), 4 - Masking tag (only the tag is verified to exist, with no tag value).</p>
 * @method boolean getCreateCustomTag() Obtain <p>Whether to automatically create a custom tag (only valid when Type=2). true: If TagName does not exist, it is automatically created; if TagValue is not empty, the tag value is automatically created. false: No automatic creation is performed, and TagId must already exist.</p>
 * @method void setCreateCustomTag(boolean $CreateCustomTag) Set <p>Whether to automatically create a custom tag (only valid when Type=2). true: If TagName does not exist, it is automatically created; if TagValue is not empty, the tag value is automatically created. false: No automatic creation is performed, and TagId must already exist.</p>
 */
class AttachTagInfo extends AbstractModel
{
    /**
     * @var integer <p>Tag ID (required). Source: Items[].TagId returned by ListTags. When Type=2 (custom tag) and CreateCustomTag=true, you can pass 0, and the server will automatically create a tag based on TagName.</p>
     */
    public $TagId;

    /**
     * @var string <p>Tag name. Required when Type=2 and CreateCustomTag=true. The server will find or create a tag by this name. For other types, this parameter is optional and is used only for logging/display.</p>
     */
    public $TagName;

    /**
     * @var integer <p>Tag value ID. Source: Items[].TagValues[].TagValueId returned by ListTags. For Type=1, it must already exist. For Type=2, you can pass 0 (a tag value is automatically created based on TagValue, and only one is created at a time). For Type=3, it can be 0. For Type=4, pass 0.</p>
     */
    public $TagValueId;

    /**
     * @var string <p>Tag value content. For Type=1, it must already exist. For Type=2, if it is not empty, the corresponding tag value is automatically created. For Type=3, it can be empty. For Type=4, leave it empty.</p>
     */
    public $TagValue;

    /**
     * @var integer <p>Tag type (required). Valid values: 1 - Governance tag (both the tag and tag value must already exist), 2 - Custom tag (automatically created when CreateCustomTag=true), 3 - Attribute tag (only the tag is verified to exist), 4 - Masking tag (only the tag is verified to exist, with no tag value).</p>
     */
    public $Type;

    /**
     * @var boolean <p>Whether to automatically create a custom tag (only valid when Type=2). true: If TagName does not exist, it is automatically created; if TagValue is not empty, the tag value is automatically created. false: No automatic creation is performed, and TagId must already exist.</p>
     */
    public $CreateCustomTag;

    /**
     * @param integer $TagId <p>Tag ID (required). Source: Items[].TagId returned by ListTags. When Type=2 (custom tag) and CreateCustomTag=true, you can pass 0, and the server will automatically create a tag based on TagName.</p>
     * @param string $TagName <p>Tag name. Required when Type=2 and CreateCustomTag=true. The server will find or create a tag by this name. For other types, this parameter is optional and is used only for logging/display.</p>
     * @param integer $TagValueId <p>Tag value ID. Source: Items[].TagValues[].TagValueId returned by ListTags. For Type=1, it must already exist. For Type=2, you can pass 0 (a tag value is automatically created based on TagValue, and only one is created at a time). For Type=3, it can be 0. For Type=4, pass 0.</p>
     * @param string $TagValue <p>Tag value content. For Type=1, it must already exist. For Type=2, if it is not empty, the corresponding tag value is automatically created. For Type=3, it can be empty. For Type=4, leave it empty.</p>
     * @param integer $Type <p>Tag type (required). Valid values: 1 - Governance tag (both the tag and tag value must already exist), 2 - Custom tag (automatically created when CreateCustomTag=true), 3 - Attribute tag (only the tag is verified to exist), 4 - Masking tag (only the tag is verified to exist, with no tag value).</p>
     * @param boolean $CreateCustomTag <p>Whether to automatically create a custom tag (only valid when Type=2). true: If TagName does not exist, it is automatically created; if TagValue is not empty, the tag value is automatically created. false: No automatic creation is performed, and TagId must already exist.</p>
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

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("CreateCustomTag",$param) and $param["CreateCustomTag"] !== null) {
            $this->CreateCustomTag = $param["CreateCustomTag"];
        }
    }
}
