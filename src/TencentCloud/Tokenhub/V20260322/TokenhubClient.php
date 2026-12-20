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

namespace TencentCloud\Tokenhub\V20260322;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Tokenhub\V20260322\Models as Models;

/**
 * @method Models\CreateApiKeyResponse CreateApiKey(Models\CreateApiKeyRequest $req) Create an API key.

Create an API key. The API Key ID will be returned upon success. Specify the platform type, binding method, and initial status.
 * @method Models\CreateGlossaryResponse CreateGlossary(Models\CreateGlossaryRequest $req) This API is used to create a termbase. A single user can create up to 50 termbases by default.

Create a new translation termbase in this application to map terms from a custom source language to a target language. Return the termbase ID upon success. You can use this ID to carry out other management operations on terminology entries.
 * @method Models\CreateGlossaryEntriesResponse CreateGlossaryEntries(Models\CreateGlossaryEntriesRequest $req) Batch create terminology entries.

Batch create terminology entries in a specified termbase. Up to 100 entries can be created at a time.
A termbase can contain up to 10,000 term pairs by default.
 * @method Models\CreateTokenPlanApiKeysResponse CreateTokenPlanApiKeys(Models\CreateTokenPlanApiKeysRequest $req) This API is used to create TokenPlan API keys in batches.

Import a name prefix and quantity to automatically generate names in the `{Api Key Name}-{serial number}` format (for example, aaa-1, aaa-2). Duplicate names are allowed. Partial success is supported for up to 100 entries.
 * @method Models\CreateTokenPlanTeamOrderAndBuyResponse CreateTokenPlanTeamOrderAndBuy(Models\CreateTokenPlanTeamOrderAndBuyRequest $req) Purchase a package (reactivating an expired package renewal is also implemented through this API, and the expired package teamId is required. Note: after the renewal is successful, the total cycle count (TotalCycles) of the package will include historical cycles. The actual effective cycle of the package is based on the effective time (StartTime) and expiration time (ExpireTime)).

Initiate an order for a TokenPlan package and complete payment. Return the order ID and associated sub-orders and resource information upon success.
 * @method Models\DeleteApiKeyResponse DeleteApiKey(Models\DeleteApiKeyRequest $req) Delete the specified API key and clean up associated model binding relationships.
 * @method Models\DeleteEndpointResponse DeleteEndpoint(Models\DeleteEndpointRequest $req) This API is used to delete an inference service.

This API is used to delete a specified reasoning server endpoint. This operation is irreversible. After calling the API, if the corresponding endpoint cannot be queried through the DescribeEndpoint API, it indicates successful deletion.
 * @method Models\DeleteGlossaryResponse DeleteGlossary(Models\DeleteGlossaryRequest $req) Delete a termbase.

Deletes a specified Termbase and all its terminology entries. The deletion is idempotent and returns success for a non-existing Termbase. After calling the API, if the corresponding Termbase cannot be queried through the DescribeGlossaries API, it indicates successful deletion.
 * @method Models\DeleteGlossaryEntriesResponse DeleteGlossaryEntries(Models\DeleteGlossaryEntriesRequest $req) Delete terminology entries in batches.

Delete terminology entries in batches under a specified termbase. Delete up to 200 entries at a time. If the termbase does not exist or is not within this application, a ResourceNotFound error is returned.
 * @method Models\DeleteTokenPlanApiKeyResponse DeleteTokenPlanApiKey(Models\DeleteTokenPlanApiKeyRequest $req) Delete the TokenPlan API key.

Simultaneously delete the limit center sub-limit package and notify the Notification Gateway to purge cache.
 * @method Models\DescribeApiKeyResponse DescribeApiKey(Models\DescribeApiKeyRequest $req) This API is used to query the details of an API key by API Key ID or key value and return the plaintext key. You need to import at least one of ApiKeyId and ApiKey, preferentially use ApiKeyId.
 * @method Models\DescribeApiKeyListResponse DescribeApiKeyList(Models\DescribeApiKeyListRequest $req) Query the API key list.

This API is used to check the current user's API key list with masking display of key values. Pagination, filtering, and sorting are supported.
 * @method Models\DescribeEndpointResponse DescribeEndpoint(Models\DescribeEndpointRequest $req) Query inference service details.

This API is used to query detailed information of an inference service by its ID, including billing information, free quota, and API call address.
 * @method Models\DescribeGlossariesResponse DescribeGlossaries(Models\DescribeGlossariesRequest $req) Query the terminology repository list.

Query the termbase list under this application. Pagination, filtering, and sorting are supported.
 * @method Models\DescribeGlossaryEntriesResponse DescribeGlossaryEntries(Models\DescribeGlossaryEntriesRequest $req) Query the terminology entry list.

Query specified terminology entries in a termbase. Pagination is supported.
 * @method Models\DescribeModelCapabilityListResponse DescribeModelCapabilityList(Models\DescribeModelCapabilityListRequest $req) Queries the model capability list.

This API is used to query the ability list of all models or a specified model with pagination.
 * @method Models\DescribeModelEndpointListResponse DescribeModelEndpointList(Models\DescribeModelEndpointListRequest $req) This API is used to query the model access point list.

Display an overview of access points for all online text type models based on the model, support conditional filtering by status, billing mode, and Create Source, and use Offset/Limit for pagination.
 * @method Models\DescribeModelListResponse DescribeModelList(Models\DescribeModelListRequest $req) Queries the model list.

Support filtering by model ID, model name, and other conditions, with pagination and sorting.
 * @method Models\DescribeModelQuotaResponse DescribeModelQuota(Models\DescribeModelQuotaRequest $req) Query the TPM and QPM quota upper limits of a specified model.
 * @method Models\DescribeTokenPlanResponse DescribeTokenPlan(Models\DescribeTokenPlanRequest $req) Query the TokenPlan package details.

Return the package basic info and the remaining quota of the package.
 * @method Models\DescribeTokenPlanApiKeyResponse DescribeTokenPlanApiKey(Models\DescribeTokenPlanApiKeyRequest $req) Query TokenPlan APIKey details.

Return the complete APIKey information (including the plaintext key) and the remaining quota of the sub-quota package.
 * @method Models\DescribeTokenPlanApiKeyListResponse DescribeTokenPlanApiKeyList(Models\DescribeTokenPlanApiKeyListRequest $req) Query the list of Token Plan API keys.

Returns the API key list under a specified package. Keys are masked. Root accounts can view all keys, while sub-accounts can only view keys created by themselves.
 * @method Models\DescribeTokenPlanApiKeySecretResponse DescribeTokenPlanApiKeySecret(Models\DescribeTokenPlanApiKeySecretRequest $req) Query the TokenPlan APIKey (plaintext).

Return the plaintext key value of the designated APIKey. Keep it safe.
 * @method Models\DescribeTokenPlanApiKeyUsageDetailResponse DescribeTokenPlanApiKeyUsageDetail(Models\DescribeTokenPlanApiKeyUsageDetailRequest $req) Query the API call details of TokenPlan APIKey.

This API is used to query call details under a package from CLS log service, filter by team_id, and support cursor-based pagination.
 * @method Models\DescribeTokenPlanListResponse DescribeTokenPlanList(Models\DescribeTokenPlanListRequest $req) Query the list of TokenPlan package options.

Supports pagination, filtering, and sorting. Root accounts can view all packages, while sub-accounts can only view packages created by themselves. Returned results include the main limit package details associated with each package in the limit center.
 * @method Models\DescribeTokenPlanPersonalPackageResponse DescribeTokenPlanPersonalPackage(Models\DescribeTokenPlanPersonalPackageRequest $req) Query the details of a personal edition plan.

Queries the status, limit, and renewal information of the personal edition Token Plan package for a specified product type.
 * @method Models\DescribeUsageRankListResponse DescribeUsageRankList(Models\DescribeUsageRankListRequest $req) Query the usage ranking list.

Metric type
- `tokens` (default): Token usage statistics. Supports Dimension = apikey / endpoint / model.
Returned metrics: TotalToken (total) / InputTotalToken (input) / OutputTotalToken (output) / CacheTotalToken (read cache).
- `search`: Online search usage statistics. Supports Dimension = apikey / endpoint / model.
Returns metrics: SearchRequestCount (search request count) / SearchCount (search engine call count).
- `apikey_usage`: APIKey anchored usage statistics (unfolded by model or access point under an APIKey). Supports Dimension = endpoint / model.
Returned metrics: TotalToken (total tokens) / InputTotalToken (input tokens) / OutputTotalToken (output tokens) / CacheTotalToken (read cache) / RequestCount (request count) / SuccessCount (number of successes).

content
-The MetricType field is used to switch metric families, and the response echoes back MetricType and MetricKeys.
-TotalStats: The aggregated value of all objects within the time window.
-PageStats: The aggregated value of the entire segment of objects on the current page.
- TopList: A list of objects sorted by MetricKeys[0] in descending order, including the aggregated value for the entire period and the curve at each time point.
 * @method Models\ModifyApiKeyBindingsResponse ModifyApiKeyBindings(Models\ModifyApiKeyBindingsRequest $req) Update API key binding.

Update the binding relationship and binding type of an API key. When BindType is all, Bindings must be empty. When BindType includes custom, Bindings is the bound list.
 * @method Models\ModifyApiKeyInfoResponse ModifyApiKeyInfo(Models\ModifyApiKeyInfoRequest $req) Update API key information.

This API is used to update the remark information, IP allowlist, and Token quota of an API key. To modify the quota, the QuotaDesired parameter is recommended. If all optional parameters are not passed, no modification is made.
 * @method Models\ModifyApiKeyStatusResponse ModifyApiKeyStatus(Models\ModifyApiKeyStatusRequest $req) Update the enable or disable status of an API key.
 * @method Models\ModifyGlossaryEntriesResponse ModifyGlossaryEntries(Models\ModifyGlossaryEntriesRequest $req) Batch modify terminology entries.

Batch modify terminology entries in a specified termbase. Up to 200 entries can be modified at a time.
 * @method Models\ModifyTokenPlanApiKeyResponse ModifyTokenPlanApiKey(Models\ModifyTokenPlanApiKeyRequest $req) Modify the TokenPlan APIKey configuration (gateway focus field).

After modification, automatically notify the gateway to update the cache and sync the limit center.
 * @method Models\ModifyTokenPlanApiKeySecretResponse ModifyTokenPlanApiKeySecret(Models\ModifyTokenPlanApiKeySecretRequest $req) Reset the TokenPlan APIKey.

Regenerate the key value. The key version increments and the old key expires immediately. The API Key ID remains unchanged. After resetting, the new key can be queried through DescribeTokenPlanApiKeySecret.
 * @method Models\RenewTokenPlanTeamOrderResponse RenewTokenPlanTeamOrder(Models\RenewTokenPlanTeamOrderRequest $req) Renew a package.

Initiate a renewal order for an existing Token Plan package and complete payment. Return the order ID and associated sub-orders and resource information upon success.
 * @method Models\UpgradeTokenPlanTeamOrderResponse UpgradeTokenPlanTeamOrder(Models\UpgradeTokenPlanTeamOrderRequest $req) Upgrade the package.

Initiate an upgrade order for an existing Token Plan package and complete payment to expand point or token limits. Return the order ID and associated sub-orders and resource information upon success. The new limit must be greater than the current limit.
 */

class TokenhubClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "tokenhub.intl.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "tokenhub";

    /**
     * @var string
     */
    protected $version = "2026-03-22";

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
        $respClass = "TencentCloud"."\\".ucfirst("tokenhub")."\\"."V20260322\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
