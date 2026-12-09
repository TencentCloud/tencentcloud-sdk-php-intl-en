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
 * CreateTenantToken request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method string getName() Obtain <p>Token name, 1 to 128 characters.</p>
 * @method void setName(string $Name) Set <p>Token name, 1 to 128 characters.</p>
 * @method string getTenantId() Obtain <p>Tenant ID, up to 64 characters. Sub-tokens can only access projects created with the same TenantId.</p>
 * @method void setTenantId(string $TenantId) Set <p>Tenant ID, up to 64 characters. Sub-tokens can only access projects created with the same TenantId.</p>
 * @method integer getExpired() Obtain <p>Validity period, starting from the time of issuance.</p><p>Value range: [10, 315360000].</p><p>Unit: second</p>
 * @method void setExpired(integer $Expired) Set <p>Validity period, starting from the time of issuance.</p><p>Value range: [10, 315360000].</p><p>Unit: second</p>
 */
class CreateTenantTokenRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Token name, 1 to 128 characters.</p>
     */
    public $Name;

    /**
     * @var string <p>Tenant ID, up to 64 characters. Sub-tokens can only access projects created with the same TenantId.</p>
     */
    public $TenantId;

    /**
     * @var integer <p>Validity period, starting from the time of issuance.</p><p>Value range: [10, 315360000].</p><p>Unit: second</p>
     */
    public $Expired;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param string $Name <p>Token name, 1 to 128 characters.</p>
     * @param string $TenantId <p>Tenant ID, up to 64 characters. Sub-tokens can only access projects created with the same TenantId.</p>
     * @param integer $Expired <p>Validity period, starting from the time of issuance.</p><p>Value range: [10, 315360000].</p><p>Unit: second</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("TenantId",$param) and $param["TenantId"] !== null) {
            $this->TenantId = $param["TenantId"];
        }

        if (array_key_exists("Expired",$param) and $param["Expired"] !== null) {
            $this->Expired = $param["Expired"];
        }
    }
}
