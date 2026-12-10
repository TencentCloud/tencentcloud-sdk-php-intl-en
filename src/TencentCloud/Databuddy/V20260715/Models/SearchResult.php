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
 * Unified search response result
 *
 * @method string getFullName() Obtain <p>Asset full name</p>
 * @method void setFullName(string $FullName) Set <p>Asset full name</p>
 * @method string getAssetGuid() Obtain <p>Asset global ID</p>
 * @method void setAssetGuid(string $AssetGuid) Set <p>Asset global ID</p>
 * @method string getAssetId() Obtain <p>Unique ID under each asset type</p>
 * @method void setAssetId(string $AssetId) Set <p>Unique ID under each asset type</p>
 * @method string getAssetName() Obtain <p>Asset name</p>
 * @method void setAssetName(string $AssetName) Set <p>Asset name</p>
 * @method string getAssetType() Obtain <p>Asset type. See EntityType returned by ListEntityTypeMetas</p>
 * @method void setAssetType(string $AssetType) Set <p>Asset type. See EntityType returned by ListEntityTypeMetas</p>
 * @method UserActivityInfo getUserActivityInfo() Obtain <p>User activity</p>
 * @method void setUserActivityInfo(UserActivityInfo $UserActivityInfo) Set <p>User activity</p>
 * @method string getPopularity() Obtain <p>Popularity. Valid values: 1, 2, 3, and 4</p>
 * @method void setPopularity(string $Popularity) Set <p>Popularity. Valid values: 1, 2, 3, and 4</p>
 * @method array getTags() Obtain <p>Asset tag</p>
 * @method void setTags(array $Tags) Set <p>Asset tag</p>
 * @method Owner getOwner() Obtain <p>Owner</p>
 * @method void setOwner(Owner $Owner) Set <p>Owner</p>
 * @method string getModifiedTime() Obtain <p>Last updated time, in milliseconds timestamp</p>
 * @method void setModifiedTime(string $ModifiedTime) Set <p>Last updated time, in milliseconds timestamp</p>
 * @method string getComment() Obtain <p>Description.</p>
 * @method void setComment(string $Comment) Set <p>Description.</p>
 * @method string getWorkspaceId() Obtain <p>Workspace ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID</p>
 * @method string getWorkspaceFolderPath() Obtain <p>Workspace folder path (deprecated)</p>
 * @method void setWorkspaceFolderPath(string $WorkspaceFolderPath) Set <p>Workspace folder path (deprecated)</p>
 * @method array getHighlighting() Obtain <p>Highlight (deprecated)</p>
 * @method void setHighlighting(array $Highlighting) Set <p>Highlight (deprecated)</p>
 * @method array getProperties() Obtain <p>Extended information of various assets</p>
 * @method void setProperties(array $Properties) Set <p>Extended information of various assets</p>
 * @method string getWorkspacePath() Obtain <p>Workspace folder path</p>
 * @method void setWorkspacePath(string $WorkspacePath) Set <p>Workspace folder path</p>
 * @method array getFieldInfo() Obtain <p>Field information</p>
 * @method void setFieldInfo(array $FieldInfo) Set <p>Field information</p>
 * @method string getSignalLevel() Obtain <p>Deprecated</p>
 * @method void setSignalLevel(string $SignalLevel) Set <p>Deprecated</p>
 * @method string getPopularityQuantity() Obtain <p>Popularity</p>
 * @method void setPopularityQuantity(string $PopularityQuantity) Set <p>Popularity</p>
 * @method HighlightingInfo getHighlightingInfo() Obtain <p>Highlight</p>
 * @method void setHighlightingInfo(HighlightingInfo $HighlightingInfo) Set <p>Highlight</p>
 * @method array getFieldTags() Obtain <p>List of field labels. It returns the label information of all fields under the asset for displaying field-level labels. Each item contains LabelId, LabelName, LabelType, FieldName, and FieldType.</p>
 * @method void setFieldTags(array $FieldTags) Set <p>List of field labels. It returns the label information of all fields under the asset for displaying field-level labels. Each item contains LabelId, LabelName, LabelType, FieldName, and FieldType.</p>
 * @method array getAliases() Obtain <p>List of asset aliases. Use case: Only business assets such as metrics and semantic models support multiple aliases, while other asset types return an empty list. The frontend can display aliases after the asset name in the format of [Alias1, Alias2].</p>
 * @method void setAliases(array $Aliases) Set <p>List of asset aliases. Use case: Only business assets such as metrics and semantic models support multiple aliases, while other asset types return an empty list. The frontend can display aliases after the asset name in the format of [Alias1, Alias2].</p>
 * @method string getCatalogSource() Obtain <p>Source of asset metadata. Valid values: METALAKE (professional edition tclake) / CONNECTION (analytical edition Linked Catalog) / SETATS (Setats metadata). This field is returned only for catalog assets (CATALOG/SCHEMA/TABLE/VIEW/MODEL/VOLUME/FUNCTION/TABLE_COLUMN). For non-catalog assets, this field is an empty string.</p>
 * @method void setCatalogSource(string $CatalogSource) Set <p>Source of asset metadata. Valid values: METALAKE (professional edition tclake) / CONNECTION (analytical edition Linked Catalog) / SETATS (Setats metadata). This field is returned only for catalog assets (CATALOG/SCHEMA/TABLE/VIEW/MODEL/VOLUME/FUNCTION/TABLE_COLUMN). For non-catalog assets, this field is an empty string.</p>
 */
class SearchResult extends AbstractModel
{
    /**
     * @var string <p>Asset full name</p>
     */
    public $FullName;

    /**
     * @var string <p>Asset global ID</p>
     */
    public $AssetGuid;

    /**
     * @var string <p>Unique ID under each asset type</p>
     */
    public $AssetId;

    /**
     * @var string <p>Asset name</p>
     */
    public $AssetName;

    /**
     * @var string <p>Asset type. See EntityType returned by ListEntityTypeMetas</p>
     */
    public $AssetType;

    /**
     * @var UserActivityInfo <p>User activity</p>
     */
    public $UserActivityInfo;

    /**
     * @var string <p>Popularity. Valid values: 1, 2, 3, and 4</p>
     */
    public $Popularity;

    /**
     * @var array <p>Asset tag</p>
     */
    public $Tags;

    /**
     * @var Owner <p>Owner</p>
     */
    public $Owner;

    /**
     * @var string <p>Last updated time, in milliseconds timestamp</p>
     */
    public $ModifiedTime;

    /**
     * @var string <p>Description.</p>
     */
    public $Comment;

    /**
     * @var string <p>Workspace ID</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Workspace folder path (deprecated)</p>
     */
    public $WorkspaceFolderPath;

    /**
     * @var array <p>Highlight (deprecated)</p>
     */
    public $Highlighting;

    /**
     * @var array <p>Extended information of various assets</p>
     */
    public $Properties;

    /**
     * @var string <p>Workspace folder path</p>
     */
    public $WorkspacePath;

    /**
     * @var array <p>Field information</p>
     */
    public $FieldInfo;

    /**
     * @var string <p>Deprecated</p>
     */
    public $SignalLevel;

    /**
     * @var string <p>Popularity</p>
     */
    public $PopularityQuantity;

    /**
     * @var HighlightingInfo <p>Highlight</p>
     */
    public $HighlightingInfo;

    /**
     * @var array <p>List of field labels. It returns the label information of all fields under the asset for displaying field-level labels. Each item contains LabelId, LabelName, LabelType, FieldName, and FieldType.</p>
     */
    public $FieldTags;

    /**
     * @var array <p>List of asset aliases. Use case: Only business assets such as metrics and semantic models support multiple aliases, while other asset types return an empty list. The frontend can display aliases after the asset name in the format of [Alias1, Alias2].</p>
     */
    public $Aliases;

    /**
     * @var string <p>Source of asset metadata. Valid values: METALAKE (professional edition tclake) / CONNECTION (analytical edition Linked Catalog) / SETATS (Setats metadata). This field is returned only for catalog assets (CATALOG/SCHEMA/TABLE/VIEW/MODEL/VOLUME/FUNCTION/TABLE_COLUMN). For non-catalog assets, this field is an empty string.</p>
     */
    public $CatalogSource;

    /**
     * @param string $FullName <p>Asset full name</p>
     * @param string $AssetGuid <p>Asset global ID</p>
     * @param string $AssetId <p>Unique ID under each asset type</p>
     * @param string $AssetName <p>Asset name</p>
     * @param string $AssetType <p>Asset type. See EntityType returned by ListEntityTypeMetas</p>
     * @param UserActivityInfo $UserActivityInfo <p>User activity</p>
     * @param string $Popularity <p>Popularity. Valid values: 1, 2, 3, and 4</p>
     * @param array $Tags <p>Asset tag</p>
     * @param Owner $Owner <p>Owner</p>
     * @param string $ModifiedTime <p>Last updated time, in milliseconds timestamp</p>
     * @param string $Comment <p>Description.</p>
     * @param string $WorkspaceId <p>Workspace ID</p>
     * @param string $WorkspaceFolderPath <p>Workspace folder path (deprecated)</p>
     * @param array $Highlighting <p>Highlight (deprecated)</p>
     * @param array $Properties <p>Extended information of various assets</p>
     * @param string $WorkspacePath <p>Workspace folder path</p>
     * @param array $FieldInfo <p>Field information</p>
     * @param string $SignalLevel <p>Deprecated</p>
     * @param string $PopularityQuantity <p>Popularity</p>
     * @param HighlightingInfo $HighlightingInfo <p>Highlight</p>
     * @param array $FieldTags <p>List of field labels. It returns the label information of all fields under the asset for displaying field-level labels. Each item contains LabelId, LabelName, LabelType, FieldName, and FieldType.</p>
     * @param array $Aliases <p>List of asset aliases. Use case: Only business assets such as metrics and semantic models support multiple aliases, while other asset types return an empty list. The frontend can display aliases after the asset name in the format of [Alias1, Alias2].</p>
     * @param string $CatalogSource <p>Source of asset metadata. Valid values: METALAKE (professional edition tclake) / CONNECTION (analytical edition Linked Catalog) / SETATS (Setats metadata). This field is returned only for catalog assets (CATALOG/SCHEMA/TABLE/VIEW/MODEL/VOLUME/FUNCTION/TABLE_COLUMN). For non-catalog assets, this field is an empty string.</p>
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
        if (array_key_exists("FullName",$param) and $param["FullName"] !== null) {
            $this->FullName = $param["FullName"];
        }

        if (array_key_exists("AssetGuid",$param) and $param["AssetGuid"] !== null) {
            $this->AssetGuid = $param["AssetGuid"];
        }

        if (array_key_exists("AssetId",$param) and $param["AssetId"] !== null) {
            $this->AssetId = $param["AssetId"];
        }

        if (array_key_exists("AssetName",$param) and $param["AssetName"] !== null) {
            $this->AssetName = $param["AssetName"];
        }

        if (array_key_exists("AssetType",$param) and $param["AssetType"] !== null) {
            $this->AssetType = $param["AssetType"];
        }

        if (array_key_exists("UserActivityInfo",$param) and $param["UserActivityInfo"] !== null) {
            $this->UserActivityInfo = new UserActivityInfo();
            $this->UserActivityInfo->deserialize($param["UserActivityInfo"]);
        }

        if (array_key_exists("Popularity",$param) and $param["Popularity"] !== null) {
            $this->Popularity = $param["Popularity"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("Owner",$param) and $param["Owner"] !== null) {
            $this->Owner = new Owner();
            $this->Owner->deserialize($param["Owner"]);
        }

        if (array_key_exists("ModifiedTime",$param) and $param["ModifiedTime"] !== null) {
            $this->ModifiedTime = $param["ModifiedTime"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("WorkspaceFolderPath",$param) and $param["WorkspaceFolderPath"] !== null) {
            $this->WorkspaceFolderPath = $param["WorkspaceFolderPath"];
        }

        if (array_key_exists("Highlighting",$param) and $param["Highlighting"] !== null) {
            $this->Highlighting = [];
            foreach ($param["Highlighting"] as $key => $value){
                $obj = new Highlighting();
                $obj->deserialize($value);
                array_push($this->Highlighting, $obj);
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

        if (array_key_exists("WorkspacePath",$param) and $param["WorkspacePath"] !== null) {
            $this->WorkspacePath = $param["WorkspacePath"];
        }

        if (array_key_exists("FieldInfo",$param) and $param["FieldInfo"] !== null) {
            $this->FieldInfo = [];
            foreach ($param["FieldInfo"] as $key => $value){
                $obj = new FieldInfo();
                $obj->deserialize($value);
                array_push($this->FieldInfo, $obj);
            }
        }

        if (array_key_exists("SignalLevel",$param) and $param["SignalLevel"] !== null) {
            $this->SignalLevel = $param["SignalLevel"];
        }

        if (array_key_exists("PopularityQuantity",$param) and $param["PopularityQuantity"] !== null) {
            $this->PopularityQuantity = $param["PopularityQuantity"];
        }

        if (array_key_exists("HighlightingInfo",$param) and $param["HighlightingInfo"] !== null) {
            $this->HighlightingInfo = new HighlightingInfo();
            $this->HighlightingInfo->deserialize($param["HighlightingInfo"]);
        }

        if (array_key_exists("FieldTags",$param) and $param["FieldTags"] !== null) {
            $this->FieldTags = [];
            foreach ($param["FieldTags"] as $key => $value){
                $obj = new FieldTagInfo();
                $obj->deserialize($value);
                array_push($this->FieldTags, $obj);
            }
        }

        if (array_key_exists("Aliases",$param) and $param["Aliases"] !== null) {
            $this->Aliases = $param["Aliases"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }
    }
}
