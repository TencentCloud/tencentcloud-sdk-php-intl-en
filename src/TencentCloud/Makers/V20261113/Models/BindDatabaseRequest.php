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
 * BindDatabase request structure.
 *
 * @method string getZoneId() Obtain <p>Workspace ID. It must belong to the current account.</p><p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Workspace ID. It must belong to the current account.</p><p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
 * @method string getDatabaseId() Obtain <p>ID of the platform-managed PostgreSQL database. The database must be in the READY state.</p><p>Database ID. Only databases in the READY state can be bound.</p>
 * @method void setDatabaseId(string $DatabaseId) Set <p>ID of the platform-managed PostgreSQL database. The database must be in the READY state.</p><p>Database ID. Only databases in the READY state can be bound.</p>
 * @method string getProjectId() Obtain <p>Project ID.</p><p>Project ID. It must be in the same site as the database.</p>
 * @method void setProjectId(string $ProjectId) Set <p>Project ID.</p><p>Project ID. It must be in the same site as the database.</p>
 * @method string getAlias() Obtain <p>Environment variable prefix. It must start with a letter and contain only letters, digits, and underscores, with a maximum length of 63 characters. It must be unique within a project. Default value: MY_PG.</p><p>Environment variable prefix. Default value: MY_PG. It must match ^[A-Za-z][A-Za-z0-9_]{0,62}$ and be unique within a project.</p>
 * @method void setAlias(string $Alias) Set <p>Environment variable prefix. It must start with a letter and contain only letters, digits, and underscores, with a maximum length of 63 characters. It must be unique within a project. Default value: MY_PG.</p><p>Environment variable prefix. Default value: MY_PG. It must match ^[A-Za-z][A-Za-z0-9_]{0,62}$ and be unique within a project.</p>
 */
class BindDatabaseRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID. It must belong to the current account.</p><p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>ID of the platform-managed PostgreSQL database. The database must be in the READY state.</p><p>Database ID. Only databases in the READY state can be bound.</p>
     */
    public $DatabaseId;

    /**
     * @var string <p>Project ID.</p><p>Project ID. It must be in the same site as the database.</p>
     */
    public $ProjectId;

    /**
     * @var string <p>Environment variable prefix. It must start with a letter and contain only letters, digits, and underscores, with a maximum length of 63 characters. It must be unique within a project. Default value: MY_PG.</p><p>Environment variable prefix. Default value: MY_PG. It must match ^[A-Za-z][A-Za-z0-9_]{0,62}$ and be unique within a project.</p>
     */
    public $Alias;

    /**
     * @param string $ZoneId <p>Workspace ID. It must belong to the current account.</p><p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
     * @param string $DatabaseId <p>ID of the platform-managed PostgreSQL database. The database must be in the READY state.</p><p>Database ID. Only databases in the READY state can be bound.</p>
     * @param string $ProjectId <p>Project ID.</p><p>Project ID. It must be in the same site as the database.</p>
     * @param string $Alias <p>Environment variable prefix. It must start with a letter and contain only letters, digits, and underscores, with a maximum length of 63 characters. It must be unique within a project. Default value: MY_PG.</p><p>Environment variable prefix. Default value: MY_PG. It must match ^[A-Za-z][A-Za-z0-9_]{0,62}$ and be unique within a project.</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("Alias",$param) and $param["Alias"] !== null) {
            $this->Alias = $param["Alias"];
        }
    }
}
