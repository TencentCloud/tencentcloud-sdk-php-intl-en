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
 * GetTables request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Unique id of the workspace where the API is called. This parameter is required.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Unique id of the workspace where the API is called. This parameter is required.</p>
 * @method array getFullNames() Obtain <p>List of full table names in the format of catalogName.schemaName.tableName. This parameter is required. At least 1 and at most 20 entries are allowed.</p>
 * @method void setFullNames(array $FullNames) Set <p>List of full table names in the format of catalogName.schemaName.tableName. This parameter is required. At least 1 and at most 20 entries are allowed.</p>
 * @method FetchOption getFetchOption() Obtain <p>Data retrieval option. This parameter is optional. It controls whether to return permission information and whether to filter by permission.</p>
 * @method void setFetchOption(FetchOption $FetchOption) Set <p>Data retrieval option. This parameter is optional. It controls whether to return permission information and whether to filter by permission.</p>
 * @method string getConnectionId() Obtain Data source connection ID. This parameter is optional (a new field in the integrated edition). If it is not empty, the analysis edition path is used, and all FullNames must belong to the same catalog (an additional constraint of the analysis edition). If it is empty/not specified, the professional edition TcLake path is used.
 * @method void setConnectionId(string $ConnectionId) Set Data source connection ID. This parameter is optional (a new field in the integrated edition). If it is not empty, the analysis edition path is used, and all FullNames must belong to the same catalog (an additional constraint of the analysis edition). If it is empty/not specified, the professional edition TcLake path is used.
 * @method string getCatalogSource() Obtain Data catalog source. This parameter is optional (a new field in the Setats integrated edition). Valid values: METALAKE (professional edition tclake), CONNECTION (analysis edition Linked Catalog), and SETATS (Setats metadata). Routing priority: Explicitly non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId will be ignored.
 * @method void setCatalogSource(string $CatalogSource) Set Data catalog source. This parameter is optional (a new field in the Setats integrated edition). Valid values: METALAKE (professional edition tclake), CONNECTION (analysis edition Linked Catalog), and SETATS (Setats metadata). Routing priority: Explicitly non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId will be ignored.
 */
class GetTablesRequest extends AbstractModel
{
    /**
     * @var string <p>Unique id of the workspace where the API is called. This parameter is required.</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>List of full table names in the format of catalogName.schemaName.tableName. This parameter is required. At least 1 and at most 20 entries are allowed.</p>
     */
    public $FullNames;

    /**
     * @var FetchOption <p>Data retrieval option. This parameter is optional. It controls whether to return permission information and whether to filter by permission.</p>
     */
    public $FetchOption;

    /**
     * @var string Data source connection ID. This parameter is optional (a new field in the integrated edition). If it is not empty, the analysis edition path is used, and all FullNames must belong to the same catalog (an additional constraint of the analysis edition). If it is empty/not specified, the professional edition TcLake path is used.
     */
    public $ConnectionId;

    /**
     * @var string Data catalog source. This parameter is optional (a new field in the Setats integrated edition). Valid values: METALAKE (professional edition tclake), CONNECTION (analysis edition Linked Catalog), and SETATS (Setats metadata). Routing priority: Explicitly non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId will be ignored.
     */
    public $CatalogSource;

    /**
     * @param string $WorkspaceId <p>Unique id of the workspace where the API is called. This parameter is required.</p>
     * @param array $FullNames <p>List of full table names in the format of catalogName.schemaName.tableName. This parameter is required. At least 1 and at most 20 entries are allowed.</p>
     * @param FetchOption $FetchOption <p>Data retrieval option. This parameter is optional. It controls whether to return permission information and whether to filter by permission.</p>
     * @param string $ConnectionId Data source connection ID. This parameter is optional (a new field in the integrated edition). If it is not empty, the analysis edition path is used, and all FullNames must belong to the same catalog (an additional constraint of the analysis edition). If it is empty/not specified, the professional edition TcLake path is used.
     * @param string $CatalogSource Data catalog source. This parameter is optional (a new field in the Setats integrated edition). Valid values: METALAKE (professional edition tclake), CONNECTION (analysis edition Linked Catalog), and SETATS (Setats metadata). Routing priority: Explicitly non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId will be ignored.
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

        if (array_key_exists("FullNames",$param) and $param["FullNames"] !== null) {
            $this->FullNames = $param["FullNames"];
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
