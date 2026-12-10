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
 * CreateScheduledTask request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID</p>
 * @method string getName() Obtain <p>Task name, up to 256 characters</p>
 * @method void setName(string $Name) Set <p>Task name, up to 256 characters</p>
 * @method string getPrompt() Obtain <p>Task prompt</p>
 * @method void setPrompt(string $Prompt) Set <p>Task prompt</p>
 * @method string getSchedule() Obtain <p>Six-field cron expression</p>
 * @method void setSchedule(string $Schedule) Set <p>Six-field cron expression</p>
 * @method integer getSessionType() Obtain <p>Session type: 1=data analysis, 2=data engineering</p>
 * @method void setSessionType(integer $SessionType) Set <p>Session type: 1=data analysis, 2=data engineering</p>
 * @method integer getScheduleType() Obtain <p>Scheduling type: 1=daily, 2=interval, 3=once</p>
 * @method void setScheduleType(integer $ScheduleType) Set <p>Scheduling type: 1=daily, 2=interval, 3=once</p>
 * @method string getAnalysisSpaceId() Obtain <p>Analysis space ID associated with the data analysis task</p>
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) Set <p>Analysis space ID associated with the data analysis task</p>
 * @method string getSkillIds() Obtain <p>List of skill IDs</p>
 * @method void setSkillIds(string $SkillIds) Set <p>List of skill IDs</p>
 * @method string getModelId() Obtain <p>Model ID</p>
 * @method void setModelId(string $ModelId) Set <p>Model ID</p>
 * @method string getStartTime() Obtain <p>Millisecond timestamp string of local midnight in the Shanghai time zone; 0 means not passed</p>
 * @method void setStartTime(string $StartTime) Set <p>Millisecond timestamp string of local midnight in the Shanghai time zone; 0 means not passed</p>
 * @method string getEndTime() Obtain <p>Millisecond timestamp string of local midnight in the Shanghai time zone; 0 means not passed</p>
 * @method void setEndTime(string $EndTime) Set <p>Millisecond timestamp string of local midnight in the Shanghai time zone; 0 means not passed</p>
 * @method string getMCPIds() Obtain <p>List of MCP IDs (mcpconnectionid)</p>
 * @method void setMCPIds(string $MCPIds) Set <p>List of MCP IDs (mcpconnectionid)</p>
 * @method array getFiles() Obtain <p>List of files newly uploaded this time, referenced in the Prompt through the placeholder [file:FileId/Name]; Written once to the task sandbox /root/uploads/{FileId}/{Name} upon creation, and not stored in the database.</p>
 * @method void setFiles(array $Files) Set <p>List of files newly uploaded this time, referenced in the Prompt through the placeholder [file:FileId/Name]; Written once to the task sandbox /root/uploads/{FileId}/{Name} upon creation, and not stored in the database.</p>
 */
class CreateScheduledTaskRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Task name, up to 256 characters</p>
     */
    public $Name;

    /**
     * @var string <p>Task prompt</p>
     */
    public $Prompt;

    /**
     * @var string <p>Six-field cron expression</p>
     */
    public $Schedule;

    /**
     * @var integer <p>Session type: 1=data analysis, 2=data engineering</p>
     */
    public $SessionType;

    /**
     * @var integer <p>Scheduling type: 1=daily, 2=interval, 3=once</p>
     */
    public $ScheduleType;

    /**
     * @var string <p>Analysis space ID associated with the data analysis task</p>
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>List of skill IDs</p>
     */
    public $SkillIds;

    /**
     * @var string <p>Model ID</p>
     */
    public $ModelId;

    /**
     * @var string <p>Millisecond timestamp string of local midnight in the Shanghai time zone; 0 means not passed</p>
     */
    public $StartTime;

    /**
     * @var string <p>Millisecond timestamp string of local midnight in the Shanghai time zone; 0 means not passed</p>
     */
    public $EndTime;

    /**
     * @var string <p>List of MCP IDs (mcpconnectionid)</p>
     */
    public $MCPIds;

    /**
     * @var array <p>List of files newly uploaded this time, referenced in the Prompt through the placeholder [file:FileId/Name]; Written once to the task sandbox /root/uploads/{FileId}/{Name} upon creation, and not stored in the database.</p>
     */
    public $Files;

    /**
     * @param string $WorkspaceId <p>Workspace ID</p>
     * @param string $Name <p>Task name, up to 256 characters</p>
     * @param string $Prompt <p>Task prompt</p>
     * @param string $Schedule <p>Six-field cron expression</p>
     * @param integer $SessionType <p>Session type: 1=data analysis, 2=data engineering</p>
     * @param integer $ScheduleType <p>Scheduling type: 1=daily, 2=interval, 3=once</p>
     * @param string $AnalysisSpaceId <p>Analysis space ID associated with the data analysis task</p>
     * @param string $SkillIds <p>List of skill IDs</p>
     * @param string $ModelId <p>Model ID</p>
     * @param string $StartTime <p>Millisecond timestamp string of local midnight in the Shanghai time zone; 0 means not passed</p>
     * @param string $EndTime <p>Millisecond timestamp string of local midnight in the Shanghai time zone; 0 means not passed</p>
     * @param string $MCPIds <p>List of MCP IDs (mcpconnectionid)</p>
     * @param array $Files <p>List of files newly uploaded this time, referenced in the Prompt through the placeholder [file:FileId/Name]; Written once to the task sandbox /root/uploads/{FileId}/{Name} upon creation, and not stored in the database.</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Prompt",$param) and $param["Prompt"] !== null) {
            $this->Prompt = $param["Prompt"];
        }

        if (array_key_exists("Schedule",$param) and $param["Schedule"] !== null) {
            $this->Schedule = $param["Schedule"];
        }

        if (array_key_exists("SessionType",$param) and $param["SessionType"] !== null) {
            $this->SessionType = $param["SessionType"];
        }

        if (array_key_exists("ScheduleType",$param) and $param["ScheduleType"] !== null) {
            $this->ScheduleType = $param["ScheduleType"];
        }

        if (array_key_exists("AnalysisSpaceId",$param) and $param["AnalysisSpaceId"] !== null) {
            $this->AnalysisSpaceId = $param["AnalysisSpaceId"];
        }

        if (array_key_exists("SkillIds",$param) and $param["SkillIds"] !== null) {
            $this->SkillIds = $param["SkillIds"];
        }

        if (array_key_exists("ModelId",$param) and $param["ModelId"] !== null) {
            $this->ModelId = $param["ModelId"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("MCPIds",$param) and $param["MCPIds"] !== null) {
            $this->MCPIds = $param["MCPIds"];
        }

        if (array_key_exists("Files",$param) and $param["Files"] !== null) {
            $this->Files = [];
            foreach ($param["Files"] as $key => $value){
                $obj = new ScheduledTaskFile();
                $obj->deserialize($value);
                array_push($this->Files, $obj);
            }
        }
    }
}
