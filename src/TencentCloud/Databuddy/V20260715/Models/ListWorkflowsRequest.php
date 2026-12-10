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
 * ListWorkflows request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID, which can be obtained through ListWorkspaces. Required</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID, which can be obtained through ListWorkspaces. Required</p>
 * @method integer getPageNumber() Obtain <p>Page number, starting from 1. Optional. Default value: 1</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number, starting from 1. Optional. Default value: 1</p>
 * @method integer getPageSize() Obtain <p>Number of items per page. Optional. Default value: 10. Value range: [10, 200]</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of items per page. Optional. Default value: 10. Value range: [10, 200]</p>
 * @method string getWorkflowNameKeyword() Obtain <p>Keyword for workflow name, used for fuzzy match on WorkflowName. Optional. Single value</p>
 * @method void setWorkflowNameKeyword(string $WorkflowNameKeyword) Set <p>Keyword for workflow name, used for fuzzy match on WorkflowName. Optional. Single value</p>
 * @method array getWorkflowNames() Obtain <p>Workflow name for exact match. Optional. Multiple values are supported, and the relationship between them is OR.</p>
 * @method void setWorkflowNames(array $WorkflowNames) Set <p>Workflow name for exact match. Optional. Multiple values are supported, and the relationship between them is OR.</p>
 * @method array getWorkflowIds() Obtain <p>Workflow ID for exact match. Optional. Multiple values are supported, and the relationship between them is OR.</p><p>For valid values, see <code>Data</code> in the response of <a href="https://www.tencentcloud.com/document/api/1835/138002?from_cn_redirect=1">ListWorkflows</a>.</p>
 * @method void setWorkflowIds(array $WorkflowIds) Set <p>Workflow ID for exact match. Optional. Multiple values are supported, and the relationship between them is OR.</p><p>For valid values, see <code>Data</code> in the response of <a href="https://www.tencentcloud.com/document/api/1835/138002?from_cn_redirect=1">ListWorkflows</a>.</p>
 * @method array getRunUserUins() Obtain <p>UIN of the workflow runner for exact match. Optional. Multiple values are supported, and the relationship between them is OR.</p>
 * @method void setRunUserUins(array $RunUserUins) Set <p>UIN of the workflow runner for exact match. Optional. Multiple values are supported, and the relationship between them is OR.</p>
 * @method array getLabelKeyIds() Obtain <p>Tag name ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values are supported, and the relationship between them is OR.</p>
 * @method void setLabelKeyIds(array $LabelKeyIds) Set <p>Tag name ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values are supported, and the relationship between them is OR.</p>
 * @method array getLabelValueIds() Obtain <p>Tag value ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values are supported, and the relationship between them is OR.</p>
 * @method void setLabelValueIds(array $LabelValueIds) Set <p>Tag value ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values are supported, and the relationship between them is OR.</p>
 * @method string getQuickSelectionType() Obtain <p>Quick filter type. Optional. Single value. Currently, only MY_FAVORITE (my favorites) is supported.</p>
 * @method void setQuickSelectionType(string $QuickSelectionType) Set <p>Quick filter type. Optional. Single value. Currently, only MY_FAVORITE (my favorites) is supported.</p>
 * @method array getOrderBys() Obtain <p>Sort conditions. The priority of multiple conditions follows the array order. Optional. Allowlist of sortable fields: CreateTime</p>
 * @method void setOrderBys(array $OrderBys) Set <p>Sort conditions. The priority of multiple conditions follows the array order. Optional. Allowlist of sortable fields: CreateTime</p>
 */
class ListWorkflowsRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID, which can be obtained through ListWorkspaces. Required</p>
     */
    public $WorkspaceId;

    /**
     * @var integer <p>Page number, starting from 1. Optional. Default value: 1</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Number of items per page. Optional. Default value: 10. Value range: [10, 200]</p>
     */
    public $PageSize;

    /**
     * @var string <p>Keyword for workflow name, used for fuzzy match on WorkflowName. Optional. Single value</p>
     */
    public $WorkflowNameKeyword;

    /**
     * @var array <p>Workflow name for exact match. Optional. Multiple values are supported, and the relationship between them is OR.</p>
     */
    public $WorkflowNames;

    /**
     * @var array <p>Workflow ID for exact match. Optional. Multiple values are supported, and the relationship between them is OR.</p><p>For valid values, see <code>Data</code> in the response of <a href="https://www.tencentcloud.com/document/api/1835/138002?from_cn_redirect=1">ListWorkflows</a>.</p>
     */
    public $WorkflowIds;

    /**
     * @var array <p>UIN of the workflow runner for exact match. Optional. Multiple values are supported, and the relationship between them is OR.</p>
     */
    public $RunUserUins;

    /**
     * @var array <p>Tag name ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values are supported, and the relationship between them is OR.</p>
     */
    public $LabelKeyIds;

    /**
     * @var array <p>Tag value ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values are supported, and the relationship between them is OR.</p>
     */
    public $LabelValueIds;

    /**
     * @var string <p>Quick filter type. Optional. Single value. Currently, only MY_FAVORITE (my favorites) is supported.</p>
     */
    public $QuickSelectionType;

    /**
     * @var array <p>Sort conditions. The priority of multiple conditions follows the array order. Optional. Allowlist of sortable fields: CreateTime</p>
     */
    public $OrderBys;

    /**
     * @param string $WorkspaceId <p>Workspace ID, which can be obtained through ListWorkspaces. Required</p>
     * @param integer $PageNumber <p>Page number, starting from 1. Optional. Default value: 1</p>
     * @param integer $PageSize <p>Number of items per page. Optional. Default value: 10. Value range: [10, 200]</p>
     * @param string $WorkflowNameKeyword <p>Keyword for workflow name, used for fuzzy match on WorkflowName. Optional. Single value</p>
     * @param array $WorkflowNames <p>Workflow name for exact match. Optional. Multiple values are supported, and the relationship between them is OR.</p>
     * @param array $WorkflowIds <p>Workflow ID for exact match. Optional. Multiple values are supported, and the relationship between them is OR.</p><p>For valid values, see <code>Data</code> in the response of <a href="https://www.tencentcloud.com/document/api/1835/138002?from_cn_redirect=1">ListWorkflows</a>.</p>
     * @param array $RunUserUins <p>UIN of the workflow runner for exact match. Optional. Multiple values are supported, and the relationship between them is OR.</p>
     * @param array $LabelKeyIds <p>Tag name ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values are supported, and the relationship between them is OR.</p>
     * @param array $LabelValueIds <p>Tag value ID for exact match, which can be obtained through tag-related APIs. Optional. Multiple values are supported, and the relationship between them is OR.</p>
     * @param string $QuickSelectionType <p>Quick filter type. Optional. Single value. Currently, only MY_FAVORITE (my favorites) is supported.</p>
     * @param array $OrderBys <p>Sort conditions. The priority of multiple conditions follows the array order. Optional. Allowlist of sortable fields: CreateTime</p>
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

        if (array_key_exists("WorkflowNameKeyword",$param) and $param["WorkflowNameKeyword"] !== null) {
            $this->WorkflowNameKeyword = $param["WorkflowNameKeyword"];
        }

        if (array_key_exists("WorkflowNames",$param) and $param["WorkflowNames"] !== null) {
            $this->WorkflowNames = $param["WorkflowNames"];
        }

        if (array_key_exists("WorkflowIds",$param) and $param["WorkflowIds"] !== null) {
            $this->WorkflowIds = $param["WorkflowIds"];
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

        if (array_key_exists("QuickSelectionType",$param) and $param["QuickSelectionType"] !== null) {
            $this->QuickSelectionType = $param["QuickSelectionType"];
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
