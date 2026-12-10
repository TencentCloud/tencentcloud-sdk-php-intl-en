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
 * Complete workflow configuration
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID, which can be obtained through ListWorkspaces.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID, which can be obtained through ListWorkspaces.</p>
 * @method WorkflowBaseInfo getBaseInfo() Obtain <p>Basic workflow information</p>
 * @method void setBaseInfo(WorkflowBaseInfo $BaseInfo) Set <p>Basic workflow information</p>
 * @method array getTrigger() Obtain <p>Workflow scheduling configuration</p>
 * @method void setTrigger(array $Trigger) Set <p>Workflow scheduling configuration</p>
 * @method array getParamList() Obtain <p>Workflow parameter list. Parameter names are required and can only contain digits, uppercase and lowercase letters, spaces, and .$@#!%^&amp;*()-_+=&gt;. The maximum length is 128 characters.</p>
 * @method void setParamList(array $ParamList) Set <p>Workflow parameter list. Parameter names are required and can only contain digits, uppercase and lowercase letters, spaces, and .$@#!%^&amp;*()-_+=&gt;. The maximum length is 128 characters.</p>
 * @method array getLabelList() Obtain <p>Tag. Tag names are required and can only contain digits, uppercase and lowercase letters, spaces, and .$@#!%^&amp;*()-_+=&gt;'. The maximum length is 128 characters.</p>
 * @method void setLabelList(array $LabelList) Set <p>Tag. Tag names are required and can only contain digits, uppercase and lowercase letters, spaces, and .$@#!%^&amp;*()-_+=&gt;'. The maximum length is 128 characters.</p>
 * @method AlarmBrief getAlarm() Obtain <p>Workflow alarm configuration</p>
 * @method void setAlarm(AlarmBrief $Alarm) Set <p>Workflow alarm configuration</p>
 * @method MonitorMetricBrief getMonitorMetric() Obtain <p>Monitoring metric configuration</p>
 * @method void setMonitorMetric(MonitorMetricBrief $MonitorMetric) Set <p>Monitoring metric configuration</p>
 * @method WorkflowAdvanceConfig getAdvanceConfig() Obtain <p>Advanced workflow settings</p>
 * @method void setAdvanceConfig(WorkflowAdvanceConfig $AdvanceConfig) Set <p>Advanced workflow settings</p>
 * @method array getTaskList() Obtain <p>Workflow task list</p>
 * @method void setTaskList(array $TaskList) Set <p>Workflow task list</p>
 * @method string getBundleId() Obtain <p>BundleId, which can be obtained through Bundle-related APIs.</p>
 * @method void setBundleId(string $BundleId) Set <p>BundleId, which can be obtained through Bundle-related APIs.</p>
 * @method string getBundleInfo() Obtain <p>Bundle information</p>
 * @method void setBundleInfo(string $BundleInfo) Set <p>Bundle information</p>
 * @method string getGitConfigId() Obtain <p>GIT configuration ID, corresponding to ConfigKey in the GetWorkspaceConfig API.</p>    -
 * @method void setGitConfigId(string $GitConfigId) Set <p>GIT configuration ID, corresponding to ConfigKey in the GetWorkspaceConfig API.</p>    -
 * @method string getGitBranch() Obtain <p>Git branch information</p>
 * @method void setGitBranch(string $GitBranch) Set <p>Git branch information</p>
 */
class Workflow extends AbstractModel
{
    /**
     * @var string <p>Workspace ID, which can be obtained through ListWorkspaces.</p>
     */
    public $WorkspaceId;

    /**
     * @var WorkflowBaseInfo <p>Basic workflow information</p>
     */
    public $BaseInfo;

    /**
     * @var array <p>Workflow scheduling configuration</p>
     */
    public $Trigger;

    /**
     * @var array <p>Workflow parameter list. Parameter names are required and can only contain digits, uppercase and lowercase letters, spaces, and .$@#!%^&amp;*()-_+=&gt;. The maximum length is 128 characters.</p>
     */
    public $ParamList;

    /**
     * @var array <p>Tag. Tag names are required and can only contain digits, uppercase and lowercase letters, spaces, and .$@#!%^&amp;*()-_+=&gt;'. The maximum length is 128 characters.</p>
     */
    public $LabelList;

    /**
     * @var AlarmBrief <p>Workflow alarm configuration</p>
     */
    public $Alarm;

    /**
     * @var MonitorMetricBrief <p>Monitoring metric configuration</p>
     */
    public $MonitorMetric;

    /**
     * @var WorkflowAdvanceConfig <p>Advanced workflow settings</p>
     */
    public $AdvanceConfig;

    /**
     * @var array <p>Workflow task list</p>
     */
    public $TaskList;

    /**
     * @var string <p>BundleId, which can be obtained through Bundle-related APIs.</p>
     */
    public $BundleId;

    /**
     * @var string <p>Bundle information</p>
     */
    public $BundleInfo;

    /**
     * @var string <p>GIT configuration ID, corresponding to ConfigKey in the GetWorkspaceConfig API.</p>    -
     */
    public $GitConfigId;

    /**
     * @var string <p>Git branch information</p>
     */
    public $GitBranch;

    /**
     * @param string $WorkspaceId <p>Workspace ID, which can be obtained through ListWorkspaces.</p>
     * @param WorkflowBaseInfo $BaseInfo <p>Basic workflow information</p>
     * @param array $Trigger <p>Workflow scheduling configuration</p>
     * @param array $ParamList <p>Workflow parameter list. Parameter names are required and can only contain digits, uppercase and lowercase letters, spaces, and .$@#!%^&amp;*()-_+=&gt;. The maximum length is 128 characters.</p>
     * @param array $LabelList <p>Tag. Tag names are required and can only contain digits, uppercase and lowercase letters, spaces, and .$@#!%^&amp;*()-_+=&gt;'. The maximum length is 128 characters.</p>
     * @param AlarmBrief $Alarm <p>Workflow alarm configuration</p>
     * @param MonitorMetricBrief $MonitorMetric <p>Monitoring metric configuration</p>
     * @param WorkflowAdvanceConfig $AdvanceConfig <p>Advanced workflow settings</p>
     * @param array $TaskList <p>Workflow task list</p>
     * @param string $BundleId <p>BundleId, which can be obtained through Bundle-related APIs.</p>
     * @param string $BundleInfo <p>Bundle information</p>
     * @param string $GitConfigId <p>GIT configuration ID, corresponding to ConfigKey in the GetWorkspaceConfig API.</p>    -
     * @param string $GitBranch <p>Git branch information</p>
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

        if (array_key_exists("BaseInfo",$param) and $param["BaseInfo"] !== null) {
            $this->BaseInfo = new WorkflowBaseInfo();
            $this->BaseInfo->deserialize($param["BaseInfo"]);
        }

        if (array_key_exists("Trigger",$param) and $param["Trigger"] !== null) {
            $this->Trigger = [];
            foreach ($param["Trigger"] as $key => $value){
                $obj = new WorkflowTriggerConfiguration();
                $obj->deserialize($value);
                array_push($this->Trigger, $obj);
            }
        }

        if (array_key_exists("ParamList",$param) and $param["ParamList"] !== null) {
            $this->ParamList = [];
            foreach ($param["ParamList"] as $key => $value){
                $obj = new ParamInfo();
                $obj->deserialize($value);
                array_push($this->ParamList, $obj);
            }
        }

        if (array_key_exists("LabelList",$param) and $param["LabelList"] !== null) {
            $this->LabelList = [];
            foreach ($param["LabelList"] as $key => $value){
                $obj = new LabelBrief();
                $obj->deserialize($value);
                array_push($this->LabelList, $obj);
            }
        }

        if (array_key_exists("Alarm",$param) and $param["Alarm"] !== null) {
            $this->Alarm = new AlarmBrief();
            $this->Alarm->deserialize($param["Alarm"]);
        }

        if (array_key_exists("MonitorMetric",$param) and $param["MonitorMetric"] !== null) {
            $this->MonitorMetric = new MonitorMetricBrief();
            $this->MonitorMetric->deserialize($param["MonitorMetric"]);
        }

        if (array_key_exists("AdvanceConfig",$param) and $param["AdvanceConfig"] !== null) {
            $this->AdvanceConfig = new WorkflowAdvanceConfig();
            $this->AdvanceConfig->deserialize($param["AdvanceConfig"]);
        }

        if (array_key_exists("TaskList",$param) and $param["TaskList"] !== null) {
            $this->TaskList = [];
            foreach ($param["TaskList"] as $key => $value){
                $obj = new WorkflowTask();
                $obj->deserialize($value);
                array_push($this->TaskList, $obj);
            }
        }

        if (array_key_exists("BundleId",$param) and $param["BundleId"] !== null) {
            $this->BundleId = $param["BundleId"];
        }

        if (array_key_exists("BundleInfo",$param) and $param["BundleInfo"] !== null) {
            $this->BundleInfo = $param["BundleInfo"];
        }

        if (array_key_exists("GitConfigId",$param) and $param["GitConfigId"] !== null) {
            $this->GitConfigId = $param["GitConfigId"];
        }

        if (array_key_exists("GitBranch",$param) and $param["GitBranch"] !== null) {
            $this->GitBranch = $param["GitBranch"];
        }
    }
}
