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
 * UpdateTableColumn request structure.
 *
 * @method string getCatalogName() Obtain <p>Data catalog name. Required.</p>
 * @method void setCatalogName(string $CatalogName) Set <p>Data catalog name. Required.</p>
 * @method string getSchemaName() Obtain <p>Database name. Required.</p>
 * @method void setSchemaName(string $SchemaName) Set <p>Database name. Required.</p>
 * @method string getTableName() Obtain <p>Table name. Required.</p>
 * @method void setTableName(string $TableName) Set <p>Table name. Required.</p>
 * @method string getWorkspaceId() Obtain <p>Unique id of the workspace where the call is made. Required.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Unique id of the workspace where the call is made. Required.</p>
 * @method array getColumns() Obtain <p>List of field descriptions. Required.</p>
 * @method void setColumns(array $Columns) Set <p>List of field descriptions. Required.</p>
 * @method string getConnectionId() Obtain <p>Data source connection ID. Optional. The analysis edition catalog does not support write operations. If a non-empty value is passed in, an error is returned. You can obtain the ID through ListConnections.</p>
 * @method void setConnectionId(string $ConnectionId) Set <p>Data source connection ID. Optional. The analysis edition catalog does not support write operations. If a non-empty value is passed in, an error is returned. You can obtain the ID through ListConnections.</p>
 * @method string getCatalogSource() Obtain <p>Data catalog source. Optional (new field added for Setats integration). Valid values: METALAKE (pro edition tclake), CONNECTION (analysis edition Linked Catalog), and SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId is ignored.</p>
 * @method void setCatalogSource(string $CatalogSource) Set <p>Data catalog source. Optional (new field added for Setats integration). Valid values: METALAKE (pro edition tclake), CONNECTION (analysis edition Linked Catalog), and SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId is ignored.</p>
 */
class UpdateTableColumnRequest extends AbstractModel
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
     * @var string <p>Table name. Required.</p>
     */
    public $TableName;

    /**
     * @var string <p>Unique id of the workspace where the call is made. Required.</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>List of field descriptions. Required.</p>
     */
    public $Columns;

    /**
     * @var string <p>Data source connection ID. Optional. The analysis edition catalog does not support write operations. If a non-empty value is passed in, an error is returned. You can obtain the ID through ListConnections.</p>
     */
    public $ConnectionId;

    /**
     * @var string <p>Data catalog source. Optional (new field added for Setats integration). Valid values: METALAKE (pro edition tclake), CONNECTION (analysis edition Linked Catalog), and SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId is ignored.</p>
     */
    public $CatalogSource;

    /**
     * @param string $CatalogName <p>Data catalog name. Required.</p>
     * @param string $SchemaName <p>Database name. Required.</p>
     * @param string $TableName <p>Table name. Required.</p>
     * @param string $WorkspaceId <p>Unique id of the workspace where the call is made. Required.</p>
     * @param array $Columns <p>List of field descriptions. Required.</p>
     * @param string $ConnectionId <p>Data source connection ID. Optional. The analysis edition catalog does not support write operations. If a non-empty value is passed in, an error is returned. You can obtain the ID through ListConnections.</p>
     * @param string $CatalogSource <p>Data catalog source. Optional (new field added for Setats integration). Valid values: METALAKE (pro edition tclake), CONNECTION (analysis edition Linked Catalog), and SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId is ignored.</p>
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

        if (array_key_exists("TableName",$param) and $param["TableName"] !== null) {
            $this->TableName = $param["TableName"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("Columns",$param) and $param["Columns"] !== null) {
            $this->Columns = [];
            foreach ($param["Columns"] as $key => $value){
                $obj = new ColumnBrief();
                $obj->deserialize($value);
                array_push($this->Columns, $obj);
            }
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }
    }
}
