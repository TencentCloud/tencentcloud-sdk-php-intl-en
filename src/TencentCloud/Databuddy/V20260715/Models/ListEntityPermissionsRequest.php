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
 * ListEntityPermissions request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID</p>
 * @method string getEntityId() Obtain <p>Entity ID, the unique identifier of the target resource, corresponding to EntityType. It can be obtained through the list API of the corresponding resource type. For example, workflows can be obtained through ListWorkflows, files/folders through ListFiles, data connections through ListConnections, dashboards through ListDashboards, compute resources through ListComputes, and offline ingestion tasks through ListBatchIngestionTasks.</p>
 * @method void setEntityId(string $EntityId) Set <p>Entity ID, the unique identifier of the target resource, corresponding to EntityType. It can be obtained through the list API of the corresponding resource type. For example, workflows can be obtained through ListWorkflows, files/folders through ListFiles, data connections through ListConnections, dashboards through ListDashboards, compute resources through ListComputes, and offline ingestion tasks through ListBatchIngestionTasks.</p>
 * @method string getEntityType() Obtain <p>Entity type. Valid values can be queried through the ListEntityTypeMetas API (which returns all entity types supported by the current workspace). Common values include WORKFLOW (workflow), FOLDER (folder), FILE (file), and DASHBOARD (dashboard).</p><p>If a type outside the valid values is passed in, the API returns an empty list instead of an error.</p>
 * @method void setEntityType(string $EntityType) Set <p>Entity type. Valid values can be queried through the ListEntityTypeMetas API (which returns all entity types supported by the current workspace). Common values include WORKFLOW (workflow), FOLDER (folder), FILE (file), and DASHBOARD (dashboard).</p><p>If a type outside the valid values is passed in, the API returns an empty list instead of an error.</p>
 * @method integer getPageNumber() Obtain <p>Page number. Default value: 1. Values less than 1 are treated as 1.</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number. Default value: 1. Values less than 1 are treated as 1.</p>
 * @method integer getPageSize() Obtain <p>Number of items per page. Default value: 10. The value range is [10,200]. Values outside this range are automatically adjusted to the nearest boundary.</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of items per page. Default value: 10. The value range is [10,200]. Values outside this range are automatically adjusted to the nearest boundary.</p>
 */
class ListEntityPermissionsRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Entity ID, the unique identifier of the target resource, corresponding to EntityType. It can be obtained through the list API of the corresponding resource type. For example, workflows can be obtained through ListWorkflows, files/folders through ListFiles, data connections through ListConnections, dashboards through ListDashboards, compute resources through ListComputes, and offline ingestion tasks through ListBatchIngestionTasks.</p>
     */
    public $EntityId;

    /**
     * @var string <p>Entity type. Valid values can be queried through the ListEntityTypeMetas API (which returns all entity types supported by the current workspace). Common values include WORKFLOW (workflow), FOLDER (folder), FILE (file), and DASHBOARD (dashboard).</p><p>If a type outside the valid values is passed in, the API returns an empty list instead of an error.</p>
     */
    public $EntityType;

    /**
     * @var integer <p>Page number. Default value: 1. Values less than 1 are treated as 1.</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Number of items per page. Default value: 10. The value range is [10,200]. Values outside this range are automatically adjusted to the nearest boundary.</p>
     */
    public $PageSize;

    /**
     * @param string $WorkspaceId <p>Workspace ID</p>
     * @param string $EntityId <p>Entity ID, the unique identifier of the target resource, corresponding to EntityType. It can be obtained through the list API of the corresponding resource type. For example, workflows can be obtained through ListWorkflows, files/folders through ListFiles, data connections through ListConnections, dashboards through ListDashboards, compute resources through ListComputes, and offline ingestion tasks through ListBatchIngestionTasks.</p>
     * @param string $EntityType <p>Entity type. Valid values can be queried through the ListEntityTypeMetas API (which returns all entity types supported by the current workspace). Common values include WORKFLOW (workflow), FOLDER (folder), FILE (file), and DASHBOARD (dashboard).</p><p>If a type outside the valid values is passed in, the API returns an empty list instead of an error.</p>
     * @param integer $PageNumber <p>Page number. Default value: 1. Values less than 1 are treated as 1.</p>
     * @param integer $PageSize <p>Number of items per page. Default value: 10. The value range is [10,200]. Values outside this range are automatically adjusted to the nearest boundary.</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("EntityId",$param) and $param["EntityId"] !== null) {
            $this->EntityId = $param["EntityId"];
        }

        if (array_key_exists("EntityType",$param) and $param["EntityType"] !== null) {
            $this->EntityType = $param["EntityType"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }
    }
}
