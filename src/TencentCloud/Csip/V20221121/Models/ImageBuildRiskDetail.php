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
 * Image build instruction risk details
 *
 * @method integer getId() Obtain <p>Image Id.</p>
 * @method void setId(integer $Id) Set <p>Image Id.</p>
 * @method integer getRuleId() Obtain <p>Build risk rule Id.</p>
 * @method void setRuleId(integer $RuleId) Set <p>Build risk rule Id.</p>
 * @method string getRuleName() Obtain <p>Rule name.</p>
 * @method void setRuleName(string $RuleName) Set <p>Rule name.</p>
 * @method string getDescription() Obtain <p>Rule description.</p>
 * @method void setDescription(string $Description) Set <p>Rule description.</p>
 * @method string getInstruction() Obtain <p>Instruction content.</p>
 * @method void setInstruction(string $Instruction) Set <p>Instruction content.</p>
 * @method integer getImageId() Obtain <p>Image ID.</p>
 * @method void setImageId(integer $ImageId) Set <p>Image ID.</p>
 * @method string getLayerId() Obtain <p>Image layer Id.</p>
 * @method void setLayerId(string $LayerId) Set <p>Image layer Id.</p>
 * @method integer getLayerIndex() Obtain <p>Image layer sequence number.</p>
 * @method void setLayerIndex(integer $LayerIndex) Set <p>Image layer sequence number.</p>
 * @method string getLevel() Obtain <p>Risk level.</p><p>Enumeration values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
 * @method void setLevel(string $Level) Set <p>Risk level.</p><p>Enumeration values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
 * @method integer getAffectedRegistryImageCount() Obtain <p>Number of affected repository images.</p>
 * @method void setAffectedRegistryImageCount(integer $AffectedRegistryImageCount) Set <p>Number of affected repository images.</p>
 * @method integer getAffectedCICDImageCount() Obtain <p>Number of affected CICD images.</p>
 * @method void setAffectedCICDImageCount(integer $AffectedCICDImageCount) Set <p>Number of affected CICD images.</p>
 * @method string getFirstFoundTime() Obtain <p>Time when the risk was first discovered.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setFirstFoundTime(string $FirstFoundTime) Set <p>Time when the risk was first discovered.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method string getLatestFoundTime() Obtain <p>Time when the risk was last discovered.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setLatestFoundTime(string $LatestFoundTime) Set <p>Time when the risk was last discovered.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method string getFixSuggestion() Obtain <p>Remediation suggestion.</p>
 * @method void setFixSuggestion(string $FixSuggestion) Set <p>Remediation suggestion.</p>
 * @method string getImageName() Obtain <p>Image name.</p>
 * @method void setImageName(string $ImageName) Set <p>Image name.</p>
 * @method string getImageTag() Obtain <p>Image Tag.</p>
 * @method void setImageTag(string $ImageTag) Set <p>Image Tag.</p>
 */
class ImageBuildRiskDetail extends AbstractModel
{
    /**
     * @var integer <p>Image Id.</p>
     */
    public $Id;

    /**
     * @var integer <p>Build risk rule Id.</p>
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
     * @var string <p>Instruction content.</p>
     */
    public $Instruction;

    /**
     * @var integer <p>Image ID.</p>
     */
    public $ImageId;

    /**
     * @var string <p>Image layer Id.</p>
     */
    public $LayerId;

    /**
     * @var integer <p>Image layer sequence number.</p>
     */
    public $LayerIndex;

    /**
     * @var string <p>Risk level.</p><p>Enumeration values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
     */
    public $Level;

    /**
     * @var integer <p>Number of affected repository images.</p>
     */
    public $AffectedRegistryImageCount;

    /**
     * @var integer <p>Number of affected CICD images.</p>
     */
    public $AffectedCICDImageCount;

    /**
     * @var string <p>Time when the risk was first discovered.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $FirstFoundTime;

    /**
     * @var string <p>Time when the risk was last discovered.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $LatestFoundTime;

    /**
     * @var string <p>Remediation suggestion.</p>
     */
    public $FixSuggestion;

    /**
     * @var string <p>Image name.</p>
     */
    public $ImageName;

    /**
     * @var string <p>Image Tag.</p>
     */
    public $ImageTag;

    /**
     * @param integer $Id <p>Image Id.</p>
     * @param integer $RuleId <p>Build risk rule Id.</p>
     * @param string $RuleName <p>Rule name.</p>
     * @param string $Description <p>Rule description.</p>
     * @param string $Instruction <p>Instruction content.</p>
     * @param integer $ImageId <p>Image ID.</p>
     * @param string $LayerId <p>Image layer Id.</p>
     * @param integer $LayerIndex <p>Image layer sequence number.</p>
     * @param string $Level <p>Risk level.</p><p>Enumeration values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
     * @param integer $AffectedRegistryImageCount <p>Number of affected repository images.</p>
     * @param integer $AffectedCICDImageCount <p>Number of affected CICD images.</p>
     * @param string $FirstFoundTime <p>Time when the risk was first discovered.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     * @param string $LatestFoundTime <p>Time when the risk was last discovered.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     * @param string $FixSuggestion <p>Remediation suggestion.</p>
     * @param string $ImageName <p>Image name.</p>
     * @param string $ImageTag <p>Image Tag.</p>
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

        if (array_key_exists("LayerId",$param) and $param["LayerId"] !== null) {
            $this->LayerId = $param["LayerId"];
        }

        if (array_key_exists("LayerIndex",$param) and $param["LayerIndex"] !== null) {
            $this->LayerIndex = $param["LayerIndex"];
        }

        if (array_key_exists("Level",$param) and $param["Level"] !== null) {
            $this->Level = $param["Level"];
        }

        if (array_key_exists("AffectedRegistryImageCount",$param) and $param["AffectedRegistryImageCount"] !== null) {
            $this->AffectedRegistryImageCount = $param["AffectedRegistryImageCount"];
        }

        if (array_key_exists("AffectedCICDImageCount",$param) and $param["AffectedCICDImageCount"] !== null) {
            $this->AffectedCICDImageCount = $param["AffectedCICDImageCount"];
        }

        if (array_key_exists("FirstFoundTime",$param) and $param["FirstFoundTime"] !== null) {
            $this->FirstFoundTime = $param["FirstFoundTime"];
        }

        if (array_key_exists("LatestFoundTime",$param) and $param["LatestFoundTime"] !== null) {
            $this->LatestFoundTime = $param["LatestFoundTime"];
        }

        if (array_key_exists("FixSuggestion",$param) and $param["FixSuggestion"] !== null) {
            $this->FixSuggestion = $param["FixSuggestion"];
        }

        if (array_key_exists("ImageName",$param) and $param["ImageName"] !== null) {
            $this->ImageName = $param["ImageName"];
        }

        if (array_key_exists("ImageTag",$param) and $param["ImageTag"] !== null) {
            $this->ImageTag = $param["ImageTag"];
        }
    }
}
