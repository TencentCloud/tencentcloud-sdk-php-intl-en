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
 * ListCatalogNames request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Unique workspace id. Required.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Unique workspace id. Required.</p>
 * @method string getMaxResults() Obtain <p>Maximum number of results. Optional. Default value: 10.</p>
 * @method void setMaxResults(string $MaxResults) Set <p>Maximum number of results. Optional. Default value: 10.</p>
 * @method string getPageToken() Obtain <p>Pagination token (Base64-encoded, containing offset, snapshotId, and other information).</p>
 * @method void setPageToken(string $PageToken) Set <p>Pagination token (Base64-encoded, containing offset, snapshotId, and other information).</p>
 * @method array getTypes() Obtain <p>catalog type. See CatalogType (currently supported: TABLE, MODEL, VOLUME). Optional. If not specified, all types are queried by default.</p>
 * @method void setTypes(array $Types) Set <p>catalog type. See CatalogType (currently supported: TABLE, MODEL, VOLUME). Optional. If not specified, all types are queried by default.</p>
 * @method array getCatalogSources() Obtain <p>Data catalog source filter. See CatalogSourceEnum for valid values (METALAKE/CONNECTION/SETATS).</p>
 * @method void setCatalogSources(array $CatalogSources) Set <p>Data catalog source filter. See CatalogSourceEnum for valid values (METALAKE/CONNECTION/SETATS).</p>
 * @method string getConnectionId() Obtain Data source connection ID. Optional. If specified, only catalogs/databases under this data source are returned. If not specified, no filtering is applied and all data is returned.</p>
 * @method void setConnectionId(string $ConnectionId) Set Data source connection ID. Optional. If specified, only catalogs/databases under this data source are returned. If not specified, no filtering is applied and all data is returned.</p>
 */
class ListCatalogNamesRequest extends AbstractModel
{
    /**
     * @var string <p>Unique workspace id. Required.</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Maximum number of results. Optional. Default value: 10.</p>
     */
    public $MaxResults;

    /**
     * @var string <p>Pagination token (Base64-encoded, containing offset, snapshotId, and other information).</p>
     */
    public $PageToken;

    /**
     * @var array <p>catalog type. See CatalogType (currently supported: TABLE, MODEL, VOLUME). Optional. If not specified, all types are queried by default.</p>
     */
    public $Types;

    /**
     * @var array <p>Data catalog source filter. See CatalogSourceEnum for valid values (METALAKE/CONNECTION/SETATS).</p>
     */
    public $CatalogSources;

    /**
     * @var string Data source connection ID. Optional. If specified, only catalogs/databases under this data source are returned. If not specified, no filtering is applied and all data is returned.</p>
     */
    public $ConnectionId;

    /**
     * @param string $WorkspaceId <p>Unique workspace id. Required.</p>
     * @param string $MaxResults <p>Maximum number of results. Optional. Default value: 10.</p>
     * @param string $PageToken <p>Pagination token (Base64-encoded, containing offset, snapshotId, and other information).</p>
     * @param array $Types <p>catalog type. See CatalogType (currently supported: TABLE, MODEL, VOLUME). Optional. If not specified, all types are queried by default.</p>
     * @param array $CatalogSources <p>Data catalog source filter. See CatalogSourceEnum for valid values (METALAKE/CONNECTION/SETATS).</p>
     * @param string $ConnectionId Data source connection ID. Optional. If specified, only catalogs/databases under this data source are returned. If not specified, no filtering is applied and all data is returned.</p>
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

        if (array_key_exists("MaxResults",$param) and $param["MaxResults"] !== null) {
            $this->MaxResults = $param["MaxResults"];
        }

        if (array_key_exists("PageToken",$param) and $param["PageToken"] !== null) {
            $this->PageToken = $param["PageToken"];
        }

        if (array_key_exists("Types",$param) and $param["Types"] !== null) {
            $this->Types = $param["Types"];
        }

        if (array_key_exists("CatalogSources",$param) and $param["CatalogSources"] !== null) {
            $this->CatalogSources = $param["CatalogSources"];
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }
    }
}
