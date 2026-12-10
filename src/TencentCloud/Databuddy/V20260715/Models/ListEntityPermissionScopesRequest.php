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
 * ListEntityPermissionScopes request structure.
 *
 * @method string getEntityType() Obtain <p>Entity type</p><p>Valid values:</p><ul><li>WORKFLOW: Workflow</li><li>FOLDER: Folder</li><li>FILE: File</li><li>DASHBOARD: Dashboard</li><li>COMPUTE_RESOURCE: Compute resource</li><li>NOTEBOOK_FILE: Notebook</li><li>SQL_FILE: SQL</li><li>JOB: Offline ingestion</li><li>CONNECTION: Data connection</li><li>SCIENCE_EXPERIENCE: Model experiment</li><li>SCIENCE_ML_SERVER: Model service</li><li>CHAT_BI: Intelligent analysis space</li><li>STREAM_TASK: Real-time ingestion</li><li>METRIC: Metric</li><li>AGENT: Agent</li><li>DATABUDDY_BUSINESS_SPACE: Databuddy business space</li><li>SEMANTIC_MODEL: Semantic model</li><li>KNOWLEDGE_BASE: Knowledge base</li></ul>
 * @method void setEntityType(string $EntityType) Set <p>Entity type</p><p>Valid values:</p><ul><li>WORKFLOW: Workflow</li><li>FOLDER: Folder</li><li>FILE: File</li><li>DASHBOARD: Dashboard</li><li>COMPUTE_RESOURCE: Compute resource</li><li>NOTEBOOK_FILE: Notebook</li><li>SQL_FILE: SQL</li><li>JOB: Offline ingestion</li><li>CONNECTION: Data connection</li><li>SCIENCE_EXPERIENCE: Model experiment</li><li>SCIENCE_ML_SERVER: Model service</li><li>CHAT_BI: Intelligent analysis space</li><li>STREAM_TASK: Real-time ingestion</li><li>METRIC: Metric</li><li>AGENT: Agent</li><li>DATABUDDY_BUSINESS_SPACE: Databuddy business space</li><li>SEMANTIC_MODEL: Semantic model</li><li>KNOWLEDGE_BASE: Knowledge base</li></ul>
 * @method string getWorkspaceId() Obtain <p>Workspace ID (recommended)</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID (recommended)</p>
 */
class ListEntityPermissionScopesRequest extends AbstractModel
{
    /**
     * @var string <p>Entity type</p><p>Valid values:</p><ul><li>WORKFLOW: Workflow</li><li>FOLDER: Folder</li><li>FILE: File</li><li>DASHBOARD: Dashboard</li><li>COMPUTE_RESOURCE: Compute resource</li><li>NOTEBOOK_FILE: Notebook</li><li>SQL_FILE: SQL</li><li>JOB: Offline ingestion</li><li>CONNECTION: Data connection</li><li>SCIENCE_EXPERIENCE: Model experiment</li><li>SCIENCE_ML_SERVER: Model service</li><li>CHAT_BI: Intelligent analysis space</li><li>STREAM_TASK: Real-time ingestion</li><li>METRIC: Metric</li><li>AGENT: Agent</li><li>DATABUDDY_BUSINESS_SPACE: Databuddy business space</li><li>SEMANTIC_MODEL: Semantic model</li><li>KNOWLEDGE_BASE: Knowledge base</li></ul>
     */
    public $EntityType;

    /**
     * @var string <p>Workspace ID (recommended)</p>
     */
    public $WorkspaceId;

    /**
     * @param string $EntityType <p>Entity type</p><p>Valid values:</p><ul><li>WORKFLOW: Workflow</li><li>FOLDER: Folder</li><li>FILE: File</li><li>DASHBOARD: Dashboard</li><li>COMPUTE_RESOURCE: Compute resource</li><li>NOTEBOOK_FILE: Notebook</li><li>SQL_FILE: SQL</li><li>JOB: Offline ingestion</li><li>CONNECTION: Data connection</li><li>SCIENCE_EXPERIENCE: Model experiment</li><li>SCIENCE_ML_SERVER: Model service</li><li>CHAT_BI: Intelligent analysis space</li><li>STREAM_TASK: Real-time ingestion</li><li>METRIC: Metric</li><li>AGENT: Agent</li><li>DATABUDDY_BUSINESS_SPACE: Databuddy business space</li><li>SEMANTIC_MODEL: Semantic model</li><li>KNOWLEDGE_BASE: Knowledge base</li></ul>
     * @param string $WorkspaceId <p>Workspace ID (recommended)</p>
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
        if (array_key_exists("EntityType",$param) and $param["EntityType"] !== null) {
            $this->EntityType = $param["EntityType"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }
    }
}
