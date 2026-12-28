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
 * CreateLocalImageVulWhitelist request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method array getPocId() Obtain <p>Vulnerability id.</p>
 * @method void setPocId(array $PocId) Set <p>Vulnerability id.</p>
 * @method array getImageIds() Obtain <p>Effective image id.</p>
 * @method void setImageIds(array $ImageIds) Set <p>Effective image id.</p>
 * @method integer getScope() Obtain <p>Allowlist effective scope.</p><p>Valid values:</p><ul><li>0: Custom images</li><li>1: All images</li></ul>
 * @method void setScope(integer $Scope) Set <p>Allowlist effective scope.</p><p>Valid values:</p><ul><li>0: Custom images</li><li>1: All images</li></ul>
 * @method integer getStatus() Obtain <p>Effective status.</p><p>Valid values:</p><ul><li>0: Ineffective</li><li>1: Effective</li></ul>
 * @method void setStatus(integer $Status) Set <p>Effective status.</p><p>Valid values:</p><ul><li>0: Ineffective</li><li>1: Effective</li></ul>
 * @method string getRemark() Obtain <p>Remarks.</p>
 * @method void setRemark(string $Remark) Set <p>Remarks.</p>
 */
class CreateLocalImageVulWhitelistRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var array <p>Vulnerability id.</p>
     */
    public $PocId;

    /**
     * @var array <p>Effective image id.</p>
     */
    public $ImageIds;

    /**
     * @var integer <p>Allowlist effective scope.</p><p>Valid values:</p><ul><li>0: Custom images</li><li>1: All images</li></ul>
     */
    public $Scope;

    /**
     * @var integer <p>Effective status.</p><p>Valid values:</p><ul><li>0: Ineffective</li><li>1: Effective</li></ul>
     */
    public $Status;

    /**
     * @var string <p>Remarks.</p>
     */
    public $Remark;

    /**
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param array $PocId <p>Vulnerability id.</p>
     * @param array $ImageIds <p>Effective image id.</p>
     * @param integer $Scope <p>Allowlist effective scope.</p><p>Valid values:</p><ul><li>0: Custom images</li><li>1: All images</li></ul>
     * @param integer $Status <p>Effective status.</p><p>Valid values:</p><ul><li>0: Ineffective</li><li>1: Effective</li></ul>
     * @param string $Remark <p>Remarks.</p>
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

        if (array_key_exists("PocId",$param) and $param["PocId"] !== null) {
            $this->PocId = $param["PocId"];
        }

        if (array_key_exists("ImageIds",$param) and $param["ImageIds"] !== null) {
            $this->ImageIds = $param["ImageIds"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }
    }
}
