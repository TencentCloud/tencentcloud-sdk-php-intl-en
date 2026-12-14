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

namespace TencentCloud\Databuddy\V20260715;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Databuddy\V20260715\Models as Models;

/**
 * @method Models\AddConsoleUsersResponse AddConsoleUsers(Models\AddConsoleUsersRequest $req) This API is used to add a console user. This is a console-level API and can only be called in the central region: for the China site, pass in `ap-guangzhou`; for the international site, pass in `ap-singapore`. Calling this API in other regions will return `UnsupportedRegion`.
 * @method Models\AddWorkspaceGroupsResponse AddWorkspaceGroups(Models\AddWorkspaceGroupsRequest $req) This API is used to add a workspace user group.
 * @method Models\AddWorkspaceUsersResponse AddWorkspaceUsers(Models\AddWorkspaceUsersRequest $req) This API is used to create user groups.
 * @method Models\BatchAttachAssetTagResponse BatchAttachAssetTag(Models\BatchAttachAssetTagRequest $req) This API is used to tag multiple assets in batches, process them independently by asset dimension, and support simultaneous updates of asset-level tags and field-level tags.
 * @method Models\CreateAnalysisSpaceResponse CreateAnalysisSpace(Models\CreateAnalysisSpaceRequest $req) This API is used to create an analysis space and bind four types of resources: TABLE, SEMANTIC_MODEL, ENTITY, and LOGICAL_VIEW. The backend validates the format of ResourceId and the validity of upstream resources by resource type. If the creation succeeds, AnalysisSpaceId is returned.
 * @method Models\CreateCatalogResponse CreateCatalog(Models\CreateCatalogRequest $req) This API is used to create a data catalog.
 * @method Models\CreateConsoleGroupResponse CreateConsoleGroup(Models\CreateConsoleGroupRequest $req) This API is used to create a console user group. This is a console-level API and can only be called in central regions: for the China site, pass in ap-guangzhou; for the international site, pass in ap-singapore. If it is called in other regions, UnsupportedRegion will be returned.
 * @method Models\CreateExperimentResponse CreateExperiment(Models\CreateExperimentRequest $req) This API is used to create an experiment. An experiment is a container for MLflow training tracking, used to hold training run records and logged models. It supports five types: MACHINE_LEARNING/CLASSIFICATION/REGRESSION/FORECASTING/AGENT. For AutoML types (classification/regression/time-series forecasting), AutoMlConf and TrainingData must also be passed in.
 * @method Models\CreateFileResponse CreateFile(Models\CreateFileRequest $req) This API is used to create a file (Notebook, SQL, Python, etc.) in the workspace file tree of Studio (unified development IDE). After successful creation, the complete metadata of the file is returned.

**Prerequisites**
1. The workspace corresponding to `WorkspaceId` exists, and the caller is a member of the workspace;
2. The parent folder corresponding to `ParentFolderPath` must exist, and the caller must have write permission on it (pass `/` for the root directory);
3. `FileName` must be unique within the same parent folder (including the file extension);
4. The extension of `FileName` must match `FileType` (`.ipynb` ↔ `NOTEBOOK_FILE`, `.sql` ↔ `SQL_FILE`);
5. To create a file with content, pass the content through `Storage` (for large files, use COS transfer; for small files, put the content in `Storage.Content`).
 * @method Models\CreateFolderResponse CreateFolder(Models\CreateFolderRequest $req) Create a folder
 * @method Models\CreateLocationResponse CreateLocation(Models\CreateLocationRequest $req) This API is used to create a storage location.
Use case: This API is used to create a new storage location in a data lake warehouse.
 * @method Models\CreateModelResponse CreateModel(Models\CreateModelRequest $req) This API is used to create a model.
 * @method Models\CreateModelVersionResponse CreateModelVersion(Models\CreateModelVersionRequest $req) This API is used to create a model version.
 * @method Models\CreateQueryResponse CreateQuery(Models\CreateQueryRequest $req) This API is used to create a SQL script.
 * @method Models\CreateScheduledTaskResponse CreateScheduledTask(Models\CreateScheduledTaskRequest $req) This API is used to create a scheduled task.
 * @method Models\CreateSchemaResponse CreateSchema(Models\CreateSchemaRequest $req) This API is used to create a schema.
 * @method Models\CreateTagsResponse CreateTags(Models\CreateTagsRequest $req) This API is used to create tags and supports creating tags and their tag values in batches.
 * @method Models\CreateVolumeResponse CreateVolume(Models\CreateVolumeRequest $req) This API is used to create a volume.
 * @method Models\CreateWorkflowResponse CreateWorkflow(Models\CreateWorkflowRequest $req) This API is used to create a workflow.
 * @method Models\CreateWorkspaceResponse CreateWorkspace(Models\CreateWorkspaceRequest $req) This API is used to create a workspace. This is a console-level API and can only be called in central regions: for the China site, pass in ap-guangzhou; for the international site, pass in ap-singapore. If it is called in other regions, UnsupportedRegion will be returned.
 * @method Models\CreateWorkspaceRoleResponse CreateWorkspaceRole(Models\CreateWorkspaceRoleRequest $req) Creates a workspace role
 * @method Models\DeleteAnalysisSpaceResponse DeleteAnalysisSpace(Models\DeleteAnalysisSpaceRequest $req) This API is used to delete an analysis space (soft delete). AnalysisSpaceId can be obtained through CreateAnalysisSpace, ListAnalysisSpaces, or GetAnalysisSpace.
 * @method Models\DeleteCatalogResponse DeleteCatalog(Models\DeleteCatalogRequest $req) This API is used to delete a catalog.
 * @method Models\DeleteComputeResponse DeleteCompute(Models\DeleteComputeRequest $req) This API is used to delete a compute resource.
 * @method Models\DeleteConsoleGroupsResponse DeleteConsoleGroups(Models\DeleteConsoleGroupsRequest $req) This API is used to delete a console user group. This is a console-level API and can only be called in the central region: for the China site, pass in `ap-guangzhou`; for the international site, pass in `ap-singapore`. Calling this API in other regions will return `UnsupportedRegion`.
 * @method Models\DeleteFileResponse DeleteFile(Models\DeleteFileRequest $req) This API is used to move a file to the recycle bin (soft delete) and clear the version records and execution result snapshots of the file.

**Prerequisites**
1. The file corresponding to `FileId` must exist and be in the active state;
2. The caller must have the delete permission on the file;
3. The file is not referenced by any workflow task.

**Error codes (the Module is `Studio` for all)**

| Error Code | InnerCode | Description | Suggestion |
| --- | --- | --- | --- |
| `MissingParameter.WorkspaceId` | 1030001 | `WorkspaceId` is missing. | Pass in `WorkspaceId`. |
| `MissingParameter.FileId` | 1030003 | `FileId` is missing. | Pass in `FileId`. |
| `InvalidParameterValue.FileType` | 1030102 | The value of `FileType` is not supported. | Set `FileType` to `FILE`, `NOTEBOOK_FILE`, or `SQL_FILE`. |
| `ResourceNotFound.FileNotFound` | 1030203 | The file does not exist or has been deleted. | Check `FileId`. |
| `ResourceInUse.FileReferencedByTask` | 1030204 | The file is referenced by a workflow task and cannot be deleted. | Remove the reference from the task before deleting the file. |
| `UnauthorizedOperation.FileDeleteDenied` | 1030303 | You do not have the delete permission on the file. | Contact the file owner or workspace administrator for authorization. |
| `InternalError` | 1030900 | An internal service error occurred. | Contact support with the RequestId. |
 * @method Models\DeleteFolderResponse DeleteFolder(Models\DeleteFolderRequest $req) Delete folder
 * @method Models\DeleteModelResponse DeleteModel(Models\DeleteModelRequest $req) This API is used to delete a model.
 * @method Models\DeleteQueryResponse DeleteQuery(Models\DeleteQueryRequest $req) This API is used to delete a SQL script.
 * @method Models\DeleteScheduledTaskResponse DeleteScheduledTask(Models\DeleteScheduledTaskRequest $req) This API is used to delete a scheduled task.
 * @method Models\DeleteSchemaResponse DeleteSchema(Models\DeleteSchemaRequest $req) This API is used to delete a schema.
 * @method Models\DeleteSemanticModelResponse DeleteSemanticModel(Models\DeleteSemanticModelRequest $req) This API is used to delete a semantic entity (in YAML format).
 * @method Models\DeleteTableResponse DeleteTable(Models\DeleteTableRequest $req) This API is used to delete a table.
 * @method Models\DeleteTagsResponse DeleteTags(Models\DeleteTagsRequest $req) This API is used to delete tags in batches. Governance tags are converted to custom tags instead of being physically deleted.
 * @method Models\DeleteViewResponse DeleteView(Models\DeleteViewRequest $req) This API is used to delete a view.
 * @method Models\DeleteVolumeResponse DeleteVolume(Models\DeleteVolumeRequest $req) This API is used to delete a data volume.
 * @method Models\DeleteWorkflowResponse DeleteWorkflow(Models\DeleteWorkflowRequest $req) Deletes a workflow
 * @method Models\DeleteWorkspaceResponse DeleteWorkspace(Models\DeleteWorkspaceRequest $req) Delete a workspace.
 * @method Models\DeleteWorkspaceRoleResponse DeleteWorkspaceRole(Models\DeleteWorkspaceRoleRequest $req) Delete a workspace role.
 * @method Models\DisableSemanticModelResponse DisableSemanticModel(Models\DisableSemanticModelRequest $req) This API is used to take a semantic entity offline (in YAML format).
 * @method Models\EnableSemanticModelResponse EnableSemanticModel(Models\EnableSemanticModelRequest $req) This API is used to bring a semantic entity online (in YAML format).
 * @method Models\ExportSemanticModelResponse ExportSemanticModel(Models\ExportSemanticModelRequest $req) This API is used to export semantic assets in YAML format.
 * @method Models\GetAnalysisSpaceResponse GetAnalysisSpace(Models\GetAnalysisSpaceRequest $req) This API is used to obtain the details of an analysis space (basic information only, excluding the resource list). To obtain the resource list, call ListAnalysisSpaceResources.
 * @method Models\GetAssetTagsResponse GetAssetTags(Models\GetAssetTagsRequest $req) This API is used to query the tag information of assets in batches.
 * @method Models\GetCatalogResponse GetCatalog(Models\GetCatalogRequest $req) This API is used to query catalog details.
 * @method Models\GetFileResponse GetFile(Models\GetFileRequest $req) This API is used to obtain file metadata, optionally including file content, and supports reading historical snapshots by version.

**Prerequisites**
1. Pass in either `FileId` or `FilePath`, at least one is required. If both are passed in, `FileId` takes precedence;
2. The corresponding file must exist, and the caller must have read permission on the file;
3. If `VersionId` is passed in, the version must exist.

**Error codes (the Module for all is `Studio`)**

| Error Code | InnerCode | Description | Troubleshooting Suggestion |
| --- | --- | --- | --- |
| `MissingParameter.WorkspaceId` | 1030001 | `WorkspaceId` is missing. | Pass in `WorkspaceId`. |
| `MissingParameter.FileId` | 1030003 | Both `FileId` and `FilePath` are empty. | Pass in either `FileId` or `FilePath`, at least one is required. |
| `InvalidParameterValue.FileType` | 1030102 | The value of `FileType` is not supported. | Set `FileType` to `FILE`, `NOTEBOOK_FILE`, or `SQL_FILE`. |
| `ResourceNotFound.FileNotFound` | 1030203 | The file does not exist or has been deleted. | Check `FileId` or `FilePath`. |
| `ResourceNotFound.FileVersionNotFound` | 1030205 | The specified file version does not exist. | Check `VersionId`, or call `ListFileVersions` to obtain it. |
| `UnauthorizedOperation.FileReadDenied` | 1030304 | You do not have read permission on the file. | Contact the file owner or workspace administrator for authorization. |
| `InternalError` | 1030900 | Internal service error. | Contact support with the `RequestId`. |
 * @method Models\GetFolderResponse GetFolder(Models\GetFolderRequest $req) Get folder details.
 * @method Models\GetModelResponse GetModel(Models\GetModelRequest $req) This API is used to obtain model details.
 * @method Models\GetModelVersionResponse GetModelVersion(Models\GetModelVersionRequest $req) This API is used to obtain model version details.
 * @method Models\GetQueryResponse GetQuery(Models\GetQueryRequest $req) This API is used to obtain SQL script details.
 * @method Models\GetQueryRunResponse GetQueryRun(Models\GetQueryRunRequest $req) This API is used to obtain the result of an SQL script execution record.
 * @method Models\GetSchemaResponse GetSchema(Models\GetSchemaRequest $req) This API is used to query schema details.
 * @method Models\GetSemanticModelResponse GetSemanticModel(Models\GetSemanticModelRequest $req) This API is used to query the details of a semantic model.
 * @method Models\GetTableResponse GetTable(Models\GetTableRequest $req) This API is used to query table details.
 * @method Models\GetTablesResponse GetTables(Models\GetTablesRequest $req) This API is used to obtain table metadata in batches. Use case: obtain detailed metadata of tables in batches based on a list of full table names (catalogName.schemaName.tableName). Prerequisites: read permission on the corresponding workspace is required, and only tables in catalogs for which the current workspace has permissions are returned. Permission check: filter tables by obtaining authorized catalog names through getAuthedCatalogNames. Tables that are not within the permission scope are silently skipped. Limitation: FullNames supports a maximum of 20 full table names.
 * @method Models\GetTagsResponse GetTags(Models\GetTagsRequest $req) This API is used to query tag names and tag values in batches by tag ID and value ID. The results correspond to the order of the requested QueryItems.
 * @method Models\GetViewResponse GetView(Models\GetViewRequest $req) This API is used to query view details.
 * @method Models\GetVolumeResponse GetVolume(Models\GetVolumeRequest $req) This API is used to get model details.
 * @method Models\GetWorkflowResponse GetWorkflow(Models\GetWorkflowRequest $req) This API is used to query workflow details.
 * @method Models\GetWorkflowRunResponse GetWorkflowRun(Models\GetWorkflowRunRequest $req) Queries workflow running details.
 * @method Models\GetWorkflowTaskRunResponse GetWorkflowTaskRun(Models\GetWorkflowTaskRunRequest $req) Query task execution details
 * @method Models\GetWorkspaceResponse GetWorkspace(Models\GetWorkspaceRequest $req) Queries the details of a workspace.
 * @method Models\GrantEntityPermissionResponse GrantEntityPermission(Models\GrantEntityPermissionRequest $req) This API is used to grant operation permissions to entities in batches.
 * @method Models\KillWorkflowRunResponse KillWorkflowRun(Models\KillWorkflowRunRequest $req) This API is used to terminate a workflow run.
 * @method Models\ListAnalysisSpacesResponse ListAnalysisSpaces(Models\ListAnalysisSpacesRequest $req) This API is used to query the list of analysis spaces with page-based pagination. Enterprise sharing: visible to all members in the same workspace of the enterprise. The list is sorted by creation time in descending order.
 * @method Models\ListCatalogNamesResponse ListCatalogNames(Models\ListCatalogNamesRequest $req) This API is used to query the data catalog name list by page.
 * @method Models\ListCatalogsResponse ListCatalogs(Models\ListCatalogsRequest $req) This API is used to obtain a paginated list of data catalogs.
 * @method Models\ListConsoleGroupUsersResponse ListConsoleGroupUsers(Models\ListConsoleGroupUsersRequest $req) Queries the console user group member list. This API is a console-level API and is only supported in the central region: use ap-guangzhou for the Chinese site and ap-singapore for the international site. Calls from other regions will return UnsupportedRegion.
 * @method Models\ListConsoleGroupsResponse ListConsoleGroups(Models\ListConsoleGroupsRequest $req) Queries the console user group list. This API is a console-level API and is only supported in the central region: use ap-guangzhou for the Chinese site and ap-singapore for the international site. Calls from other regions will return UnsupportedRegion.
 * @method Models\ListConsoleRolesResponse ListConsoleRoles(Models\ListConsoleRolesRequest $req) Queries the console role list. This API is a console-level API and is only supported in the central region: use ap-guangzhou for the Chinese site and ap-singapore for the international site. Calls from other regions will return UnsupportedRegion.
 * @method Models\ListConsoleUsersResponse ListConsoleUsers(Models\ListConsoleUsersRequest $req) Queries the console user list. This API is a console-level API and is only supported in the central region: use ap-guangzhou for the Chinese site and ap-singapore for the international site. Calls from other regions will return UnsupportedRegion.
 * @method Models\ListEntityPermissionScopesResponse ListEntityPermissionScopes(Models\ListEntityPermissionScopesRequest $req) This API is used to query entity permission types.
 * @method Models\ListEntityPermissionsResponse ListEntityPermissions(Models\ListEntityPermissionsRequest $req) This API is used to query the list of authorized entities.
 * @method Models\ListEntityTypeMetasResponse ListEntityTypeMetas(Models\ListEntityTypeMetasRequest $req) This API is used to query all supported entity types and their display names.
 * @method Models\ListFeatureTablesResponse ListFeatureTables(Models\ListFeatureTablesRequest $req) This API is used to query the feature table list.
 * @method Models\ListFilesResponse ListFiles(Models\ListFilesRequest $req) Get the folder and file list
 * @method Models\ListLocationsResponse ListLocations(Models\ListLocationsRequest $req) This API is used to query the storage location list by page.
Use case: This API is used to query the storage location details list in a data lake warehouse by page, with support for pattern matching and snapshot pagination.
 * @method Models\ListModelsResponse ListModels(Models\ListModelsRequest $req) This API is used to obtain model information by page.
 * @method Models\ListQueriesResponse ListQueries(Models\ListQueriesRequest $req) This API is used to obtain the SQL script list.
 * @method Models\ListQueryRunsResponse ListQueryRuns(Models\ListQueryRunsRequest $req) This API is used to obtain all running records of a SQL script.
 * @method Models\ListReleasedQueriesResponse ListReleasedQueries(Models\ListReleasedQueriesRequest $req) This API is used to obtain the list of published SQL scripts.
 * @method Models\ListScheduledTaskLogsResponse ListScheduledTaskLogs(Models\ListScheduledTaskLogsRequest $req) This API is used to query the execution record list.
 * @method Models\ListScheduledTasksResponse ListScheduledTasks(Models\ListScheduledTasksRequest $req) This API is used to query the scheduled task list in a workspace by page. It supports filtering by SessionType, AnalysisSpaceId, and TaskName. The response contains the complete task details, including SkillIds and MCPIds.
 * @method Models\ListSchemaNamesResponse ListSchemaNames(Models\ListSchemaNamesRequest $req) This API is used to query the database name list by page.
 * @method Models\ListSchemasResponse ListSchemas(Models\ListSchemasRequest $req) This API is used to get the schema list.
 * @method Models\ListSemanticModelsResponse ListSemanticModels(Models\ListSemanticModelsRequest $req) This API is used to query the list of semantic models.
 * @method Models\ListTableNamesResponse ListTableNames(Models\ListTableNamesRequest $req) This API is used to query the data table name list by page.
 * @method Models\ListTablesResponse ListTables(Models\ListTablesRequest $req) This API is used to get the table list.
 * @method Models\ListTagsResponse ListTags(Models\ListTagsRequest $req) This API is used to query the tag list. It supports filtering by conditions and includes pagination.
 * @method Models\ListViewNamesResponse ListViewNames(Models\ListViewNamesRequest $req) This API is used to query the list of view names with pagination.
 * @method Models\ListViewsResponse ListViews(Models\ListViewsRequest $req) This API is used to obtain the view list.
 * @method Models\ListVolumesResponse ListVolumes(Models\ListVolumesRequest $req) This API is used to obtain volume information with pagination.
 * @method Models\ListWorkflowRunsResponse ListWorkflowRuns(Models\ListWorkflowRunsRequest $req) This API is used to list workflow runs.
 * @method Models\ListWorkflowTaskRunsResponse ListWorkflowTaskRuns(Models\ListWorkflowTaskRunsRequest $req) Query the historical operation list of workflow tasks
 * @method Models\ListWorkflowsResponse ListWorkflows(Models\ListWorkflowsRequest $req) This API is used to query the list of workflows.
 * @method Models\ListWorkspaceGroupUsersResponse ListWorkspaceGroupUsers(Models\ListWorkspaceGroupUsersRequest $req) This API is used to query the list of users in a workspace user group.
 * @method Models\ListWorkspaceGroupsResponse ListWorkspaceGroups(Models\ListWorkspaceGroupsRequest $req) This API is used to query the list of user groups in a workspace.
 * @method Models\ListWorkspaceRolesResponse ListWorkspaceRoles(Models\ListWorkspaceRolesRequest $req) This API is used to query the list of workspace roles.
 * @method Models\ListWorkspaceUsersResponse ListWorkspaceUsers(Models\ListWorkspaceUsersRequest $req) Queries the list of users in a workspace.
 * @method Models\ListWorkspacesResponse ListWorkspaces(Models\ListWorkspacesRequest $req) This API is used to query the workspace list. This is a console-level API and can only be called in the central region: for the China site, pass in `ap-guangzhou`; for the international site, pass in `ap-singapore`. Calling this API in other regions will return `UnsupportedRegion`.
 * @method Models\PublishQueryResponse PublishQuery(Models\PublishQueryRequest $req) This API is used to publish a SQL script.
 * @method Models\RemoveConsoleUsersResponse RemoveConsoleUsers(Models\RemoveConsoleUsersRequest $req) <p>This API is used to remove console users in batches (up to 10 at a time; if any precheck fails, the entire request is rejected; during execution, a single failure does not interrupt subsequent deletions, and the final result is determined by SuccessUins/FailItems). This is a console-level API and can only be called in the central region: for the China site, pass in ap-guangzhou; for the international site, pass in ap-singapore. Calling it in other regions returns UnsupportedRegion.</p>
 * @method Models\RemoveWorkspaceGroupsResponse RemoveWorkspaceGroups(Models\RemoveWorkspaceGroupsRequest $req) Remove a user group from a workspace.
 * @method Models\RemoveWorkspaceUsersResponse RemoveWorkspaceUsers(Models\RemoveWorkspaceUsersRequest $req) <p>This API is used to remove workspace users in batches (up to 10 at a time). The failure of a single UIN does not affect the removal of other UINs. The success or failure is determined by SuccessUins/FailItems.</p>
 * @method Models\RerunWorkflowRunResponse RerunWorkflowRun(Models\RerunWorkflowRunRequest $req) Rerun a workflow
 * @method Models\RevokeEntityPermissionResponse RevokeEntityPermission(Models\RevokeEntityPermissionRequest $req) This API is used to revoke entity operation permissions in batches.
 * @method Models\RunWorkflowResponse RunWorkflow(Models\RunWorkflowRequest $req) Runs the workflow
 * @method Models\SearchAssetResponse SearchAsset(Models\SearchAssetRequest $req) This API is used to perform unified asset search.
 * @method Models\StartComputeResponse StartCompute(Models\StartComputeRequest $req) This API is used to start a compute resource.
 * @method Models\StopComputeResponse StopCompute(Models\StopComputeRequest $req) This API is used to stop a compute resource.
 * @method Models\UnbindWorkflowBundleResponse UnbindWorkflowBundle(Models\UnbindWorkflowBundleRequest $req) Unbind workflow Bundle info
Description: This interface is semantically equivalent to Detach in the standard verb list. The name Unbind is retained for compatibility with existing product forms.
 * @method Models\UpdateAnalysisSpaceResponse UpdateAnalysisSpace(Models\UpdateAnalysisSpaceRequest $req) This API is used to update the basic information of an analysis space, including its name, description, and sample questions. If Name and Description are not passed in, they remain unchanged. ExampleQuestions is a required field and overwrites the existing value. To update resource binding, call UpdateAnalysisSpaceResources.
 * @method Models\UpdateCatalogResponse UpdateCatalog(Models\UpdateCatalogRequest $req) This API is used to modify data catalog information.
Use case: Modify the comment of a data catalog. Pass the `NewComment` field as needed.
Prerequisite: The data catalog must exist.
 * @method Models\UpdateConsoleGroupResponse UpdateConsoleGroup(Models\UpdateConsoleGroupRequest $req) This API is used to modify a console user group. This is a console-level API and can only be called in the central region: for the China site, pass in ap-guangzhou; for the international site, pass in ap-singapore. If it is called in other regions, UnsupportedRegion will be returned.
 * @method Models\UpdateConsoleUsersResponse UpdateConsoleUsers(Models\UpdateConsoleUsersRequest $req) This API is used to modify a console user role. This is a console-level API and can only be called in the central region: for the China site, pass in ap-guangzhou; for the international site, pass in ap-singapore. If it is called in other regions, UnsupportedRegion will be returned.
 * @method Models\UpdateEntityPermissionResponse UpdateEntityPermission(Models\UpdateEntityPermissionRequest $req) This API is used to update entity operation permissions in batches.
 * @method Models\UpdateFileResponse UpdateFile(Models\UpdateFileRequest $req) Update file contents and running configuration (computational resource, default catalog/schema, parameters), and return the file metadata after the update.

**Prerequisite**
1. The file corresponding to FileId must exist and be in active status;
2. The caller has write permission on the file;
3. To update only the configuration, do not pass in Storage. To update only the content, do not pass in FileConfig.
4. If FileConfig.ResourceId is not empty, the match between the resource type and file type will be validated.

**Error codes (Module: `Studio`)**

| Error Code (Code) | InnerCode | Description | Handling Suggestions |
| --- | --- | --- | --- |
| `MissingParameter.WorkspaceId` | 1030001 | lack of WorkspaceId | Please input WorkspaceId |
| `MissingParameter.FileId` | 1030003 | lack of FileId | Please import FileId |
| `InvalidParameterValue.FileType` | 1030102 | FileType value not supported | FileType takes FILE/NOTEBOOK_FILE/SQL_FILE |
| `InvalidParameterValue.ResourceId` | 1030104 | Compute resource type and file type mismatch | Select a computational resource for Python/Notebook and a data analysis resource for SQL |
| `ResourceNotFound.FileNotFound` | 1030203 | File does not exist or has been deleted | confirm the FileId or call GetFile to check the file status |
| `UnauthorizedOperation.FileWriteDenied` | 1030302 | No write permission for this file | Contact the file owner or space admin for authorization |
| `FailedOperation.FileStorageUpdateFailed` | 1030401 | Failed to write file content to storage | Try again later. If the failure persists, contact support with the RequestId. |
| `InternalError` | 1030900 | Internal service error | Please carry the RequestId and contact support |
 * @method Models\UpdateFolderResponse UpdateFolder(Models\UpdateFolderRequest $req) Update folder (supports rename and move)
 * @method Models\UpdateLocationResponse UpdateLocation(Models\UpdateLocationRequest $req) Modify the storage location
Use case: Modify the name, description, or attribute information of a storage location
Prerequisite: The storage location name must exist
Error code: MetaLakeNotFound - The storage location does not exist.
 * @method Models\UpdateModelVersionResponse UpdateModelVersion(Models\UpdateModelVersionRequest $req) This API is used to modify model version information.
Use case: Modify the alias or comment of a model version. Pass the corresponding fields as needed.
Prerequisite: The model version must exist.
 * @method Models\UpdateQueryResponse UpdateQuery(Models\UpdateQueryRequest $req) This API is used to update a SQL script.
 * @method Models\UpdateScheduledTaskResponse UpdateScheduledTask(Models\UpdateScheduledTaskRequest $req) This API is used to update a scheduled task (PATCH semantics; only fields that need to be updated are passed in). If SkillIds/ModelId changes, the sandbox Runtime is rebuilt at the next execution. If MCPIds changes, only the prompt soft guidance is refreshed, and the Runtime is not rebuilt. For tri-state fields (SkillIds and MCPIds): if not passed in, the original values are retained; if an empty string is passed in, the values are cleared; if a non-empty value is passed in, the values are overwritten.
 * @method Models\UpdateSchemaResponse UpdateSchema(Models\UpdateSchemaRequest $req) This API is used to modify schema information.
Use case: This API is used to modify the comment of a schema. Pass in the NewComment field as needed.
Prerequisite: The schema must exist.
 * @method Models\UpdateTableResponse UpdateTable(Models\UpdateTableRequest $req) This API is used to modify table information.
Use case: Modify the name or comment of a table by passing in the NewName/NewComment fields as needed.
Prerequisite: The table must exist.
 * @method Models\UpdateTableColumnResponse UpdateTableColumn(Models\UpdateTableColumnRequest $req) This API is used to modify the description of a table field.
Use case: Modify the comments of one or more fields in a table.
Prerequisites: The user must have write permission on the target table. The field names must exist in the target table.
 * @method Models\UpdateTagsResponse UpdateTags(Models\UpdateTagsRequest $req) This API is used to modify the basic information and values of a tag.
 * @method Models\UpdateWorkflowResponse UpdateWorkflow(Models\UpdateWorkflowRequest $req) Updating a Workflow
 * @method Models\UpdateWorkspaceResponse UpdateWorkspace(Models\UpdateWorkspaceRequest $req) This API is used to modify a workspace. This is a console-level API and can only be called in central regions: for the China site, pass in ap-guangzhou; for the international site, pass in ap-singapore. If it is called in other regions, UnsupportedRegion will be returned.
 * @method Models\UpdateWorkspaceGroupsRolesResponse UpdateWorkspaceGroupsRoles(Models\UpdateWorkspaceGroupsRolesRequest $req) This API is used to update the role of a user group in a workspace.
 * @method Models\UpdateWorkspaceGroupsTagsResponse UpdateWorkspaceGroupsTags(Models\UpdateWorkspaceGroupsTagsRequest $req) This API is used to modify the user group tag of a workspace.
 * @method Models\UpdateWorkspaceRoleResponse UpdateWorkspaceRole(Models\UpdateWorkspaceRoleRequest $req) Updates a workspace role
 * @method Models\UpdateWorkspaceUsersRolesResponse UpdateWorkspaceUsersRoles(Models\UpdateWorkspaceUsersRolesRequest $req) This API is used to modify the role of a user in a workspace.
 * @method Models\UpdateWorkspaceUsersTagsResponse UpdateWorkspaceUsersTags(Models\UpdateWorkspaceUsersTagsRequest $req) This API is used to modify the user tag of a workspace.
This API performs a full overwrite modification: each call replaces all directly bound tags of the specified user with the Tags in the request, rather than appending incrementally.
1. If Tags (including TagId/TagValueId) are passed in: replace with this batch of tags
2. If Tags is not passed in or an empty array is passed in ("Tags": []): all directly bound tags of all users in UserUins will be cleared. This operation is irreversible, so call it with caution.
3. Multiple users will share the same batch of Tags. To modify only a single user, pass only that user in UserUins.
4. Only tags directly bound to users (Source=1) are cleared. Tags inherited from user groups (Source=2) are not affected.
 */

class DatabuddyClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "databuddy.intl.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "databuddy";

    /**
     * @var string
     */
    protected $version = "2026-07-15";

    /**
     * @param Credential $credential
     * @param string $region
     * @param ClientProfile|null $profile
     * @throws TencentCloudSDKException
     */
    function __construct($credential, $region, $profile=null)
    {
        parent::__construct($this->endpoint, $this->version, $credential, $region, $profile);
    }

    public function returnResponse($action, $response)
    {
        $respClass = "TencentCloud"."\\".ucfirst("databuddy")."\\"."V20260715\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
