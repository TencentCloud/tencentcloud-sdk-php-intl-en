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
 * StopCompute request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID.</p>
 * @method string getComputeResourceId() Obtain <p>Compute resource ID, which can be obtained through the ListComputes API (response field Items[].BasicInfo.ResourceId). This parameter replaces the deprecated ResourceId. During the transition period, at least one of ComputeResourceId and ResourceId must be passed. If both are passed, they must be consistent.</p>
 * @method void setComputeResourceId(string $ComputeResourceId) Set <p>Compute resource ID, which can be obtained through the ListComputes API (response field Items[].BasicInfo.ResourceId). This parameter replaces the deprecated ResourceId. During the transition period, at least one of ComputeResourceId and ResourceId must be passed. If both are passed, they must be consistent.</p>
 */
class StopComputeRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID.</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Compute resource ID, which can be obtained through the ListComputes API (response field Items[].BasicInfo.ResourceId). This parameter replaces the deprecated ResourceId. During the transition period, at least one of ComputeResourceId and ResourceId must be passed. If both are passed, they must be consistent.</p>
     */
    public $ComputeResourceId;

    /**
     * @param string $WorkspaceId <p>Workspace ID.</p>
     * @param string $ComputeResourceId <p>Compute resource ID, which can be obtained through the ListComputes API (response field Items[].BasicInfo.ResourceId). This parameter replaces the deprecated ResourceId. During the transition period, at least one of ComputeResourceId and ResourceId must be passed. If both are passed, they must be consistent.</p>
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

        if (array_key_exists("ComputeResourceId",$param) and $param["ComputeResourceId"] !== null) {
            $this->ComputeResourceId = $param["ComputeResourceId"];
        }
    }
}
