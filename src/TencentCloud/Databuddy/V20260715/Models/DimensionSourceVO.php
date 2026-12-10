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
 * Dimension source binding. A dimension can be associated with multiple table/logical view fields, and each binding describes the field information under that source. Both physical tables and logical views support multiple sources and can be mixed. Multiple sources must be under the same catalog, and the data source and catalog source are uniformly taken from the corresponding fields of the top-level DimensionVO.
 *
 * @method string getId() Obtain Binding record ID.
 * @method void setId(string $Id) Set Binding record ID.
 * @method integer getSourceCategory() Obtain Source type. Valid values: 0 (data table) and 1 (logical view).
 * @method void setSourceCategory(integer $SourceCategory) Set Source type. Valid values: 0 (data table) and 1 (logical view).
 * @method SourceVO getSource() Obtain Source table information (has a value when SourceCategory=0), including database name/table name/catalog.
 * @method void setSource(SourceVO $Source) Set Source table information (has a value when SourceCategory=0), including database name/table name/catalog.
 * @method string getLogicalViewId() Obtain Logical view ID (has a value when SourceCategory=1).
 * @method void setLogicalViewId(string $LogicalViewId) Set Logical view ID (has a value when SourceCategory=1).
 * @method string getLogicalViewName() Obtain Logical view name (has a value when SourceCategory=1).
 * @method void setLogicalViewName(string $LogicalViewName) Set Logical view name (has a value when SourceCategory=1).
 * @method string getColName() Obtain Dimension field name under this source (column names can vary across sources).
 * @method void setColName(string $ColName) Set Dimension field name under this source (column names can vary across sources).
 * @method string getColType() Obtain Field type under this source.
 * @method void setColType(string $ColType) Set Field type under this source.
 * @method string getColDesc() Obtain Field description under this source.
 * @method void setColDesc(string $ColDesc) Set Field description under this source.
 * @method string getExpression() Obtain Virtual field expression under this source. If not empty, the field is a virtual field. Multiple sources must be under the same catalog. For the data source/catalog source, see the corresponding fields of the top-level DimensionVO.
 * @method void setExpression(string $Expression) Set Virtual field expression under this source. If not empty, the field is a virtual field. Multiple sources must be under the same catalog. For the data source/catalog source, see the corresponding fields of the top-level DimensionVO.
 * @method boolean getPartitionCol() Obtain Indicates whether the field is a partition field under this source.
 * @method void setPartitionCol(boolean $PartitionCol) Set Indicates whether the field is a partition field under this source.
 * @method boolean getPrimaryBinding() Obtain Indicates whether it is the primary binding: the source of values for dictionary values and legacy protocol single-value fields (ColName, Source). Exactly one entry in SourceList is true.
 * @method void setPrimaryBinding(boolean $PrimaryBinding) Set Indicates whether it is the primary binding: the source of values for dictionary values and legacy protocol single-value fields (ColName, Source). Exactly one entry in SourceList is true.
 */
class DimensionSourceVO extends AbstractModel
{
    /**
     * @var string Binding record ID.
     */
    public $Id;

    /**
     * @var integer Source type. Valid values: 0 (data table) and 1 (logical view).
     */
    public $SourceCategory;

    /**
     * @var SourceVO Source table information (has a value when SourceCategory=0), including database name/table name/catalog.
     */
    public $Source;

    /**
     * @var string Logical view ID (has a value when SourceCategory=1).
     */
    public $LogicalViewId;

    /**
     * @var string Logical view name (has a value when SourceCategory=1).
     */
    public $LogicalViewName;

    /**
     * @var string Dimension field name under this source (column names can vary across sources).
     */
    public $ColName;

    /**
     * @var string Field type under this source.
     */
    public $ColType;

    /**
     * @var string Field description under this source.
     */
    public $ColDesc;

    /**
     * @var string Virtual field expression under this source. If not empty, the field is a virtual field. Multiple sources must be under the same catalog. For the data source/catalog source, see the corresponding fields of the top-level DimensionVO.
     */
    public $Expression;

    /**
     * @var boolean Indicates whether the field is a partition field under this source.
     */
    public $PartitionCol;

    /**
     * @var boolean Indicates whether it is the primary binding: the source of values for dictionary values and legacy protocol single-value fields (ColName, Source). Exactly one entry in SourceList is true.
     */
    public $PrimaryBinding;

    /**
     * @param string $Id Binding record ID.
     * @param integer $SourceCategory Source type. Valid values: 0 (data table) and 1 (logical view).
     * @param SourceVO $Source Source table information (has a value when SourceCategory=0), including database name/table name/catalog.
     * @param string $LogicalViewId Logical view ID (has a value when SourceCategory=1).
     * @param string $LogicalViewName Logical view name (has a value when SourceCategory=1).
     * @param string $ColName Dimension field name under this source (column names can vary across sources).
     * @param string $ColType Field type under this source.
     * @param string $ColDesc Field description under this source.
     * @param string $Expression Virtual field expression under this source. If not empty, the field is a virtual field. Multiple sources must be under the same catalog. For the data source/catalog source, see the corresponding fields of the top-level DimensionVO.
     * @param boolean $PartitionCol Indicates whether the field is a partition field under this source.
     * @param boolean $PrimaryBinding Indicates whether it is the primary binding: the source of values for dictionary values and legacy protocol single-value fields (ColName, Source). Exactly one entry in SourceList is true.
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

        if (array_key_exists("SourceCategory",$param) and $param["SourceCategory"] !== null) {
            $this->SourceCategory = $param["SourceCategory"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = new SourceVO();
            $this->Source->deserialize($param["Source"]);
        }

        if (array_key_exists("LogicalViewId",$param) and $param["LogicalViewId"] !== null) {
            $this->LogicalViewId = $param["LogicalViewId"];
        }

        if (array_key_exists("LogicalViewName",$param) and $param["LogicalViewName"] !== null) {
            $this->LogicalViewName = $param["LogicalViewName"];
        }

        if (array_key_exists("ColName",$param) and $param["ColName"] !== null) {
            $this->ColName = $param["ColName"];
        }

        if (array_key_exists("ColType",$param) and $param["ColType"] !== null) {
            $this->ColType = $param["ColType"];
        }

        if (array_key_exists("ColDesc",$param) and $param["ColDesc"] !== null) {
            $this->ColDesc = $param["ColDesc"];
        }

        if (array_key_exists("Expression",$param) and $param["Expression"] !== null) {
            $this->Expression = $param["Expression"];
        }

        if (array_key_exists("PartitionCol",$param) and $param["PartitionCol"] !== null) {
            $this->PartitionCol = $param["PartitionCol"];
        }

        if (array_key_exists("PrimaryBinding",$param) and $param["PrimaryBinding"] !== null) {
            $this->PrimaryBinding = $param["PrimaryBinding"];
        }
    }
}
