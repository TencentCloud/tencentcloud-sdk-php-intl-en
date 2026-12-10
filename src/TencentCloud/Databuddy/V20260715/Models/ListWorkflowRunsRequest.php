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
 * ListWorkflowRuns request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID, which can be obtained through ListWorkspaces. Required.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID, which can be obtained through ListWorkspaces. Required.</p>
 * @method integer getPageNumber() Obtain <p>Page number, starting from 1. Optional. Default value: 1.</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number, starting from 1. Optional. Default value: 1.</p>
 * @method integer getPageSize() Obtain <p>Number of items per page. Optional. Default value: 10. Value range: [10, 200].</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of items per page. Optional. Default value: 10. Value range: [10, 200].</p>
 * @method string getWorkflowId() Obtain <p>Workflow ID for exact match. Optional. Single value.</p><p>Value reference: <code>Data</code> returned by <a href="https://www.tencentcloud.com/document/api/1835/138002?from_cn_redirect=1">ListWorkflows</a></p>
 * @method void setWorkflowId(string $WorkflowId) Set <p>Workflow ID for exact match. Optional. Single value.</p><p>Value reference: <code>Data</code> returned by <a href="https://www.tencentcloud.com/document/api/1835/138002?from_cn_redirect=1">ListWorkflows</a></p>
 * @method string getWorkflowNameKeyword() Obtain <p>Workflow name keyword for fuzzy match on WorkflowName. Optional. Single value.</p>
 * @method void setWorkflowNameKeyword(string $WorkflowNameKeyword) Set <p>Workflow name keyword for fuzzy match on WorkflowName. Optional. Single value.</p>
 * @method string getCreateStartTime() Obtain <p>Lower bound of the run creation time for range match (CreateTime &gt;= this value), in milliseconds timestamp.<br>Optional. Single value. Corresponds to the output parameter WorkflowRun.CreateTime.</p>
 * @method void setCreateStartTime(string $CreateStartTime) Set <p>Lower bound of the run creation time for range match (CreateTime &gt;= this value), in milliseconds timestamp.<br>Optional. Single value. Corresponds to the output parameter WorkflowRun.CreateTime.</p>
 * @method string getCreateEndTime() Obtain <p>Upper bound of the run creation time for range match (CreateTime &lt;= this value), in milliseconds timestamp.<br>Optional. Single value. Corresponds to the output parameter WorkflowRun.CreateTime.</p>
 * @method void setCreateEndTime(string $CreateEndTime) Set <p>Upper bound of the run creation time for range match (CreateTime &lt;= this value), in milliseconds timestamp.<br>Optional. Single value. Corresponds to the output parameter WorkflowRun.CreateTime.</p>
 * @method array getRunStates() Obtain <p>Run status for exact match. Optional. Multiple values (OR relationship between values). Run status. CREATE("Initializing"), QUEUED("Waiting"), PENDING("Preparing"), RUNNING("Running"), SKIPPED("Skipped"), SUCCESS("Succeeded"), FAILED("Failed"), TERMINATING("Terminating"), TERMINATED("Terminated"), CANCELLED("Manually canceled"), etc.</p>
 * @method void setRunStates(array $RunStates) Set <p>Run status for exact match. Optional. Multiple values (OR relationship between values). Run status. CREATE("Initializing"), QUEUED("Waiting"), PENDING("Preparing"), RUNNING("Running"), SKIPPED("Skipped"), SUCCESS("Succeeded"), FAILED("Failed"), TERMINATING("Terminating"), TERMINATED("Terminated"), CANCELLED("Manually canceled"), etc.</p>
 * @method array getErrorCodeStrings() Obtain <p>Error code for exact match. Optional. Multiple values (OR relationship between values).</p>
 * @method void setErrorCodeStrings(array $ErrorCodeStrings) Set <p>Error code for exact match. Optional. Multiple values (OR relationship between values).</p>
 * @method array getRunUserUins() Obtain <p>UIN of the run creator for exact match. Optional. Multiple values (OR relationship between values).</p>
 * @method void setRunUserUins(array $RunUserUins) Set <p>UIN of the run creator for exact match. Optional. Multiple values (OR relationship between values).</p>
 * @method array getLabelKeyIds() Obtain <p>Tag name ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values (OR relationship between values).</p>
 * @method void setLabelKeyIds(array $LabelKeyIds) Set <p>Tag name ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values (OR relationship between values).</p>
 * @method array getLabelValueIds() Obtain <p>Tag value ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values (OR relationship between values).</p>
 * @method void setLabelValueIds(array $LabelValueIds) Set <p>Tag value ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values (OR relationship between values).</p>
 * @method array getOrderBys() Obtain <p>Sort conditions. The priority of multiple conditions follows the array order. Optional. Default: CreateTime Desc.<br>Allowlist of sortable fields: CreateTime, EndTime, RunCostTime.</p>
 * @method void setOrderBys(array $OrderBys) Set <p>Sort conditions. The priority of multiple conditions follows the array order. Optional. Default: CreateTime Desc.<br>Allowlist of sortable fields: CreateTime, EndTime, RunCostTime.</p>
 */
class ListWorkflowRunsRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID, which can be obtained through ListWorkspaces. Required.</p>
     */
    public $WorkspaceId;

    /**
     * @var integer <p>Page number, starting from 1. Optional. Default value: 1.</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Number of items per page. Optional. Default value: 10. Value range: [10, 200].</p>
     */
    public $PageSize;

    /**
     * @var string <p>Workflow ID for exact match. Optional. Single value.</p><p>Value reference: <code>Data</code> returned by <a href="https://www.tencentcloud.com/document/api/1835/138002?from_cn_redirect=1">ListWorkflows</a></p>
     */
    public $WorkflowId;

    /**
     * @var string <p>Workflow name keyword for fuzzy match on WorkflowName. Optional. Single value.</p>
     */
    public $WorkflowNameKeyword;

    /**
     * @var string <p>Lower bound of the run creation time for range match (CreateTime &gt;= this value), in milliseconds timestamp.<br>Optional. Single value. Corresponds to the output parameter WorkflowRun.CreateTime.</p>
     */
    public $CreateStartTime;

    /**
     * @var string <p>Upper bound of the run creation time for range match (CreateTime &lt;= this value), in milliseconds timestamp.<br>Optional. Single value. Corresponds to the output parameter WorkflowRun.CreateTime.</p>
     */
    public $CreateEndTime;

    /**
     * @var array <p>Run status for exact match. Optional. Multiple values (OR relationship between values). Run status. CREATE("Initializing"), QUEUED("Waiting"), PENDING("Preparing"), RUNNING("Running"), SKIPPED("Skipped"), SUCCESS("Succeeded"), FAILED("Failed"), TERMINATING("Terminating"), TERMINATED("Terminated"), CANCELLED("Manually canceled"), etc.</p>
     */
    public $RunStates;

    /**
     * @var array <p>Error code for exact match. Optional. Multiple values (OR relationship between values).</p>
     */
    public $ErrorCodeStrings;

    /**
     * @var array <p>UIN of the run creator for exact match. Optional. Multiple values (OR relationship between values).</p>
     */
    public $RunUserUins;

    /**
     * @var array <p>Tag name ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values (OR relationship between values).</p>
     */
    public $LabelKeyIds;

    /**
     * @var array <p>Tag value ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values (OR relationship between values).</p>
     */
    public $LabelValueIds;

    /**
     * @var array <p>Sort conditions. The priority of multiple conditions follows the array order. Optional. Default: CreateTime Desc.<br>Allowlist of sortable fields: CreateTime, EndTime, RunCostTime.</p>
     */
    public $OrderBys;

    /**
     * @param string $WorkspaceId <p>Workspace ID, which can be obtained through ListWorkspaces. Required.</p>
     * @param integer $PageNumber <p>Page number, starting from 1. Optional. Default value: 1.</p>
     * @param integer $PageSize <p>Number of items per page. Optional. Default value: 10. Value range: [10, 200].</p>
     * @param string $WorkflowId <p>Workflow ID for exact match. Optional. Single value.</p><p>Value reference: <code>Data</code> returned by <a href="https://www.tencentcloud.com/document/api/1835/138002?from_cn_redirect=1">ListWorkflows</a></p>
     * @param string $WorkflowNameKeyword <p>Workflow name keyword for fuzzy match on WorkflowName. Optional. Single value.</p>
     * @param string $CreateStartTime <p>Lower bound of the run creation time for range match (CreateTime &gt;= this value), in milliseconds timestamp.<br>Optional. Single value. Corresponds to the output parameter WorkflowRun.CreateTime.</p>
     * @param string $CreateEndTime <p>Upper bound of the run creation time for range match (CreateTime &lt;= this value), in milliseconds timestamp.<br>Optional. Single value. Corresponds to the output parameter WorkflowRun.CreateTime.</p>
     * @param array $RunStates <p>Run status for exact match. Optional. Multiple values (OR relationship between values). Run status. CREATE("Initializing"), QUEUED("Waiting"), PENDING("Preparing"), RUNNING("Running"), SKIPPED("Skipped"), SUCCESS("Succeeded"), FAILED("Failed"), TERMINATING("Terminating"), TERMINATED("Terminated"), CANCELLED("Manually canceled"), etc.</p>
     * @param array $ErrorCodeStrings <p>Error code for exact match. Optional. Multiple values (OR relationship between values).</p>
     * @param array $RunUserUins <p>UIN of the run creator for exact match. Optional. Multiple values (OR relationship between values).</p>
     * @param array $LabelKeyIds <p>Tag name ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values (OR relationship between values).</p>
     * @param array $LabelValueIds <p>Tag value ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values (OR relationship between values).</p>
     * @param array $OrderBys <p>Sort conditions. The priority of multiple conditions follows the array order. Optional. Default: CreateTime Desc.<br>Allowlist of sortable fields: CreateTime, EndTime, RunCostTime.</p>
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

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("WorkflowId",$param) and $param["WorkflowId"] !== null) {
            $this->WorkflowId = $param["WorkflowId"];
        }

        if (array_key_exists("WorkflowNameKeyword",$param) and $param["WorkflowNameKeyword"] !== null) {
            $this->WorkflowNameKeyword = $param["WorkflowNameKeyword"];
        }

        if (array_key_exists("CreateStartTime",$param) and $param["CreateStartTime"] !== null) {
            $this->CreateStartTime = $param["CreateStartTime"];
        }

        if (array_key_exists("CreateEndTime",$param) and $param["CreateEndTime"] !== null) {
            $this->CreateEndTime = $param["CreateEndTime"];
        }

        if (array_key_exists("RunStates",$param) and $param["RunStates"] !== null) {
            $this->RunStates = $param["RunStates"];
        }

        if (array_key_exists("ErrorCodeStrings",$param) and $param["ErrorCodeStrings"] !== null) {
            $this->ErrorCodeStrings = $param["ErrorCodeStrings"];
        }

        if (array_key_exists("RunUserUins",$param) and $param["RunUserUins"] !== null) {
            $this->RunUserUins = $param["RunUserUins"];
        }

        if (array_key_exists("LabelKeyIds",$param) and $param["LabelKeyIds"] !== null) {
            $this->LabelKeyIds = $param["LabelKeyIds"];
        }

        if (array_key_exists("LabelValueIds",$param) and $param["LabelValueIds"] !== null) {
            $this->LabelValueIds = $param["LabelValueIds"];
        }

        if (array_key_exists("OrderBys",$param) and $param["OrderBys"] !== null) {
            $this->OrderBys = [];
            foreach ($param["OrderBys"] as $key => $value){
                $obj = new OrderBy();
                $obj->deserialize($value);
                array_push($this->OrderBys, $obj);
            }
        }
    }
}
