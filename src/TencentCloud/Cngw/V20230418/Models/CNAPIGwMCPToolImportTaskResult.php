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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Progress of the MCP Tools import task.
 *
 * @method integer getFailedCount() Obtain <p>Number of failed imports.</p>
 * @method void setFailedCount(integer $FailedCount) Set <p>Number of failed imports.</p>
 * @method integer getProcessedCount() Obtain <p>Total number of processed imported tools.</p>
 * @method void setProcessedCount(integer $ProcessedCount) Set <p>Total number of processed imported tools.</p>
 * @method integer getSuccessCount() Obtain <p>Number of successfully imported tools.</p>
 * @method void setSuccessCount(integer $SuccessCount) Set <p>Number of successfully imported tools.</p>
 * @method string getTaskEndTime() Obtain <p>Task end time.</p>
 * @method void setTaskEndTime(string $TaskEndTime) Set <p>Task end time.</p>
 * @method string getTaskId() Obtain <p>Task ID</p>
 * @method void setTaskId(string $TaskId) Set <p>Task ID</p>
 * @method string getTaskStartTime() Obtain <p>Task start time.</p>
 * @method void setTaskStartTime(string $TaskStartTime) Set <p>Task start time.</p>
 * @method string getTaskStatus() Obtain <p>Task status.</p><p>Enumeration values:</p><ul><li>Running: Running</li><li>End: Ended</li></ul>
 * @method void setTaskStatus(string $TaskStatus) Set <p>Task status.</p><p>Enumeration values:</p><ul><li>Running: Running</li><li>End: Ended</li></ul>
 * @method array getToolsImportResult() Obtain <p>Import result details.</p>
 * @method void setToolsImportResult(array $ToolsImportResult) Set <p>Import result details.</p>
 * @method integer getTotalCount() Obtain <p>Total number of Tools to be imported.</p>
 * @method void setTotalCount(integer $TotalCount) Set <p>Total number of Tools to be imported.</p>
 */
class CNAPIGwMCPToolImportTaskResult extends AbstractModel
{
    /**
     * @var integer <p>Number of failed imports.</p>
     */
    public $FailedCount;

    /**
     * @var integer <p>Total number of processed imported tools.</p>
     */
    public $ProcessedCount;

    /**
     * @var integer <p>Number of successfully imported tools.</p>
     */
    public $SuccessCount;

    /**
     * @var string <p>Task end time.</p>
     */
    public $TaskEndTime;

    /**
     * @var string <p>Task ID</p>
     */
    public $TaskId;

    /**
     * @var string <p>Task start time.</p>
     */
    public $TaskStartTime;

    /**
     * @var string <p>Task status.</p><p>Enumeration values:</p><ul><li>Running: Running</li><li>End: Ended</li></ul>
     */
    public $TaskStatus;

    /**
     * @var array <p>Import result details.</p>
     */
    public $ToolsImportResult;

    /**
     * @var integer <p>Total number of Tools to be imported.</p>
     */
    public $TotalCount;

    /**
     * @param integer $FailedCount <p>Number of failed imports.</p>
     * @param integer $ProcessedCount <p>Total number of processed imported tools.</p>
     * @param integer $SuccessCount <p>Number of successfully imported tools.</p>
     * @param string $TaskEndTime <p>Task end time.</p>
     * @param string $TaskId <p>Task ID</p>
     * @param string $TaskStartTime <p>Task start time.</p>
     * @param string $TaskStatus <p>Task status.</p><p>Enumeration values:</p><ul><li>Running: Running</li><li>End: Ended</li></ul>
     * @param array $ToolsImportResult <p>Import result details.</p>
     * @param integer $TotalCount <p>Total number of Tools to be imported.</p>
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
        if (array_key_exists("FailedCount",$param) and $param["FailedCount"] !== null) {
            $this->FailedCount = $param["FailedCount"];
        }

        if (array_key_exists("ProcessedCount",$param) and $param["ProcessedCount"] !== null) {
            $this->ProcessedCount = $param["ProcessedCount"];
        }

        if (array_key_exists("SuccessCount",$param) and $param["SuccessCount"] !== null) {
            $this->SuccessCount = $param["SuccessCount"];
        }

        if (array_key_exists("TaskEndTime",$param) and $param["TaskEndTime"] !== null) {
            $this->TaskEndTime = $param["TaskEndTime"];
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("TaskStartTime",$param) and $param["TaskStartTime"] !== null) {
            $this->TaskStartTime = $param["TaskStartTime"];
        }

        if (array_key_exists("TaskStatus",$param) and $param["TaskStatus"] !== null) {
            $this->TaskStatus = $param["TaskStatus"];
        }

        if (array_key_exists("ToolsImportResult",$param) and $param["ToolsImportResult"] !== null) {
            $this->ToolsImportResult = [];
            foreach ($param["ToolsImportResult"] as $key => $value){
                $obj = new CNAPIGwMCPToolImportResult();
                $obj->deserialize($value);
                array_push($this->ToolsImportResult, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }
    }
}
