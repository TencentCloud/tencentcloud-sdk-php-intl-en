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
 * Platform-managed PostgreSQL database
 *
 * @method string getDatabaseId() Obtain <p>ID of the platform-managed PostgreSQL database, in the format of "makers-" plus 8 lowercase letters or digits.</p>
 * @method void setDatabaseId(string $DatabaseId) Set <p>ID of the platform-managed PostgreSQL database, in the format of "makers-" plus 8 lowercase letters or digits.</p>
 * @method string getName() Obtain <p>Database name</p>
 * @method void setName(string $Name) Set <p>Database name</p>
 * @method string getDisplayName() Obtain <p>Display name</p>
 * @method void setDisplayName(string $DisplayName) Set <p>Display name</p>
 * @method string getPlan() Obtain <p>Plan derived from the site. Valid values: plan-free, plan-makers-pro, and plan-makers-business. The maximum number of databases is calculated based on this plan.</p>
 * @method void setPlan(string $Plan) Set <p>Plan derived from the site. Valid values: plan-free, plan-makers-pro, and plan-makers-business. The maximum number of databases is calculated based on this plan.</p>
 * @method string getRegion() Obtain <p>Region where the database resides. Valid values: ap-guangzhou and ap-singapore. This is the database region, not the common parameter Region.</p>
 * @method void setRegion(string $Region) Set <p>Region where the database resides. Valid values: ap-guangzhou and ap-singapore. This is the database region, not the common parameter Region.</p>
 * @method string getZoneId() Obtain <p>Site to which the database belongs</p>
 * @method void setZoneId(string $ZoneId) Set <p>Site to which the database belongs</p>
 * @method string getStatus() Obtain <p>Database status. Valid values: CREATING, READY, MIGRATING, DELETING, DELETED, and FAILED.</p>
 * @method void setStatus(string $Status) Set <p>Database status. Valid values: CREATING, READY, MIGRATING, DELETING, DELETED, and FAILED.</p>
 * @method string getFailureCode() Obtain <p>Failure code. Empty when the operation succeeds.</p>
 * @method void setFailureCode(string $FailureCode) Set <p>Failure code. Empty when the operation succeeds.</p>
 * @method boolean getStorageOverLimit() Obtain <p>Whether the database is set to read-only when the storage quota is reached. If the query fails, this parameter is set to false.</p>
 * @method void setStorageOverLimit(boolean $StorageOverLimit) Set <p>Whether the database is set to read-only when the storage quota is reached. If the query fails, this parameter is set to false.</p>
 * @method string getDataApiHost() Obtain <p>Data API hostname. This parameter is not returned if the region is unknown.</p>
 * @method void setDataApiHost(string $DataApiHost) Set <p>Data API hostname. This parameter is not returned if the region is unknown.</p>
 * @method string getDataApiUrl() Obtain <p>Data API URL, in the format of https://{DataApiHost}/rest/v1. This parameter is not returned if the region is unknown.</p>
 * @method void setDataApiUrl(string $DataApiUrl) Set <p>Data API URL, in the format of https://{DataApiHost}/rest/v1. This parameter is not returned if the region is unknown.</p>
 * @method string getPublishableKey() Obtain <p>Public Data API key, starting with pk_. This parameter is not returned if it is not available in the ledger. The sk_ key is issued only in RevealDatabaseCredential.</p>
 * @method void setPublishableKey(string $PublishableKey) Set <p>Public Data API key, starting with pk_. This parameter is not returned if it is not available in the ledger. The sk_ key is issued only in RevealDatabaseCredential.</p>
 * @method string getCreatedOn() Obtain <p>Creation time in ISO 8601 format.</p>
 * @method void setCreatedOn(string $CreatedOn) Set <p>Creation time in ISO 8601 format.</p>
 * @method string getModifiedOn() Obtain <p>Last modified time in ISO 8601 format.</p>
 * @method void setModifiedOn(string $ModifiedOn) Set <p>Last modified time in ISO 8601 format.</p>
 */
class Database extends AbstractModel
{
    /**
     * @var string <p>ID of the platform-managed PostgreSQL database, in the format of "makers-" plus 8 lowercase letters or digits.</p>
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
     * @var string <p>Plan derived from the site. Valid values: plan-free, plan-makers-pro, and plan-makers-business. The maximum number of databases is calculated based on this plan.</p>
     */
    public $Plan;

    /**
     * @var string <p>Region where the database resides. Valid values: ap-guangzhou and ap-singapore. This is the database region, not the common parameter Region.</p>
     */
    public $Region;

    /**
     * @var string <p>Site to which the database belongs</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Database status. Valid values: CREATING, READY, MIGRATING, DELETING, DELETED, and FAILED.</p>
     */
    public $Status;

    /**
     * @var string <p>Failure code. Empty when the operation succeeds.</p>
     */
    public $FailureCode;

    /**
     * @var boolean <p>Whether the database is set to read-only when the storage quota is reached. If the query fails, this parameter is set to false.</p>
     */
    public $StorageOverLimit;

    /**
     * @var string <p>Data API hostname. This parameter is not returned if the region is unknown.</p>
     */
    public $DataApiHost;

    /**
     * @var string <p>Data API URL, in the format of https://{DataApiHost}/rest/v1. This parameter is not returned if the region is unknown.</p>
     */
    public $DataApiUrl;

    /**
     * @var string <p>Public Data API key, starting with pk_. This parameter is not returned if it is not available in the ledger. The sk_ key is issued only in RevealDatabaseCredential.</p>
     */
    public $PublishableKey;

    /**
     * @var string <p>Creation time in ISO 8601 format.</p>
     */
    public $CreatedOn;

    /**
     * @var string <p>Last modified time in ISO 8601 format.</p>
     */
    public $ModifiedOn;

    /**
     * @param string $DatabaseId <p>ID of the platform-managed PostgreSQL database, in the format of "makers-" plus 8 lowercase letters or digits.</p>
     * @param string $Name <p>Database name</p>
     * @param string $DisplayName <p>Display name</p>
     * @param string $Plan <p>Plan derived from the site. Valid values: plan-free, plan-makers-pro, and plan-makers-business. The maximum number of databases is calculated based on this plan.</p>
     * @param string $Region <p>Region where the database resides. Valid values: ap-guangzhou and ap-singapore. This is the database region, not the common parameter Region.</p>
     * @param string $ZoneId <p>Site to which the database belongs</p>
     * @param string $Status <p>Database status. Valid values: CREATING, READY, MIGRATING, DELETING, DELETED, and FAILED.</p>
     * @param string $FailureCode <p>Failure code. Empty when the operation succeeds.</p>
     * @param boolean $StorageOverLimit <p>Whether the database is set to read-only when the storage quota is reached. If the query fails, this parameter is set to false.</p>
     * @param string $DataApiHost <p>Data API hostname. This parameter is not returned if the region is unknown.</p>
     * @param string $DataApiUrl <p>Data API URL, in the format of https://{DataApiHost}/rest/v1. This parameter is not returned if the region is unknown.</p>
     * @param string $PublishableKey <p>Public Data API key, starting with pk_. This parameter is not returned if it is not available in the ledger. The sk_ key is issued only in RevealDatabaseCredential.</p>
     * @param string $CreatedOn <p>Creation time in ISO 8601 format.</p>
     * @param string $ModifiedOn <p>Last modified time in ISO 8601 format.</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("Plan",$param) and $param["Plan"] !== null) {
            $this->Plan = $param["Plan"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("FailureCode",$param) and $param["FailureCode"] !== null) {
            $this->FailureCode = $param["FailureCode"];
        }

        if (array_key_exists("StorageOverLimit",$param) and $param["StorageOverLimit"] !== null) {
            $this->StorageOverLimit = $param["StorageOverLimit"];
        }

        if (array_key_exists("DataApiHost",$param) and $param["DataApiHost"] !== null) {
            $this->DataApiHost = $param["DataApiHost"];
        }

        if (array_key_exists("DataApiUrl",$param) and $param["DataApiUrl"] !== null) {
            $this->DataApiUrl = $param["DataApiUrl"];
        }

        if (array_key_exists("PublishableKey",$param) and $param["PublishableKey"] !== null) {
            $this->PublishableKey = $param["PublishableKey"];
        }

        if (array_key_exists("CreatedOn",$param) and $param["CreatedOn"] !== null) {
            $this->CreatedOn = $param["CreatedOn"];
        }

        if (array_key_exists("ModifiedOn",$param) and $param["ModifiedOn"] !== null) {
            $this->ModifiedOn = $param["ModifiedOn"];
        }
    }
}
