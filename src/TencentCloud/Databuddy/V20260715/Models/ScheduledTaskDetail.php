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
 * Scheduled task details
 *
 * @method string getScheduledTaskId() Obtain <p>Unique identifier of the scheduled task.</p>
 * @method void setScheduledTaskId(string $ScheduledTaskId) Set <p>Unique identifier of the scheduled task.</p>
 * @method string getName() Obtain <p>Task name.</p>
 * @method void setName(string $Name) Set <p>Task name.</p>
 * @method string getPrompt() Obtain <p>Task prompt.</p>
 * @method void setPrompt(string $Prompt) Set <p>Task prompt.</p>
 * @method string getSchedule() Obtain <p>Six-field cron expression.</p>
 * @method void setSchedule(string $Schedule) Set <p>Six-field cron expression.</p>
 * @method integer getStatus() Obtain <p>Task status: 1=ACTIVE, 2=PAUSED.</p>
 * @method void setStatus(integer $Status) Set <p>Task status: 1=ACTIVE, 2=PAUSED.</p>
 * @method integer getSessionType() Obtain <p>Session type: 1=data analysis, 2=data engineering.</p>
 * @method void setSessionType(integer $SessionType) Set <p>Session type: 1=data analysis, 2=data engineering.</p>
 * @method string getAnalysisSpaceId() Obtain <p>Analytic space ID.</p>
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) Set <p>Analytic space ID.</p>
 * @method string getWorkspaceId() Obtain <p>Workspace ID.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID.</p>
 * @method string getCreateUserUin() Obtain <p>Creator UIN.</p>
 * @method void setCreateUserUin(string $CreateUserUin) Set <p>Creator UIN.</p>
 * @method string getCreateTime() Obtain <p>Creation time, a millisecond Unix timestamp string.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time, a millisecond Unix timestamp string.</p>
 * @method string getModifyTime() Obtain <p>Last modification time, a millisecond Unix timestamp string.</p>
 * @method void setModifyTime(string $ModifyTime) Set <p>Last modification time, a millisecond Unix timestamp string.</p>
 * @method string getStartTime() Obtain <p>Effective start time, a millisecond timestamp string of local midnight in the Shanghai time zone; 0 indicates not passing this parameter.</p>
 * @method void setStartTime(string $StartTime) Set <p>Effective start time, a millisecond timestamp string of local midnight in the Shanghai time zone; 0 indicates not passing this parameter.</p>
 * @method string getEndTime() Obtain <p>Effective end time, a millisecond timestamp string of local midnight in the Shanghai time zone; 0 indicates not passing this parameter.</p>
 * @method void setEndTime(string $EndTime) Set <p>Effective end time, a millisecond timestamp string of local midnight in the Shanghai time zone; 0 indicates not passing this parameter.</p>
 * @method string getSkillIds() Obtain <p>List of skill IDs.</p>
 * @method void setSkillIds(string $SkillIds) Set <p>List of skill IDs.</p>
 * @method string getModelId() Obtain <p>Model ID.</p>
 * @method void setModelId(string $ModelId) Set <p>Model ID.</p>
 * @method integer getScheduleType() Obtain <p>Scheduling type: 1=daily, 2=interval, 3=once.</p>
 * @method void setScheduleType(integer $ScheduleType) Set <p>Scheduling type: 1=daily, 2=interval, 3=once.</p>
 * @method string getUpdateUserUin() Obtain <p>Last modified by UIN.</p>
 * @method void setUpdateUserUin(string $UpdateUserUin) Set <p>Last modified by UIN.</p>
 * @method string getMCPIds() Obtain <p>List of mcpIds (comma-separated).</p>
 * @method void setMCPIds(string $MCPIds) Set <p>List of mcpIds (comma-separated).</p>
 */
class ScheduledTaskDetail extends AbstractModel
{
    /**
     * @var string <p>Unique identifier of the scheduled task.</p>
     */
    public $ScheduledTaskId;

    /**
     * @var string <p>Task name.</p>
     */
    public $Name;

    /**
     * @var string <p>Task prompt.</p>
     */
    public $Prompt;

    /**
     * @var string <p>Six-field cron expression.</p>
     */
    public $Schedule;

    /**
     * @var integer <p>Task status: 1=ACTIVE, 2=PAUSED.</p>
     */
    public $Status;

    /**
     * @var integer <p>Session type: 1=data analysis, 2=data engineering.</p>
     */
    public $SessionType;

    /**
     * @var string <p>Analytic space ID.</p>
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>Workspace ID.</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Creator UIN.</p>
     */
    public $CreateUserUin;

    /**
     * @var string <p>Creation time, a millisecond Unix timestamp string.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Last modification time, a millisecond Unix timestamp string.</p>
     */
    public $ModifyTime;

    /**
     * @var string <p>Effective start time, a millisecond timestamp string of local midnight in the Shanghai time zone; 0 indicates not passing this parameter.</p>
     */
    public $StartTime;

    /**
     * @var string <p>Effective end time, a millisecond timestamp string of local midnight in the Shanghai time zone; 0 indicates not passing this parameter.</p>
     */
    public $EndTime;

    /**
     * @var string <p>List of skill IDs.</p>
     */
    public $SkillIds;

    /**
     * @var string <p>Model ID.</p>
     */
    public $ModelId;

    /**
     * @var integer <p>Scheduling type: 1=daily, 2=interval, 3=once.</p>
     */
    public $ScheduleType;

    /**
     * @var string <p>Last modified by UIN.</p>
     */
    public $UpdateUserUin;

    /**
     * @var string <p>List of mcpIds (comma-separated).</p>
     */
    public $MCPIds;

    /**
     * @param string $ScheduledTaskId <p>Unique identifier of the scheduled task.</p>
     * @param string $Name <p>Task name.</p>
     * @param string $Prompt <p>Task prompt.</p>
     * @param string $Schedule <p>Six-field cron expression.</p>
     * @param integer $Status <p>Task status: 1=ACTIVE, 2=PAUSED.</p>
     * @param integer $SessionType <p>Session type: 1=data analysis, 2=data engineering.</p>
     * @param string $AnalysisSpaceId <p>Analytic space ID.</p>
     * @param string $WorkspaceId <p>Workspace ID.</p>
     * @param string $CreateUserUin <p>Creator UIN.</p>
     * @param string $CreateTime <p>Creation time, a millisecond Unix timestamp string.</p>
     * @param string $ModifyTime <p>Last modification time, a millisecond Unix timestamp string.</p>
     * @param string $StartTime <p>Effective start time, a millisecond timestamp string of local midnight in the Shanghai time zone; 0 indicates not passing this parameter.</p>
     * @param string $EndTime <p>Effective end time, a millisecond timestamp string of local midnight in the Shanghai time zone; 0 indicates not passing this parameter.</p>
     * @param string $SkillIds <p>List of skill IDs.</p>
     * @param string $ModelId <p>Model ID.</p>
     * @param integer $ScheduleType <p>Scheduling type: 1=daily, 2=interval, 3=once.</p>
     * @param string $UpdateUserUin <p>Last modified by UIN.</p>
     * @param string $MCPIds <p>List of mcpIds (comma-separated).</p>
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
        if (array_key_exists("ScheduledTaskId",$param) and $param["ScheduledTaskId"] !== null) {
            $this->ScheduledTaskId = $param["ScheduledTaskId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Prompt",$param) and $param["Prompt"] !== null) {
            $this->Prompt = $param["Prompt"];
        }

        if (array_key_exists("Schedule",$param) and $param["Schedule"] !== null) {
            $this->Schedule = $param["Schedule"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("SessionType",$param) and $param["SessionType"] !== null) {
            $this->SessionType = $param["SessionType"];
        }

        if (array_key_exists("AnalysisSpaceId",$param) and $param["AnalysisSpaceId"] !== null) {
            $this->AnalysisSpaceId = $param["AnalysisSpaceId"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("CreateUserUin",$param) and $param["CreateUserUin"] !== null) {
            $this->CreateUserUin = $param["CreateUserUin"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("SkillIds",$param) and $param["SkillIds"] !== null) {
            $this->SkillIds = $param["SkillIds"];
        }

        if (array_key_exists("ModelId",$param) and $param["ModelId"] !== null) {
            $this->ModelId = $param["ModelId"];
        }

        if (array_key_exists("ScheduleType",$param) and $param["ScheduleType"] !== null) {
            $this->ScheduleType = $param["ScheduleType"];
        }

        if (array_key_exists("UpdateUserUin",$param) and $param["UpdateUserUin"] !== null) {
            $this->UpdateUserUin = $param["UpdateUserUin"];
        }

        if (array_key_exists("MCPIds",$param) and $param["MCPIds"] !== null) {
            $this->MCPIds = $param["MCPIds"];
        }
    }
}
