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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Detection task information
 *
 * @method string getScanTime() Obtain <p>Detection time</p>
 * @method void setScanTime(string $ScanTime) Set <p>Detection time</p>
 * @method string getTaskID() Obtain <p>Task ID</p>
 * @method void setTaskID(string $TaskID) Set <p>Task ID</p>
 * @method string getStatus() Obtain <p>Task status.</p><p>Valid values:</p><ul><li>completed: Task completed</li><li>failed: Task failed</li><li>running: Task in progress</li></ul>
 * @method void setStatus(string $Status) Set <p>Task status.</p><p>Valid values:</p><ul><li>completed: Task completed</li><li>failed: Task failed</li><li>running: Task in progress</li></ul>
 * @method integer getProgress() Obtain <p>Task progress</p>
 * @method void setProgress(integer $Progress) Set <p>Task progress</p>
 * @method integer getSubTaskTotal() Obtain <p>Total number of subtasks</p>
 * @method void setSubTaskTotal(integer $SubTaskTotal) Set <p>Total number of subtasks</p>
 * @method integer getSubTaskFinished() Obtain <p>Number of completed subtasks</p>
 * @method void setSubTaskFinished(integer $SubTaskFinished) Set <p>Number of completed subtasks</p>
 */
class TaskInfo extends AbstractModel
{
    /**
     * @var string <p>Detection time</p>
     */
    public $ScanTime;

    /**
     * @var string <p>Task ID</p>
     */
    public $TaskID;

    /**
     * @var string <p>Task status.</p><p>Valid values:</p><ul><li>completed: Task completed</li><li>failed: Task failed</li><li>running: Task in progress</li></ul>
     */
    public $Status;

    /**
     * @var integer <p>Task progress</p>
     */
    public $Progress;

    /**
     * @var integer <p>Total number of subtasks</p>
     */
    public $SubTaskTotal;

    /**
     * @var integer <p>Number of completed subtasks</p>
     */
    public $SubTaskFinished;

    /**
     * @param string $ScanTime <p>Detection time</p>
     * @param string $TaskID <p>Task ID</p>
     * @param string $Status <p>Task status.</p><p>Valid values:</p><ul><li>completed: Task completed</li><li>failed: Task failed</li><li>running: Task in progress</li></ul>
     * @param integer $Progress <p>Task progress</p>
     * @param integer $SubTaskTotal <p>Total number of subtasks</p>
     * @param integer $SubTaskFinished <p>Number of completed subtasks</p>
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
        if (array_key_exists("ScanTime",$param) and $param["ScanTime"] !== null) {
            $this->ScanTime = $param["ScanTime"];
        }

        if (array_key_exists("TaskID",$param) and $param["TaskID"] !== null) {
            $this->TaskID = $param["TaskID"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Progress",$param) and $param["Progress"] !== null) {
            $this->Progress = $param["Progress"];
        }

        if (array_key_exists("SubTaskTotal",$param) and $param["SubTaskTotal"] !== null) {
            $this->SubTaskTotal = $param["SubTaskTotal"];
        }

        if (array_key_exists("SubTaskFinished",$param) and $param["SubTaskFinished"] !== null) {
            $this->SubTaskFinished = $param["SubTaskFinished"];
        }
    }
}
