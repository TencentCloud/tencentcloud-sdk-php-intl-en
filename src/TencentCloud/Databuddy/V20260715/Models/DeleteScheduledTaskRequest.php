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
 * DeleteScheduledTask request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID.</p>
 * @method string getScheduledTaskId() Obtain <p>Unique scheduled task ID, which is obtained from the Task.ScheduledTaskId returned by the creation API.</p>
 * @method void setScheduledTaskId(string $ScheduledTaskId) Set <p>Unique scheduled task ID, which is obtained from the Task.ScheduledTaskId returned by the creation API.</p>
 */
class DeleteScheduledTaskRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID.</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Unique scheduled task ID, which is obtained from the Task.ScheduledTaskId returned by the creation API.</p>
     */
    public $ScheduledTaskId;

    /**
     * @param string $WorkspaceId <p>Workspace ID.</p>
     * @param string $ScheduledTaskId <p>Unique scheduled task ID, which is obtained from the Task.ScheduledTaskId returned by the creation API.</p>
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

        if (array_key_exists("ScheduledTaskId",$param) and $param["ScheduledTaskId"] !== null) {
            $this->ScheduledTaskId = $param["ScheduledTaskId"];
        }
    }
}
