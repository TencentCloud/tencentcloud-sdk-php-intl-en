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
 * Cloud resource detection rule threshold form
 *
 * @method string getKey() Obtain <p>Parameter name</p>
 * @method void setKey(string $Key) Set <p>Parameter name</p>
 * @method string getType() Obtain <p>Value type</p>
 * @method void setType(string $Type) Set <p>Value type</p>
 * @method string getInputType() Obtain <p>Control type</p>
 * @method void setInputType(string $InputType) Set <p>Control type</p>
 * @method string getLabel() Obtain <p>Threshold name</p>
 * @method void setLabel(string $Label) Set <p>Threshold name</p>
 * @method string getDescription() Obtain <p>Threshold description</p>
 * @method void setDescription(string $Description) Set <p>Threshold description</p>
 * @method string getDefaultValue() Obtain <p>Default value</p>
 * @method void setDefaultValue(string $DefaultValue) Set <p>Default value</p>
 * @method array getSelectOption() Obtain <p>Optional</p>
 * @method void setSelectOption(array $SelectOption) Set <p>Optional</p>
 * @method string getRule() Obtain <p>Format validator name</p>
 * @method void setRule(string $Rule) Set <p>Format validator name</p>
 * @method integer getMin() Obtain <p>Minimum value</p>
 * @method void setMin(integer $Min) Set <p>Minimum value</p>
 * @method integer getMax() Obtain <p>Maximum value</p>
 * @method void setMax(integer $Max) Set <p>Maximum value</p>
 * @method integer getMinItems() Obtain <p>Minimum number of elements</p>
 * @method void setMinItems(integer $MinItems) Set <p>Minimum number of elements</p>
 * @method integer getMaxItems() Obtain <p>Maximum number of elements</p>
 * @method void setMaxItems(integer $MaxItems) Set <p>Maximum number of elements</p>
 */
class RiskRuleParamField extends AbstractModel
{
    /**
     * @var string <p>Parameter name</p>
     */
    public $Key;

    /**
     * @var string <p>Value type</p>
     */
    public $Type;

    /**
     * @var string <p>Control type</p>
     */
    public $InputType;

    /**
     * @var string <p>Threshold name</p>
     */
    public $Label;

    /**
     * @var string <p>Threshold description</p>
     */
    public $Description;

    /**
     * @var string <p>Default value</p>
     */
    public $DefaultValue;

    /**
     * @var array <p>Optional</p>
     */
    public $SelectOption;

    /**
     * @var string <p>Format validator name</p>
     */
    public $Rule;

    /**
     * @var integer <p>Minimum value</p>
     */
    public $Min;

    /**
     * @var integer <p>Maximum value</p>
     */
    public $Max;

    /**
     * @var integer <p>Minimum number of elements</p>
     */
    public $MinItems;

    /**
     * @var integer <p>Maximum number of elements</p>
     */
    public $MaxItems;

    /**
     * @param string $Key <p>Parameter name</p>
     * @param string $Type <p>Value type</p>
     * @param string $InputType <p>Control type</p>
     * @param string $Label <p>Threshold name</p>
     * @param string $Description <p>Threshold description</p>
     * @param string $DefaultValue <p>Default value</p>
     * @param array $SelectOption <p>Optional</p>
     * @param string $Rule <p>Format validator name</p>
     * @param integer $Min <p>Minimum value</p>
     * @param integer $Max <p>Maximum value</p>
     * @param integer $MinItems <p>Minimum number of elements</p>
     * @param integer $MaxItems <p>Maximum number of elements</p>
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("InputType",$param) and $param["InputType"] !== null) {
            $this->InputType = $param["InputType"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("DefaultValue",$param) and $param["DefaultValue"] !== null) {
            $this->DefaultValue = $param["DefaultValue"];
        }

        if (array_key_exists("SelectOption",$param) and $param["SelectOption"] !== null) {
            $this->SelectOption = [];
            foreach ($param["SelectOption"] as $key => $value){
                $obj = new RiskRuleParamOption();
                $obj->deserialize($value);
                array_push($this->SelectOption, $obj);
            }
        }

        if (array_key_exists("Rule",$param) and $param["Rule"] !== null) {
            $this->Rule = $param["Rule"];
        }

        if (array_key_exists("Min",$param) and $param["Min"] !== null) {
            $this->Min = $param["Min"];
        }

        if (array_key_exists("Max",$param) and $param["Max"] !== null) {
            $this->Max = $param["Max"];
        }

        if (array_key_exists("MinItems",$param) and $param["MinItems"] !== null) {
            $this->MinItems = $param["MinItems"];
        }

        if (array_key_exists("MaxItems",$param) and $param["MaxItems"] !== null) {
            $this->MaxItems = $param["MaxItems"];
        }
    }
}
