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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ExecuteDatabaseStatement request structure.
 *
 * @method string getDatabaseId() Obtain <p>ID of the platform-managed PostgreSQL database. The database must be in the READY state.</p>
 * @method void setDatabaseId(string $DatabaseId) Set <p>ID of the platform-managed PostgreSQL database. The database must be in the READY state.</p>
 * @method string getScope() Obtain <p>Only ADMIN is supported. The lowercase admin is compatible for backward compatibility.</p>
 * @method void setScope(string $Scope) Set <p>Only ADMIN is supported. The lowercase admin is compatible for backward compatibility.</p>
 * @method string getSQL() Obtain <p>SQL statement to execute, up to 10,000 characters. When executed through the console, each statement has a timeout of 15 seconds and returns up to 200 rows.</p>
 * @method void setSQL(string $SQL) Set <p>SQL statement to execute, up to 10,000 characters. When executed through the console, each statement has a timeout of 15 seconds and returns up to 200 rows.</p>
 * @method string getParameters() Obtain <p>Binding parameters, as a JSON array string. Only one SQL statement is allowed when this parameter is used.</p>
 * @method void setParameters(string $Parameters) Set <p>Binding parameters, as a JSON array string. Only one SQL statement is allowed when this parameter is used.</p>
 * @method string getZoneId() Obtain <p>Workspace ID. It must belong to the current account.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Workspace ID. It must belong to the current account.</p>
 */
class ExecuteDatabaseStatementRequest extends AbstractModel
{
    /**
     * @var string <p>ID of the platform-managed PostgreSQL database. The database must be in the READY state.</p>
     */
    public $DatabaseId;

    /**
     * @var string <p>Only ADMIN is supported. The lowercase admin is compatible for backward compatibility.</p>
     */
    public $Scope;

    /**
     * @var string <p>SQL statement to execute, up to 10,000 characters. When executed through the console, each statement has a timeout of 15 seconds and returns up to 200 rows.</p>
     */
    public $SQL;

    /**
     * @var string <p>Binding parameters, as a JSON array string. Only one SQL statement is allowed when this parameter is used.</p>
     */
    public $Parameters;

    /**
     * @var string <p>Workspace ID. It must belong to the current account.</p>
     */
    public $ZoneId;

    /**
     * @param string $DatabaseId <p>ID of the platform-managed PostgreSQL database. The database must be in the READY state.</p>
     * @param string $Scope <p>Only ADMIN is supported. The lowercase admin is compatible for backward compatibility.</p>
     * @param string $SQL <p>SQL statement to execute, up to 10,000 characters. When executed through the console, each statement has a timeout of 15 seconds and returns up to 200 rows.</p>
     * @param string $Parameters <p>Binding parameters, as a JSON array string. Only one SQL statement is allowed when this parameter is used.</p>
     * @param string $ZoneId <p>Workspace ID. It must belong to the current account.</p>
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
        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("SQL",$param) and $param["SQL"] !== null) {
            $this->SQL = $param["SQL"];
        }

        if (array_key_exists("Parameters",$param) and $param["Parameters"] !== null) {
            $this->Parameters = $param["Parameters"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }
    }
}
