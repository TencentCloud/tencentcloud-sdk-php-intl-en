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
 * Table information
 *
 * @method string getName() Obtain Table name
 * @method void setName(string $Name) Set Table name
 * @method string getComment() Obtain Description.
 * @method void setComment(string $Comment) Set Description.
 * @method array getColumns() Obtain Field information
 * @method void setColumns(array $Columns) Set Field information
 * @method array getProperties() Obtain Attribute Value
 * @method void setProperties(array $Properties) Set Attribute Value
 * @method array getPartitioning() Obtain Partition
 * @method void setPartitioning(array $Partitioning) Set Partition
 * @method array getIndexes() Obtain Index.
 * @method void setIndexes(array $Indexes) Set Index.
 * @method Audit getAudit() Obtain Editor.
 * @method void setAudit(Audit $Audit) Set Editor.
 * @method string getTableFormat() Obtain Table version.
 * @method void setTableFormat(string $TableFormat) Set Table version.
 * @method MetaOwner getMetaOwner() Obtain owner information.
 * @method void setMetaOwner(MetaOwner $MetaOwner) Set owner information.
 * @method string getAssetGuid() Obtain Globally unique asset ID.
 * @method void setAssetGuid(string $AssetGuid) Set Globally unique asset ID.
 * @method string getFilesCount() Obtain Total number of files.
 * @method void setFilesCount(string $FilesCount) Set Total number of files.
 * @method string getFilesSize() Obtain Total data size.
 * @method void setFilesSize(string $FilesSize) Set Total data size.
 * @method string getTableType() Obtain Table type

- Managed internal
- External
 * @method void setTableType(string $TableType) Set Table type

- Managed internal
- External
 * @method string getFeatureTableType() Obtain Feature table type. Online: online table. Offline: offline table. Empty string: non-feature table.
 * @method void setFeatureTableType(string $FeatureTableType) Set Feature table type. Online: online table. Offline: offline table. Empty string: non-feature table.
 * @method FeatureTableDetail getFeatureTableDetail() Obtain Feature table details. This parameter has a value only when `FeatureTableType` is not empty.
 * @method void setFeatureTableDetail(FeatureTableDetail $FeatureTableDetail) Set Feature table details. This parameter has a value only when `FeatureTableType` is not empty.
 * @method PermissionDetail getPermissionDetail() Obtain Permissions of the current user on this entity.
 * @method void setPermissionDetail(PermissionDetail $PermissionDetail) Set Permissions of the current user on this entity.
 * @method array getTags() Obtain List of table-level tags. Returned only when `FetchOption.FetchTags=true` in the request. Not returned by default.
 * @method void setTags(array $Tags) Set List of table-level tags. Returned only when `FetchOption.FetchTags=true` in the request. Not returned by default.
 */
class TableInfo extends AbstractModel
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
     * @var array Partition
     */
    public $Partitioning;

    /**
     * @var array Index.
     */
    public $Indexes;

    /**
     * @var Audit Editor.
     */
    public $Audit;

    /**
     * @var string Table version.
     */
    public $TableFormat;

    /**
     * @var MetaOwner owner information.
     */
    public $MetaOwner;

    /**
     * @var string Globally unique asset ID.
     */
    public $AssetGuid;

    /**
     * @var string Total number of files.
     */
    public $FilesCount;

    /**
     * @var string Total data size.
     */
    public $FilesSize;

    /**
     * @var string Table type

- Managed internal
- External
     */
    public $TableType;

    /**
     * @var string Feature table type. Online: online table. Offline: offline table. Empty string: non-feature table.
     */
    public $FeatureTableType;

    /**
     * @var FeatureTableDetail Feature table details. This parameter has a value only when `FeatureTableType` is not empty.
     */
    public $FeatureTableDetail;

    /**
     * @var PermissionDetail Permissions of the current user on this entity.
     */
    public $PermissionDetail;

    /**
     * @var array List of table-level tags. Returned only when `FetchOption.FetchTags=true` in the request. Not returned by default.
     */
    public $Tags;

    /**
     * @param string $Name Table name
     * @param string $Comment Description.
     * @param array $Columns Field information
     * @param array $Properties Attribute Value
     * @param array $Partitioning Partition
     * @param array $Indexes Index.
     * @param Audit $Audit Editor.
     * @param string $TableFormat Table version.
     * @param MetaOwner $MetaOwner owner information.
     * @param string $AssetGuid Globally unique asset ID.
     * @param string $FilesCount Total number of files.
     * @param string $FilesSize Total data size.
     * @param string $TableType Table type

- Managed internal
- External
     * @param string $FeatureTableType Feature table type. Online: online table. Offline: offline table. Empty string: non-feature table.
     * @param FeatureTableDetail $FeatureTableDetail Feature table details. This parameter has a value only when `FeatureTableType` is not empty.
     * @param PermissionDetail $PermissionDetail Permissions of the current user on this entity.
     * @param array $Tags List of table-level tags. Returned only when `FetchOption.FetchTags=true` in the request. Not returned by default.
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

        if (array_key_exists("Partitioning",$param) and $param["Partitioning"] !== null) {
            $this->Partitioning = [];
            foreach ($param["Partitioning"] as $key => $value){
                $obj = new Partitioning();
                $obj->deserialize($value);
                array_push($this->Partitioning, $obj);
            }
        }

        if (array_key_exists("Indexes",$param) and $param["Indexes"] !== null) {
            $this->Indexes = [];
            foreach ($param["Indexes"] as $key => $value){
                $obj = new Index();
                $obj->deserialize($value);
                array_push($this->Indexes, $obj);
            }
        }

        if (array_key_exists("Audit",$param) and $param["Audit"] !== null) {
            $this->Audit = new Audit();
            $this->Audit->deserialize($param["Audit"]);
        }

        if (array_key_exists("TableFormat",$param) and $param["TableFormat"] !== null) {
            $this->TableFormat = $param["TableFormat"];
        }

        if (array_key_exists("MetaOwner",$param) and $param["MetaOwner"] !== null) {
            $this->MetaOwner = new MetaOwner();
            $this->MetaOwner->deserialize($param["MetaOwner"]);
        }

        if (array_key_exists("AssetGuid",$param) and $param["AssetGuid"] !== null) {
            $this->AssetGuid = $param["AssetGuid"];
        }

        if (array_key_exists("FilesCount",$param) and $param["FilesCount"] !== null) {
            $this->FilesCount = $param["FilesCount"];
        }

        if (array_key_exists("FilesSize",$param) and $param["FilesSize"] !== null) {
            $this->FilesSize = $param["FilesSize"];
        }

        if (array_key_exists("TableType",$param) and $param["TableType"] !== null) {
            $this->TableType = $param["TableType"];
        }

        if (array_key_exists("FeatureTableType",$param) and $param["FeatureTableType"] !== null) {
            $this->FeatureTableType = $param["FeatureTableType"];
        }

        if (array_key_exists("FeatureTableDetail",$param) and $param["FeatureTableDetail"] !== null) {
            $this->FeatureTableDetail = new FeatureTableDetail();
            $this->FeatureTableDetail->deserialize($param["FeatureTableDetail"]);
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
