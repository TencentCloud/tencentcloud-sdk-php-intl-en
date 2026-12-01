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
namespace TencentCloud\Ssm\V20190923\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Permissions granted to the credential when it is associated with a product.
 *
 * @method string getPrivilegeName() Obtain Permission name. Currently supported options:
GlobalPrivileges
DatabasePrivileges
TablePrivileges
ColumnPrivileges

When the permission is DatabasePrivileges, the database name must be specified through the Database parameter;

When the permission is TablePrivileges, the database name and the table name in the database must be specified through the Database and TableName parameters;

When the permission is ColumnPrivileges, the database, the table name in the database, and the column name in the table must be specified through the Database, TableName, and CoulmnName parameters.
 * @method void setPrivilegeName(string $PrivilegeName) Set Permission name. Currently supported options:
GlobalPrivileges
DatabasePrivileges
TablePrivileges
ColumnPrivileges

When the permission is DatabasePrivileges, the database name must be specified through the Database parameter;

When the permission is TablePrivileges, the database name and the table name in the database must be specified through the Database and TableName parameters;

When the permission is ColumnPrivileges, the database, the table name in the database, and the column name in the table must be specified through the Database, TableName, and CoulmnName parameters.
 * @method array getPrivileges() Obtain List of permissions.
For Mysql, the optional permission values are:

1. For GlobalPrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","DELETE","CREATE", "PROCESS", "DROP","REFERENCES","INDEX","ALTER","SHOW DATABASES","CREATE TEMPORARY TABLES","LOCK TABLES","EXECUTE","CREATE VIEW","SHOW VIEW","CREATE ROUTINE","ALTER ROUTINE","EVENT","TRIGGER".
Note: If this parameter is not passed, the permission will be cleared.

2. For DatabasePrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","DELETE","CREATE", "DROP","REFERENCES","INDEX","ALTER","CREATE TEMPORARY TABLES","LOCK TABLES","EXECUTE","CREATE VIEW","SHOW VIEW","CREATE ROUTINE","ALTER ROUTINE","EVENT","TRIGGER".
Note: If this parameter is not passed, the permission will be cleared.

3. For TablePrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","DELETE","CREATE", "DROP","REFERENCES","INDEX","ALTER","CREATE VIEW","SHOW VIEW", "TRIGGER".
Note: If this parameter is not passed, the permission will be cleared.

4. For ColumnPrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","REFERENCES".
Note: If this parameter is not passed, the permission will be cleared.
 * @method void setPrivileges(array $Privileges) Set List of permissions.
For Mysql, the optional permission values are:

1. For GlobalPrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","DELETE","CREATE", "PROCESS", "DROP","REFERENCES","INDEX","ALTER","SHOW DATABASES","CREATE TEMPORARY TABLES","LOCK TABLES","EXECUTE","CREATE VIEW","SHOW VIEW","CREATE ROUTINE","ALTER ROUTINE","EVENT","TRIGGER".
Note: If this parameter is not passed, the permission will be cleared.

2. For DatabasePrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","DELETE","CREATE", "DROP","REFERENCES","INDEX","ALTER","CREATE TEMPORARY TABLES","LOCK TABLES","EXECUTE","CREATE VIEW","SHOW VIEW","CREATE ROUTINE","ALTER ROUTINE","EVENT","TRIGGER".
Note: If this parameter is not passed, the permission will be cleared.

3. For TablePrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","DELETE","CREATE", "DROP","REFERENCES","INDEX","ALTER","CREATE VIEW","SHOW VIEW", "TRIGGER".
Note: If this parameter is not passed, the permission will be cleared.

4. For ColumnPrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","REFERENCES".
Note: If this parameter is not passed, the permission will be cleared.
 * @method string getDatabase() Obtain This value is valid only when PrivilegeName is DatabasePrivileges.
 * @method void setDatabase(string $Database) Set This value is valid only when PrivilegeName is DatabasePrivileges.
 * @method string getTableName() Obtain This value is valid only when PrivilegeName is TablePrivileges, and in this case, Database must be filled in to explicitly specify the database instance.
 * @method void setTableName(string $TableName) Set This value is valid only when PrivilegeName is TablePrivileges, and in this case, Database must be filled in to explicitly specify the database instance.
 * @method string getColumnName() Obtain This value is valid only when PrivilegeName is ColumnPrivileges, and in this case, the following must be filled in:
Database - explicitly specifies the database instance.
TableName - explicitly specifies the table.
 * @method void setColumnName(string $ColumnName) Set This value is valid only when PrivilegeName is ColumnPrivileges, and in this case, the following must be filled in:
Database - explicitly specifies the database instance.
TableName - explicitly specifies the table.
 * @method string getSchemaName() Obtain This value is valid only when PrivilegeName is SchemaPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method void setSchemaName(string $SchemaName) Set This value is valid only when PrivilegeName is SchemaPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method string getSequenceName() Obtain This value is valid only when PrivilegeName is SequencePrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method void setSequenceName(string $SequenceName) Set This value is valid only when PrivilegeName is SequencePrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method string getProcedureName() Obtain This value is valid only when PrivilegeName is ProcedurePrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method void setProcedureName(string $ProcedureName) Set This value is valid only when PrivilegeName is ProcedurePrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method string getTypeName() Obtain This value is valid only when PrivilegeName is TypePrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method void setTypeName(string $TypeName) Set This value is valid only when PrivilegeName is TypePrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method string getFunctionName() Obtain This value is valid only when PrivilegeName is FunctionPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method void setFunctionName(string $FunctionName) Set This value is valid only when PrivilegeName is FunctionPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method string getViewName() Obtain This value is valid only when PrivilegeName is ViewPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method void setViewName(string $ViewName) Set This value is valid only when PrivilegeName is ViewPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method string getMatviewName() Obtain This value is valid only when PrivilegeName is MatviewPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 * @method void setMatviewName(string $MatviewName) Set This value is valid only when PrivilegeName is MatviewPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
 */
class ProductPrivilegeUnit extends AbstractModel
{
    /**
     * @var string Permission name. Currently supported options:
GlobalPrivileges
DatabasePrivileges
TablePrivileges
ColumnPrivileges

When the permission is DatabasePrivileges, the database name must be specified through the Database parameter;

When the permission is TablePrivileges, the database name and the table name in the database must be specified through the Database and TableName parameters;

When the permission is ColumnPrivileges, the database, the table name in the database, and the column name in the table must be specified through the Database, TableName, and CoulmnName parameters.
     */
    public $PrivilegeName;

    /**
     * @var array List of permissions.
For Mysql, the optional permission values are:

1. For GlobalPrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","DELETE","CREATE", "PROCESS", "DROP","REFERENCES","INDEX","ALTER","SHOW DATABASES","CREATE TEMPORARY TABLES","LOCK TABLES","EXECUTE","CREATE VIEW","SHOW VIEW","CREATE ROUTINE","ALTER ROUTINE","EVENT","TRIGGER".
Note: If this parameter is not passed, the permission will be cleared.

2. For DatabasePrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","DELETE","CREATE", "DROP","REFERENCES","INDEX","ALTER","CREATE TEMPORARY TABLES","LOCK TABLES","EXECUTE","CREATE VIEW","SHOW VIEW","CREATE ROUTINE","ALTER ROUTINE","EVENT","TRIGGER".
Note: If this parameter is not passed, the permission will be cleared.

3. For TablePrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","DELETE","CREATE", "DROP","REFERENCES","INDEX","ALTER","CREATE VIEW","SHOW VIEW", "TRIGGER".
Note: If this parameter is not passed, the permission will be cleared.

4. For ColumnPrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","REFERENCES".
Note: If this parameter is not passed, the permission will be cleared.
     */
    public $Privileges;

    /**
     * @var string This value is valid only when PrivilegeName is DatabasePrivileges.
     */
    public $Database;

    /**
     * @var string This value is valid only when PrivilegeName is TablePrivileges, and in this case, Database must be filled in to explicitly specify the database instance.
     */
    public $TableName;

    /**
     * @var string This value is valid only when PrivilegeName is ColumnPrivileges, and in this case, the following must be filled in:
Database - explicitly specifies the database instance.
TableName - explicitly specifies the table.
     */
    public $ColumnName;

    /**
     * @var string This value is valid only when PrivilegeName is SchemaPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     */
    public $SchemaName;

    /**
     * @var string This value is valid only when PrivilegeName is SequencePrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     */
    public $SequenceName;

    /**
     * @var string This value is valid only when PrivilegeName is ProcedurePrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     */
    public $ProcedureName;

    /**
     * @var string This value is valid only when PrivilegeName is TypePrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     */
    public $TypeName;

    /**
     * @var string This value is valid only when PrivilegeName is FunctionPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     */
    public $FunctionName;

    /**
     * @var string This value is valid only when PrivilegeName is ViewPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     */
    public $ViewName;

    /**
     * @var string This value is valid only when PrivilegeName is MatviewPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     */
    public $MatviewName;

    /**
     * @param string $PrivilegeName Permission name. Currently supported options:
GlobalPrivileges
DatabasePrivileges
TablePrivileges
ColumnPrivileges

When the permission is DatabasePrivileges, the database name must be specified through the Database parameter;

When the permission is TablePrivileges, the database name and the table name in the database must be specified through the Database and TableName parameters;

When the permission is ColumnPrivileges, the database, the table name in the database, and the column name in the table must be specified through the Database, TableName, and CoulmnName parameters.
     * @param array $Privileges List of permissions.
For Mysql, the optional permission values are:

1. For GlobalPrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","DELETE","CREATE", "PROCESS", "DROP","REFERENCES","INDEX","ALTER","SHOW DATABASES","CREATE TEMPORARY TABLES","LOCK TABLES","EXECUTE","CREATE VIEW","SHOW VIEW","CREATE ROUTINE","ALTER ROUTINE","EVENT","TRIGGER".
Note: If this parameter is not passed, the permission will be cleared.

2. For DatabasePrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","DELETE","CREATE", "DROP","REFERENCES","INDEX","ALTER","CREATE TEMPORARY TABLES","LOCK TABLES","EXECUTE","CREATE VIEW","SHOW VIEW","CREATE ROUTINE","ALTER ROUTINE","EVENT","TRIGGER".
Note: If this parameter is not passed, the permission will be cleared.

3. For TablePrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","DELETE","CREATE", "DROP","REFERENCES","INDEX","ALTER","CREATE VIEW","SHOW VIEW", "TRIGGER".
Note: If this parameter is not passed, the permission will be cleared.

4. For ColumnPrivileges, the optional permission values are: "SELECT","INSERT","UPDATE","REFERENCES".
Note: If this parameter is not passed, the permission will be cleared.
     * @param string $Database This value is valid only when PrivilegeName is DatabasePrivileges.
     * @param string $TableName This value is valid only when PrivilegeName is TablePrivileges, and in this case, Database must be filled in to explicitly specify the database instance.
     * @param string $ColumnName This value is valid only when PrivilegeName is ColumnPrivileges, and in this case, the following must be filled in:
Database - explicitly specifies the database instance.
TableName - explicitly specifies the table.
     * @param string $SchemaName This value is valid only when PrivilegeName is SchemaPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     * @param string $SequenceName This value is valid only when PrivilegeName is SequencePrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     * @param string $ProcedureName This value is valid only when PrivilegeName is ProcedurePrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     * @param string $TypeName This value is valid only when PrivilegeName is TypePrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     * @param string $FunctionName This value is valid only when PrivilegeName is FunctionPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     * @param string $ViewName This value is valid only when PrivilegeName is ViewPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
     * @param string $MatviewName This value is valid only when PrivilegeName is MatviewPrivileges, and in this case, the following must be filled in:
Currently required only for PostgreSQL.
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
        if (array_key_exists("PrivilegeName",$param) and $param["PrivilegeName"] !== null) {
            $this->PrivilegeName = $param["PrivilegeName"];
        }

        if (array_key_exists("Privileges",$param) and $param["Privileges"] !== null) {
            $this->Privileges = $param["Privileges"];
        }

        if (array_key_exists("Database",$param) and $param["Database"] !== null) {
            $this->Database = $param["Database"];
        }

        if (array_key_exists("TableName",$param) and $param["TableName"] !== null) {
            $this->TableName = $param["TableName"];
        }

        if (array_key_exists("ColumnName",$param) and $param["ColumnName"] !== null) {
            $this->ColumnName = $param["ColumnName"];
        }

        if (array_key_exists("SchemaName",$param) and $param["SchemaName"] !== null) {
            $this->SchemaName = $param["SchemaName"];
        }

        if (array_key_exists("SequenceName",$param) and $param["SequenceName"] !== null) {
            $this->SequenceName = $param["SequenceName"];
        }

        if (array_key_exists("ProcedureName",$param) and $param["ProcedureName"] !== null) {
            $this->ProcedureName = $param["ProcedureName"];
        }

        if (array_key_exists("TypeName",$param) and $param["TypeName"] !== null) {
            $this->TypeName = $param["TypeName"];
        }

        if (array_key_exists("FunctionName",$param) and $param["FunctionName"] !== null) {
            $this->FunctionName = $param["FunctionName"];
        }

        if (array_key_exists("ViewName",$param) and $param["ViewName"] !== null) {
            $this->ViewName = $param["ViewName"];
        }

        if (array_key_exists("MatviewName",$param) and $param["MatviewName"] !== null) {
            $this->MatviewName = $param["MatviewName"];
        }
    }
}
