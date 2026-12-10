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
 * ListQueries request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID. Required.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID. Required.</p>
 * @method integer getPageNumber() Obtain <p>Page number of the requested data. Default value: 1. The value must be greater than or equal to 1.</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number of the requested data. Default value: 1. The value must be greater than or equal to 1.</p>
 * @method integer getPageSize() Obtain <p>Number of data entries displayed per page. Default value: 10. Minimum value: 10. Maximum value: 200.</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of data entries displayed per page. Default value: 10. Minimum value: 10. Maximum value: 200.</p>
 * @method integer getStartUpdateTime() Obtain <p>Start update timestamp (in milliseconds) to query. Optional.</p>
 * @method void setStartUpdateTime(integer $StartUpdateTime) Set <p>Start update timestamp (in milliseconds) to query. Optional.</p>
 */
class ListQueriesRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID. Required.</p>
     */
    public $WorkspaceId;

    /**
     * @var integer <p>Page number of the requested data. Default value: 1. The value must be greater than or equal to 1.</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Number of data entries displayed per page. Default value: 10. Minimum value: 10. Maximum value: 200.</p>
     */
    public $PageSize;

    /**
     * @var integer <p>Start update timestamp (in milliseconds) to query. Optional.</p>
     */
    public $StartUpdateTime;

    /**
     * @param string $WorkspaceId <p>Workspace ID. Required.</p>
     * @param integer $PageNumber <p>Page number of the requested data. Default value: 1. The value must be greater than or equal to 1.</p>
     * @param integer $PageSize <p>Number of data entries displayed per page. Default value: 10. Minimum value: 10. Maximum value: 200.</p>
     * @param integer $StartUpdateTime <p>Start update timestamp (in milliseconds) to query. Optional.</p>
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

        if (array_key_exists("StartUpdateTime",$param) and $param["StartUpdateTime"] !== null) {
            $this->StartUpdateTime = $param["StartUpdateTime"];
        }
    }
}
