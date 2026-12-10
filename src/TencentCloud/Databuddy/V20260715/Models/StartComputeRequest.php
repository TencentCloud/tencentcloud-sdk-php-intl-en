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
 * StartCompute request structure.
 *
 * @method string getWorkspaceId() Obtain Workspace ID
 * @method void setWorkspaceId(string $WorkspaceId) Set Workspace ID
 * @method string getComputeResourceId() Obtain Compute resource ID, which can be obtained through the ListComputes API (returned field Items[].BasicInfo.ResourceId). Replaces the deprecated ResourceId. During the transition period, at least one of ComputeResourceId and ResourceId must be passed in. If both are passed in, they must be consistent.
 * @method void setComputeResourceId(string $ComputeResourceId) Set Compute resource ID, which can be obtained through the ListComputes API (returned field Items[].BasicInfo.ResourceId). Replaces the deprecated ResourceId. During the transition period, at least one of ComputeResourceId and ResourceId must be passed in. If both are passed in, they must be consistent.
 */
class StartComputeRequest extends AbstractModel
{
    /**
     * @var string Workspace ID
     */
    public $WorkspaceId;

    /**
     * @var string Compute resource ID, which can be obtained through the ListComputes API (returned field Items[].BasicInfo.ResourceId). Replaces the deprecated ResourceId. During the transition period, at least one of ComputeResourceId and ResourceId must be passed in. If both are passed in, they must be consistent.
     */
    public $ComputeResourceId;

    /**
     * @param string $WorkspaceId Workspace ID
     * @param string $ComputeResourceId Compute resource ID, which can be obtained through the ListComputes API (returned field Items[].BasicInfo.ResourceId). Replaces the deprecated ResourceId. During the transition period, at least one of ComputeResourceId and ResourceId must be passed in. If both are passed in, they must be consistent.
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
