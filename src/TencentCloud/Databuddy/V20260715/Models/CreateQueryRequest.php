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
 * CreateQuery request structure.
 *
 * @method string getQueryName() Obtain <p>SQL script name, required</p>
 * @method void setQueryName(string $QueryName) Set <p>SQL script name, required</p>
 * @method string getWorkspaceId() Obtain <p>Workspace ID, required</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID, required</p>
 * @method string getParentFolderId() Obtain <p>Parent folder ID. It is an empty string for the root directory.</p>
 * @method void setParentFolderId(string $ParentFolderId) Set <p>Parent folder ID. It is an empty string for the root directory.</p>
 */
class CreateQueryRequest extends AbstractModel
{
    /**
     * @var string <p>SQL script name, required</p>
     */
    public $QueryName;

    /**
     * @var string <p>Workspace ID, required</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Parent folder ID. It is an empty string for the root directory.</p>
     */
    public $ParentFolderId;

    /**
     * @param string $QueryName <p>SQL script name, required</p>
     * @param string $WorkspaceId <p>Workspace ID, required</p>
     * @param string $ParentFolderId <p>Parent folder ID. It is an empty string for the root directory.</p>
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
        if (array_key_exists("QueryName",$param) and $param["QueryName"] !== null) {
            $this->QueryName = $param["QueryName"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("ParentFolderId",$param) and $param["ParentFolderId"] !== null) {
            $this->ParentFolderId = $param["ParentFolderId"];
        }
    }
}
