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
 * Sensitive file hit details of the image.
 *
 * @method integer getStartLine() Obtain <p>Line number where the risk starts.</p>
 * @method void setStartLine(integer $StartLine) Set <p>Line number where the risk starts.</p>
 * @method integer getEndLine() Obtain <p>Line number where the risk ends.</p>
 * @method void setEndLine(integer $EndLine) Set <p>Line number where the risk ends.</p>
 * @method string getMatchData() Obtain <p>Desensitized risk information.</p>
 * @method void setMatchData(string $MatchData) Set <p>Desensitized risk information.</p>
 * @method string getRuleId() Obtain <p>id of the hit rule.</p>
 * @method void setRuleId(string $RuleId) Set <p>id of the hit rule.</p>
 * @method string getRuleName() Obtain <p>Name of the hit rule.</p>
 * @method void setRuleName(string $RuleName) Set <p>Name of the hit rule.</p>
 * @method string getCategory() Obtain <p>Category of the hit rule.</p>
 * @method void setCategory(string $Category) Set <p>Category of the hit rule.</p>
 * @method string getDescription() Obtain <p>Rule description.</p>
 * @method void setDescription(string $Description) Set <p>Rule description.</p>
 * @method string getFixSuggestion() Obtain <p>Risk remediation suggestion.</p>
 * @method void setFixSuggestion(string $FixSuggestion) Set <p>Risk remediation suggestion.</p>
 * @method string getLevel() Obtain <p>Risk level.</p><p>Valid values:</p><ul><li>LOW: low risk</li><li>MEDIUM: medium risk</li><li>HIGH: high risk</li><li>CRITICAL: critical risk</li></ul>
 * @method void setLevel(string $Level) Set <p>Risk level.</p><p>Valid values:</p><ul><li>LOW: low risk</li><li>MEDIUM: medium risk</li><li>HIGH: high risk</li><li>CRITICAL: critical risk</li></ul>
 */
class ImageSensitiveFileMatchDetail extends AbstractModel
{
    /**
     * @var integer <p>Line number where the risk starts.</p>
     */
    public $StartLine;

    /**
     * @var integer <p>Line number where the risk ends.</p>
     */
    public $EndLine;

    /**
     * @var string <p>Desensitized risk information.</p>
     */
    public $MatchData;

    /**
     * @var string <p>id of the hit rule.</p>
     */
    public $RuleId;

    /**
     * @var string <p>Name of the hit rule.</p>
     */
    public $RuleName;

    /**
     * @var string <p>Category of the hit rule.</p>
     */
    public $Category;

    /**
     * @var string <p>Rule description.</p>
     */
    public $Description;

    /**
     * @var string <p>Risk remediation suggestion.</p>
     */
    public $FixSuggestion;

    /**
     * @var string <p>Risk level.</p><p>Valid values:</p><ul><li>LOW: low risk</li><li>MEDIUM: medium risk</li><li>HIGH: high risk</li><li>CRITICAL: critical risk</li></ul>
     */
    public $Level;

    /**
     * @param integer $StartLine <p>Line number where the risk starts.</p>
     * @param integer $EndLine <p>Line number where the risk ends.</p>
     * @param string $MatchData <p>Desensitized risk information.</p>
     * @param string $RuleId <p>id of the hit rule.</p>
     * @param string $RuleName <p>Name of the hit rule.</p>
     * @param string $Category <p>Category of the hit rule.</p>
     * @param string $Description <p>Rule description.</p>
     * @param string $FixSuggestion <p>Risk remediation suggestion.</p>
     * @param string $Level <p>Risk level.</p><p>Valid values:</p><ul><li>LOW: low risk</li><li>MEDIUM: medium risk</li><li>HIGH: high risk</li><li>CRITICAL: critical risk</li></ul>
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
        if (array_key_exists("StartLine",$param) and $param["StartLine"] !== null) {
            $this->StartLine = $param["StartLine"];
        }

        if (array_key_exists("EndLine",$param) and $param["EndLine"] !== null) {
            $this->EndLine = $param["EndLine"];
        }

        if (array_key_exists("MatchData",$param) and $param["MatchData"] !== null) {
            $this->MatchData = $param["MatchData"];
        }

        if (array_key_exists("RuleId",$param) and $param["RuleId"] !== null) {
            $this->RuleId = $param["RuleId"];
        }

        if (array_key_exists("RuleName",$param) and $param["RuleName"] !== null) {
            $this->RuleName = $param["RuleName"];
        }

        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("FixSuggestion",$param) and $param["FixSuggestion"] !== null) {
            $this->FixSuggestion = $param["FixSuggestion"];
        }

        if (array_key_exists("Level",$param) and $param["Level"] !== null) {
            $this->Level = $param["Level"];
        }
    }
}
