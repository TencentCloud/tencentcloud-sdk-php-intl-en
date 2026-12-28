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
 * DescribeDatabaseDetail request structure.
 *
 * @method string getZoneId() Obtain <p>Workspace ID, which must belong to the current account.</p><p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Workspace ID, which must belong to the current account.</p><p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
 * @method string getDatabaseId() Obtain <p>ID of the platform-hosted PostgreSQL database.</p><p>Database ID, which consists of "makers-" plus 8 lowercase letters or digits.</p>
 * @method void setDatabaseId(string $DatabaseId) Set <p>ID of the platform-hosted PostgreSQL database.</p><p>Database ID, which consists of "makers-" plus 8 lowercase letters or digits.</p>
 */
class DescribeDatabaseDetailRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID, which must belong to the current account.</p><p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>ID of the platform-hosted PostgreSQL database.</p><p>Database ID, which consists of "makers-" plus 8 lowercase letters or digits.</p>
     */
    public $DatabaseId;

    /**
     * @param string $ZoneId <p>Workspace ID, which must belong to the current account.</p><p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
     * @param string $DatabaseId <p>ID of the platform-hosted PostgreSQL database.</p><p>Database ID, which consists of "makers-" plus 8 lowercase letters or digits.</p>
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
    }
}
