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
 * DescribeDatabaseDetail response structure.
 *
 * @method string getDatabaseId() Obtain <p>ID of the platform-hosted PostgreSQL database.</p><p>ID of the platform-hosted PostgreSQL database, in the format of "makers-" plus 8 lowercase letters or digits</p>
 * @method void setDatabaseId(string $DatabaseId) Set <p>ID of the platform-hosted PostgreSQL database.</p><p>ID of the platform-hosted PostgreSQL database, in the format of "makers-" plus 8 lowercase letters or digits</p>
 * @method string getName() Obtain <p>Database name.</p><p>Database name</p>
 * @method void setName(string $Name) Set <p>Database name.</p><p>Database name</p>
 * @method string getDisplayName() Obtain <p>Display name of the database.</p><p>Display name</p>
 * @method void setDisplayName(string $DisplayName) Set <p>Display name of the database.</p><p>Display name</p>
 * @method string getPlan() Obtain <p>Active plan. Quotas are calculated based on this plan.</p><p>Plan derived from the site. Valid values: plan-free, plan-makers-pro, and plan-makers-business. The maximum number of databases is calculated based on this plan.</p>
 * @method void setPlan(string $Plan) Set <p>Active plan. Quotas are calculated based on this plan.</p><p>Plan derived from the site. Valid values: plan-free, plan-makers-pro, and plan-makers-business. The maximum number of databases is calculated based on this plan.</p>
 * @method string getRegion() Obtain <p>Region where the database resides, not the region for public request access.</p><p>Region where the database resides. Valid values: ap-guangzhou and ap-singapore. This is the database region, not the public parameter Region.</p>
 * @method void setRegion(string $Region) Set <p>Region where the database resides, not the region for public request access.</p><p>Region where the database resides. Valid values: ap-guangzhou and ap-singapore. This is the database region, not the public parameter Region.</p>
 * @method string getZoneId() Obtain <p>Workspace to which the database belongs.</p><p>Site to which the database belongs</p>
 * @method void setZoneId(string $ZoneId) Set <p>Workspace to which the database belongs.</p><p>Site to which the database belongs</p>
 * @method string getStatus() Obtain <p>Database status. Valid values: CREATING, READY, MIGRATING, DELETING, DELETED, and FAILED.</p><p>Database status. Valid values: CREATING, READY, MIGRATING, DELETING, DELETED, and FAILED</p>
 * @method void setStatus(string $Status) Set <p>Database status. Valid values: CREATING, READY, MIGRATING, DELETING, DELETED, and FAILED.</p><p>Database status. Valid values: CREATING, READY, MIGRATING, DELETING, DELETED, and FAILED</p>
 * @method string getFailureCode() Obtain <p>Error code for database creation failure, for example, ProvisionFailed. It is null when the creation succeeds.</p><p>Error code. It is empty when the creation succeeds</p>
 * @method void setFailureCode(string $FailureCode) Set <p>Error code for database creation failure, for example, ProvisionFailed. It is null when the creation succeeds.</p><p>Error code. It is empty when the creation succeeds</p>
 * @method boolean getStorageOverLimit() Obtain <p>Indicates whether the database is set to read-only due to storage exceeding the limit. It is false when the query fails.</p><p>It is true when the storage reaches the quota and the database has been set to read-only. It is false when the query fails.</p>
 * @method void setStorageOverLimit(boolean $StorageOverLimit) Set <p>Indicates whether the database is set to read-only due to storage exceeding the limit. It is false when the query fails.</p><p>It is true when the storage reaches the quota and the database has been set to read-only. It is false when the query fails.</p>
 * @method string getDataApiHost() Obtain <p>Data API hostname. It is not returned when unavailable.</p><p>Data API hostname. It is not returned when the region is unknown.</p>
 * @method void setDataApiHost(string $DataApiHost) Set <p>Data API hostname. It is not returned when unavailable.</p><p>Data API hostname. It is not returned when the region is unknown.</p>
 * @method string getDataApiUrl() Obtain <p>Data API URL. It is not returned when unavailable.</p><p>Data API URL, in the format of https://{DataApiHost}/rest/v1. It is not returned when the region is unknown.</p>
 * @method void setDataApiUrl(string $DataApiUrl) Set <p>Data API URL. It is not returned when unavailable.</p><p>Data API URL, in the format of https://{DataApiHost}/rest/v1. It is not returned when the region is unknown.</p>
 * @method string getPublishableKey() Obtain <p>Public Data API key, starting with pk_. It is not returned when unavailable.</p><p>Public Data API key, starting with pk_. It is not returned when it is not in the ledger. The sk_ key is only issued in RevealDatabaseCredential.</p>
 * @method void setPublishableKey(string $PublishableKey) Set <p>Public Data API key, starting with pk_. It is not returned when unavailable.</p><p>Public Data API key, starting with pk_. It is not returned when it is not in the ledger. The sk_ key is only issued in RevealDatabaseCredential.</p>
 * @method string getCreatedOn() Obtain <p>Creation time.</p><p>Creation time, in ISO 8601 format</p>
 * @method void setCreatedOn(string $CreatedOn) Set <p>Creation time.</p><p>Creation time, in ISO 8601 format</p>
 * @method string getModifiedOn() Obtain <p>Last modification time.</p><p>Last modification time, in ISO 8601 format</p>
 * @method void setModifiedOn(string $ModifiedOn) Set <p>Last modification time.</p><p>Last modification time, in ISO 8601 format</p>
 * @method integer getStorageUsedBytes() Obtain <p>Actual disk usage of the database, in bytes. It is returned only when the database is READY and the usage is read. The default value is not 0.</p>
 * @method void setStorageUsedBytes(integer $StorageUsedBytes) Set <p>Actual disk usage of the database, in bytes. It is returned only when the database is READY and the usage is read. The default value is not 0.</p>
 * @method string getRequestId() Obtain The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
 * @method void setRequestId(string $RequestId) Set The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
 */
class DescribeDatabaseDetailResponse extends AbstractModel
{
    /**
     * @var string <p>ID of the platform-hosted PostgreSQL database.</p><p>ID of the platform-hosted PostgreSQL database, in the format of "makers-" plus 8 lowercase letters or digits</p>
     */
    public $DatabaseId;

    /**
     * @var string <p>Database name.</p><p>Database name</p>
     */
    public $Name;

    /**
     * @var string <p>Display name of the database.</p><p>Display name</p>
     */
    public $DisplayName;

    /**
     * @var string <p>Active plan. Quotas are calculated based on this plan.</p><p>Plan derived from the site. Valid values: plan-free, plan-makers-pro, and plan-makers-business. The maximum number of databases is calculated based on this plan.</p>
     */
    public $Plan;

    /**
     * @var string <p>Region where the database resides, not the region for public request access.</p><p>Region where the database resides. Valid values: ap-guangzhou and ap-singapore. This is the database region, not the public parameter Region.</p>
     */
    public $Region;

    /**
     * @var string <p>Workspace to which the database belongs.</p><p>Site to which the database belongs</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Database status. Valid values: CREATING, READY, MIGRATING, DELETING, DELETED, and FAILED.</p><p>Database status. Valid values: CREATING, READY, MIGRATING, DELETING, DELETED, and FAILED</p>
     */
    public $Status;

    /**
     * @var string <p>Error code for database creation failure, for example, ProvisionFailed. It is null when the creation succeeds.</p><p>Error code. It is empty when the creation succeeds</p>
     */
    public $FailureCode;

    /**
     * @var boolean <p>Indicates whether the database is set to read-only due to storage exceeding the limit. It is false when the query fails.</p><p>It is true when the storage reaches the quota and the database has been set to read-only. It is false when the query fails.</p>
     */
    public $StorageOverLimit;

    /**
     * @var string <p>Data API hostname. It is not returned when unavailable.</p><p>Data API hostname. It is not returned when the region is unknown.</p>
     */
    public $DataApiHost;

    /**
     * @var string <p>Data API URL. It is not returned when unavailable.</p><p>Data API URL, in the format of https://{DataApiHost}/rest/v1. It is not returned when the region is unknown.</p>
     */
    public $DataApiUrl;

    /**
     * @var string <p>Public Data API key, starting with pk_. It is not returned when unavailable.</p><p>Public Data API key, starting with pk_. It is not returned when it is not in the ledger. The sk_ key is only issued in RevealDatabaseCredential.</p>
     */
    public $PublishableKey;

    /**
     * @var string <p>Creation time.</p><p>Creation time, in ISO 8601 format</p>
     */
    public $CreatedOn;

    /**
     * @var string <p>Last modification time.</p><p>Last modification time, in ISO 8601 format</p>
     */
    public $ModifiedOn;

    /**
     * @var integer <p>Actual disk usage of the database, in bytes. It is returned only when the database is READY and the usage is read. The default value is not 0.</p>
     */
    public $StorageUsedBytes;

    /**
     * @var string The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
     */
    public $RequestId;

    /**
     * @param string $DatabaseId <p>ID of the platform-hosted PostgreSQL database.</p><p>ID of the platform-hosted PostgreSQL database, in the format of "makers-" plus 8 lowercase letters or digits</p>
     * @param string $Name <p>Database name.</p><p>Database name</p>
     * @param string $DisplayName <p>Display name of the database.</p><p>Display name</p>
     * @param string $Plan <p>Active plan. Quotas are calculated based on this plan.</p><p>Plan derived from the site. Valid values: plan-free, plan-makers-pro, and plan-makers-business. The maximum number of databases is calculated based on this plan.</p>
     * @param string $Region <p>Region where the database resides, not the region for public request access.</p><p>Region where the database resides. Valid values: ap-guangzhou and ap-singapore. This is the database region, not the public parameter Region.</p>
     * @param string $ZoneId <p>Workspace to which the database belongs.</p><p>Site to which the database belongs</p>
     * @param string $Status <p>Database status. Valid values: CREATING, READY, MIGRATING, DELETING, DELETED, and FAILED.</p><p>Database status. Valid values: CREATING, READY, MIGRATING, DELETING, DELETED, and FAILED</p>
     * @param string $FailureCode <p>Error code for database creation failure, for example, ProvisionFailed. It is null when the creation succeeds.</p><p>Error code. It is empty when the creation succeeds</p>
     * @param boolean $StorageOverLimit <p>Indicates whether the database is set to read-only due to storage exceeding the limit. It is false when the query fails.</p><p>It is true when the storage reaches the quota and the database has been set to read-only. It is false when the query fails.</p>
     * @param string $DataApiHost <p>Data API hostname. It is not returned when unavailable.</p><p>Data API hostname. It is not returned when the region is unknown.</p>
     * @param string $DataApiUrl <p>Data API URL. It is not returned when unavailable.</p><p>Data API URL, in the format of https://{DataApiHost}/rest/v1. It is not returned when the region is unknown.</p>
     * @param string $PublishableKey <p>Public Data API key, starting with pk_. It is not returned when unavailable.</p><p>Public Data API key, starting with pk_. It is not returned when it is not in the ledger. The sk_ key is only issued in RevealDatabaseCredential.</p>
     * @param string $CreatedOn <p>Creation time.</p><p>Creation time, in ISO 8601 format</p>
     * @param string $ModifiedOn <p>Last modification time.</p><p>Last modification time, in ISO 8601 format</p>
     * @param integer $StorageUsedBytes <p>Actual disk usage of the database, in bytes. It is returned only when the database is READY and the usage is read. The default value is not 0.</p>
     * @param string $RequestId The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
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

        if (array_key_exists("StorageUsedBytes",$param) and $param["StorageUsedBytes"] !== null) {
            $this->StorageUsedBytes = $param["StorageUsedBytes"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
