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
namespace TencentCloud\Live\V20180801\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Subtitle hotword template.
 *
 * @method integer getTemplateId() Obtain <p>Template ID. This parameter is not required when calling CreateHotWordsTemplate.<br>This parameter is required when calling ModifyHotWordsTemplate.</p>
 * @method void setTemplateId(integer $TemplateId) Set <p>Template ID. This parameter is not required when calling CreateHotWordsTemplate.<br>This parameter is required when calling ModifyHotWordsTemplate.</p>
 * @method string getName() Obtain <p>Template name. This parameter is required when calling CreateHotWordsTemplate.</p>
 * @method void setName(string $Name) Set <p>Template name. This parameter is required when calling CreateHotWordsTemplate.</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method string getWordList() Obtain <p>Hot words and weights, separated by commas.</p>
 * @method void setWordList(string $WordList) Set <p>Hot words and weights, separated by commas.</p>
 * @method string getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p>
 * @method string getUpdateTime() Obtain <p>Update time.</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Update time.</p>
 * @method string getType() Obtain <p>Lexicon type. hotword: hot words; term: terminology lexicon.</p>
 * @method void setType(string $Type) Set <p>Lexicon type. hotword: hot words; term: terminology lexicon.</p>
 * @method string getTermBase() Obtain <p>Terminology library id. This parameter is valid only when type is term.</p>
 * @method void setTermBase(string $TermBase) Set <p>Terminology library id. This parameter is valid only when type is term.</p>
 * @method string getSource() Obtain <p>Valid for terminology. Source language.</p>
 * @method void setSource(string $Source) Set <p>Valid for terminology. Source language.</p>
 * @method string getTarget() Obtain <p>Valid for terminology. Target language.</p>
 * @method void setTarget(string $Target) Set <p>Valid for terminology. Target language.</p>
 * @method boolean getReversible() Obtain <p>Valid for terminology. Indicates whether it is bidirectional.</p>
 * @method void setReversible(boolean $Reversible) Set <p>Valid for terminology. Indicates whether it is bidirectional.</p>
 * @method array getTermPhrase() Obtain <p>Valid for terminology. Term pair.</p>
 * @method void setTermPhrase(array $TermPhrase) Set <p>Valid for terminology. Term pair.</p>
 */
class HotWordsTemplate extends AbstractModel
{
    /**
     * @var integer <p>Template ID. This parameter is not required when calling CreateHotWordsTemplate.<br>This parameter is required when calling ModifyHotWordsTemplate.</p>
     */
    public $TemplateId;

    /**
     * @var string <p>Template name. This parameter is required when calling CreateHotWordsTemplate.</p>
     */
    public $Name;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var string <p>Hot words and weights, separated by commas.</p>
     */
    public $WordList;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Update time.</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>Lexicon type. hotword: hot words; term: terminology lexicon.</p>
     */
    public $Type;

    /**
     * @var string <p>Terminology library id. This parameter is valid only when type is term.</p>
     */
    public $TermBase;

    /**
     * @var string <p>Valid for terminology. Source language.</p>
     */
    public $Source;

    /**
     * @var string <p>Valid for terminology. Target language.</p>
     */
    public $Target;

    /**
     * @var boolean <p>Valid for terminology. Indicates whether it is bidirectional.</p>
     */
    public $Reversible;

    /**
     * @var array <p>Valid for terminology. Term pair.</p>
     */
    public $TermPhrase;

    /**
     * @param integer $TemplateId <p>Template ID. This parameter is not required when calling CreateHotWordsTemplate.<br>This parameter is required when calling ModifyHotWordsTemplate.</p>
     * @param string $Name <p>Template name. This parameter is required when calling CreateHotWordsTemplate.</p>
     * @param string $Description <p>Description.</p>
     * @param string $WordList <p>Hot words and weights, separated by commas.</p>
     * @param string $CreateTime <p>Creation time.</p>
     * @param string $UpdateTime <p>Update time.</p>
     * @param string $Type <p>Lexicon type. hotword: hot words; term: terminology lexicon.</p>
     * @param string $TermBase <p>Terminology library id. This parameter is valid only when type is term.</p>
     * @param string $Source <p>Valid for terminology. Source language.</p>
     * @param string $Target <p>Valid for terminology. Target language.</p>
     * @param boolean $Reversible <p>Valid for terminology. Indicates whether it is bidirectional.</p>
     * @param array $TermPhrase <p>Valid for terminology. Term pair.</p>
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
        if (array_key_exists("TemplateId",$param) and $param["TemplateId"] !== null) {
            $this->TemplateId = $param["TemplateId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("WordList",$param) and $param["WordList"] !== null) {
            $this->WordList = $param["WordList"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("TermBase",$param) and $param["TermBase"] !== null) {
            $this->TermBase = $param["TermBase"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("Target",$param) and $param["Target"] !== null) {
            $this->Target = $param["Target"];
        }

        if (array_key_exists("Reversible",$param) and $param["Reversible"] !== null) {
            $this->Reversible = $param["Reversible"];
        }

        if (array_key_exists("TermPhrase",$param) and $param["TermPhrase"] !== null) {
            $this->TermPhrase = [];
            foreach ($param["TermPhrase"] as $key => $value){
                $obj = new TermPhrase();
                $obj->deserialize($value);
                array_push($this->TermPhrase, $obj);
            }
        }
    }
}
