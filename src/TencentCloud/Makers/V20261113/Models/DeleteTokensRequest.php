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
 * DeleteTokens request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID.</p>
 * @method array getTokenIds() Obtain <p>List of Token IDs to delete.</p>
 * @method void setTokenIds(array $TokenIds) Set <p>List of Token IDs to delete.</p>
 * @method string getTenantId() Obtain <p>Tenant ID. If this parameter is passed, all sub-tokens under this tenant will be invalidated.</p>
 * @method void setTenantId(string $TenantId) Set <p>Tenant ID. If this parameter is passed, all sub-tokens under this tenant will be invalidated.</p>
 */
class DeleteTokensRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID.</p>
     */
    public $ZoneId;

    /**
     * @var array <p>List of Token IDs to delete.</p>
     */
    public $TokenIds;

    /**
     * @var string <p>Tenant ID. If this parameter is passed, all sub-tokens under this tenant will be invalidated.</p>
     */
    public $TenantId;

    /**
     * @param string $ZoneId <p>Makers site ID.</p>
     * @param array $TokenIds <p>List of Token IDs to delete.</p>
     * @param string $TenantId <p>Tenant ID. If this parameter is passed, all sub-tokens under this tenant will be invalidated.</p>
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

        if (array_key_exists("TokenIds",$param) and $param["TokenIds"] !== null) {
            $this->TokenIds = $param["TokenIds"];
        }

        if (array_key_exists("TenantId",$param) and $param["TenantId"] !== null) {
            $this->TenantId = $param["TenantId"];
        }
    }
}
