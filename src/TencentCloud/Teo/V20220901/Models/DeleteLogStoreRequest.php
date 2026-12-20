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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteLogStore request structure.
 *
 * @method string getZoneId() Obtain <p>The site ID to which the log store to be deleted belongs.</p>
 * @method void setZoneId(string $ZoneId) Set <p>The site ID to which the log store to be deleted belongs.</p>
 * @method string getLogStoreId() Obtain <p>The ID of the log store to be deleted.</p>
 * @method void setLogStoreId(string $LogStoreId) Set <p>The ID of the log store to be deleted.</p>
 */
class DeleteLogStoreRequest extends AbstractModel
{
    /**
     * @var string <p>The site ID to which the log store to be deleted belongs.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>The ID of the log store to be deleted.</p>
     */
    public $LogStoreId;

    /**
     * @param string $ZoneId <p>The site ID to which the log store to be deleted belongs.</p>
     * @param string $LogStoreId <p>The ID of the log store to be deleted.</p>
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

        if (array_key_exists("LogStoreId",$param) and $param["LogStoreId"] !== null) {
            $this->LogStoreId = $param["LogStoreId"];
        }
    }
}
