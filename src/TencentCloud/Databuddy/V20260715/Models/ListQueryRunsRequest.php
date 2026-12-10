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
 * ListQueryRuns request structure.
 *
 * @method string getQueryId() Obtain <p>SQL script ID. Required.</p>
 * @method void setQueryId(string $QueryId) Set <p>SQL script ID. Required.</p>
 * @method string getWorkspaceId() Obtain <p>Workspace ID. Required.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID. Required.</p>
 * @method integer getEndTime() Obtain <p>End timestamp in milliseconds. Optional.</p>
 * @method void setEndTime(integer $EndTime) Set <p>End timestamp in milliseconds. Optional.</p>
 * @method integer getPageNumber() Obtain <p>Page number of the requested data. Default value: 1. The value must be greater than or equal to 1.</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number of the requested data. Default value: 1. The value must be greater than or equal to 1.</p>
 * @method integer getPageSize() Obtain <p>Number of data entries displayed per page. Default value: 10. Minimum value: 10. Maximum value: 200.</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of data entries displayed per page. Default value: 10. Minimum value: 10. Maximum value: 200.</p>
 * @method array getRunIds() Obtain <p>List of run record IDs. Optional. If not specified, all records are returned.</p>
 * @method void setRunIds(array $RunIds) Set <p>List of run record IDs. Optional. If not specified, all records are returned.</p>
 * @method integer getStartTime() Obtain <p>Start timestamp in milliseconds. Optional. By default, the last 30 days are queried.</p>
 * @method void setStartTime(integer $StartTime) Set <p>Start timestamp in milliseconds. Optional. By default, the last 30 days are queried.</p>
 * @method string getVersionId() Obtain <p>SQL script version ID. Used to obtain run records of a specified version. Optional.</p>
 * @method void setVersionId(string $VersionId) Set <p>SQL script version ID. Used to obtain run records of a specified version. Optional.</p>
 */
class ListQueryRunsRequest extends AbstractModel
{
    /**
     * @var string <p>SQL script ID. Required.</p>
     */
    public $QueryId;

    /**
     * @var string <p>Workspace ID. Required.</p>
     */
    public $WorkspaceId;

    /**
     * @var integer <p>End timestamp in milliseconds. Optional.</p>
     */
    public $EndTime;

    /**
     * @var integer <p>Page number of the requested data. Default value: 1. The value must be greater than or equal to 1.</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Number of data entries displayed per page. Default value: 10. Minimum value: 10. Maximum value: 200.</p>
     */
    public $PageSize;

    /**
     * @var array <p>List of run record IDs. Optional. If not specified, all records are returned.</p>
     */
    public $RunIds;

    /**
     * @var integer <p>Start timestamp in milliseconds. Optional. By default, the last 30 days are queried.</p>
     */
    public $StartTime;

    /**
     * @var string <p>SQL script version ID. Used to obtain run records of a specified version. Optional.</p>
     */
    public $VersionId;

    /**
     * @param string $QueryId <p>SQL script ID. Required.</p>
     * @param string $WorkspaceId <p>Workspace ID. Required.</p>
     * @param integer $EndTime <p>End timestamp in milliseconds. Optional.</p>
     * @param integer $PageNumber <p>Page number of the requested data. Default value: 1. The value must be greater than or equal to 1.</p>
     * @param integer $PageSize <p>Number of data entries displayed per page. Default value: 10. Minimum value: 10. Maximum value: 200.</p>
     * @param array $RunIds <p>List of run record IDs. Optional. If not specified, all records are returned.</p>
     * @param integer $StartTime <p>Start timestamp in milliseconds. Optional. By default, the last 30 days are queried.</p>
     * @param string $VersionId <p>SQL script version ID. Used to obtain run records of a specified version. Optional.</p>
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
        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("RunIds",$param) and $param["RunIds"] !== null) {
            $this->RunIds = $param["RunIds"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("VersionId",$param) and $param["VersionId"] !== null) {
            $this->VersionId = $param["VersionId"];
        }
    }
}
