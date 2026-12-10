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
 * ListLocations request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Unique id of the workspace where the call is made. Required.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Unique id of the workspace where the call is made. Required.</p>
 * @method string getLocationNamePattern() Obtain <p>Storage location name matching pattern. SQL LIKE syntax is supported.</p>
 * @method void setLocationNamePattern(string $LocationNamePattern) Set <p>Storage location name matching pattern. SQL LIKE syntax is supported.</p>
 * @method boolean getSnapshotBased() Obtain <p>Indicates whether to paginate by snapshot.</p>
 * @method void setSnapshotBased(boolean $SnapshotBased) Set <p>Indicates whether to paginate by snapshot.</p>
 * @method string getSnapshotId() Obtain <p>Snapshot ID</p>
 * @method void setSnapshotId(string $SnapshotId) Set <p>Snapshot ID</p>
 * @method integer getPageNumber() Obtain <p>Page number, starting from 1. Optional. Default value: 1.</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number, starting from 1. Optional. Default value: 1.</p>
 * @method integer getPageSize() Obtain <p>Number of entries per page. Default value: 10. Value range: 1–500.</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of entries per page. Default value: 10. Value range: 1–500.</p>
 */
class ListLocationsRequest extends AbstractModel
{
    /**
     * @var string <p>Unique id of the workspace where the call is made. Required.</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Storage location name matching pattern. SQL LIKE syntax is supported.</p>
     */
    public $LocationNamePattern;

    /**
     * @var boolean <p>Indicates whether to paginate by snapshot.</p>
     */
    public $SnapshotBased;

    /**
     * @var string <p>Snapshot ID</p>
     */
    public $SnapshotId;

    /**
     * @var integer <p>Page number, starting from 1. Optional. Default value: 1.</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Number of entries per page. Default value: 10. Value range: 1–500.</p>
     */
    public $PageSize;

    /**
     * @param string $WorkspaceId <p>Unique id of the workspace where the call is made. Required.</p>
     * @param string $LocationNamePattern <p>Storage location name matching pattern. SQL LIKE syntax is supported.</p>
     * @param boolean $SnapshotBased <p>Indicates whether to paginate by snapshot.</p>
     * @param string $SnapshotId <p>Snapshot ID</p>
     * @param integer $PageNumber <p>Page number, starting from 1. Optional. Default value: 1.</p>
     * @param integer $PageSize <p>Number of entries per page. Default value: 10. Value range: 1–500.</p>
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

        if (array_key_exists("LocationNamePattern",$param) and $param["LocationNamePattern"] !== null) {
            $this->LocationNamePattern = $param["LocationNamePattern"];
        }

        if (array_key_exists("SnapshotBased",$param) and $param["SnapshotBased"] !== null) {
            $this->SnapshotBased = $param["SnapshotBased"];
        }

        if (array_key_exists("SnapshotId",$param) and $param["SnapshotId"] !== null) {
            $this->SnapshotId = $param["SnapshotId"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }
    }
}
