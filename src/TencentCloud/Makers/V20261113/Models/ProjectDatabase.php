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
 * Databases bound to the project
 *
 * @method string getBindingId() Obtain <p>Binding record ID, starting with pgbind-.</p>
 * @method void setBindingId(string $BindingId) Set <p>Binding record ID, starting with pgbind-.</p>
 * @method string getDatabaseId() Obtain <p>Database ID</p>
 * @method void setDatabaseId(string $DatabaseId) Set <p>Database ID</p>
 * @method string getName() Obtain <p>Database name</p>
 * @method void setName(string $Name) Set <p>Database name</p>
 * @method string getDisplayName() Obtain <p>Display name</p>
 * @method void setDisplayName(string $DisplayName) Set <p>Display name</p>
 * @method string getStatus() Obtain <p>Database status</p>
 * @method void setStatus(string $Status) Set <p>Database status</p>
 * @method boolean getStorageOverLimit() Obtain <p>Indicates whether the database is set to read-only because the storage limit is exceeded.</p>
 * @method void setStorageOverLimit(boolean $StorageOverLimit) Set <p>Indicates whether the database is set to read-only because the storage limit is exceeded.</p>
 * @method string getAlias() Obtain <p>Environment variable prefix</p>
 * @method void setAlias(string $Alias) Set <p>Environment variable prefix</p>
 * @method string getDataApiUrl() Obtain <p>Data API address. This parameter is not returned if it does not exist.</p>
 * @method void setDataApiUrl(string $DataApiUrl) Set <p>Data API address. This parameter is not returned if it does not exist.</p>
 */
class ProjectDatabase extends AbstractModel
{
    /**
     * @var string <p>Binding record ID, starting with pgbind-.</p>
     */
    public $BindingId;

    /**
     * @var string <p>Database ID</p>
     */
    public $DatabaseId;

    /**
     * @var string <p>Database name</p>
     */
    public $Name;

    /**
     * @var string <p>Display name</p>
     */
    public $DisplayName;

    /**
     * @var string <p>Database status</p>
     */
    public $Status;

    /**
     * @var boolean <p>Indicates whether the database is set to read-only because the storage limit is exceeded.</p>
     */
    public $StorageOverLimit;

    /**
     * @var string <p>Environment variable prefix</p>
     */
    public $Alias;

    /**
     * @var string <p>Data API address. This parameter is not returned if it does not exist.</p>
     */
    public $DataApiUrl;

    /**
     * @param string $BindingId <p>Binding record ID, starting with pgbind-.</p>
     * @param string $DatabaseId <p>Database ID</p>
     * @param string $Name <p>Database name</p>
     * @param string $DisplayName <p>Display name</p>
     * @param string $Status <p>Database status</p>
     * @param boolean $StorageOverLimit <p>Indicates whether the database is set to read-only because the storage limit is exceeded.</p>
     * @param string $Alias <p>Environment variable prefix</p>
     * @param string $DataApiUrl <p>Data API address. This parameter is not returned if it does not exist.</p>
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
        if (array_key_exists("BindingId",$param) and $param["BindingId"] !== null) {
            $this->BindingId = $param["BindingId"];
        }

        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("StorageOverLimit",$param) and $param["StorageOverLimit"] !== null) {
            $this->StorageOverLimit = $param["StorageOverLimit"];
        }

        if (array_key_exists("Alias",$param) and $param["Alias"] !== null) {
            $this->Alias = $param["Alias"];
        }

        if (array_key_exists("DataApiUrl",$param) and $param["DataApiUrl"] !== null) {
            $this->DataApiUrl = $param["DataApiUrl"];
        }
    }
}
