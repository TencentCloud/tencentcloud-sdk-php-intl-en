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
 * Data source
 *
 * @method string getId() Obtain <p>ID</p>
 * @method void setId(string $Id) Set <p>ID</p>
 * @method string getCatalogName() Obtain <p>Directory name.</p>
 * @method void setCatalogName(string $CatalogName) Set <p>Directory name.</p>
 * @method string getDatabaseName() Obtain <p>Database name.</p>
 * @method void setDatabaseName(string $DatabaseName) Set <p>Database name.</p>
 * @method string getTableName() Obtain <p>Table name.</p>
 * @method void setTableName(string $TableName) Set <p>Table name.</p>
 * @method string getDatasourceId() Obtain <p>Data source ID.</p>
 * @method void setDatasourceId(string $DatasourceId) Set <p>Data source ID.</p>
 * @method string getTableType() Obtain <p>Table type. Direct connection (AccessType=1): Data source ConnectionType (MYSQL / DORIS / ...); Non-direct connection (AccessType=2): TCC / SETATS.</p>
 * @method void setTableType(string $TableType) Set <p>Table type. Direct connection (AccessType=1): Data source ConnectionType (MYSQL / DORIS / ...); Non-direct connection (AccessType=2): TCC / SETATS.</p>
 * @method integer getAccessType() Obtain <p>Access type. Valid values: 1=DIRECT (direct connection to the data source); 2=PLATFORM (non-direct connection or platform access).</p>
 * @method void setAccessType(integer $AccessType) Set <p>Access type. Valid values: 1=DIRECT (direct connection to the data source); 2=PLATFORM (non-direct connection or platform access).</p>
 * @method string getDatasourceName() Obtain <p>Data source name.</p>
 * @method void setDatasourceName(string $DatasourceName) Set <p>Data source name.</p>
 */
class SourceVO extends AbstractModel
{
    /**
     * @var string <p>ID</p>
     */
    public $Id;

    /**
     * @var string <p>Directory name.</p>
     */
    public $CatalogName;

    /**
     * @var string <p>Database name.</p>
     */
    public $DatabaseName;

    /**
     * @var string <p>Table name.</p>
     */
    public $TableName;

    /**
     * @var string <p>Data source ID.</p>
     */
    public $DatasourceId;

    /**
     * @var string <p>Table type. Direct connection (AccessType=1): Data source ConnectionType (MYSQL / DORIS / ...); Non-direct connection (AccessType=2): TCC / SETATS.</p>
     */
    public $TableType;

    /**
     * @var integer <p>Access type. Valid values: 1=DIRECT (direct connection to the data source); 2=PLATFORM (non-direct connection or platform access).</p>
     */
    public $AccessType;

    /**
     * @var string <p>Data source name.</p>
     */
    public $DatasourceName;

    /**
     * @param string $Id <p>ID</p>
     * @param string $CatalogName <p>Directory name.</p>
     * @param string $DatabaseName <p>Database name.</p>
     * @param string $TableName <p>Table name.</p>
     * @param string $DatasourceId <p>Data source ID.</p>
     * @param string $TableType <p>Table type. Direct connection (AccessType=1): Data source ConnectionType (MYSQL / DORIS / ...); Non-direct connection (AccessType=2): TCC / SETATS.</p>
     * @param integer $AccessType <p>Access type. Valid values: 1=DIRECT (direct connection to the data source); 2=PLATFORM (non-direct connection or platform access).</p>
     * @param string $DatasourceName <p>Data source name.</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("DatabaseName",$param) and $param["DatabaseName"] !== null) {
            $this->DatabaseName = $param["DatabaseName"];
        }

        if (array_key_exists("TableName",$param) and $param["TableName"] !== null) {
            $this->TableName = $param["TableName"];
        }

        if (array_key_exists("DatasourceId",$param) and $param["DatasourceId"] !== null) {
            $this->DatasourceId = $param["DatasourceId"];
        }

        if (array_key_exists("TableType",$param) and $param["TableType"] !== null) {
            $this->TableType = $param["TableType"];
        }

        if (array_key_exists("AccessType",$param) and $param["AccessType"] !== null) {
            $this->AccessType = $param["AccessType"];
        }

        if (array_key_exists("DatasourceName",$param) and $param["DatasourceName"] !== null) {
            $this->DatasourceName = $param["DatasourceName"];
        }
    }
}
