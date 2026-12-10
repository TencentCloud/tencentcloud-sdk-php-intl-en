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
 * AddWorkspaceGroups request structure.
 *
 * @method array getGroupIds() Obtain <p>User group ID, which can be obtained through the ListConsoleGroups API.</p>
 * @method void setGroupIds(array $GroupIds) Set <p>User group ID, which can be obtained through the ListConsoleGroups API.</p>
 * @method string getWorkspaceId() Obtain <p>Workspace ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID</p>
 * @method array getRoleIds() Obtain <p>Role ID, which can be obtained through the ListWorkspaceRoles API.</p>
 * @method void setRoleIds(array $RoleIds) Set <p>Role ID, which can be obtained through the ListWorkspaceRoles API.</p>
 */
class AddWorkspaceGroupsRequest extends AbstractModel
{
    /**
     * @var array <p>User group ID, which can be obtained through the ListConsoleGroups API.</p>
     */
    public $GroupIds;

    /**
     * @var string <p>Workspace ID</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>Role ID, which can be obtained through the ListWorkspaceRoles API.</p>
     */
    public $RoleIds;

    /**
     * @param array $GroupIds <p>User group ID, which can be obtained through the ListConsoleGroups API.</p>
     * @param string $WorkspaceId <p>Workspace ID</p>
     * @param array $RoleIds <p>Role ID, which can be obtained through the ListWorkspaceRoles API.</p>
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
        if (array_key_exists("GroupIds",$param) and $param["GroupIds"] !== null) {
            $this->GroupIds = $param["GroupIds"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("RoleIds",$param) and $param["RoleIds"] !== null) {
            $this->RoleIds = $param["RoleIds"];
        }
    }
}
