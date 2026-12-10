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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Field information
 *
 * @method string getColName() Obtain Field name
 * @method void setColName(string $ColName) Set Field name
 * @method integer getColAttributeType() Obtain Field attribute type. Valid values: 0-DIMENSION and 1-MEASURE.
 * @method void setColAttributeType(integer $ColAttributeType) Set Field attribute type. Valid values: 0-DIMENSION and 1-MEASURE.
 * @method string getColType() Obtain Field type
 * @method void setColType(string $ColType) Set Field type
 * @method string getColDesc() Obtain Field description
 * @method void setColDesc(string $ColDesc) Set Field description
 * @method boolean getPartitionCol() Obtain Whether it is a partition field
 * @method void setPartitionCol(boolean $PartitionCol) Set Whether it is a partition field
 * @method string getDictCodeId() Obtain Dictionary table ID
 * @method void setDictCodeId(string $DictCodeId) Set Dictionary table ID
 * @method string getDictCodeName() Obtain Chinese name of the dictionary table
 * @method void setDictCodeName(string $DictCodeName) Set Chinese name of the dictionary table
 * @method integer getTimePrecision() Obtain Time precision. Valid values: 1-YEAR, 2-MONTH, 3-DAY, 4-HOUR, 5-MINUTE, 6-SECOND, 7-MILLISECOND, 8-WEEK, 9-QUARTER, and -999-UNKNOW.
 * @method void setTimePrecision(integer $TimePrecision) Set Time precision. Valid values: 1-YEAR, 2-MONTH, 3-DAY, 4-HOUR, 5-MINUTE, 6-SECOND, 7-MILLISECOND, 8-WEEK, 9-QUARTER, and -999-UNKNOW.
 * @method string getDimensionName() Obtain Associated dimension identifier
 * @method void setDimensionName(string $DimensionName) Set Associated dimension identifier
 * @method string getDimensionLabel() Obtain Associated dimension name
 * @method void setDimensionLabel(string $DimensionLabel) Set Associated dimension name
 * @method boolean getSelected() Obtain Whether selected
 * @method void setSelected(boolean $Selected) Set Whether selected
 * @method boolean getIsExpression() Obtain Whether it is an expression field
 * @method void setIsExpression(boolean $IsExpression) Set Whether it is an expression field
 * @method string getExpression() Obtain Expression
 * @method void setExpression(string $Expression) Set Expression
 * @method string getExpressionId() Obtain Expression field ID
 * @method void setExpressionId(string $ExpressionId) Set Expression field ID
 */
class ColVO extends AbstractModel
{
    /**
     * @var string Field name
     */
    public $ColName;

    /**
     * @var integer Field attribute type. Valid values: 0-DIMENSION and 1-MEASURE.
     */
    public $ColAttributeType;

    /**
     * @var string Field type
     */
    public $ColType;

    /**
     * @var string Field description
     */
    public $ColDesc;

    /**
     * @var boolean Whether it is a partition field
     */
    public $PartitionCol;

    /**
     * @var string Dictionary table ID
     */
    public $DictCodeId;

    /**
     * @var string Chinese name of the dictionary table
     */
    public $DictCodeName;

    /**
     * @var integer Time precision. Valid values: 1-YEAR, 2-MONTH, 3-DAY, 4-HOUR, 5-MINUTE, 6-SECOND, 7-MILLISECOND, 8-WEEK, 9-QUARTER, and -999-UNKNOW.
     */
    public $TimePrecision;

    /**
     * @var string Associated dimension identifier
     */
    public $DimensionName;

    /**
     * @var string Associated dimension name
     */
    public $DimensionLabel;

    /**
     * @var boolean Whether selected
     */
    public $Selected;

    /**
     * @var boolean Whether it is an expression field
     */
    public $IsExpression;

    /**
     * @var string Expression
     */
    public $Expression;

    /**
     * @var string Expression field ID
     */
    public $ExpressionId;

    /**
     * @param string $ColName Field name
     * @param integer $ColAttributeType Field attribute type. Valid values: 0-DIMENSION and 1-MEASURE.
     * @param string $ColType Field type
     * @param string $ColDesc Field description
     * @param boolean $PartitionCol Whether it is a partition field
     * @param string $DictCodeId Dictionary table ID
     * @param string $DictCodeName Chinese name of the dictionary table
     * @param integer $TimePrecision Time precision. Valid values: 1-YEAR, 2-MONTH, 3-DAY, 4-HOUR, 5-MINUTE, 6-SECOND, 7-MILLISECOND, 8-WEEK, 9-QUARTER, and -999-UNKNOW.
     * @param string $DimensionName Associated dimension identifier
     * @param string $DimensionLabel Associated dimension name
     * @param boolean $Selected Whether selected
     * @param boolean $IsExpression Whether it is an expression field
     * @param string $Expression Expression
     * @param string $ExpressionId Expression field ID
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
        if (array_key_exists("ColName",$param) and $param["ColName"] !== null) {
            $this->ColName = $param["ColName"];
        }

        if (array_key_exists("ColAttributeType",$param) and $param["ColAttributeType"] !== null) {
            $this->ColAttributeType = $param["ColAttributeType"];
        }

        if (array_key_exists("ColType",$param) and $param["ColType"] !== null) {
            $this->ColType = $param["ColType"];
        }

        if (array_key_exists("ColDesc",$param) and $param["ColDesc"] !== null) {
            $this->ColDesc = $param["ColDesc"];
        }

        if (array_key_exists("PartitionCol",$param) and $param["PartitionCol"] !== null) {
            $this->PartitionCol = $param["PartitionCol"];
        }

        if (array_key_exists("DictCodeId",$param) and $param["DictCodeId"] !== null) {
            $this->DictCodeId = $param["DictCodeId"];
        }

        if (array_key_exists("DictCodeName",$param) and $param["DictCodeName"] !== null) {
            $this->DictCodeName = $param["DictCodeName"];
        }

        if (array_key_exists("TimePrecision",$param) and $param["TimePrecision"] !== null) {
            $this->TimePrecision = $param["TimePrecision"];
        }

        if (array_key_exists("DimensionName",$param) and $param["DimensionName"] !== null) {
            $this->DimensionName = $param["DimensionName"];
        }

        if (array_key_exists("DimensionLabel",$param) and $param["DimensionLabel"] !== null) {
            $this->DimensionLabel = $param["DimensionLabel"];
        }

        if (array_key_exists("Selected",$param) and $param["Selected"] !== null) {
            $this->Selected = $param["Selected"];
        }

        if (array_key_exists("IsExpression",$param) and $param["IsExpression"] !== null) {
            $this->IsExpression = $param["IsExpression"];
        }

        if (array_key_exists("Expression",$param) and $param["Expression"] !== null) {
            $this->Expression = $param["Expression"];
        }

        if (array_key_exists("ExpressionId",$param) and $param["ExpressionId"] !== null) {
            $this->ExpressionId = $param["ExpressionId"];
        }
    }
}
