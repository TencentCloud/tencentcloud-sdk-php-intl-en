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
namespace TencentCloud\Antiddos\V20250903\Models;
use TencentCloud\Common\AbstractModel;

/**
 * IP allowlist and blocklist rule.
 *
 * @method string getAction() Obtain <p>Action.</p><p>Valid values:</p><ul><li>drop: blocklist (block).</li><li>allow: allowlist (allow).</li></ul>
 * @method void setAction(string $Action) Set <p>Action.</p><p>Valid values:</p><ul><li>drop: blocklist (block).</li><li>allow: allowlist (allow).</li></ul>
 * @method array getIPs() Obtain <p>IP list.</p><p>Format: IPv4, IPv6, and CIDR formats are supported.</p>
 * @method void setIPs(array $IPs) Set <p>IP list.</p><p>Format: IPv4, IPv6, and CIDR formats are supported.</p>
 */
class IPACLRule extends AbstractModel
{
    /**
     * @var string <p>Action.</p><p>Valid values:</p><ul><li>drop: blocklist (block).</li><li>allow: allowlist (allow).</li></ul>
     */
    public $Action;

    /**
     * @var array <p>IP list.</p><p>Format: IPv4, IPv6, and CIDR formats are supported.</p>
     */
    public $IPs;

    /**
     * @param string $Action <p>Action.</p><p>Valid values:</p><ul><li>drop: blocklist (block).</li><li>allow: allowlist (allow).</li></ul>
     * @param array $IPs <p>IP list.</p><p>Format: IPv4, IPv6, and CIDR formats are supported.</p>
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
        if (array_key_exists("Action",$param) and $param["Action"] !== null) {
            $this->Action = $param["Action"];
        }

        if (array_key_exists("IPs",$param) and $param["IPs"] !== null) {
            $this->IPs = $param["IPs"];
        }
    }
}
