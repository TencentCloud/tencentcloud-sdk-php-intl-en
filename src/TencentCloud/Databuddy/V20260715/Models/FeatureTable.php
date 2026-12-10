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
 * Feature table definition
 *
 * @method string getName() Obtain Table name
 * @method void setName(string $Name) Set Table name
 * @method string getFullName() Obtain Full name.
 * @method void setFullName(string $FullName) Set Full name.
 * @method string getComment() Obtain Asset description.
 * @method void setComment(string $Comment) Set Asset description.
 * @method string getDatabaseName() Obtain Database name.
 * @method void setDatabaseName(string $DatabaseName) Set Database name.
 * @method string getModifiedTime() Obtain Modification time in ISO 8601 format.
 * @method void setModifiedTime(string $ModifiedTime) Set Modification time in ISO 8601 format.
 * @method string getCreateTime() Obtain Creation time in ISO 8601 format.
 * @method void setCreateTime(string $CreateTime) Set Creation time in ISO 8601 format.
 * @method array getTags() Obtain Tag.
 * @method void setTags(array $Tags) Set Tag.
 * @method Owner getOwner() Obtain Owner.
 * @method void setOwner(Owner $Owner) Set Owner.
 * @method string getWorkspaceId() Obtain Workspace ID.
 * @method void setWorkspaceId(string $WorkspaceId) Set Workspace ID.
 * @method string getAssetGuid() Obtain Asset ID.
 * @method void setAssetGuid(string $AssetGuid) Set Asset ID.
 */
class FeatureTable extends AbstractModel
{
    /**
     * @var string Table name
     */
    public $Name;

    /**
     * @var string Full name.
     */
    public $FullName;

    /**
     * @var string Asset description.
     */
    public $Comment;

    /**
     * @var string Database name.
     */
    public $DatabaseName;

    /**
     * @var string Modification time in ISO 8601 format.
     */
    public $ModifiedTime;

    /**
     * @var string Creation time in ISO 8601 format.
     */
    public $CreateTime;

    /**
     * @var array Tag.
     */
    public $Tags;

    /**
     * @var Owner Owner.
     */
    public $Owner;

    /**
     * @var string Workspace ID.
     */
    public $WorkspaceId;

    /**
     * @var string Asset ID.
     */
    public $AssetGuid;

    /**
     * @param string $Name Table name
     * @param string $FullName Full name.
     * @param string $Comment Asset description.
     * @param string $DatabaseName Database name.
     * @param string $ModifiedTime Modification time in ISO 8601 format.
     * @param string $CreateTime Creation time in ISO 8601 format.
     * @param array $Tags Tag.
     * @param Owner $Owner Owner.
     * @param string $WorkspaceId Workspace ID.
     * @param string $AssetGuid Asset ID.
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("FullName",$param) and $param["FullName"] !== null) {
            $this->FullName = $param["FullName"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("DatabaseName",$param) and $param["DatabaseName"] !== null) {
            $this->DatabaseName = $param["DatabaseName"];
        }

        if (array_key_exists("ModifiedTime",$param) and $param["ModifiedTime"] !== null) {
            $this->ModifiedTime = $param["ModifiedTime"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("Owner",$param) and $param["Owner"] !== null) {
            $this->Owner = new Owner();
            $this->Owner->deserialize($param["Owner"]);
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("AssetGuid",$param) and $param["AssetGuid"] !== null) {
            $this->AssetGuid = $param["AssetGuid"];
        }
    }
}
