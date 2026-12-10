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
 * Tag value entry in the ListTags response parameters.
 *
 * @method string getTagValueId() Obtain Primary key ID of the tag value.
 * @method void setTagValueId(string $TagValueId) Set Primary key ID of the tag value.
 * @method string getTagId() Obtain ID of the tag to which it belongs.
 * @method void setTagId(string $TagId) Set ID of the tag to which it belongs.
 * @method string getTagValue() Obtain Tag value content.
 * @method void setTagValue(string $TagValue) Set Tag value content.
 * @method integer getWeight() Obtain Tag value weight, a positive integer. A smaller value indicates a higher ranking. Default value: 1.
 * @method void setWeight(integer $Weight) Set Tag value weight, a positive integer. A smaller value indicates a higher ranking. Default value: 1.
 * @method string getCreateUserUin() Obtain UIN of the Tencent Cloud sub-account that created the tag value.
 * @method void setCreateUserUin(string $CreateUserUin) Set UIN of the Tencent Cloud sub-account that created the tag value.
 * @method string getUpdateUserUin() Obtain UIN of the Tencent Cloud sub-account that last modified the tag value.
 * @method void setUpdateUserUin(string $UpdateUserUin) Set UIN of the Tencent Cloud sub-account that last modified the tag value.
 * @method string getCreateTime() Obtain Creation time (a millisecond timestamp).
 * @method void setCreateTime(string $CreateTime) Set Creation time (a millisecond timestamp).
 * @method string getModifyTime() Obtain Update time (a millisecond timestamp).
 * @method void setModifyTime(string $ModifyTime) Set Update time (a millisecond timestamp).
 */
class TagValueItem extends AbstractModel
{
    /**
     * @var string Primary key ID of the tag value.
     */
    public $TagValueId;

    /**
     * @var string ID of the tag to which it belongs.
     */
    public $TagId;

    /**
     * @var string Tag value content.
     */
    public $TagValue;

    /**
     * @var integer Tag value weight, a positive integer. A smaller value indicates a higher ranking. Default value: 1.
     */
    public $Weight;

    /**
     * @var string UIN of the Tencent Cloud sub-account that created the tag value.
     */
    public $CreateUserUin;

    /**
     * @var string UIN of the Tencent Cloud sub-account that last modified the tag value.
     */
    public $UpdateUserUin;

    /**
     * @var string Creation time (a millisecond timestamp).
     */
    public $CreateTime;

    /**
     * @var string Update time (a millisecond timestamp).
     */
    public $ModifyTime;

    /**
     * @param string $TagValueId Primary key ID of the tag value.
     * @param string $TagId ID of the tag to which it belongs.
     * @param string $TagValue Tag value content.
     * @param integer $Weight Tag value weight, a positive integer. A smaller value indicates a higher ranking. Default value: 1.
     * @param string $CreateUserUin UIN of the Tencent Cloud sub-account that created the tag value.
     * @param string $UpdateUserUin UIN of the Tencent Cloud sub-account that last modified the tag value.
     * @param string $CreateTime Creation time (a millisecond timestamp).
     * @param string $ModifyTime Update time (a millisecond timestamp).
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

        if (array_key_exists("TagId",$param) and $param["TagId"] !== null) {
            $this->TagId = $param["TagId"];
        }

        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }

        if (array_key_exists("Weight",$param) and $param["Weight"] !== null) {
            $this->Weight = $param["Weight"];
        }

        if (array_key_exists("CreateUserUin",$param) and $param["CreateUserUin"] !== null) {
            $this->CreateUserUin = $param["CreateUserUin"];
        }

        if (array_key_exists("UpdateUserUin",$param) and $param["UpdateUserUin"] !== null) {
            $this->UpdateUserUin = $param["UpdateUserUin"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }
    }
}
