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
 * ListViews request structure.
 *
 * @method string getCatalogName() Obtain <p>Data catalog name.</p>
 * @method void setCatalogName(string $CatalogName) Set <p>Data catalog name.</p>
 * @method string getSchemaName() Obtain <p>Database name.</p>
 * @method void setSchemaName(string $SchemaName) Set <p>Database name.</p>
 * @method string getWorkspaceId() Obtain <p>Unique id of the workspace where the call is made.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Unique id of the workspace where the call is made.</p>
 * @method integer getMaxResults() Obtain <p>Maximum number of results. Default value: 10.</p>
 * @method void setMaxResults(integer $MaxResults) Set <p>Maximum number of results. Default value: 10.</p>
 * @method string getPageToken() Obtain <p>Pagination token.</p>
 * @method void setPageToken(string $PageToken) Set <p>Pagination token.</p>
 * @method FetchOption getFetchOption() Obtain <p>Data acquisition option. Optional. Controls whether to return permission information and filter by permission.</p>
 * @method void setFetchOption(FetchOption $FetchOption) Set <p>Data acquisition option. Optional. Controls whether to return permission information and filter by permission.</p>
 * @method string getConnectionId() Obtain Data source connection ID. Optional (new field in the integrated edition). If not empty, the analytics edition path is used. If empty/default, the professional edition TcLake path is used.
 * @method void setConnectionId(string $ConnectionId) Set Data source connection ID. Optional (new field in the integrated edition). If not empty, the analytics edition path is used. If empty/default, the professional edition TcLake path is used.
 * @method string getCatalogSource() Obtain Data catalog source. Optional (new field in the Setats integrated edition). Valid values: METALAKE (professional edition tclake), CONNECTION (analytics edition Linked Catalog), and SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId will be ignored.
 * @method void setCatalogSource(string $CatalogSource) Set Data catalog source. Optional (new field in the Setats integrated edition). Valid values: METALAKE (professional edition tclake), CONNECTION (analytics edition Linked Catalog), and SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId will be ignored.
 */
class ListViewsRequest extends AbstractModel
{
    /**
     * @var string <p>Data catalog name.</p>
     */
    public $CatalogName;

    /**
     * @var string <p>Database name.</p>
     */
    public $SchemaName;

    /**
     * @var string <p>Unique id of the workspace where the call is made.</p>
     */
    public $WorkspaceId;

    /**
     * @var integer <p>Maximum number of results. Default value: 10.</p>
     */
    public $MaxResults;

    /**
     * @var string <p>Pagination token.</p>
     */
    public $PageToken;

    /**
     * @var FetchOption <p>Data acquisition option. Optional. Controls whether to return permission information and filter by permission.</p>
     */
    public $FetchOption;

    /**
     * @var string Data source connection ID. Optional (new field in the integrated edition). If not empty, the analytics edition path is used. If empty/default, the professional edition TcLake path is used.
     */
    public $ConnectionId;

    /**
     * @var string Data catalog source. Optional (new field in the Setats integrated edition). Valid values: METALAKE (professional edition tclake), CONNECTION (analytics edition Linked Catalog), and SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId will be ignored.
     */
    public $CatalogSource;

    /**
     * @param string $CatalogName <p>Data catalog name.</p>
     * @param string $SchemaName <p>Database name.</p>
     * @param string $WorkspaceId <p>Unique id of the workspace where the call is made.</p>
     * @param integer $MaxResults <p>Maximum number of results. Default value: 10.</p>
     * @param string $PageToken <p>Pagination token.</p>
     * @param FetchOption $FetchOption <p>Data acquisition option. Optional. Controls whether to return permission information and filter by permission.</p>
     * @param string $ConnectionId Data source connection ID. Optional (new field in the integrated edition). If not empty, the analytics edition path is used. If empty/default, the professional edition TcLake path is used.
     * @param string $CatalogSource Data catalog source. Optional (new field in the Setats integrated edition). Valid values: METALAKE (professional edition tclake), CONNECTION (analytics edition Linked Catalog), and SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId will be ignored.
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

        if (array_key_exists("FetchOption",$param) and $param["FetchOption"] !== null) {
            $this->FetchOption = new FetchOption();
            $this->FetchOption->deserialize($param["FetchOption"]);
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }
    }
}
