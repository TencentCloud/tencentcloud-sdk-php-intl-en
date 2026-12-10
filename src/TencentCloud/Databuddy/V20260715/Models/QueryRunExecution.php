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
 * SQL script subquery execution record
 *
 * @method string getContent() Obtain Subquery execution content
 * @method void setContent(string $Content) Set Subquery execution content
 * @method string getEndTime() Obtain End execution time (seconds)
 * @method void setEndTime(string $EndTime) Set End execution time (seconds)
 * @method string getErrorMessage() Obtain Error message for execution failure
 * @method void setErrorMessage(string $ErrorMessage) Set Error message for execution failure
 * @method string getExecutionId() Obtain Subquery execution ID
 * @method void setExecutionId(string $ExecutionId) Set Subquery execution ID
 * @method string getExecutionName() Obtain Subquery name
 * @method void setExecutionName(string $ExecutionName) Set Subquery name
 * @method string getStartTime() Obtain Start execution time (seconds)
 * @method void setStartTime(string $StartTime) Set Start execution time (seconds)
 * @method string getStatus() Obtain Subquery status. For valid values, see common.exec_job.ExecJobStatus.
 * @method void setStatus(string $Status) Set Subquery status. For valid values, see common.exec_job.ExecJobStatus.
 * @method string getTimeCost() Obtain Execution duration
 * @method void setTimeCost(string $TimeCost) Set Execution duration
 */
class QueryRunExecution extends AbstractModel
{
    /**
     * @var string Subquery execution content
     */
    public $Content;

    /**
     * @var string End execution time (seconds)
     */
    public $EndTime;

    /**
     * @var string Error message for execution failure
     */
    public $ErrorMessage;

    /**
     * @var string Subquery execution ID
     */
    public $ExecutionId;

    /**
     * @var string Subquery name
     */
    public $ExecutionName;

    /**
     * @var string Start execution time (seconds)
     */
    public $StartTime;

    /**
     * @var string Subquery status. For valid values, see common.exec_job.ExecJobStatus.
     */
    public $Status;

    /**
     * @var string Execution duration
     */
    public $TimeCost;

    /**
     * @param string $Content Subquery execution content
     * @param string $EndTime End execution time (seconds)
     * @param string $ErrorMessage Error message for execution failure
     * @param string $ExecutionId Subquery execution ID
     * @param string $ExecutionName Subquery name
     * @param string $StartTime Start execution time (seconds)
     * @param string $Status Subquery status. For valid values, see common.exec_job.ExecJobStatus.
     * @param string $TimeCost Execution duration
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
        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }

        if (array_key_exists("ExecutionId",$param) and $param["ExecutionId"] !== null) {
            $this->ExecutionId = $param["ExecutionId"];
        }

        if (array_key_exists("ExecutionName",$param) and $param["ExecutionName"] !== null) {
            $this->ExecutionName = $param["ExecutionName"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("TimeCost",$param) and $param["TimeCost"] !== null) {
            $this->TimeCost = $param["TimeCost"];
        }
    }
}
