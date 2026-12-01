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

namespace TencentCloud\Antiddos\V20250903;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Antiddos\V20250903\Models as Models;

/**
 * @method Models\CreateProtectionResponse CreateProtection(Models\CreateProtectionRequest $req) <p>This API is used to create a DDoS Defender protection instance.</p><p>A protection instance is the basic unit that carries protection policies and protected resources in DDoS Defender. After creation, you can configure protection policies in the instance and bind cloud resources that need protection.</p><p><strong>Prerequisites:</strong> The current Tencent Cloud root account has subscribed to a DDoS Defender plan. For details, see <a href="https://www.tencentcloud.com/document/product/297/137989?from_cn_redirect=1">Purchase Guide</a>.</p>
 * @method Models\DeleteProtectionResponse DeleteProtection(Models\DeleteProtectionRequest $req) <p>This API is used to delete a protection instance.</p>
<p>After deletion, the protection instance and its bound protection policies will no longer take effect. Ensure that no protected resources are in use in the protection instance, or rebind the protected resources to another protection instance in advance.</p>
 * @method Models\DescribeDDoSBlockRecordsResponse DescribeDDoSBlockRecords(Models\DescribeDDoSBlockRecordsRequest $req) Query block unblock records and unblocking quota info.
 * @method Models\DescribeDDoSProtectionPolicyResponse DescribeDDoSProtectionPolicy(Models\DescribeDDoSProtectionPolicyRequest $req) <p>This API is used to query the details of L3/4 DDoS protection policies under a protection instance by instance ID.</p>
 * @method Models\DescribeProtectionResourcesResponse DescribeProtectionResources(Models\DescribeProtectionResourcesRequest $req) <p>This API is used to query the protected resources bound to a protection instance by the protection instance ID. Pagination and filtering by resource type are supported.</p>
 * @method Models\DescribeProtectionsResponse DescribeProtections(Models\DescribeProtectionsRequest $req) <p>This API is used to query the DDoS Defender protection instances that the current account has permission to access by filter conditions, with pagination supported.</p>
 * @method Models\DescribeResourceProtectionsResponse DescribeResourceProtections(Models\DescribeResourceProtectionsRequest $req) <p>This API is used to query the DDoS Defender protection instance currently bound to a cloud resource by the six-segment resource format.</p>
 * @method Models\ModifyDDoSProtectionPolicyResponse ModifyDDoSProtectionPolicy(Models\ModifyDDoSProtectionPolicyRequest $req) <p>This API is used to modify the L3/4 DDoS protection policy of a protection instance by the protection instance ID.</p>
 * @method Models\ModifyProtectionResponse ModifyProtection(Models\ModifyProtectionRequest $req) This API is used to modify a protection instance. You can modify the name of the protection instance.
 * @method Models\ModifyProtectionResourceResponse ModifyProtectionResource(Models\ModifyProtectionResourceRequest $req) <p>This API is used to modify the protected resources of a protection instance.</p><p>This API is used to add, replace, or remove protected resources (that is, cloud resources bound to the instance for protection) in a protection instance.</p>
 * @method Models\UnblockResourcesResponse UnblockResources(Models\UnblockResourcesRequest $req) Apply for unblocking resources. You can obtain the unblocking status of resources through the DescribeDDoSBlockRecords API.
 */

class AntiddosClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "antiddos.intl.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "antiddos";

    /**
     * @var string
     */
    protected $version = "2025-09-03";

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
        $respClass = "TencentCloud"."\\".ucfirst("antiddos")."\\"."V20250903\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
