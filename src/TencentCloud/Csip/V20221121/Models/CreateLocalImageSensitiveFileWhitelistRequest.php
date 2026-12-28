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
 * CreateLocalImageSensitiveFileWhitelist request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method array getSecretFileAggIds() Obtain <p>Sensitive file aggregation Id.</p>
 * @method void setSecretFileAggIds(array $SecretFileAggIds) Set <p>Sensitive file aggregation Id.</p>
 * @method integer getScope() Obtain <p>Allowlist scope.</p><p>Valid values:</p><ul><li>0: Selected images</li><li>1: All images</li></ul>
 * @method void setScope(integer $Scope) Set <p>Allowlist scope.</p><p>Valid values:</p><ul><li>0: Selected images</li><li>1: All images</li></ul>
 * @method string getRemark() Obtain <p>Remarks.</p>
 * @method void setRemark(string $Remark) Set <p>Remarks.</p>
 * @method integer getStatus() Obtain <p>Status.</p><p>Valid values:</p><ul><li>0: Inactive</li><li>1: Active</li></ul>
 * @method void setStatus(integer $Status) Set <p>Status.</p><p>Valid values:</p><ul><li>0: Inactive</li><li>1: Active</li></ul>
 */
class CreateLocalImageSensitiveFileWhitelistRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var array <p>Sensitive file aggregation Id.</p>
     */
    public $SecretFileAggIds;

    /**
     * @var integer <p>Allowlist scope.</p><p>Valid values:</p><ul><li>0: Selected images</li><li>1: All images</li></ul>
     */
    public $Scope;

    /**
     * @var string <p>Remarks.</p>
     */
    public $Remark;

    /**
     * @var integer <p>Status.</p><p>Valid values:</p><ul><li>0: Inactive</li><li>1: Active</li></ul>
     */
    public $Status;

    /**
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param array $SecretFileAggIds <p>Sensitive file aggregation Id.</p>
     * @param integer $Scope <p>Allowlist scope.</p><p>Valid values:</p><ul><li>0: Selected images</li><li>1: All images</li></ul>
     * @param string $Remark <p>Remarks.</p>
     * @param integer $Status <p>Status.</p><p>Valid values:</p><ul><li>0: Inactive</li><li>1: Active</li></ul>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("SecretFileAggIds",$param) and $param["SecretFileAggIds"] !== null) {
            $this->SecretFileAggIds = $param["SecretFileAggIds"];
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
    }
}
