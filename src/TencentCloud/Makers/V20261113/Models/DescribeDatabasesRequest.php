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
 * DescribeDatabases request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
 * @method integer getPageNumber() Obtain <p>Page number, starting from 1. Ignored if PageSize is not specified.</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number, starting from 1. Ignored if PageSize is not specified.</p>
 * @method integer getPageSize() Obtain <p>Number of items per page, from 1 to 100. If not specified, all items are returned.</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of items per page, from 1 to 100. If not specified, all items are returned.</p>
 * @method DatabaseFilter getFilters() Obtain <p>Filter condition. An object.</p>
 * @method void setFilters(DatabaseFilter $Filters) Set <p>Filter condition. An object.</p>
 */
class DescribeDatabasesRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
     */
    public $ZoneId;

    /**
     * @var integer <p>Page number, starting from 1. Ignored if PageSize is not specified.</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Number of items per page, from 1 to 100. If not specified, all items are returned.</p>
     */
    public $PageSize;

    /**
     * @var DatabaseFilter <p>Filter condition. An object.</p>
     */
    public $Filters;

    /**
     * @param string $ZoneId <p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
     * @param integer $PageNumber <p>Page number, starting from 1. Ignored if PageSize is not specified.</p>
     * @param integer $PageSize <p>Number of items per page, from 1 to 100. If not specified, all items are returned.</p>
     * @param DatabaseFilter $Filters <p>Filter condition. An object.</p>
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

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = new DatabaseFilter();
            $this->Filters->deserialize($param["Filters"]);
        }
    }
}
