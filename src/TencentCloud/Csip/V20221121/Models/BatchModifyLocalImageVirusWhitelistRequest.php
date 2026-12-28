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
 * BatchModifyLocalImageVirusWhitelist request structure.
 *
 * @method array getRuleId() Obtain <p>Trojan allowlist id.</p>
 * @method void setRuleId(array $RuleId) Set <p>Trojan allowlist id.</p>
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method integer getStatus() Obtain <p>Whether to enable.</p><p>Valid values:</p><ul><li>0: Disabled</li><li>1: Enabled</li></ul>
 * @method void setStatus(integer $Status) Set <p>Whether to enable.</p><p>Valid values:</p><ul><li>0: Disabled</li><li>1: Enabled</li></ul>
 */
class BatchModifyLocalImageVirusWhitelistRequest extends AbstractModel
{
    /**
     * @var array <p>Trojan allowlist id.</p>
     */
    public $RuleId;

    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var integer <p>Whether to enable.</p><p>Valid values:</p><ul><li>0: Disabled</li><li>1: Enabled</li></ul>
     */
    public $Status;

    /**
     * @param array $RuleId <p>Trojan allowlist id.</p>
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param integer $Status <p>Whether to enable.</p><p>Valid values:</p><ul><li>0: Disabled</li><li>1: Enabled</li></ul>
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
        if (array_key_exists("RuleId",$param) and $param["RuleId"] !== null) {
            $this->RuleId = $param["RuleId"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
