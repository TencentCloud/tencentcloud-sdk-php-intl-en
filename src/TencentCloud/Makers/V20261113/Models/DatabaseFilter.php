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
 * Filtering conditions for the database list.
 *
 * @method string getName() Obtain <p>Database name prefix match, with LIKE wildcards escaped. Maximum length: 64.</p>
 * @method void setName(string $Name) Set <p>Database name prefix match, with LIKE wildcards escaped. Maximum length: 64.</p>
 * @method string getStatus() Obtain <p>Exact match. Valid values: CREATING, READY, MIGRATING, DELETING, and FAILED. DELETED is not accepted.</p>
 * @method void setStatus(string $Status) Set <p>Exact match. Valid values: CREATING, READY, MIGRATING, DELETING, and FAILED. DELETED is not accepted.</p>
 * @method string getRegion() Obtain <p>Exact match by database region. Valid values: ap-guangzhou and ap-singapore.</p>
 * @method void setRegion(string $Region) Set <p>Exact match by database region. Valid values: ap-guangzhou and ap-singapore.</p>
 * @method string getZoneId() Obtain <p>Exact match by site. Maximum length: 64.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Exact match by site. Maximum length: 64.</p>
 */
class DatabaseFilter extends AbstractModel
{
    /**
     * @var string <p>Database name prefix match, with LIKE wildcards escaped. Maximum length: 64.</p>
     */
    public $Name;

    /**
     * @var string <p>Exact match. Valid values: CREATING, READY, MIGRATING, DELETING, and FAILED. DELETED is not accepted.</p>
     */
    public $Status;

    /**
     * @var string <p>Exact match by database region. Valid values: ap-guangzhou and ap-singapore.</p>
     */
    public $Region;

    /**
     * @var string <p>Exact match by site. Maximum length: 64.</p>
     */
    public $ZoneId;

    /**
     * @param string $Name <p>Database name prefix match, with LIKE wildcards escaped. Maximum length: 64.</p>
     * @param string $Status <p>Exact match. Valid values: CREATING, READY, MIGRATING, DELETING, and FAILED. DELETED is not accepted.</p>
     * @param string $Region <p>Exact match by database region. Valid values: ap-guangzhou and ap-singapore.</p>
     * @param string $ZoneId <p>Exact match by site. Maximum length: 64.</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }
    }
}
