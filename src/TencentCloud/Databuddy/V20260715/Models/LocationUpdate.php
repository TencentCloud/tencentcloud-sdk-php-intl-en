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
 * Operation unit for updating a location. The operation type is specified by UpdateType.
 *
 * @method string getUpdateType() Obtain Update type. Valid values: modify_location_name, modify_location_comment, and modify_location_properties.
 * @method void setUpdateType(string $UpdateType) Set Update type. Valid values: modify_location_name, modify_location_comment, and modify_location_properties.
 * @method string getNewComment() Obtain New note. This parameter is optional and is used when UpdateType is modify_location_comment.
 * @method void setNewComment(string $NewComment) Set New note. This parameter is optional and is used when UpdateType is modify_location_comment.
 * @method array getSetProperties() Obtain List of property key-value pairs to add or modify. This parameter is optional and is used when UpdateType is modify_location_properties.
 * @method void setSetProperties(array $SetProperties) Set List of property key-value pairs to add or modify. This parameter is optional and is used when UpdateType is modify_location_properties.
 * @method array getRemoveProperties() Obtain List of property keys to remove. This parameter is optional and is used when UpdateType is modify_location_properties.
 * @method void setRemoveProperties(array $RemoveProperties) Set List of property keys to remove. This parameter is optional and is used when UpdateType is modify_location_properties.
 * @method string getNewName() Obtain New name. This parameter is optional and is used when UpdateType is modify_location_name.
 * @method void setNewName(string $NewName) Set New name. This parameter is optional and is used when UpdateType is modify_location_name.
 */
class LocationUpdate extends AbstractModel
{
    /**
     * @var string Update type. Valid values: modify_location_name, modify_location_comment, and modify_location_properties.
     */
    public $UpdateType;

    /**
     * @var string New note. This parameter is optional and is used when UpdateType is modify_location_comment.
     */
    public $NewComment;

    /**
     * @var array List of property key-value pairs to add or modify. This parameter is optional and is used when UpdateType is modify_location_properties.
     */
    public $SetProperties;

    /**
     * @var array List of property keys to remove. This parameter is optional and is used when UpdateType is modify_location_properties.
     */
    public $RemoveProperties;

    /**
     * @var string New name. This parameter is optional and is used when UpdateType is modify_location_name.
     */
    public $NewName;

    /**
     * @param string $UpdateType Update type. Valid values: modify_location_name, modify_location_comment, and modify_location_properties.
     * @param string $NewComment New note. This parameter is optional and is used when UpdateType is modify_location_comment.
     * @param array $SetProperties List of property key-value pairs to add or modify. This parameter is optional and is used when UpdateType is modify_location_properties.
     * @param array $RemoveProperties List of property keys to remove. This parameter is optional and is used when UpdateType is modify_location_properties.
     * @param string $NewName New name. This parameter is optional and is used when UpdateType is modify_location_name.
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
        if (array_key_exists("UpdateType",$param) and $param["UpdateType"] !== null) {
            $this->UpdateType = $param["UpdateType"];
        }

        if (array_key_exists("NewComment",$param) and $param["NewComment"] !== null) {
            $this->NewComment = $param["NewComment"];
        }

        if (array_key_exists("SetProperties",$param) and $param["SetProperties"] !== null) {
            $this->SetProperties = [];
            foreach ($param["SetProperties"] as $key => $value){
                $obj = new KVPair();
                $obj->deserialize($value);
                array_push($this->SetProperties, $obj);
            }
        }

        if (array_key_exists("RemoveProperties",$param) and $param["RemoveProperties"] !== null) {
            $this->RemoveProperties = $param["RemoveProperties"];
        }

        if (array_key_exists("NewName",$param) and $param["NewName"] !== null) {
            $this->NewName = $param["NewName"];
        }
    }
}
