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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Content of vulnerability defense / memory trojan injection release rules. The structure aligns with the Agent allowlist INI section.
 *
 * @method integer getFilterType() Obtain <p>Allowlist method</p><p>Valid values:</p><ul><li>0: Allowlist by malicious signature</li><li>1: Allowlist by request URL</li><li>2: IP/URL blocking (not supported yet)</li></ul>
 * @method void setFilterType(integer $FilterType) Set <p>Allowlist method</p><p>Valid values:</p><ul><li>0: Allowlist by malicious signature</li><li>1: Allowlist by request URL</li><li>2: IP/URL blocking (not supported yet)</li></ul>
 * @method integer getMatchMode() Obtain <p>Match mode</p><p>Valid values:</p><ul><li>0: Exact match</li><li>1: Prefix match</li><li>2: Suffix match</li><li>4: Any match</li><li>5: Partial match</li><li>6: Regex match</li></ul>
 * @method void setMatchMode(integer $MatchMode) Set <p>Match mode</p><p>Valid values:</p><ul><li>0: Exact match</li><li>1: Prefix match</li><li>2: Suffix match</li><li>4: Any match</li><li>5: Partial match</li><li>6: Regex match</li></ul>
 * @method string getContent() Obtain <p>Match content.</p>
 * @method void setContent(string $Content) Set <p>Match content.</p>
 * @method string getAttackType() Obtain <p>Attack type id.</p>
 * @method void setAttackType(string $AttackType) Set <p>Attack type id.</p>
 * @method string getIP() Obtain <p>Source IP or IP/IP range. Supports ipv4. Separate multiple entries with semicolons (;).</p>
 * @method void setIP(string $IP) Set <p>Source IP or IP/IP range. Supports ipv4. Separate multiple entries with semicolons (;).</p>
 */
class RuleContentRaspAllow extends AbstractModel
{
    /**
     * @var integer <p>Allowlist method</p><p>Valid values:</p><ul><li>0: Allowlist by malicious signature</li><li>1: Allowlist by request URL</li><li>2: IP/URL blocking (not supported yet)</li></ul>
     */
    public $FilterType;

    /**
     * @var integer <p>Match mode</p><p>Valid values:</p><ul><li>0: Exact match</li><li>1: Prefix match</li><li>2: Suffix match</li><li>4: Any match</li><li>5: Partial match</li><li>6: Regex match</li></ul>
     */
    public $MatchMode;

    /**
     * @var string <p>Match content.</p>
     */
    public $Content;

    /**
     * @var string <p>Attack type id.</p>
     */
    public $AttackType;

    /**
     * @var string <p>Source IP or IP/IP range. Supports ipv4. Separate multiple entries with semicolons (;).</p>
     */
    public $IP;

    /**
     * @param integer $FilterType <p>Allowlist method</p><p>Valid values:</p><ul><li>0: Allowlist by malicious signature</li><li>1: Allowlist by request URL</li><li>2: IP/URL blocking (not supported yet)</li></ul>
     * @param integer $MatchMode <p>Match mode</p><p>Valid values:</p><ul><li>0: Exact match</li><li>1: Prefix match</li><li>2: Suffix match</li><li>4: Any match</li><li>5: Partial match</li><li>6: Regex match</li></ul>
     * @param string $Content <p>Match content.</p>
     * @param string $AttackType <p>Attack type id.</p>
     * @param string $IP <p>Source IP or IP/IP range. Supports ipv4. Separate multiple entries with semicolons (;).</p>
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
        if (array_key_exists("FilterType",$param) and $param["FilterType"] !== null) {
            $this->FilterType = $param["FilterType"];
        }

        if (array_key_exists("MatchMode",$param) and $param["MatchMode"] !== null) {
            $this->MatchMode = $param["MatchMode"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("AttackType",$param) and $param["AttackType"] !== null) {
            $this->AttackType = $param["AttackType"];
        }

        if (array_key_exists("IP",$param) and $param["IP"] !== null) {
            $this->IP = $param["IP"];
        }
    }
}
