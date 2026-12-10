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
 * Model information.
 *
 * @method string getName() Obtain <p>Model name.</p>
 * @method void setName(string $Name) Set <p>Model name.</p>
 * @method string getCatalogName() Obtain <p>catalog information.</p>
 * @method void setCatalogName(string $CatalogName) Set <p>catalog information.</p>
 * @method string getSchemaName() Obtain <p>schema information.</p>
 * @method void setSchemaName(string $SchemaName) Set <p>schema information.</p>
 * @method string getComment() Obtain <p>Model description.</p>
 * @method void setComment(string $Comment) Set <p>Model description.</p>
 * @method string getLatestVersion() Obtain <p>Latest version number.</p>
 * @method void setLatestVersion(string $LatestVersion) Set <p>Latest version number.</p>
 * @method array getProperties() Obtain <p>Extended data.</p>
 * @method void setProperties(array $Properties) Set <p>Extended data.</p>
 * @method Audit getAudit() Obtain <p>Audit data.</p>
 * @method void setAudit(Audit $Audit) Set <p>Audit data.</p>
 * @method MetaOwner getMetaOwner() Obtain <p>Owner information.</p>
 * @method void setMetaOwner(MetaOwner $MetaOwner) Set <p>Owner information.</p>
 * @method string getId() Obtain <p>id</p>
 * @method void setId(string $Id) Set <p>id</p>
 * @method string getAssetGuid() Obtain <p>Globally unique asset ID.</p>
 * @method void setAssetGuid(string $AssetGuid) Set <p>Globally unique asset ID.</p>
 * @method PermissionDetail getPermissionDetail() Obtain <p>Permissions of the current user on this entity.</p>
 * @method void setPermissionDetail(PermissionDetail $PermissionDetail) Set <p>Permissions of the current user on this entity.</p>
 * @method array getTags() Obtain <p>List of tag information. Note: This is returned only when FetchTags=true in the request. By default, it is not returned.</p>
 * @method void setTags(array $Tags) Set <p>List of tag information. Note: This is returned only when FetchTags=true in the request. By default, it is not returned.</p>
 */
class ModelInfo extends AbstractModel
{
    /**
     * @var string <p>Model name.</p>
     */
    public $Name;

    /**
     * @var string <p>catalog information.</p>
     */
    public $CatalogName;

    /**
     * @var string <p>schema information.</p>
     */
    public $SchemaName;

    /**
     * @var string <p>Model description.</p>
     */
    public $Comment;

    /**
     * @var string <p>Latest version number.</p>
     */
    public $LatestVersion;

    /**
     * @var array <p>Extended data.</p>
     */
    public $Properties;

    /**
     * @var Audit <p>Audit data.</p>
     */
    public $Audit;

    /**
     * @var MetaOwner <p>Owner information.</p>
     */
    public $MetaOwner;

    /**
     * @var string <p>id</p>
     */
    public $Id;

    /**
     * @var string <p>Globally unique asset ID.</p>
     */
    public $AssetGuid;

    /**
     * @var PermissionDetail <p>Permissions of the current user on this entity.</p>
     */
    public $PermissionDetail;

    /**
     * @var array <p>List of tag information. Note: This is returned only when FetchTags=true in the request. By default, it is not returned.</p>
     */
    public $Tags;

    /**
     * @param string $Name <p>Model name.</p>
     * @param string $CatalogName <p>catalog information.</p>
     * @param string $SchemaName <p>schema information.</p>
     * @param string $Comment <p>Model description.</p>
     * @param string $LatestVersion <p>Latest version number.</p>
     * @param array $Properties <p>Extended data.</p>
     * @param Audit $Audit <p>Audit data.</p>
     * @param MetaOwner $MetaOwner <p>Owner information.</p>
     * @param string $Id <p>id</p>
     * @param string $AssetGuid <p>Globally unique asset ID.</p>
     * @param PermissionDetail $PermissionDetail <p>Permissions of the current user on this entity.</p>
     * @param array $Tags <p>List of tag information. Note: This is returned only when FetchTags=true in the request. By default, it is not returned.</p>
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

        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("SchemaName",$param) and $param["SchemaName"] !== null) {
            $this->SchemaName = $param["SchemaName"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("LatestVersion",$param) and $param["LatestVersion"] !== null) {
            $this->LatestVersion = $param["LatestVersion"];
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

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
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
