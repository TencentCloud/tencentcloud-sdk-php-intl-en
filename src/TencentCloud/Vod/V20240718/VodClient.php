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

namespace TencentCloud\Vod\V20240718;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Vod\V20240718\Models as Models;

/**
 * @method Models\CreateIncrementalMigrationStrategyResponse CreateIncrementalMigrationStrategy(Models\CreateIncrementalMigrationStrategyRequest $req) Create an incremental migration policy.
 * @method Models\CreateStorageResponse CreateStorage(Models\CreateStorageRequest $req) This API is used to create a bucket for professional edition applications.

Note:
-This interface is only used for professional applications.
-When a customer creates a professional edition application for video-on-demand (VOD), the system default enables storage in partial regions for customers. If users need to enable storage in other regions, they can use this API.
-You can query ALL storage regions and regions of the storage bucket that have already been enabled via the [DescribeStorageRegions](https://www.tencentcloud.com/document/product/266/72480?from_cn_redirect=1) API.
 * @method Models\CreateStorageCredentialsResponse CreateStorageCredentials(Models\CreateStorageCredentialsRequest $req) This API is used to generate temporary access credentials for professional applications based on specified policies, such as temporary credentials for client upload.
 * @method Models\DeleteIncrementalMigrationStrategyResponse DeleteIncrementalMigrationStrategy(Models\DeleteIncrementalMigrationStrategyRequest $req) Delete an incremental migration policy.
 * @method Models\DescribeIncrementalMigrationStrategyInfosResponse DescribeIncrementalMigrationStrategyInfos(Models\DescribeIncrementalMigrationStrategyInfosRequest $req) Query incremental migration policy information.
 * @method Models\DescribeStorageResponse DescribeStorage(Models\DescribeStorageRequest $req) This API is used to query bucket info in the professional application and simultaneously support paging query.

Note:
-This interface is only used for professional applications.
 * @method Models\ModifyIncrementalMigrationStrategyResponse ModifyIncrementalMigrationStrategy(Models\ModifyIncrementalMigrationStrategyRequest $req) Create an incremental migration policy.
 */

class VodClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "vod.intl.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "vod";

    /**
     * @var string
     */
    protected $version = "2024-07-18";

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
        $respClass = "TencentCloud"."\\".ucfirst("vod")."\\"."V20240718\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
