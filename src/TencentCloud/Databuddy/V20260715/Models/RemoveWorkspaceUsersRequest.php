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
 * RemoveWorkspaceUsers request structure.
 *
 * @method array getUserUins() Obtain <p>Required. List of UINs of the users to remove. You can obtain the user UINs by calling the ListWorkspaceUsers API. A maximum of 10 UINs can be specified at a time.</p>
 * @method void setUserUins(array $UserUins) Set <p>Required. List of UINs of the users to remove. You can obtain the user UINs by calling the ListWorkspaceUsers API. A maximum of 10 UINs can be specified at a time.</p>
 * @method string getWorkspaceId() Obtain <p>Workspace ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID</p>
 */
class RemoveWorkspaceUsersRequest extends AbstractModel
{
    /**
     * @var array <p>Required. List of UINs of the users to remove. You can obtain the user UINs by calling the ListWorkspaceUsers API. A maximum of 10 UINs can be specified at a time.</p>
     */
    public $UserUins;

    /**
     * @var string <p>Workspace ID</p>
     */
    public $WorkspaceId;

    /**
     * @param array $UserUins <p>Required. List of UINs of the users to remove. You can obtain the user UINs by calling the ListWorkspaceUsers API. A maximum of 10 UINs can be specified at a time.</p>
     * @param string $WorkspaceId <p>Workspace ID</p>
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
        if (array_key_exists("UserUins",$param) and $param["UserUins"] !== null) {
            $this->UserUins = $param["UserUins"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }
    }
}
