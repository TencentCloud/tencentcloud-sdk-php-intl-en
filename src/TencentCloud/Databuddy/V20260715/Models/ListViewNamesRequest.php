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
 * ListViewNames request structure.
 *
 * @method string getCatalogName() Obtain <p>Data catalog name. Required.</p>
 * @method void setCatalogName(string $CatalogName) Set <p>Data catalog name. Required.</p>
 * @method string getSchemaName() Obtain <p>Database name. Required.</p>
 * @method void setSchemaName(string $SchemaName) Set <p>Database name. Required.</p>
 * @method string getWorkspaceId() Obtain <p>Unique id of the workspace where the call is made. Required.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Unique id of the workspace where the call is made. Required.</p>
 * @method string getMaxResults() Obtain <p>Maximum number of results. Optional. Default value: 10.</p>
 * @method void setMaxResults(string $MaxResults) Set <p>Maximum number of results. Optional. Default value: 10.</p>
 * @method string getPageToken() Obtain <p>Pagination token information (Base64-encoded, including offset, snapshotId, etc.)</p>
 * @method void setPageToken(string $PageToken) Set <p>Pagination token information (Base64-encoded, including offset, snapshotId, etc.)</p>
 * @method string getConnectionId() Obtain <p>Data source connection ID. Optional. (New field in the integrated version.)</p>
 * @method void setConnectionId(string $ConnectionId) Set <p>Data source connection ID. Optional. (New field in the integrated version.)</p>
 * @method string getCatalogSource() Obtain <p>Data catalog source. Valid values refer to CatalogSourceEnum: METALAKE/CONNECTION/SETATS.</p>
 * @method void setCatalogSource(string $CatalogSource) Set <p>Data catalog source. Valid values refer to CatalogSourceEnum: METALAKE/CONNECTION/SETATS.</p>
 */
class ListViewNamesRequest extends AbstractModel
{
    /**
     * @var string <p>Data catalog name. Required.</p>
     */
    public $CatalogName;

    /**
     * @var string <p>Database name. Required.</p>
     */
    public $SchemaName;

    /**
     * @var string <p>Unique id of the workspace where the call is made. Required.</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Maximum number of results. Optional. Default value: 10.</p>
     */
    public $MaxResults;

    /**
     * @var string <p>Pagination token information (Base64-encoded, including offset, snapshotId, etc.)</p>
     */
    public $PageToken;

    /**
     * @var string <p>Data source connection ID. Optional. (New field in the integrated version.)</p>
     */
    public $ConnectionId;

    /**
     * @var string <p>Data catalog source. Valid values refer to CatalogSourceEnum: METALAKE/CONNECTION/SETATS.</p>
     */
    public $CatalogSource;

    /**
     * @param string $CatalogName <p>Data catalog name. Required.</p>
     * @param string $SchemaName <p>Database name. Required.</p>
     * @param string $WorkspaceId <p>Unique id of the workspace where the call is made. Required.</p>
     * @param string $MaxResults <p>Maximum number of results. Optional. Default value: 10.</p>
     * @param string $PageToken <p>Pagination token information (Base64-encoded, including offset, snapshotId, etc.)</p>
     * @param string $ConnectionId <p>Data source connection ID. Optional. (New field in the integrated version.)</p>
     * @param string $CatalogSource <p>Data catalog source. Valid values refer to CatalogSourceEnum: METALAKE/CONNECTION/SETATS.</p>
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
        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("SchemaName",$param) and $param["SchemaName"] !== null) {
            $this->SchemaName = $param["SchemaName"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("MaxResults",$param) and $param["MaxResults"] !== null) {
            $this->MaxResults = $param["MaxResults"];
        }

        if (array_key_exists("PageToken",$param) and $param["PageToken"] !== null) {
            $this->PageToken = $param["PageToken"];
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }
    }
}
