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
 * Semantic model.
 *
 * @method string getId() Obtain ID
 * @method void setId(string $Id) Set ID
 * @method string getName() Obtain Identifier
 * @method void setName(string $Name) Set Identifier
 * @method string getDescription() Obtain Description.
 * @method void setDescription(string $Description) Set Description.
 * @method string getLabel() Obtain Name.
 * @method void setLabel(string $Label) Set Name.
 * @method integer getMetadataStatus() Obtain Metadata status. 3-Draft, 1-Published, 2-Offline.
 * @method void setMetadataStatus(integer $MetadataStatus) Set Metadata status. 3-Draft, 1-Published, 2-Offline.
 * @method string getOwnerId() Obtain Person in Charge ID
 * @method void setOwnerId(string $OwnerId) Set Person in Charge ID
 * @method string getOwnerName() Obtain Owner.
 * @method void setOwnerName(string $OwnerName) Set Owner.
 * @method array getRelatedMetricIdList() Obtain List of associated metric IDs.
 * @method void setRelatedMetricIdList(array $RelatedMetricIdList) Set List of associated metric IDs.
 * @method array getRelatedMetricList() Obtain List of associated metrics.
 * @method void setRelatedMetricList(array $RelatedMetricList) Set List of associated metrics.
 * @method SourceVO getMainNode() Obtain Primary node.
 * @method void setMainNode(SourceVO $MainNode) Set Primary node.
 * @method NodeTreeVO getNodeTree() Obtain Node tree.
 * @method void setNodeTree(NodeTreeVO $NodeTree) Set Node tree.
 * @method string getPublishUserId() Obtain Publisher ID.
 * @method void setPublishUserId(string $PublishUserId) Set Publisher ID.
 * @method string getPublishUserName() Obtain Publisher.
 * @method void setPublishUserName(string $PublishUserName) Set Publisher.
 * @method string getPublishTime() Obtain Publish time (a millisecond timestamp).
 * @method void setPublishTime(string $PublishTime) Set Publish time (a millisecond timestamp).
 * @method string getTenantId() Obtain Application ID.
 * @method void setTenantId(string $TenantId) Set Application ID.
 * @method string getOwnerUserId() Obtain Root account ID.
 * @method void setOwnerUserId(string $OwnerUserId) Set Root account ID.
 * @method string getUserId() Obtain Sub-account ID.
 * @method void setUserId(string $UserId) Set Sub-account ID.
 * @method string getUniqueId() Obtain Unique ID
 * @method void setUniqueId(string $UniqueId) Set Unique ID
 * @method integer getPermissionStatus() Obtain Read/write permission. Valid values: 0 (read-only) and 1 (read/write).
 * @method void setPermissionStatus(integer $PermissionStatus) Set Read/write permission. Valid values: 0 (read-only) and 1 (read/write).
 * @method array getTableList() Obtain Table list.
 * @method void setTableList(array $TableList) Set Table list.
 * @method string getYamlId() Obtain YAML ID
 * @method void setYamlId(string $YamlId) Set YAML ID
 * @method integer getCreateSourceType() Obtain Creation source type. Valid values: 0 (form creation) and 1 (YAML creation).
 * @method void setCreateSourceType(integer $CreateSourceType) Set Creation source type. Valid values: 0 (form creation) and 1 (YAML creation).
 * @method string getCreateUserId() Obtain Creator ID.
 * @method void setCreateUserId(string $CreateUserId) Set Creator ID.
 * @method string getCreateUserName() Obtain Creator.
 * @method void setCreateUserName(string $CreateUserName) Set Creator.
 * @method string getCreateTime() Obtain Creation time (a millisecond timestamp).
 * @method void setCreateTime(string $CreateTime) Set Creation time (a millisecond timestamp).
 * @method string getUpdateUserId() Obtain Updater ID
 * @method void setUpdateUserId(string $UpdateUserId) Set Updater ID
 * @method string getUpdateUserName() Obtain Updater
 * @method void setUpdateUserName(string $UpdateUserName) Set Updater
 * @method string getUpdateTime() Obtain Update time (a millisecond timestamp).
 * @method void setUpdateTime(string $UpdateTime) Set Update time (a millisecond timestamp).
 * @method string getWorkspaceId() Obtain Workspace ID.
 * @method void setWorkspaceId(string $WorkspaceId) Set Workspace ID.
 * @method string getWorkspaceName() Obtain Workspace name.
 * @method void setWorkspaceName(string $WorkspaceName) Set Workspace name.
 * @method string getCatalogId() Obtain Directory ID.
 * @method void setCatalogId(string $CatalogId) Set Directory ID.
 * @method string getCatalogName() Obtain Directory name.
 * @method void setCatalogName(string $CatalogName) Set Directory name.
 * @method array getPermissionPoints() Obtain Permission list.
 * @method void setPermissionPoints(array $PermissionPoints) Set Permission list.
 * @method array getRelatedDimensionList() Obtain Associated dimension list.
 * @method void setRelatedDimensionList(array $RelatedDimensionList) Set Associated dimension list.
 * @method array getTags() Obtain Tag list.
 * @method void setTags(array $Tags) Set Tag list.
 * @method array getLogicalViewList() Obtain Logical view list.
 * @method void setLogicalViewList(array $LogicalViewList) Set Logical view list.
 * @method string getCatalogSource() Obtain <p>Directory source: TCC / SETATS. It is an empty string in direct connection scenarios.</p>
 * @method void setCatalogSource(string $CatalogSource) Set <p>Directory source: TCC / SETATS. It is an empty string in direct connection scenarios.</p>
 * @method string getDatasourceType() Obtain Main table data source type: the data source type of the main table when the main table is directly connected (such as MYSQL / DORIS); the data source type of the main logical view when the main table is a logical view; an empty string for platform access (METALAKE / SETATS) or when there is no main table.
 * @method void setDatasourceType(string $DatasourceType) Set Main table data source type: the data source type of the main table when the main table is directly connected (such as MYSQL / DORIS); the data source type of the main logical view when the main table is a logical view; an empty string for platform access (METALAKE / SETATS) or when there is no main table.
 */
class SemanticModelVO extends AbstractModel
{
    /**
     * @var string ID
     */
    public $Id;

    /**
     * @var string Identifier
     */
    public $Name;

    /**
     * @var string Description.
     */
    public $Description;

    /**
     * @var string Name.
     */
    public $Label;

    /**
     * @var integer Metadata status. 3-Draft, 1-Published, 2-Offline.
     */
    public $MetadataStatus;

    /**
     * @var string Person in Charge ID
     */
    public $OwnerId;

    /**
     * @var string Owner.
     */
    public $OwnerName;

    /**
     * @var array List of associated metric IDs.
     */
    public $RelatedMetricIdList;

    /**
     * @var array List of associated metrics.
     */
    public $RelatedMetricList;

    /**
     * @var SourceVO Primary node.
     */
    public $MainNode;

    /**
     * @var NodeTreeVO Node tree.
     */
    public $NodeTree;

    /**
     * @var string Publisher ID.
     */
    public $PublishUserId;

    /**
     * @var string Publisher.
     */
    public $PublishUserName;

    /**
     * @var string Publish time (a millisecond timestamp).
     */
    public $PublishTime;

    /**
     * @var string Application ID.
     */
    public $TenantId;

    /**
     * @var string Root account ID.
     */
    public $OwnerUserId;

    /**
     * @var string Sub-account ID.
     */
    public $UserId;

    /**
     * @var string Unique ID
     */
    public $UniqueId;

    /**
     * @var integer Read/write permission. Valid values: 0 (read-only) and 1 (read/write).
     */
    public $PermissionStatus;

    /**
     * @var array Table list.
     */
    public $TableList;

    /**
     * @var string YAML ID
     */
    public $YamlId;

    /**
     * @var integer Creation source type. Valid values: 0 (form creation) and 1 (YAML creation).
     */
    public $CreateSourceType;

    /**
     * @var string Creator ID.
     */
    public $CreateUserId;

    /**
     * @var string Creator.
     */
    public $CreateUserName;

    /**
     * @var string Creation time (a millisecond timestamp).
     */
    public $CreateTime;

    /**
     * @var string Updater ID
     */
    public $UpdateUserId;

    /**
     * @var string Updater
     */
    public $UpdateUserName;

    /**
     * @var string Update time (a millisecond timestamp).
     */
    public $UpdateTime;

    /**
     * @var string Workspace ID.
     */
    public $WorkspaceId;

    /**
     * @var string Workspace name.
     */
    public $WorkspaceName;

    /**
     * @var string Directory ID.
     */
    public $CatalogId;

    /**
     * @var string Directory name.
     */
    public $CatalogName;

    /**
     * @var array Permission list.
     */
    public $PermissionPoints;

    /**
     * @var array Associated dimension list.
     */
    public $RelatedDimensionList;

    /**
     * @var array Tag list.
     */
    public $Tags;

    /**
     * @var array Logical view list.
     */
    public $LogicalViewList;

    /**
     * @var string <p>Directory source: TCC / SETATS. It is an empty string in direct connection scenarios.</p>
     */
    public $CatalogSource;

    /**
     * @var string Main table data source type: the data source type of the main table when the main table is directly connected (such as MYSQL / DORIS); the data source type of the main logical view when the main table is a logical view; an empty string for platform access (METALAKE / SETATS) or when there is no main table.
     */
    public $DatasourceType;

    /**
     * @param string $Id ID
     * @param string $Name Identifier
     * @param string $Description Description.
     * @param string $Label Name.
     * @param integer $MetadataStatus Metadata status. 3-Draft, 1-Published, 2-Offline.
     * @param string $OwnerId Person in Charge ID
     * @param string $OwnerName Owner.
     * @param array $RelatedMetricIdList List of associated metric IDs.
     * @param array $RelatedMetricList List of associated metrics.
     * @param SourceVO $MainNode Primary node.
     * @param NodeTreeVO $NodeTree Node tree.
     * @param string $PublishUserId Publisher ID.
     * @param string $PublishUserName Publisher.
     * @param string $PublishTime Publish time (a millisecond timestamp).
     * @param string $TenantId Application ID.
     * @param string $OwnerUserId Root account ID.
     * @param string $UserId Sub-account ID.
     * @param string $UniqueId Unique ID
     * @param integer $PermissionStatus Read/write permission. Valid values: 0 (read-only) and 1 (read/write).
     * @param array $TableList Table list.
     * @param string $YamlId YAML ID
     * @param integer $CreateSourceType Creation source type. Valid values: 0 (form creation) and 1 (YAML creation).
     * @param string $CreateUserId Creator ID.
     * @param string $CreateUserName Creator.
     * @param string $CreateTime Creation time (a millisecond timestamp).
     * @param string $UpdateUserId Updater ID
     * @param string $UpdateUserName Updater
     * @param string $UpdateTime Update time (a millisecond timestamp).
     * @param string $WorkspaceId Workspace ID.
     * @param string $WorkspaceName Workspace name.
     * @param string $CatalogId Directory ID.
     * @param string $CatalogName Directory name.
     * @param array $PermissionPoints Permission list.
     * @param array $RelatedDimensionList Associated dimension list.
     * @param array $Tags Tag list.
     * @param array $LogicalViewList Logical view list.
     * @param string $CatalogSource <p>Directory source: TCC / SETATS. It is an empty string in direct connection scenarios.</p>
     * @param string $DatasourceType Main table data source type: the data source type of the main table when the main table is directly connected (such as MYSQL / DORIS); the data source type of the main logical view when the main table is a logical view; an empty string for platform access (METALAKE / SETATS) or when there is no main table.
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("MetadataStatus",$param) and $param["MetadataStatus"] !== null) {
            $this->MetadataStatus = $param["MetadataStatus"];
        }

        if (array_key_exists("OwnerId",$param) and $param["OwnerId"] !== null) {
            $this->OwnerId = $param["OwnerId"];
        }

        if (array_key_exists("OwnerName",$param) and $param["OwnerName"] !== null) {
            $this->OwnerName = $param["OwnerName"];
        }

        if (array_key_exists("RelatedMetricIdList",$param) and $param["RelatedMetricIdList"] !== null) {
            $this->RelatedMetricIdList = $param["RelatedMetricIdList"];
        }

        if (array_key_exists("RelatedMetricList",$param) and $param["RelatedMetricList"] !== null) {
            $this->RelatedMetricList = [];
            foreach ($param["RelatedMetricList"] as $key => $value){
                $obj = new SimpleMetricVO();
                $obj->deserialize($value);
                array_push($this->RelatedMetricList, $obj);
            }
        }

        if (array_key_exists("MainNode",$param) and $param["MainNode"] !== null) {
            $this->MainNode = new SourceVO();
            $this->MainNode->deserialize($param["MainNode"]);
        }

        if (array_key_exists("NodeTree",$param) and $param["NodeTree"] !== null) {
            $this->NodeTree = new NodeTreeVO();
            $this->NodeTree->deserialize($param["NodeTree"]);
        }

        if (array_key_exists("PublishUserId",$param) and $param["PublishUserId"] !== null) {
            $this->PublishUserId = $param["PublishUserId"];
        }

        if (array_key_exists("PublishUserName",$param) and $param["PublishUserName"] !== null) {
            $this->PublishUserName = $param["PublishUserName"];
        }

        if (array_key_exists("PublishTime",$param) and $param["PublishTime"] !== null) {
            $this->PublishTime = $param["PublishTime"];
        }

        if (array_key_exists("TenantId",$param) and $param["TenantId"] !== null) {
            $this->TenantId = $param["TenantId"];
        }

        if (array_key_exists("OwnerUserId",$param) and $param["OwnerUserId"] !== null) {
            $this->OwnerUserId = $param["OwnerUserId"];
        }

        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }

        if (array_key_exists("UniqueId",$param) and $param["UniqueId"] !== null) {
            $this->UniqueId = $param["UniqueId"];
        }

        if (array_key_exists("PermissionStatus",$param) and $param["PermissionStatus"] !== null) {
            $this->PermissionStatus = $param["PermissionStatus"];
        }

        if (array_key_exists("TableList",$param) and $param["TableList"] !== null) {
            $this->TableList = [];
            foreach ($param["TableList"] as $key => $value){
                $obj = new SourceVO();
                $obj->deserialize($value);
                array_push($this->TableList, $obj);
            }
        }

        if (array_key_exists("YamlId",$param) and $param["YamlId"] !== null) {
            $this->YamlId = $param["YamlId"];
        }

        if (array_key_exists("CreateSourceType",$param) and $param["CreateSourceType"] !== null) {
            $this->CreateSourceType = $param["CreateSourceType"];
        }

        if (array_key_exists("CreateUserId",$param) and $param["CreateUserId"] !== null) {
            $this->CreateUserId = $param["CreateUserId"];
        }

        if (array_key_exists("CreateUserName",$param) and $param["CreateUserName"] !== null) {
            $this->CreateUserName = $param["CreateUserName"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateUserId",$param) and $param["UpdateUserId"] !== null) {
            $this->UpdateUserId = $param["UpdateUserId"];
        }

        if (array_key_exists("UpdateUserName",$param) and $param["UpdateUserName"] !== null) {
            $this->UpdateUserName = $param["UpdateUserName"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("WorkspaceName",$param) and $param["WorkspaceName"] !== null) {
            $this->WorkspaceName = $param["WorkspaceName"];
        }

        if (array_key_exists("CatalogId",$param) and $param["CatalogId"] !== null) {
            $this->CatalogId = $param["CatalogId"];
        }

        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("PermissionPoints",$param) and $param["PermissionPoints"] !== null) {
            $this->PermissionPoints = $param["PermissionPoints"];
        }

        if (array_key_exists("RelatedDimensionList",$param) and $param["RelatedDimensionList"] !== null) {
            $this->RelatedDimensionList = [];
            foreach ($param["RelatedDimensionList"] as $key => $value){
                $obj = new SimpleDimensionVO();
                $obj->deserialize($value);
                array_push($this->RelatedDimensionList, $obj);
            }
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagRefVO();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("LogicalViewList",$param) and $param["LogicalViewList"] !== null) {
            $this->LogicalViewList = [];
            foreach ($param["LogicalViewList"] as $key => $value){
                $obj = new SimpleLogicalViewVO();
                $obj->deserialize($value);
                array_push($this->LogicalViewList, $obj);
            }
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }

        if (array_key_exists("DatasourceType",$param) and $param["DatasourceType"] !== null) {
            $this->DatasourceType = $param["DatasourceType"];
        }
    }
}
