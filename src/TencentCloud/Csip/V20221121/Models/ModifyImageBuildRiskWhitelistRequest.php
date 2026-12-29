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
 * ModifyImageBuildRiskWhitelist request structure.
 *
 * @method integer getRuleId() Obtain <p>Trojan allowlist id.</p>
 * @method void setRuleId(integer $RuleId) Set <p>Trojan allowlist id.</p>
 * @method array getMemberId() Obtain <p>Member id of the group account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the group account.</p>
 * @method integer getScope() Obtain <p>Effective scope of the allowlist.</p>
 * @method void setScope(integer $Scope) Set <p>Effective scope of the allowlist.</p>
 * @method string getRemark() Obtain <p>Remarks.</p>
 * @method void setRemark(string $Remark) Set <p>Remarks.</p>
 * @method integer getStatus() Obtain <p>Whether to enable.</p><p>Valid values:</p><ul><li>0: Disable</li><li>1: Enable</li></ul>
 * @method void setStatus(integer $Status) Set <p>Whether to enable.</p><p>Valid values:</p><ul><li>0: Disable</li><li>1: Enable</li></ul>
 * @method string getName() Obtain <p>Allowlist name.</p>
 * @method void setName(string $Name) Set <p>Allowlist name.</p>
 */
class ModifyImageBuildRiskWhitelistRequest extends AbstractModel
{
    /**
     * @var integer <p>Trojan allowlist id.</p>
     */
    public $RuleId;

    /**
     * @var array <p>Member id of the group account.</p>
     */
    public $MemberId;

    /**
     * @var integer <p>Effective scope of the allowlist.</p>
     */
    public $Scope;

    /**
     * @var string <p>Remarks.</p>
     */
    public $Remark;

    /**
     * @var integer <p>Whether to enable.</p><p>Valid values:</p><ul><li>0: Disable</li><li>1: Enable</li></ul>
     */
    public $Status;

    /**
     * @var string <p>Allowlist name.</p>
     */
    public $Name;

    /**
     * @param integer $RuleId <p>Trojan allowlist id.</p>
     * @param array $MemberId <p>Member id of the group account.</p>
     * @param integer $Scope <p>Effective scope of the allowlist.</p>
     * @param string $Remark <p>Remarks.</p>
     * @param integer $Status <p>Whether to enable.</p><p>Valid values:</p><ul><li>0: Disable</li><li>1: Enable</li></ul>
     * @param string $Name <p>Allowlist name.</p>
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

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }
    }
}
