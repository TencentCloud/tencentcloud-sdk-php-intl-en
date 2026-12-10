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
 * View information
 *
 * @method string getName() Obtain Table name
 * @method void setName(string $Name) Set Table name
 * @method string getComment() Obtain Description.
 * @method void setComment(string $Comment) Set Description.
 * @method array getColumns() Obtain Field information
 * @method void setColumns(array $Columns) Set Field information
 * @method array getProperties() Obtain Attribute Value
 * @method void setProperties(array $Properties) Set Attribute Value
 * @method Audit getAudit() Obtain Editor
 * @method void setAudit(Audit $Audit) Set Editor
 * @method MetaOwner getMetaOwner() Obtain owner information
 * @method void setMetaOwner(MetaOwner $MetaOwner) Set owner information
 * @method string getAssetGuid() Obtain Globally unique asset ID
 * @method void setAssetGuid(string $AssetGuid) Set Globally unique asset ID
 * @method PermissionDetail getPermissionDetail() Obtain Permission information of the current user on this entity.
 * @method void setPermissionDetail(PermissionDetail $PermissionDetail) Set Permission information of the current user on this entity.
 * @method array getTags() Obtain List of tag information. Note: This is returned only when FetchTags=true is set in the request. By default, it is not returned.
 * @method void setTags(array $Tags) Set List of tag information. Note: This is returned only when FetchTags=true is set in the request. By default, it is not returned.
 */
class ViewInfo extends AbstractModel
{
    /**
     * @var string Table name
     */
    public $Name;

    /**
     * @var string Description.
     */
    public $Comment;

    /**
     * @var array Field information
     */
    public $Columns;

    /**
     * @var array Attribute Value
     */
    public $Properties;

    /**
     * @var Audit Editor
     */
    public $Audit;

    /**
     * @var MetaOwner owner information
     */
    public $MetaOwner;

    /**
     * @var string Globally unique asset ID
     */
    public $AssetGuid;

    /**
     * @var PermissionDetail Permission information of the current user on this entity.
     */
    public $PermissionDetail;

    /**
     * @var array List of tag information. Note: This is returned only when FetchTags=true is set in the request. By default, it is not returned.
     */
    public $Tags;

    /**
     * @param string $Name Table name
     * @param string $Comment Description.
     * @param array $Columns Field information
     * @param array $Properties Attribute Value
     * @param Audit $Audit Editor
     * @param MetaOwner $MetaOwner owner information
     * @param string $AssetGuid Globally unique asset ID
     * @param PermissionDetail $PermissionDetail Permission information of the current user on this entity.
     * @param array $Tags List of tag information. Note: This is returned only when FetchTags=true is set in the request. By default, it is not returned.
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

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("Columns",$param) and $param["Columns"] !== null) {
            $this->Columns = [];
            foreach ($param["Columns"] as $key => $value){
                $obj = new ColumnInfo();
                $obj->deserialize($value);
                array_push($this->Columns, $obj);
            }
        }

        if (array_key_exists("Properties",$param) and $param["Properties"] !== null) {
            $this->Properties = [];
            foreach ($param["Properties"] as $key => $value){
                $obj = new KVPair();
                $obj->deserialize($value);
                array_push($this->Properties, $obj);
            }
        }

        if (array_key_exists("Audit",$param) and $param["Audit"] !== null) {
            $this->Audit = new Audit();
            $this->Audit->deserialize($param["Audit"]);
        }

        if (array_key_exists("MetaOwner",$param) and $param["MetaOwner"] !== null) {
            $this->MetaOwner = new MetaOwner();
            $this->MetaOwner->deserialize($param["MetaOwner"]);
        }

        if (array_key_exists("AssetGuid",$param) and $param["AssetGuid"] !== null) {
            $this->AssetGuid = $param["AssetGuid"];
        }

        if (array_key_exists("PermissionDetail",$param) and $param["PermissionDetail"] !== null) {
            $this->PermissionDetail = new PermissionDetail();
            $this->PermissionDetail->deserialize($param["PermissionDetail"]);
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new CommonTagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
