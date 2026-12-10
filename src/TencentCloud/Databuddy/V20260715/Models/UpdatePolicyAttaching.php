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
 * Modifies the wrapper associated with the masking policy (three-state semantics: not passed = keep / non-empty PolicyId = associate or replace / empty PolicyId = unbind).
 *
 * @method string getPolicyId() Obtain Target policy ID. Non-empty = associate or replace; empty string = unbind. Source: Items[].PolicyId returned by ListDataMaskPolicies. A masking tag can be associated with only one masking policy at a time.
 * @method void setPolicyId(string $PolicyId) Set Target policy ID. Non-empty = associate or replace; empty string = unbind. Source: Items[].PolicyId returned by ListDataMaskPolicies. A masking tag can be associated with only one masking policy at a time.
 * @method string getWorkspaceId() Obtain Workspace ID of the associated caller. Required in associate/replace scenarios, and "all" is not allowed. Optional in unbind scenarios.
 * @method void setWorkspaceId(string $WorkspaceId) Set Workspace ID of the associated caller. Required in associate/replace scenarios, and "all" is not allowed. Optional in unbind scenarios.
 */
class UpdatePolicyAttaching extends AbstractModel
{
    /**
     * @var string Target policy ID. Non-empty = associate or replace; empty string = unbind. Source: Items[].PolicyId returned by ListDataMaskPolicies. A masking tag can be associated with only one masking policy at a time.
     */
    public $PolicyId;

    /**
     * @var string Workspace ID of the associated caller. Required in associate/replace scenarios, and "all" is not allowed. Optional in unbind scenarios.
     */
    public $WorkspaceId;

    /**
     * @param string $PolicyId Target policy ID. Non-empty = associate or replace; empty string = unbind. Source: Items[].PolicyId returned by ListDataMaskPolicies. A masking tag can be associated with only one masking policy at a time.
     * @param string $WorkspaceId Workspace ID of the associated caller. Required in associate/replace scenarios, and "all" is not allowed. Optional in unbind scenarios.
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
        if (array_key_exists("PolicyId",$param) and $param["PolicyId"] !== null) {
            $this->PolicyId = $param["PolicyId"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }
    }
}
