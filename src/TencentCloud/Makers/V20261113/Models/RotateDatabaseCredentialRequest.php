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
 * RotateDatabaseCredential request structure.
 *
 * @method string getZoneId() Obtain <p>Workspace ID. It must belong to the current account.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Workspace ID. It must belong to the current account.</p>
 * @method string getDatabaseId() Obtain <p>ID of the platform-managed PostgreSQL database. The database must be in the READY state.</p>
 * @method void setDatabaseId(string $DatabaseId) Set <p>ID of the platform-managed PostgreSQL database. The database must be in the READY state.</p>
 * @method string getCredentialType() Obtain <p>PUBLISHABLE_KEY: rotates only the PublishableKey. SECRET_KEY: rotates only the SecretKey. ALL: rotates both keys. No default value.</p>
 * @method void setCredentialType(string $CredentialType) Set <p>PUBLISHABLE_KEY: rotates only the PublishableKey. SECRET_KEY: rotates only the SecretKey. ALL: rotates both keys. No default value.</p>
 */
class RotateDatabaseCredentialRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID. It must belong to the current account.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>ID of the platform-managed PostgreSQL database. The database must be in the READY state.</p>
     */
    public $DatabaseId;

    /**
     * @var string <p>PUBLISHABLE_KEY: rotates only the PublishableKey. SECRET_KEY: rotates only the SecretKey. ALL: rotates both keys. No default value.</p>
     */
    public $CredentialType;

    /**
     * @param string $ZoneId <p>Workspace ID. It must belong to the current account.</p>
     * @param string $DatabaseId <p>ID of the platform-managed PostgreSQL database. The database must be in the READY state.</p>
     * @param string $CredentialType <p>PUBLISHABLE_KEY: rotates only the PublishableKey. SECRET_KEY: rotates only the SecretKey. ALL: rotates both keys. No default value.</p>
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

        if (array_key_exists("CredentialType",$param) and $param["CredentialType"] !== null) {
            $this->CredentialType = $param["CredentialType"];
        }
    }
}
