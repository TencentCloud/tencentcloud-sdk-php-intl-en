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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * IP allowlist/blocklist configuration.
 *
 * @method boolean getEnable() Obtain <p>Whether to enable the feature.</p>
 * @method void setEnable(boolean $Enable) Set <p>Whether to enable the feature.</p>
 * @method string getRestrictionType() Obtain <p>Restriction type.</p><p>Enumeration values:</p><ul><li>whiteList: allowlist</li><li>blackList: blocklist</li></ul>
 * @method void setRestrictionType(string $RestrictionType) Set <p>Restriction type.</p><p>Enumeration values:</p><ul><li>whiteList: allowlist</li><li>blackList: blocklist</li></ul>
 * @method array getAddressList() Obtain <p>List of IPs or CIDRs. Each item must be a valid IP/CIDR (IPv4/IPv6 supported).</p>
 * @method void setAddressList(array $AddressList) Set <p>List of IPs or CIDRs. Each item must be a valid IP/CIDR (IPv4/IPv6 supported).</p>
 */
class AIGWLLMIPRestrictionResult extends AbstractModel
{
    /**
     * @var boolean <p>Whether to enable the feature.</p>
     */
    public $Enable;

    /**
     * @var string <p>Restriction type.</p><p>Enumeration values:</p><ul><li>whiteList: allowlist</li><li>blackList: blocklist</li></ul>
     */
    public $RestrictionType;

    /**
     * @var array <p>List of IPs or CIDRs. Each item must be a valid IP/CIDR (IPv4/IPv6 supported).</p>
     */
    public $AddressList;

    /**
     * @param boolean $Enable <p>Whether to enable the feature.</p>
     * @param string $RestrictionType <p>Restriction type.</p><p>Enumeration values:</p><ul><li>whiteList: allowlist</li><li>blackList: blocklist</li></ul>
     * @param array $AddressList <p>List of IPs or CIDRs. Each item must be a valid IP/CIDR (IPv4/IPv6 supported).</p>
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
        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("RestrictionType",$param) and $param["RestrictionType"] !== null) {
            $this->RestrictionType = $param["RestrictionType"];
        }

        if (array_key_exists("AddressList",$param) and $param["AddressList"] !== null) {
            $this->AddressList = $param["AddressList"];
        }
    }
}
