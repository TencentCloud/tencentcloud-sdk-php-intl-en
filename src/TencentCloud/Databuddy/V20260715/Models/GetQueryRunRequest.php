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
 * GetQueryRun request structure.
 *
 * @method string getExecutionId() Obtain <p>Subquery execution ID (corresponding to the underlying JobExecutionId), required</p>
 * @method void setExecutionId(string $ExecutionId) Set <p>Subquery execution ID (corresponding to the underlying JobExecutionId), required</p>
 * @method string getRunId() Obtain <p>Run record ID (corresponding to the underlying JobId), required</p>
 * @method void setRunId(string $RunId) Set <p>Run record ID (corresponding to the underlying JobId), required</p>
 * @method string getWorkspaceId() Obtain <p>Workspace ID, required</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID, required</p>
 */
class GetQueryRunRequest extends AbstractModel
{
    /**
     * @var string <p>Subquery execution ID (corresponding to the underlying JobExecutionId), required</p>
     */
    public $ExecutionId;

    /**
     * @var string <p>Run record ID (corresponding to the underlying JobId), required</p>
     */
    public $RunId;

    /**
     * @var string <p>Workspace ID, required</p>
     */
    public $WorkspaceId;

    /**
     * @param string $ExecutionId <p>Subquery execution ID (corresponding to the underlying JobExecutionId), required</p>
     * @param string $RunId <p>Run record ID (corresponding to the underlying JobId), required</p>
     * @param string $WorkspaceId <p>Workspace ID, required</p>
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
        if (array_key_exists("ExecutionId",$param) and $param["ExecutionId"] !== null) {
            $this->ExecutionId = $param["ExecutionId"];
        }

        if (array_key_exists("RunId",$param) and $param["RunId"] !== null) {
            $this->RunId = $param["RunId"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }
    }
}
