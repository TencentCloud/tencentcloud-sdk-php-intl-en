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

namespace TencentCloud\Makers\V20261113;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Makers\V20261113\Models as Models;

/**
 * @method Models\BindDatabaseResponse BindDatabase(Models\BindDatabaseRequest $req) This API is used to bind a READY database to a project in the same site. In the next deployment, {Alias}_URL, {Alias}_PUBLISHABLE_KEY, and {Alias}_SECRET_KEY are injected by alias. The default alias is MY_PG.
 * @method Models\BindKVNamespaceToProjectResponse BindKVNamespaceToProject(Models\BindKVNamespaceToProjectRequest $req) This API is used to bind the new KV namespaces under the current account and site to live projects in the same site by variable name. Old KV namespaces are not accepted. No business fields are returned upon success.
 * @method Models\BlockProjectResponse BlockProject(Models\BlockProjectRequest $req) This API is used to ban or unban projects and domains under the specified site of the current account. Status supports Ban or Normal.
 * @method Models\CancelDeploymentResponse CancelDeployment(Models\CancelDeploymentRequest $req) This API is used to cancel a deployment in the Pending or Process state.
 * @method Models\CreateDatabaseResponse CreateDatabase(Models\CreateDatabaseRequest $req) This API is used to create a platform-managed PostgreSQL database. It is synchronous, and Status is READY when successful. Use DatabaseRegion for the database region instead of the common Region parameter. You can optionally bind it to a project after it is ready.
 * @method Models\CreateDeploymentResponse CreateDeployment(Models\CreateDeploymentRequest $req) This API is used to create a deployment. When uploading an artifact, pass Upload for ViaMeta and Provider, and pass the path of the uploaded object for TempBucketPath.
 * @method Models\CreateEnvironmentResponse CreateEnvironment(Models\CreateEnvironmentRequest $req) This API is used to create a custom environment (`Custom` type) for a project. You can specify the environment identifier `Slug`, the associated Git branch, the auto-deployment switch, and environment-specific environment variables. The number of custom environments is limited by the site plan, and the free plan does not support them. Branch rules cannot overlap with those of other environments in the project.
 * @method Models\CreateEventSubscriptionsResponse CreateEventSubscriptions(Models\CreateEventSubscriptionsRequest $req) This API is used to create an event subscription under a site. Notifications are pushed through the specified notification method when events such as project deployment, project changes, and domain changes occur. Only one subscription can be created for each notification method per site. For the Webhook method, a push URL is required. During push, the WebhookToken is used by the receiver to verify the source, and it is automatically generated if not specified.
 * @method Models\CreateKVNamespaceResponse CreateKVNamespace(Models\CreateKVNamespaceRequest $req) This API is used to create a new KV namespace in an explicitly specified site and return its NamespaceId. NamespaceId cannot be passed in during creation.
 * @method Models\CreateProjectResponse CreateProject(Models\CreateProjectRequest $req) This API is used to create a project. When uploading artifacts, pass `Upload` for `Provider` and `Custom` for `Channel`.
 * @method Models\CreateTenantTokenResponse CreateTenantToken(Models\CreateTenantTokenRequest $req) This API is used to issue a sub-API token for a tenant (Type is tenant). A sub-token can only access projects with the same TenantId. A tenant can have only one sub-token. Issuing it again renews the same token with the new Expired value and returns the same token. You can delete it by TenantId using the DeleteTokens API.
 * @method Models\CreateZoneCustomDomainResponse CreateZoneCustomDomain(Models\CreateZoneCustomDomainRequest $req) Bind a custom domain name to a specified environment of a project.
 * @method Models\DeleteDatabaseResponse DeleteDatabase(Models\DeleteDatabaseRequest $req) This API is used to delete a platform-managed PostgreSQL database. If the database is already in the DELETED state, the API returns success directly. If the database is in the MIGRATING state, the API rejects the request.
 * @method Models\DeleteEnvironmentResponse DeleteEnvironment(Models\DeleteEnvironmentRequest $req) This API is used to delete a custom environment of a project. Built-in environments (`Production` and `Preview`) cannot be deleted. After deletion, the deployment records under the environment are moved to the `Preview` environment. Environment variables that apply only to the environment are deleted, and for variables shared by multiple environments, only the scope of the environment is removed.
 * @method Models\DeleteEventSubscriptionsResponse DeleteEventSubscriptions(Models\DeleteEventSubscriptionsRequest $req) This API is used to delete event subscriptions under a site in batches, with a maximum of 100 per request. Duplicate IDs are automatically deduplicated. If any subscription does not exist or does not belong to the site, the entire batch is not deleted and an error is returned.
 * @method Models\DeleteKVNamespaceResponse DeleteKVNamespace(Models\DeleteKVNamespaceRequest $req) This API is used to delete a new KV namespace that is not bound to any project in the specified site. If the namespace is still bound to any project, `ResourceInUse.KVNamespaceBound` is returned, and all bindings must be removed first. The `Force` parameter is not supported, and cascading unbinding is not performed. If the namespace does not exist, an error is returned instead of treating the deletion as successful. No business fields are returned upon success.
 * @method Models\DeleteKVRecordResponse DeleteKVRecord(Models\DeleteKVRecordRequest $req) This API is used to delete a single record by its full key name. No business fields are returned upon success. If the key is confirmed to not exist, the deletion is also considered successful. If the namespace does not exist, you do not have the required permissions, or a service error occurs, the deletion is not considered successful.
 * @method Models\DeletePlatformMiddlewareResponse DeletePlatformMiddleware(Models\DeletePlatformMiddlewareRequest $req) This API is used to delete the platform request middleware.
 * @method Models\DeleteProjectResponse DeleteProject(Models\DeleteProjectRequest $req) Delete a project. In-progress builds prevent deletion.
 * @method Models\DeleteProjectCustomDomainsResponse DeleteProjectCustomDomains(Models\DeleteProjectCustomDomainsRequest $req) Unbind a custom domain name from a project by domain name.
 * @method Models\DeleteProjectEnvsResponse DeleteProjectEnvs(Models\DeleteProjectEnvsRequest $req) Delete environment variables by EnvVars. Match by Id or Key. Value is required but not used for matching. You can pass any value.
 * @method Models\DeleteTokensResponse DeleteTokens(Models\DeleteTokensRequest $req) This API is used to delete an API token by TokenId, or invalidate all sub-tokens under a tenant by TenantId. At least one of TokenIds and TenantId must be passed. If no matching token is found, FailedOperation is returned.
 * @method Models\DescribeAgentMetricsByZoneResponse DescribeAgentMetricsByZone(Models\DescribeAgentMetricsByZoneRequest $req) This API is used to query site-level Agent invocations, model invocations, error rate, average latency, Token consumption KPI overview, time series charts, and paginated details by project.
 * @method Models\DescribeBlobStatsResponse DescribeBlobStats(Models\DescribeBlobStatsRequest $req) This API is used to query the read/write request count, upstream/downstream traffic time series, and storage capacity snapshot curves of Blobs under a site or a specified project.
 * @method Models\DescribeCloudFunctionMetricsResponse DescribeCloudFunctionMetrics(Models\DescribeCloudFunctionMetricsRequest $req) This API is used to query the invocation count, execution duration, memory usage, resource usage, status code distribution, error rate, and Top path time series data of cloud functions or agents.
 * @method Models\DescribeCloudFunctionProjectRequestCountResponse DescribeCloudFunctionProjectRequestCount(Models\DescribeCloudFunctionProjectRequestCountRequest $req) This API is used to query the total number of cloud function or Agent requests for each project under a site within a specified time range, and return up to 1,000 projects in descending order by request count.
 * @method Models\DescribeCosTempTokenResponse DescribeCosTempToken(Models\DescribeCosTempTokenRequest $req) Get the COS bucket, region, target path, and temporary key for uploading artifacts.
 * @method Models\DescribeDatabaseBindingsResponse DescribeDatabaseBindings(Models\DescribeDatabaseBindingsRequest $req) This API is used to list the projects bound to a database in descending order by binding time.
 * @method Models\DescribeDatabaseDetailResponse DescribeDatabaseDetail(Models\DescribeDatabaseDetailRequest $req) This API is used to query a single platform-managed PostgreSQL. If it does not exist or does not belong to the current account, InvalidParameter is returned.
 * @method Models\DescribeDatabaseObjectsResponse DescribeDatabaseObjects(Models\DescribeDatabaseObjectsRequest $req) This API is used to list tables and views under the public schema. The database must be in the READY state.
 * @method Models\DescribeDatabaseQuotaResponse DescribeDatabaseQuota(Models\DescribeDatabaseQuotaRequest $req) This API is used to query the account database quota. Used counts the undeleted databases by AppId. Limit is determined by the input parameter Plan, and defaults to plan-free.
 * @method Models\DescribeDatabasesResponse DescribeDatabases(Models\DescribeDatabasesRequest $req) This API is used to list the undeleted databases under the specified AppId in descending order by creation time. If PageSize is not specified, all databases are returned.
 * @method Models\DescribeDeploymentLogResponse DescribeDeploymentLog(Models\DescribeDeploymentLogRequest $req) Return the access address of the build log.
 * @method Models\DescribeDeploymentsResponse DescribeDeployments(Models\DescribeDeploymentsRequest $req) Query deployment records of a project.
 * @method Models\DescribeEnvironmentsResponse DescribeEnvironments(Models\DescribeEnvironmentsRequest $req) Query environments in a project, including built-in Production, Preview, and custom environments.
 * @method Models\DescribeEventSubscriptionsResponse DescribeEventSubscriptions(Models\DescribeEventSubscriptionsRequest $req) This API is used to query event subscriptions under a site with pagination. It supports filtering by project, event type, notification method, and enablement status, and returns results in ascending order by subscription ID.
 * @method Models\DescribeKVBindingsResponse DescribeKVBindings(Models\DescribeKVBindingsRequest $req) This API is used to query the new KV project bindings of the current account in the specified site. If all filter conditions are omitted, all new KV bindings in the site are listed. If both `NamespaceId` and `ProjectId` are specified, the intersection is returned. When querying by `ProjectId`, project validation may return `ResourceNotFound`.
 * @method Models\DescribeKVKeysResponse DescribeKVKeys(Models\DescribeKVKeysRequest $req) This API is used to list key names by page in a specified namespace, with optional prefix filtering. Values are not returned. Stop paging when `NextCursor` is an empty string.
 * @method Models\DescribeKVNamespacesResponse DescribeKVNamespaces(Models\DescribeKVNamespacesRequest $req) This API is used to query the new KV namespaces of the current account in the specified site. If all filter conditions are omitted, all new KV namespaces in the site are listed. If both NamespaceId and Name are specified, the intersection is returned. Name is matched exactly, and fuzzy matching with LIKE is not supported.
 * @method Models\DescribeKVRecordResponse DescribeKVRecord(Models\DescribeKVRecordRequest $req) This API is used to read a single record by its full key name. Found=false and Value=null are returned only when the key is confirmed to not exist. Lack of permissions, a nonexistent namespace, or a service error are not considered as a missing key.
 * @method Models\DescribePlatformMiddlewareResponse DescribePlatformMiddleware(Models\DescribePlatformMiddlewareRequest $req) This API is used to query the platform request middleware.
 * @method Models\DescribePlatformMiddlewareTokenResponse DescribePlatformMiddlewareToken(Models\DescribePlatformMiddlewareTokenRequest $req) This API is used to query the upload Token of the platform middleware.
 * @method Models\DescribeProjectDatabasesResponse DescribeProjectDatabases(Models\DescribeProjectDatabasesRequest $req) This API is used to list the databases bound to a project in descending order by binding time. Deleted databases are not displayed.
 * @method Models\DescribeProjectEnvsResponse DescribeProjectEnvs(Models\DescribeProjectEnvsRequest $req) Query project environment variables. If Env is not specified, return all application scopes.
 * @method Models\DescribeProjectsResponse DescribeProjects(Models\DescribeProjectsRequest $req) This API is used to query projects under a site by page. Offset is the page number offset, and the backend skips Offset * Limit items.
 * @method Models\DescribeTimingFunctionAnalysisDataResponse DescribeTimingFunctionAnalysisData(Models\DescribeTimingFunctionAnalysisDataRequest $req) This API is used to query the execution count, CPU time, wall-clock time, and quantile time series data of edge functions under a site or project.
 * @method Models\DescribeTimingFunctionRequestCountDataResponse DescribeTimingFunctionRequestCountData(Models\DescribeTimingFunctionRequestCountDataRequest $req) This API is used to query the three time series curves of total requests, successful executions, and abnormal executions of edge functions under a site or project.
 * @method Models\DescribeTimingL7StatusCategoryDataResponse DescribeTimingL7StatusCategoryData(Models\DescribeTimingL7StatusCategoryDataRequest $req) This API is used to query the time series curves of L7 status code request counts for the five categories 1XX, 2XX, 3XX, 4XX, and 5XX under a site or a specified project.
 * @method Models\DescribeZoneCustomDomainsResponse DescribeZoneCustomDomains(Models\DescribeZoneCustomDomainsRequest $req) Queries the custom and preset domain names of a project under a site.
 * @method Models\DescribeZoneL7AnalysisDataResponse DescribeZoneL7AnalysisData(Models\DescribeZoneL7AnalysisDataRequest $req) This API is used to query site-level L7 access time series data (traffic, number of requests, and bandwidth) for Makers. Usage of wildcard domains and non-wildcard domains is automatically merged in the backend.
 * @method Models\ExecuteDatabaseStatementResponse ExecuteDatabaseStatement(Models\ExecuteDatabaseStatementRequest $req) This API is used to perform PostgreSQL database management operations through the customer's own admin account.
 * @method Models\ModifyDatabaseBindingResponse ModifyDatabaseBinding(Models\ModifyDatabaseBindingRequest $req) This API is used to modify the alias of an existing binding. If the alias remains unchanged, the operation succeeds directly. If the binding does not exist, ResourceNotFound is returned.
 * @method Models\ModifyEnvironmentResponse ModifyEnvironment(Models\ModifyEnvironmentRequest $req) This API is used to modify the name, associated branch, auto-deployment switch, or environment-specific environment variables of a project environment. The environment is located by `ProjectId` + `Slug`, and `Slug` cannot be modified. The name of built-in environments (`Production` and `Preview`) cannot be modified. `Production` is always auto-deployed, and `AutoDeploy` does not take effect for it. When `EnvVars` is passed in, all environment variables visible under the environment are replaced.
 * @method Models\ModifyEventSubscriptionsResponse ModifyEventSubscriptions(Models\ModifyEventSubscriptionsRequest $req) This API is used to modify the project scope, event types, push URL, authentication Token, or enablement status of an existing event subscription under a site. The subscription is located by `SubscriptionId`, and the notification method cannot be modified. Fields that are not passed in remain unchanged. If `ProjectIds` or `EventTypes` is passed in, it is replaced as a whole. At least one modifiable field must be passed in.
 * @method Models\ModifyPlatformMiddlewareResponse ModifyPlatformMiddleware(Models\ModifyPlatformMiddlewareRequest $req) This API is used to modify the platform request middleware.
This API cannot be used to directly upload files or code content. The correct steps are as follows:

1. First, use DescribePlatformMiddlewareToken to query the Tencent Cloud COS temporary secret key.
2. Use the temporary secret key obtained in step 1 to upload the middleware content to the platform COS bucket.
3. Call this API and pass in the SourceKey and FileName returned by DescribePlatformMiddlewareToken.

Otherwise, this API reports an error.
 * @method Models\ModifyProjectResponse ModifyProject(Models\ModifyProjectRequest $req) This API is used to modify the project name and build configuration. Fields that are not passed retain their original values.
 * @method Models\ModifyProjectEnvsResponse ModifyProjectEnvs(Models\ModifyProjectEnvsRequest $req) Write environment variables based on the passed-in EnvVars.
 * @method Models\ModifyZoneCustomDomainEnvResponse ModifyZoneCustomDomainEnv(Models\ModifyZoneCustomDomainEnvRequest $req) Switch a bound custom domain name to another environment.
 * @method Models\PutKVRecordResponse PutKVRecord(Models\PutKVRecordRequest $req) This API is used to write a single text record. If the key already exists, its value is overwritten. Setting an expiration time is not supported. Storage capacity limits only prevent writes. If the write operation quota is also reached, LimitExceeded.CreateKvStorageQuotaExceeded is returned first. No business fields are returned upon success.
 * @method Models\RevealDatabaseCredentialResponse RevealDatabaseCredential(Models\RevealDatabaseCredentialRequest $req) This API is used to deliver the pk_, sk_, and address of the Data API. The database must be READY. Scope only accepts authenticator. The database password is not returned.
 * @method Models\RevertDeploymentResponse RevertDeployment(Models\RevertDeploymentRequest $req) This API is used to switch the production environment to a specified historical deployment. The default domain and the Production custom domain point to it, and it is set as the current production version. You can only switch to a deployment whose Env is Production and Status is Success. Otherwise, ResourceNotFound is returned.
 * @method Models\RotateDatabaseCredentialResponse RotateDatabaseCredential(Models\RotateDatabaseCredentialRequest $req) This API is used to update the key information PUBLISHABLE_KEY and SECRET_KEY. The old keys become invalid immediately after the update. The project needs to be redeployed to use the new keys, and access will be interrupted during the process.
 * @method Models\UnbindDatabaseResponse UnbindDatabase(Models\UnbindDatabaseRequest $req) This API is used to delete a binding between a database and a project. It does not delete the database or the project. If the binding does not exist, ResourceNotFound is returned.
 * @method Models\UnbindKVNamespaceFromProjectResponse UnbindKVNamespaceFromProject(Models\UnbindKVNamespaceFromProjectRequest $req) This API is used to unbind a new KV namespace from a project in the specified site. If both the namespace and the project are still valid, repeated unbinding succeeds even if the binding no longer exists. Project validation may return `ResourceNotFound`. Unbinding only modifies the management plane configuration and does not revoke access rights of deployed versions in real time. The change takes effect only after the original deployment is redeployed or the related configuration is refreshed. No business fields are returned upon success.
 */

class MakersClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "makers.intl.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "makers";

    /**
     * @var string
     */
    protected $version = "2026-11-13";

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
        $respClass = "TencentCloud"."\\".ucfirst("makers")."\\"."V20261113\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
