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
 * Container image sensitive file allowlist
 *
 * @method integer getRuleId() Obtain <p>Sensitive file allowlist id.</p>
 * @method void setRuleId(integer $RuleId) Set <p>Sensitive file allowlist id.</p>
 * @method string getOwnerAccountName() Obtain <p>Account name to which the allowlist belongs.</p>
 * @method void setOwnerAccountName(string $OwnerAccountName) Set <p>Account name to which the allowlist belongs.</p>
 * @method string getOwnerUin() Obtain <p>uin of the account to which the allowlist belongs.</p>
 * @method void setOwnerUin(string $OwnerUin) Set <p>uin of the account to which the allowlist belongs.</p>
 * @method integer getOwnerAppId() Obtain <p>appid of the account to which the allowlist belongs.</p>
 * @method void setOwnerAppId(integer $OwnerAppId) Set <p>appid of the account to which the allowlist belongs.</p>
 * @method integer getScope() Obtain <p>Allowlist scope.</p><p>Valid values:</p><ul><li>0: Selected images</li><li>1: All images</li></ul>
 * @method void setScope(integer $Scope) Set <p>Allowlist scope.</p><p>Valid values:</p><ul><li>0: Selected images</li><li>1: All images</li></ul>
 * @method array getImageIds() Obtain <p>id of the image on which the allowlist takes effect.</p>
 * @method void setImageIds(array $ImageIds) Set <p>id of the image on which the allowlist takes effect.</p>
 * @method string getMd5() Obtain <p>File Md5.</p>
 * @method void setMd5(string $Md5) Set <p>File Md5.</p>
 * @method string getRemark() Obtain <p>Remarks.</p>
 * @method void setRemark(string $Remark) Set <p>Remarks.</p>
 * @method integer getStatus() Obtain <p>Status.</p><p>Valid values:</p><ul><li>0: The allowlist is invalid.</li><li>1: The allowlist is valid.</li></ul>
 * @method void setStatus(integer $Status) Set <p>Status.</p><p>Valid values:</p><ul><li>0: The allowlist is invalid.</li><li>1: The allowlist is valid.</li></ul>
 * @method string getName() Obtain <p>Sensitive file allowlist name.</p>
 * @method void setName(string $Name) Set <p>Sensitive file allowlist name.</p>
 * @method string getUpdateTime() Obtain <p>Update time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Update time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 */
class ImageSensitiveFileWhitelist extends AbstractModel
{
    /**
     * @var integer <p>Sensitive file allowlist id.</p>
     */
    public $RuleId;

    /**
     * @var string <p>Account name to which the allowlist belongs.</p>
     */
    public $OwnerAccountName;

    /**
     * @var string <p>uin of the account to which the allowlist belongs.</p>
     */
    public $OwnerUin;

    /**
     * @var integer <p>appid of the account to which the allowlist belongs.</p>
     */
    public $OwnerAppId;

    /**
     * @var integer <p>Allowlist scope.</p><p>Valid values:</p><ul><li>0: Selected images</li><li>1: All images</li></ul>
     */
    public $Scope;

    /**
     * @var array <p>id of the image on which the allowlist takes effect.</p>
     */
    public $ImageIds;

    /**
     * @var string <p>File Md5.</p>
     */
    public $Md5;

    /**
     * @var string <p>Remarks.</p>
     */
    public $Remark;

    /**
     * @var integer <p>Status.</p><p>Valid values:</p><ul><li>0: The allowlist is invalid.</li><li>1: The allowlist is valid.</li></ul>
     */
    public $Status;

    /**
     * @var string <p>Sensitive file allowlist name.</p>
     */
    public $Name;

    /**
     * @var string <p>Update time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $UpdateTime;

    /**
     * @param integer $RuleId <p>Sensitive file allowlist id.</p>
     * @param string $OwnerAccountName <p>Account name to which the allowlist belongs.</p>
     * @param string $OwnerUin <p>uin of the account to which the allowlist belongs.</p>
     * @param integer $OwnerAppId <p>appid of the account to which the allowlist belongs.</p>
     * @param integer $Scope <p>Allowlist scope.</p><p>Valid values:</p><ul><li>0: Selected images</li><li>1: All images</li></ul>
     * @param array $ImageIds <p>id of the image on which the allowlist takes effect.</p>
     * @param string $Md5 <p>File Md5.</p>
     * @param string $Remark <p>Remarks.</p>
     * @param integer $Status <p>Status.</p><p>Valid values:</p><ul><li>0: The allowlist is invalid.</li><li>1: The allowlist is valid.</li></ul>
     * @param string $Name <p>Sensitive file allowlist name.</p>
     * @param string $UpdateTime <p>Update time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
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

        if (array_key_exists("OwnerAccountName",$param) and $param["OwnerAccountName"] !== null) {
            $this->OwnerAccountName = $param["OwnerAccountName"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("OwnerAppId",$param) and $param["OwnerAppId"] !== null) {
            $this->OwnerAppId = $param["OwnerAppId"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("ImageIds",$param) and $param["ImageIds"] !== null) {
            $this->ImageIds = $param["ImageIds"];
        }

        if (array_key_exists("Md5",$param) and $param["Md5"] !== null) {
            $this->Md5 = $param["Md5"];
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

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
