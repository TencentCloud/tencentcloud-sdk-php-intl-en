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

namespace TencentCloud\Thpc\V20230321;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Thpc\V20230321\Models as Models;

/**
 * @method Models\CreateWorkspacesResponse CreateWorkspaces(Models\CreateWorkspacesRequest $req) This API is used to create workspaces.
 * @method Models\DescribeWorkspacesResponse DescribeWorkspaces(Models\DescribeWorkspacesRequest $req) This API is used to query the workspace list.
 * @method Models\InquirePriceModifyWorkspacesChargeTypeResponse InquirePriceModifyWorkspacesChargeType(Models\InquirePriceModifyWorkspacesChargeTypeRequest $req) This API is used to query the price of converting pay-as-you-go workspaces to monthly subscription. It does not create orders or change resources.
 * @method Models\ModifyWorkspacesAttributeResponse ModifyWorkspacesAttribute(Models\ModifyWorkspacesAttributeRequest $req) This API is used to modify workspace attributes. Currently, only the workspace name can be modified.
 * @method Models\ModifyWorkspacesChargeTypeResponse ModifyWorkspacesChargeType(Models\ModifyWorkspacesChargeTypeRequest $req) This API is used to submit an order for converting a pay-as-you-go workspace to monthly subscription. Only workspaces in the ONLINE state with the POSTPAID_BY_HOUR billing mode are supported.
 * @method Models\ModifyWorkspacesRenewFlagResponse ModifyWorkspacesRenewFlag(Models\ModifyWorkspacesRenewFlagRequest $req) This API is used to modify the attributes of a workspace. Currently, only the name of a workspace can be modified.
 * @method Models\TerminateWorkspacesResponse TerminateWorkspaces(Models\TerminateWorkspacesRequest $req) This API is used to actively return workspaces.
 */

class ThpcClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "thpc.intl.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "thpc";

    /**
     * @var string
     */
    protected $version = "2023-03-21";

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
        $respClass = "TencentCloud"."\\".ucfirst("thpc")."\\"."V20230321\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
