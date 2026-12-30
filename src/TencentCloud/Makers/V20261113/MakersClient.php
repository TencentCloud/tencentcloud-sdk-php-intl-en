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
 * @method Models\BindDatabaseResponse BindDatabase(Models\BindDatabaseRequest $req) This API is used to bind a READY database to a project in the same site. On the next deployment, {Alias}_URL, {Alias}_PUBLISHABLE_KEY, and {Alias}_SECRET_KEY are injected by alias. The default alias is MY_PG.
 * @method Models\BindKVNamespaceToProjectResponse BindKVNamespaceToProject(Models\BindKVNamespaceToProjectRequest $req) This API is used to bind a new KV namespace under the current account and site to a live project at the same site by variable name. Old KV namespaces are not accepted. No business fields are returned on success.
 * @method Models\BlockProjectResponse BlockProject(Models\BlockProjectRequest $req) This API is used to ban or unban projects and domains under the specified site of the current account. Status supports Ban or Normal.
 * @method Models\CancelDeploymentResponse CancelDeployment(Models\CancelDeploymentRequest $req) This API is used to cancel a deployment in the `Pending` or `Process` state.
 * @method Models\CreateDatabaseResponse CreateDatabase(Models\CreateDatabaseRequest $req) This API is used to create a platform-managed PostgreSQL instance. It is completed synchronously, and Status is READY on success. Use DatabaseRegion instead of the common parameter Region for the database region. You can optionally bind it to a project after it is ready.
 * @method Models\CreateDeploymentResponse CreateDeployment(Models\CreateDeploymentRequest $req) This API is used to create a deployment. When uploading artifacts, pass `Upload` for `ViaMeta` and `Provider`, and pass the path of the uploaded object for `TempBucketPath`.
 * @method Models\CreateEnvironmentResponse CreateEnvironment(Models\CreateEnvironmentRequest $req) This API is used to create a custom environment (Custom type) for a project. You can specify the environment Slug, associated Git branch, auto-deployment switch, and environment-specific environment variables. The number of custom environments is limited by the site plan, and the free plan does not support them. Branch rules cannot overlap with those of other environments in the project.
 * @method Models\CreateEventSubscriptionsResponse CreateEventSubscriptions(Models\CreateEventSubscriptionsRequest $req) This API is used to create an event subscription at a site. When events such as project deployment, project changes, and domain changes occur, notifications are pushed according to the notification method. Only one subscription can be created for each notification method at each site. For the Webhook method, you need to provide a push URL. When pushing, the WebhookToken is used by the receiver to verify the source. If it is not specified, it is automatically generated.
 * @method Models\CreateKVNamespaceResponse CreateKVNamespace(Models\CreateKVNamespaceRequest $req) This API is used to create a new KV namespace in an explicitly specified site and return its `NamespaceId`. `NamespaceId` cannot be passed in during creation.
 * @method Models\CreateProjectResponse CreateProject(Models\CreateProjectRequest $req) This API is used to create a project. When uploading artifacts, pass `Upload` for `Provider` and `Custom` for `Channel`.
 * @method Models\CreateTenantTokenResponse CreateTenantToken(Models\CreateTenantTokenRequest $req) This API is used to issue a sub API Token for a tenant (Type is tenant). A sub Token can only access projects with the same TenantId. A tenant can have only one sub Token. Issuing it again renews it based on the new Expired value and returns the same Token. You can delete it by TenantId using the DeleteTokens API.
 * @method Models\CreateZoneCustomDomainResponse CreateZoneCustomDomain(Models\CreateZoneCustomDomainRequest $req) This API is used to bind a custom domain to a specified environment of a project.
 * @method Models\DeleteDatabaseResponse DeleteDatabase(Models\DeleteDatabaseRequest $req) This API is used to delete a platform-managed PostgreSQL database. If the database is already in the DELETED state, the deletion succeeds directly. If it is in the MIGRATING state, the deletion is rejected.
 * @method Models\DeleteEnvironmentResponse DeleteEnvironment(Models\DeleteEnvironmentRequest $req) This API is used to delete a custom environment of a project. Built-in environments (Production and Preview) cannot be deleted. After deletion, the deployment records under this environment are moved to the Preview environment. Environment variables that apply only to this environment are deleted, and for variables shared by multiple environments, only the scope of this environment is removed.
 * @method Models\DeleteEventSubscriptionsResponse DeleteEventSubscriptions(Models\DeleteEventSubscriptionsRequest $req) This API is used to delete event subscriptions under a site in batches. A maximum of 100 subscriptions can be deleted at a time, and duplicate IDs are automatically deduplicated. If any subscription does not exist or does not belong to the site, the entire batch is not deleted and an error is returned.
 * @method Models\DeleteKVNamespaceResponse DeleteKVNamespace(Models\DeleteKVNamespaceRequest $req) This API is used to delete a new KV namespace that is no longer bound to any project in a specified site. If the namespace is still bound to any project, `ResourceInUse.KVNamespaceBound` is returned, and all bindings must be removed first. The `Force` parameter is not supported, and cascading unbinding is not performed. If the namespace does not exist, an error is returned instead of treating the deletion as successful. No business fields are returned upon success.
 * @method Models\DeleteKVRecordResponse DeleteKVRecord(Models\DeleteKVRecordRequest $req) This API is used to delete a single record by its full key name. No business fields are returned upon success. If the key is confirmed not to exist, the operation is also considered successful. However, if the namespace does not exist, you do not have the required permissions, or a service error occurs, the operation is not considered successful.
 * @method Models\DeletePlatformMiddlewareResponse DeletePlatformMiddleware(Models\DeletePlatformMiddlewareRequest $req) This API is used to delete platform request middleware.
 * @method Models\DeleteProjectResponse DeleteProject(Models\DeleteProjectRequest $req) This API is used to delete a project. In-progress builds prevent the deletion.
 * @method Models\DeleteProjectCustomDomainsResponse DeleteProjectCustomDomains(Models\DeleteProjectCustomDomainsRequest $req) This API is used to unbind a custom domain from a project by domain.
 * @method Models\DeleteProjectEnvsResponse DeleteProjectEnvs(Models\DeleteProjectEnvsRequest $req) This API is used to delete environment variables by EnvVars. Matching is performed by Id or Key. Value is required but not used for matching, and any value can be passed.
 * @method Models\DeleteTokensResponse DeleteTokens(Models\DeleteTokensRequest $req) This API is used to delete an API token by TokenId, or revoke all sub-tokens under a tenant by TenantId. At least one of TokenIds and TenantId must be passed. If no matching token is found, FailedOperation is returned.
 * @method Models\DescribeAgentMetricsByZoneResponse DescribeAgentMetricsByZone(Models\DescribeAgentMetricsByZoneRequest $req) This API is used to query site-level KPI overviews, time series charts, and project-based paginated details for Agent calls, model calls, error rates, average latency, and Token consumption.
 * @method Models\DescribeBlobStatsResponse DescribeBlobStats(Models\DescribeBlobStatsRequest $req) This API is used to query the read/write request counts, upstream/downstream traffic time series, and storage capacity snapshot curves of blobs under a site or a specified project.
 * @method Models\DescribeCloudFunctionMetricsResponse DescribeCloudFunctionMetrics(Models\DescribeCloudFunctionMetricsRequest $req) This API is used to query the time series data of cloud function or Agent invocations, execution duration, memory usage, resource usage, status code distribution, error rate, and Top paths.
 * @method Models\DescribeCloudFunctionProjectRequestCountResponse DescribeCloudFunctionProjectRequestCount(Models\DescribeCloudFunctionProjectRequestCountRequest $req) This API is used to query the total number of cloud function or Agent requests for each project under a site within a specified time range, and return up to 1,000 projects in descending order by request count.
 * @method Models\DescribeCosTempTokenResponse DescribeCosTempToken(Models\DescribeCosTempTokenRequest $req) This API is used to obtain the COS bucket, region, target path, and temporary credentials for uploading artifacts.
 * @method Models\DescribeDatabaseBindingsResponse DescribeDatabaseBindings(Models\DescribeDatabaseBindingsRequest $req) This API is used to list the projects bound to a library in descending order by binding time.
 * @method Models\DescribeDatabaseDetailResponse DescribeDatabaseDetail(Models\DescribeDatabaseDetailRequest $req) This API is used to query a single platform-managed PostgreSQL. If it does not exist or does not belong to the current account, InvalidParameter is returned.
 * @method Models\DescribeDatabaseObjectsResponse DescribeDatabaseObjects(Models\DescribeDatabaseObjectsRequest $req) This API is used to list tables and views under `public`. The database must be `READY`.
 * @method Models\DescribeDatabaseQuotaResponse DescribeDatabaseQuota(Models\DescribeDatabaseQuotaRequest $req) This API is used to query the account database quota. Used counts undeleted databases by AppId. Limit is determined by the input parameter Plan, and defaults to plan-free.
 * @method Models\DescribeDatabasesResponse DescribeDatabases(Models\DescribeDatabasesRequest $req) This API is used to list the databases that are not deleted under the specified AppId, in descending order by creation time. If PageSize is not specified, all databases are returned.
 * @method Models\DescribeDeploymentLogResponse DescribeDeploymentLog(Models\DescribeDeploymentLogRequest $req) This API is used to return the access URL of build logs.
 * @method Models\DescribeDeploymentsResponse DescribeDeployments(Models\DescribeDeploymentsRequest $req) This API is used to query the deployment records of a project.
 * @method Models\DescribeEnvironmentsResponse DescribeEnvironments(Models\DescribeEnvironmentsRequest $req) This API is used to query environments in a project, including the built-in Production and Preview environments and custom environments.
 * @method Models\DescribeEventSubscriptionsResponse DescribeEventSubscriptions(Models\DescribeEventSubscriptionsRequest $req) This API is used to paginate event subscriptions under a site. It supports filtering by project, event type, notification method, and enablement status, and returns results in ascending order by subscription ID.
 * @method Models\DescribeKVBindingsResponse DescribeKVBindings(Models\DescribeKVBindingsRequest $req) This API is used to query the new KV project bindings of the current account in a specified site. If all filter conditions are omitted, all new KV bindings of the site are listed. If both NamespaceId and ProjectId are passed in, the intersection is returned. When querying by ProjectId, project validation may return ResourceNotFound.
 * @method Models\DescribeKVKeysResponse DescribeKVKeys(Models\DescribeKVKeysRequest $req) This API is used to list key names by page in a specified namespace, with optional prefix filtering. It does not return values. Stop paging when NextCursor is an empty string.
 * @method Models\DescribeKVNamespacesResponse DescribeKVNamespaces(Models\DescribeKVNamespacesRequest $req) This API is used to query the new KV namespaces of the current account under a specified site. If all filters are omitted, all new KV namespaces under the site are listed. If both NamespaceId and Name are specified, the intersection is returned. Name must be an exact match, and LIKE fuzzy matching is not supported.
 * @method Models\DescribeKVRecordResponse DescribeKVRecord(Models\DescribeKVRecordRequest $req) This API is used to read a single record by its full key name. Found=false and Value=null are returned only when the key is confirmed not to exist. A lack of permissions, a nonexistent namespace, or a service error is not considered a missing key.
 * @method Models\DescribePlatformMiddlewareResponse DescribePlatformMiddleware(Models\DescribePlatformMiddlewareRequest $req) This API is used to query platform request middleware.
 * @method Models\DescribePlatformMiddlewareEnvsResponse DescribePlatformMiddlewareEnvs(Models\DescribePlatformMiddlewareEnvsRequest $req) This API is used to query the list of environment variables of the platform request middleware in a specified workspace (site), in reverse chronological order by creation time. For encrypted variables, the Value is always returned as an empty string. Environment variables are injected into the env of fetch(request, env, ctx), with a maximum of 64 variables.
 * @method Models\DescribePlatformMiddlewareKvBindsResponse DescribePlatformMiddlewareKvBinds(Models\DescribePlatformMiddlewareKvBindsRequest $req) This API is used to query the KV namespace binding list of the platform request middleware in a specified workspace (site). The bound variable names are injected into the runtime as global variables with the js_binding prefix for middleware scripts to call KV methods. The NamespaceId is the OeKvNsId used in other KV APIs.
 * @method Models\DescribePlatformMiddlewareTokenResponse DescribePlatformMiddlewareToken(Models\DescribePlatformMiddlewareTokenRequest $req) This API is used to query the upload Token for platform middleware.
 * @method Models\DescribeProjectDatabasesResponse DescribeProjectDatabases(Models\DescribeProjectDatabasesRequest $req) This API is used to list the libraries bound to a project in descending order by binding time. Deleted libraries are not displayed.
 * @method Models\DescribeProjectEnvsResponse DescribeProjectEnvs(Models\DescribeProjectEnvsRequest $req) This API is used to query project environment variables. If `Env` is not passed in, variables in all scopes are returned.
 * @method Models\DescribeProjectsResponse DescribeProjects(Models\DescribeProjectsRequest $req) This API is used to query projects under a site by page. Offset is the page offset, and the backend skips Offset * Limit items.
 * @method Models\DescribeTimingFunctionAnalysisDataResponse DescribeTimingFunctionAnalysisData(Models\DescribeTimingFunctionAnalysisDataRequest $req) This API is used to query the execution count, CPU time, wall-clock time, and percentile time series data of edge functions under a site or project.
 * @method Models\DescribeTimingFunctionRequestCountDataResponse DescribeTimingFunctionRequestCountData(Models\DescribeTimingFunctionRequestCountDataRequest $req) This API is used to query the three time series curves of total requests, successful executions, and abnormal executions of edge functions under a site or project.
 * @method Models\DescribeTimingL7StatusCategoryDataResponse DescribeTimingL7StatusCategoryData(Models\DescribeTimingL7StatusCategoryDataRequest $req) This API is used to query the time series curves of L7 status code request counts for the five categories 1XX, 2XX, 3XX, 4XX, and 5XX under a site or a specified project.
 * @method Models\DescribeZoneCustomDomainsResponse DescribeZoneCustomDomains(Models\DescribeZoneCustomDomainsRequest $req) This API is used to query the custom domain names and preset domain names of a project under a site.
 * @method Models\DescribeZoneL7AnalysisDataResponse DescribeZoneL7AnalysisData(Models\DescribeZoneL7AnalysisDataRequest $req) This API is used to query Makers site-level L7 access time series data (traffic, requests, and bandwidth). The usage of wildcard domains and non-wildcard domains is automatically merged in the backend.
 * @method Models\ExecuteDatabaseStatementResponse ExecuteDatabaseStatement(Models\ExecuteDatabaseStatementRequest $req) This API is used to perform PostgreSQL database management operations through the customer's own admin account.
 * @method Models\ModifyDatabaseBindingResponse ModifyDatabaseBinding(Models\ModifyDatabaseBindingRequest $req) This API is used to modify the alias of an existing binding. If the alias remains unchanged, the operation succeeds directly. If the binding does not exist, `ResourceNotFound` is returned.
 * @method Models\ModifyDomainHttpConfigResponse ModifyDomainHttpConfig(Models\ModifyDomainHttpConfigRequest $req) This API is used to modify the HTTP configuration of a domain name, including IPv6, HTTP/2, OCSP stapling, forced HTTPS redirect, and HSTS. Configuration items that are not passed in remain unchanged.
 * @method Models\ModifyEnvironmentResponse ModifyEnvironment(Models\ModifyEnvironmentRequest $req) This API is used to modify the name, associated branch, auto-deployment switch, or environment-specific environment variables of a project environment. The environment is located by `ProjectId` + `Slug`, and `Slug` cannot be modified. The names of built-in environments (`Production` and `Preview`) cannot be modified. `Production` is always automatically deployed, and `AutoDeploy` does not take effect for it. When `EnvVars` is passed in, all environment variables visible in this environment are replaced.
 * @method Models\ModifyEventSubscriptionsResponse ModifyEventSubscriptions(Models\ModifyEventSubscriptionsRequest $req) This API is used to modify the project scope, event types, push URL, authentication Token, or enablement status of an existing event subscription under a site. The subscription is located by SubscriptionId, and the notification method cannot be modified. Fields that are not passed in remain unchanged. If ProjectIds or EventTypes are passed in, they are replaced as a whole. At least one modifiable field must be passed in.
 * @method Models\ModifyPlatformMiddlewareResponse ModifyPlatformMiddleware(Models\ModifyPlatformMiddlewareRequest $req) This API is used to modify platform request middleware.
This API cannot be used to directly upload files or code content. The correct steps are as follows:

1. Use DescribePlatformMiddlewareToken to query the Tencent Cloud COS temporary key.
2. Use the temporary key obtained in step 1 to upload the middleware content to the platform COS bucket.
3. Call this API and pass in the SourceKey and FileName returned by DescribePlatformMiddlewareToken.

Otherwise, this API reports an error.
 * @method Models\ModifyPlatformMiddlewareEnvsResponse ModifyPlatformMiddlewareEnvs(Models\ModifyPlatformMiddlewareEnvsRequest $req) This API is used to fully overwrite the environment variables of the platform request middleware for the site based on the complete target list, with a maximum of 64 items. Variables that are not passed in will be deleted. After a successful save, if the middleware has been published, the original text will be re-read from COS and the js_mod will be recompiled and delivered, without refreshing the wildcard domain. On success, the same Envs structure as the query API is returned.
 * @method Models\ModifyPlatformMiddlewareKvBindsResponse ModifyPlatformMiddlewareKvBinds(Models\ModifyPlatformMiddlewareKvBindsRequest $req) This API is used to fully overwrite the KV bindings of the platform request middleware for the site based on the complete target list, and refresh all platform wildcard domains of the site. Pass an empty array to clear all bindings. A namespace can be bound only once in the same site, and variable names cannot be duplicated.
 * @method Models\ModifyProjectResponse ModifyProject(Models\ModifyProjectRequest $req) This API is used to modify the project name and build configuration. Fields that are not passed retain their original values.
 * @method Models\ModifyProjectEnvsResponse ModifyProjectEnvs(Models\ModifyProjectEnvsRequest $req) This API is used to write environment variables based on the passed-in `EnvVars`.
 * @method Models\ModifyZoneCustomDomainEnvResponse ModifyZoneCustomDomainEnv(Models\ModifyZoneCustomDomainEnvRequest $req) This API is used to switch a bound custom domain to another environment.
 * @method Models\PutKVRecordResponse PutKVRecord(Models\PutKVRecordRequest $req) This API is used to write a single text record. If the key already exists, its value is overwritten. Setting an expiration time is not supported. Storage capacity limits only block writes. If the write operation quota is also reached, LimitExceeded.CreateKvStorageQuotaExceeded is returned first. No business fields are returned on success.
 * @method Models\RevealDatabaseCredentialResponse RevealDatabaseCredential(Models\RevealDatabaseCredentialRequest $req) This API is used to deliver the pk_, sk_, and URL of the Data API. The database must be READY. Scope only accepts authenticator. The database password is not returned.
 * @method Models\RevertDeploymentResponse RevertDeployment(Models\RevertDeploymentRequest $req) This API is used to switch the production environment to a specified historical deployment. The preset domain and the Production custom domain point to it, and it is set as the current production version. You can only switch to a deployment whose Env is Production and Status is Success. Otherwise, ResourceNotFound is returned.
 * @method Models\RotateDatabaseCredentialResponse RotateDatabaseCredential(Models\RotateDatabaseCredentialRequest $req) This API is used to update the key information `PUBLISHABLE_KEY` and `SECRET_KEY`. The old keys become invalid immediately after the update. The project needs to be redeployed to use the new keys, and access will be interrupted during the process.
 * @method Models\UnbindDatabaseResponse UnbindDatabase(Models\UnbindDatabaseRequest $req) This API is used to delete a binding between a database and a project. It does not delete the database or the project. If the binding does not exist, ResourceNotFound is returned.
 * @method Models\UnbindKVNamespaceFromProjectResponse UnbindKVNamespaceFromProject(Models\UnbindKVNamespaceFromProjectRequest $req) This API is used to unbind a new KV namespace from a project under a specified site. If both are still valid, repeated unbinding succeeds even if the binding no longer exists. Project validation may return ResourceNotFound. Unbinding only modifies the management plane configuration and does not revoke access rights of deployed versions in real time. The change takes effect only after the original deployment is redeployed or the related configuration is refreshed. No business fields are returned on success.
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
