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
 * Local image build command risk.
 *
 * @method integer getId() Obtain <p>Image Id.</p>
 * @method void setId(integer $Id) Set <p>Image Id.</p>
 * @method integer getRuleId() Obtain <p>Rule ID.</p>
 * @method void setRuleId(integer $RuleId) Set <p>Rule ID.</p>
 * @method string getRuleName() Obtain <p>Rule name.</p>
 * @method void setRuleName(string $RuleName) Set <p>Rule name.</p>
 * @method string getDescription() Obtain <p>Rule description.</p>
 * @method void setDescription(string $Description) Set <p>Rule description.</p>
 * @method string getInstruction() Obtain <p>Command content.</p>
 * @method void setInstruction(string $Instruction) Set <p>Command content.</p>
 * @method integer getImageId() Obtain <p>Image ID.</p>
 * @method void setImageId(integer $ImageId) Set <p>Image ID.</p>
 * @method string getLevel() Obtain <p>Risk level.</p><p>Enumeration values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
 * @method void setLevel(string $Level) Set <p>Risk level.</p><p>Enumeration values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
 * @method integer getAffectedLocalImageCount() Obtain <p>Number of affected local images.</p>
 * @method void setAffectedLocalImageCount(integer $AffectedLocalImageCount) Set <p>Number of affected local images.</p>
 * @method string getFirstFoundTime() Obtain <p>Time when the risk is first detected.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setFirstFoundTime(string $FirstFoundTime) Set <p>Time when the risk is first detected.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method string getLatestFoundTime() Obtain <p>Time when the risk is last detected.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setLatestFoundTime(string $LatestFoundTime) Set <p>Time when the risk is last detected.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method string getOwnerAccountName() Obtain <p>Account name.</p>
 * @method void setOwnerAccountName(string $OwnerAccountName) Set <p>Account name.</p>
 * @method integer getOwnerAppId() Obtain <p>appid of the account.</p>
 * @method void setOwnerAppId(integer $OwnerAppId) Set <p>appid of the account.</p>
 * @method string getOwnerUin() Obtain <p>uin of the account.</p>
 * @method void setOwnerUin(string $OwnerUin) Set <p>uin of the account.</p>
 */
class LocalImageBuildRisk extends AbstractModel
{
    /**
     * @var integer <p>Image Id.</p>
     */
    public $Id;

    /**
     * @var integer <p>Rule ID.</p>
     */
    public $RuleId;

    /**
     * @var string <p>Rule name.</p>
     */
    public $RuleName;

    /**
     * @var string <p>Rule description.</p>
     */
    public $Description;

    /**
     * @var string <p>Command content.</p>
     */
    public $Instruction;

    /**
     * @var integer <p>Image ID.</p>
     */
    public $ImageId;

    /**
     * @var string <p>Risk level.</p><p>Enumeration values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
     */
    public $Level;

    /**
     * @var integer <p>Number of affected local images.</p>
     */
    public $AffectedLocalImageCount;

    /**
     * @var string <p>Time when the risk is first detected.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $FirstFoundTime;

    /**
     * @var string <p>Time when the risk is last detected.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $LatestFoundTime;

    /**
     * @var string <p>Account name.</p>
     */
    public $OwnerAccountName;

    /**
     * @var integer <p>appid of the account.</p>
     */
    public $OwnerAppId;

    /**
     * @var string <p>uin of the account.</p>
     */
    public $OwnerUin;

    /**
     * @param integer $Id <p>Image Id.</p>
     * @param integer $RuleId <p>Rule ID.</p>
     * @param string $RuleName <p>Rule name.</p>
     * @param string $Description <p>Rule description.</p>
     * @param string $Instruction <p>Command content.</p>
     * @param integer $ImageId <p>Image ID.</p>
     * @param string $Level <p>Risk level.</p><p>Enumeration values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
     * @param integer $AffectedLocalImageCount <p>Number of affected local images.</p>
     * @param string $FirstFoundTime <p>Time when the risk is first detected.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     * @param string $LatestFoundTime <p>Time when the risk is last detected.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     * @param string $OwnerAccountName <p>Account name.</p>
     * @param integer $OwnerAppId <p>appid of the account.</p>
     * @param string $OwnerUin <p>uin of the account.</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("RuleId",$param) and $param["RuleId"] !== null) {
            $this->RuleId = $param["RuleId"];
        }

        if (array_key_exists("RuleName",$param) and $param["RuleName"] !== null) {
            $this->RuleName = $param["RuleName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Instruction",$param) and $param["Instruction"] !== null) {
            $this->Instruction = $param["Instruction"];
        }

        if (array_key_exists("ImageId",$param) and $param["ImageId"] !== null) {
            $this->ImageId = $param["ImageId"];
        }

        if (array_key_exists("Level",$param) and $param["Level"] !== null) {
            $this->Level = $param["Level"];
        }

        if (array_key_exists("AffectedLocalImageCount",$param) and $param["AffectedLocalImageCount"] !== null) {
            $this->AffectedLocalImageCount = $param["AffectedLocalImageCount"];
        }

        if (array_key_exists("FirstFoundTime",$param) and $param["FirstFoundTime"] !== null) {
            $this->FirstFoundTime = $param["FirstFoundTime"];
        }

        if (array_key_exists("LatestFoundTime",$param) and $param["LatestFoundTime"] !== null) {
            $this->LatestFoundTime = $param["LatestFoundTime"];
        }

        if (array_key_exists("OwnerAccountName",$param) and $param["OwnerAccountName"] !== null) {
            $this->OwnerAccountName = $param["OwnerAccountName"];
        }

        if (array_key_exists("OwnerAppId",$param) and $param["OwnerAppId"] !== null) {
            $this->OwnerAppId = $param["OwnerAppId"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }
    }
}
