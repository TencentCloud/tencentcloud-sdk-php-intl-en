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
 * ### In `TaskTypePropertyList`, `TaskTypeProperty` requires different keys and values for different task types;

### 1. NOTEBOOK task type

#### Property configuration

| Property key       | Property name          | Description                               | Required                |
| ------------ | ----------------- | ---------------------------------- | ----------------------- |
| Source       | Source              | Only 2 or 5 is supported. 2: GIT, 5: Workspace    | Yes                      |
| NotebookPath | Relative path of the Notebook | When Source is 5, it must be obtained from (ListFiles) | Required when Source is 2 or 5 |

### 2. DATA_INTEGRATION task type

#### Property configuration

| Property key                | Property name             | Description                                    | Required |
| --------------------- | -------------------- | --------------------------------------- | -------- |
| Source                | Source                 | Required: 4, indicating COS as the source                    | Yes       |
| TemplatePath          | Path of the data integration task configuration | It must be obtained from the (ListBatchIngestionTasks) API | Yes       |
| DataIntegrationTaskId | Data integration task ID       | It must be obtained from the (ListBatchIngestionTasks) API | Yes       |

### 3. RUN_WORKFLOW task type

#### Property configuration

| Property key     | Property name   | Description                          | Required |
| ---------- | ---------- | ----------------------------- | -------- |
| WorkflowId | Select a workflow | It must be obtained from the (ListWorkflows) API | Yes       |

### 4. SQL task type

#### Property configuration

| Property key          | Property name    | Description                                          | Required             |
| --------------- | ----------- | --------------------------------------------- | -------------------- |
| Source          | Source        | Only 2 or 5 is supported. Source 2: GIT, 5: workspace               | Yes                   |
| SqlPath         | SQL script path | SQL script path                                   | Required when Source is 2 |
| CodeFileName    | File name    | When Source is 5, it must be obtained from the (ListReleasedQueries) API | No                |
| CodeFileId      | File ID      | When Source is 5, it must be obtained from the (ListReleasedQueries) API | Required when Source is 5 |
| CodeFileVersion | File version    | When Source is 5, it must be obtained from the (ListReleasedQueries) API | No                |

### 5. PYTHON task type

#### Property configuration

| Property key     | Property name       | Description                                   | Required |
| ---------- | -------------- | -------------------------------------- | -------- |
| Source     | Source           | Only 2 or 5 is supported. Source 2: GIT, 5: workspace        | Yes       |
| SourcePath | Python script path | When Source is 5, it must be obtained from the (ListFiles) API | Yes       |

### 6. DATA_QUALITY (quality monitoring) task type

#### Property configuration

| Property key         | Property name         | Description                                          | Required |
| -------------- | ---------------- | --------------------------------------------- | -------- |
| Source         | Source             | Required: 4, indicating the source is COS                          | Yes       |
| TemplatePath   | Quality monitoring configuration path | Must be obtained from the (ListDataQualityTaskSummaries) API  | Yes       |
| SourceUniqueId | Quality monitoring ID       | Must be obtained from the (ListDataQualityTaskSummaries) API  | Yes       |
| ExecutionType  | Execution type         | Required: SQL                                      | Yes       |
| AfterAspect    | Post-aspect of quality task | Must be obtained from the (ListDataQualityTaskSummaries) API  | No       |
| BeforeAspect   | Pre-aspect of quality task | Must be obtained from the (ListDataQualityTaskSummaries) API  | No       |

### 7. IF_ELSE task type

#### Property configuration

| Property key     | Property name | Description            | Required |
| ---------- | -------- | --------------- | -------- |
| Conditions | Condition list | IF-ELSE condition configuration | Yes       |

### 8. FOR_EACH task type

#### Property configuration

| Property key         | Property name     | Description                               | Required |
| -------------- | ------------ | ---------------------------------- | -------- |
| MaxConcurrency | Maximum concurrency   | Maximum concurrency. Default value: 1                | Yes       |
| MaxIterations  | Maximum iterations | Maximum iterations. Default value: 1000             | Yes       |
| LoopDataArray  | Loop parameter     | Array in JSON format, or variable wrapped in {{}} | Yes       |

### 9. RAY_JOB (Ray job) task type

#### Property configuration

| Property key         | Property name             | Description                               | Required |
| -------------- | -------------------- | ---------------------------------- | -------- |
| RunMode        | Running mode             | Running mode. Valid values: SERVERLESS (pull up a cluster on demand) / DEDICATED (submit to a specified cluster). Default value: DEDICATED | Yes |
| Entrypoint     | Entrypoint command             | Entrypoint command                           | Yes       |
| JobConfig      | Job configuration             | For example, storage configuration + computing environment. To pass values, refer to the frontend page that calls UpdateWorkflow when saving a Ray job task. For Image, call the DLC ListImages API and obtain the Url field | Required when RunMode is SERVERLESS |
| ClusterId      | Ray cluster             | Select from the list of Ray clusters (engines) configured under the selected computing resource. You can obtain the list through the computing resource-related APIs | Required when RunMode is DEDICATED |
| Source         | Task source             | Task source. Valid values: 1 (local file) / 5 (workspace) | Yes |
| JobPackage     | Task source file address     | Task source path: If Source is 1, store the COS address of the locally uploaded file (.zip / .py files supported); if Source is 5, store the path of the selected workspace file/folder | Yes |
| JobPackageName | Local file name of the task source   | Local file name of the task source                 | Required when Source is 1 |
| CodeFileId     | Code file ID           | If Source is 5, obtain the ID of the selected file/folder from the workspace file selection component | Required when Source is 5 |
| WorkspaceEntryType | Workspace entry type | If Source is 5, the type of the selected workspace entry: FILE (file) / FOLDER (folder). It is automatically written by the frontend selector based on the selected target | Required when Source is 5 |

### RuntimePropertyList
<p>List of task runtime parameters, used to configure computing resources for task running. It is distinguished from TaskTypePropertyList (task extended properties): TaskTypePropertyList carries the business configuration of the task itself (such as script source and path), while RuntimePropertyList carries the resource configuration for task running (such as resource mode, CU specification, and number of executors).</p>
<p>It is mainly applicable to task types that require computing resource configuration (such as NOTEBOOK and PYTHON).</p>
<p>The specific property keys that can be filled in are subject to the task type property configuration, which can be obtained through the ListWorkflowTaskTypeProperties API (property items with propertyType as RUNTIME). Description of common runtime parameter keys:</p>

| Property key | Property name | Description | Required (when the linkage condition is met) | Default value |
| ---------- | -------------- | ---------------------------------- | -------- | -------- |
| ResourceMode | Resource mode | 1: distributed; 2: single-node | Yes | 1 |
| ConfigType | Configuration type | DEFAULT: default configuration; CUSTOM: custom configuration | Yes | DEFAULT |
| ExecutorAllocation | Executor allocation mode | DYNAMIC: dynamic allocation; FIXED: fixed allocation | Yes (when distributed and custom configuration is used) | DYNAMIC |
| ExecutorMinNum | Minimum number of executors | Positive integer | Yes (when dynamic allocation is used) | 1 |
| ExecutorMaxNum | Maximum number of executors | Positive integer | Yes (when dynamic allocation is used) | 1 |
| ExecutorFixedNum | Fixed number of executors | Positive integer | No (when fixed allocation is used) | - |
| ExecutorCU | Executor resource specification | small / medium / large / xlarge / 4xlarge | No (when distributed and custom configuration is used) | - |
| DriverCU | Driver resource specification | small / medium / large / xlarge / 4xlarge | No (when distributed and custom configuration is used, or in single-node mode) | - |
| ExecutorGPU | Number of Executor GPUs | 0 indicates that no GPU is used | No (when distributed and custom configuration is used) | - |
| DriverGPU | Number of Driver GPUs | 0 indicates that no GPU is used | No (when distributed and custom configuration is used) | - |
| Style | Configuration style | UI / JSON | Yes (when custom configuration is used) | UI |

<p>Supplementary notes:</p>
<p>1. "Required" refers to the required marker in the attribute configuration. Required validation is triggered only when the attribute linkage conditions (such as ResourceMode=1 and ConfigType=CUSTOM) are met;</p>
<p>2. When ConfigType is DEFAULT, call the ListComputeResourceOptions API to obtain the default specification values of the selected compute resource, and fill them into the runtime parameters (ExecutorCU, DriverCU, ExecutorMinNum, ExecutorMaxNum, etc.) before passing them in. When ConfigType is CUSTOM, the runtime parameters are specified by the caller;</p>
 *
 * @method string getTaskTypeName() Obtain <p>Task type: SQL: Used to execute SQL queries and data processing operations; DATA_INTEGRATION: Used for offline data integration operations; NOTEBOOK: Used to run Notebook scripts; RUN_WORKFLOW: Used to execute nested workflows; PYTHON: Used to run Python scripts; RAY_JOB: Used to run Ray jobs; DATA_QUALITY: Used for data quality monitoring; IF_ELSE: Used for conditional branch judgment; FOR_EACH: Used for loop traversal execution;</p>
 * @method void setTaskTypeName(string $TaskTypeName) Set <p>Task type: SQL: Used to execute SQL queries and data processing operations; DATA_INTEGRATION: Used for offline data integration operations; NOTEBOOK: Used to run Notebook scripts; RUN_WORKFLOW: Used to execute nested workflows; PYTHON: Used to run Python scripts; RAY_JOB: Used to run Ray jobs; DATA_QUALITY: Used for data quality monitoring; IF_ELSE: Used for conditional branch judgment; FOR_EACH: Used for loop traversal execution;</p>
 * @method TaskTypeNotebookExt getNotebook() Obtain <p>Notebook type extension information</p>
 * @method void setNotebook(TaskTypeNotebookExt $Notebook) Set <p>Notebook type extension information</p>
 * @method array getTaskTypePropertyList() Obtain <p>List of task extension attributes. For details, see the description of TaskType.TaskPropertyList.</p>
 * @method void setTaskTypePropertyList(array $TaskTypePropertyList) Set <p>List of task extension attributes. For details, see the description of TaskType.TaskPropertyList.</p>
 * @method array getRuntimePropertyList() Obtain <p>List of runtime attributes. For details, see the description of TaskType.RuntimePropertyList.</p>
 * @method void setRuntimePropertyList(array $RuntimePropertyList) Set <p>List of runtime attributes. For details, see the description of TaskType.RuntimePropertyList.</p>
 */
class TaskType extends AbstractModel
{
    /**
     * @var string <p>Task type: SQL: Used to execute SQL queries and data processing operations; DATA_INTEGRATION: Used for offline data integration operations; NOTEBOOK: Used to run Notebook scripts; RUN_WORKFLOW: Used to execute nested workflows; PYTHON: Used to run Python scripts; RAY_JOB: Used to run Ray jobs; DATA_QUALITY: Used for data quality monitoring; IF_ELSE: Used for conditional branch judgment; FOR_EACH: Used for loop traversal execution;</p>
     */
    public $TaskTypeName;

    /**
     * @var TaskTypeNotebookExt <p>Notebook type extension information</p>
     * @deprecated
     */
    public $Notebook;

    /**
     * @var array <p>List of task extension attributes. For details, see the description of TaskType.TaskPropertyList.</p>
     */
    public $TaskTypePropertyList;

    /**
     * @var array <p>List of runtime attributes. For details, see the description of TaskType.RuntimePropertyList.</p>
     */
    public $RuntimePropertyList;

    /**
     * @param string $TaskTypeName <p>Task type: SQL: Used to execute SQL queries and data processing operations; DATA_INTEGRATION: Used for offline data integration operations; NOTEBOOK: Used to run Notebook scripts; RUN_WORKFLOW: Used to execute nested workflows; PYTHON: Used to run Python scripts; RAY_JOB: Used to run Ray jobs; DATA_QUALITY: Used for data quality monitoring; IF_ELSE: Used for conditional branch judgment; FOR_EACH: Used for loop traversal execution;</p>
     * @param TaskTypeNotebookExt $Notebook <p>Notebook type extension information</p>
     * @param array $TaskTypePropertyList <p>List of task extension attributes. For details, see the description of TaskType.TaskPropertyList.</p>
     * @param array $RuntimePropertyList <p>List of runtime attributes. For details, see the description of TaskType.RuntimePropertyList.</p>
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
        if (array_key_exists("TaskTypeName",$param) and $param["TaskTypeName"] !== null) {
            $this->TaskTypeName = $param["TaskTypeName"];
        }

        if (array_key_exists("Notebook",$param) and $param["Notebook"] !== null) {
            $this->Notebook = new TaskTypeNotebookExt();
            $this->Notebook->deserialize($param["Notebook"]);
        }

        if (array_key_exists("TaskTypePropertyList",$param) and $param["TaskTypePropertyList"] !== null) {
            $this->TaskTypePropertyList = [];
            foreach ($param["TaskTypePropertyList"] as $key => $value){
                $obj = new TaskTypeProperty();
                $obj->deserialize($value);
                array_push($this->TaskTypePropertyList, $obj);
            }
        }

        if (array_key_exists("RuntimePropertyList",$param) and $param["RuntimePropertyList"] !== null) {
            $this->RuntimePropertyList = [];
            foreach ($param["RuntimePropertyList"] as $key => $value){
                $obj = new TaskTypeProperty();
                $obj->deserialize($value);
                array_push($this->RuntimePropertyList, $obj);
            }
        }
    }
}
