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
 * Running status of the workflow list item.
 *
 * @method string getWorkflowRunId() Obtain Workflow run ID.
 * @method void setWorkflowRunId(string $WorkflowRunId) Set Workflow run ID.
 * @method string getRunStartTime() Obtain Run start time, in milliseconds timestamp.
 * @method void setRunStartTime(string $RunStartTime) Set Run start time, in milliseconds timestamp.
 * @method string getRunState() Obtain <p>Running status. Valid values: CREATE (&quot;Initializing&quot;), QUEUED (&quot;Waiting&quot;), PENDING (&quot;Preparing&quot;), RUNNING (&quot;Running&quot;), SKIPPED (&quot;Skipped&quot;), SUCCESS (&quot;Succeeded&quot;), FAILED (&quot;Failed&quot;), TERMINATING (&quot;Terminating&quot;), TERMINATED (&quot;Terminated&quot;), CANCELLED (&quot;Manually canceled&quot;), and so on.</p>
 * @method void setRunState(string $RunState) Set <p>Running status. Valid values: CREATE (&quot;Initializing&quot;), QUEUED (&quot;Waiting&quot;), PENDING (&quot;Preparing&quot;), RUNNING (&quot;Running&quot;), SKIPPED (&quot;Skipped&quot;), SUCCESS (&quot;Succeeded&quot;), FAILED (&quot;Failed&quot;), TERMINATING (&quot;Terminating&quot;), TERMINATED (&quot;Terminated&quot;), CANCELLED (&quot;Manually canceled&quot;), and so on.</p>
 * @method string getErrorCodeString() Obtain Run error code.
 * @method void setErrorCodeString(string $ErrorCodeString) Set Run error code.
 */
class WorkflowRunBrief extends AbstractModel
{
    /**
     * @var string Workflow run ID.
     */
    public $WorkflowRunId;

    /**
     * @var string Run start time, in milliseconds timestamp.
     */
    public $RunStartTime;

    /**
     * @var string <p>Running status. Valid values: CREATE (&quot;Initializing&quot;), QUEUED (&quot;Waiting&quot;), PENDING (&quot;Preparing&quot;), RUNNING (&quot;Running&quot;), SKIPPED (&quot;Skipped&quot;), SUCCESS (&quot;Succeeded&quot;), FAILED (&quot;Failed&quot;), TERMINATING (&quot;Terminating&quot;), TERMINATED (&quot;Terminated&quot;), CANCELLED (&quot;Manually canceled&quot;), and so on.</p>
     */
    public $RunState;

    /**
     * @var string Run error code.
     */
    public $ErrorCodeString;

    /**
     * @param string $WorkflowRunId Workflow run ID.
     * @param string $RunStartTime Run start time, in milliseconds timestamp.
     * @param string $RunState <p>Running status. Valid values: CREATE (&quot;Initializing&quot;), QUEUED (&quot;Waiting&quot;), PENDING (&quot;Preparing&quot;), RUNNING (&quot;Running&quot;), SKIPPED (&quot;Skipped&quot;), SUCCESS (&quot;Succeeded&quot;), FAILED (&quot;Failed&quot;), TERMINATING (&quot;Terminating&quot;), TERMINATED (&quot;Terminated&quot;), CANCELLED (&quot;Manually canceled&quot;), and so on.</p>
     * @param string $ErrorCodeString Run error code.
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
        if (array_key_exists("WorkflowRunId",$param) and $param["WorkflowRunId"] !== null) {
            $this->WorkflowRunId = $param["WorkflowRunId"];
        }

        if (array_key_exists("RunStartTime",$param) and $param["RunStartTime"] !== null) {
            $this->RunStartTime = $param["RunStartTime"];
        }

        if (array_key_exists("RunState",$param) and $param["RunState"] !== null) {
            $this->RunState = $param["RunState"];
        }

        if (array_key_exists("ErrorCodeString",$param) and $param["ErrorCodeString"] !== null) {
            $this->ErrorCodeString = $param["ErrorCodeString"];
        }
    }
}
