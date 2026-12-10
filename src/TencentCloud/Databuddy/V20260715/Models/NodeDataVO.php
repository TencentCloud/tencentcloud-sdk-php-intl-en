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
 * Node data
 *
 * @method string getDatasourceId() Obtain Data source ID
 * @method void setDatasourceId(string $DatasourceId) Set Data source ID
 * @method string getDatasourceName() Obtain Data source name
 * @method void setDatasourceName(string $DatasourceName) Set Data source name
 * @method string getCatalogName() Obtain Data directory name
 * @method void setCatalogName(string $CatalogName) Set Data directory name
 * @method string getDatabaseId() Obtain Library ID.
 * @method void setDatabaseId(string $DatabaseId) Set Library ID.
 * @method string getDatabaseName() Obtain Library name
 * @method void setDatabaseName(string $DatabaseName) Set Library name
 * @method string getTableId() Obtain Table ID
 * @method void setTableId(string $TableId) Set Table ID
 * @method string getTableName() Obtain Table name
 * @method void setTableName(string $TableName) Set Table name
 * @method string getTableNameCn() Obtain Table Chinese name
 * @method void setTableNameCn(string $TableNameCn) Set Table Chinese name
 * @method string getTableDesc() Obtain Table description
 * @method void setTableDesc(string $TableDesc) Set Table description
 * @method string getTableType() Obtain Table type
 * @method void setTableType(string $TableType) Set Table type
 * @method boolean getMainNode() Obtain Whether it is the primary table
 * @method void setMainNode(boolean $MainNode) Set Whether it is the primary table
 * @method array getColList() Obtain Field list
 * @method void setColList(array $ColList) Set Field list
 * @method array getExpressionList() Obtain Expression list
 * @method void setExpressionList(array $ExpressionList) Set Expression list
 * @method integer getAccessType() Obtain Access type: 0-PLATFORM
 * @method void setAccessType(integer $AccessType) Set Access type: 0-PLATFORM
 * @method integer getSourceCategory() Obtain Source type: 0-Data table 1-Logical view
 * @method void setSourceCategory(integer $SourceCategory) Set Source type: 0-Data table 1-Logical view
 * @method string getLogicalViewId() Obtain Logical view ID
 * @method void setLogicalViewId(string $LogicalViewId) Set Logical view ID
 */
class NodeDataVO extends AbstractModel
{
    /**
     * @var string Data source ID
     */
    public $DatasourceId;

    /**
     * @var string Data source name
     */
    public $DatasourceName;

    /**
     * @var string Data directory name
     */
    public $CatalogName;

    /**
     * @var string Library ID.
     */
    public $DatabaseId;

    /**
     * @var string Library name
     */
    public $DatabaseName;

    /**
     * @var string Table ID
     */
    public $TableId;

    /**
     * @var string Table name
     */
    public $TableName;

    /**
     * @var string Table Chinese name
     */
    public $TableNameCn;

    /**
     * @var string Table description
     */
    public $TableDesc;

    /**
     * @var string Table type
     */
    public $TableType;

    /**
     * @var boolean Whether it is the primary table
     */
    public $MainNode;

    /**
     * @var array Field list
     */
    public $ColList;

    /**
     * @var array Expression list
     */
    public $ExpressionList;

    /**
     * @var integer Access type: 0-PLATFORM
     */
    public $AccessType;

    /**
     * @var integer Source type: 0-Data table 1-Logical view
     */
    public $SourceCategory;

    /**
     * @var string Logical view ID
     */
    public $LogicalViewId;

    /**
     * @param string $DatasourceId Data source ID
     * @param string $DatasourceName Data source name
     * @param string $CatalogName Data directory name
     * @param string $DatabaseId Library ID.
     * @param string $DatabaseName Library name
     * @param string $TableId Table ID
     * @param string $TableName Table name
     * @param string $TableNameCn Table Chinese name
     * @param string $TableDesc Table description
     * @param string $TableType Table type
     * @param boolean $MainNode Whether it is the primary table
     * @param array $ColList Field list
     * @param array $ExpressionList Expression list
     * @param integer $AccessType Access type: 0-PLATFORM
     * @param integer $SourceCategory Source type: 0-Data table 1-Logical view
     * @param string $LogicalViewId Logical view ID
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
        if (array_key_exists("DatasourceId",$param) and $param["DatasourceId"] !== null) {
            $this->DatasourceId = $param["DatasourceId"];
        }

        if (array_key_exists("DatasourceName",$param) and $param["DatasourceName"] !== null) {
            $this->DatasourceName = $param["DatasourceName"];
        }

        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }

        if (array_key_exists("DatabaseName",$param) and $param["DatabaseName"] !== null) {
            $this->DatabaseName = $param["DatabaseName"];
        }

        if (array_key_exists("TableId",$param) and $param["TableId"] !== null) {
            $this->TableId = $param["TableId"];
        }

        if (array_key_exists("TableName",$param) and $param["TableName"] !== null) {
            $this->TableName = $param["TableName"];
        }

        if (array_key_exists("TableNameCn",$param) and $param["TableNameCn"] !== null) {
            $this->TableNameCn = $param["TableNameCn"];
        }

        if (array_key_exists("TableDesc",$param) and $param["TableDesc"] !== null) {
            $this->TableDesc = $param["TableDesc"];
        }

        if (array_key_exists("TableType",$param) and $param["TableType"] !== null) {
            $this->TableType = $param["TableType"];
        }

        if (array_key_exists("MainNode",$param) and $param["MainNode"] !== null) {
            $this->MainNode = $param["MainNode"];
        }

        if (array_key_exists("ColList",$param) and $param["ColList"] !== null) {
            $this->ColList = [];
            foreach ($param["ColList"] as $key => $value){
                $obj = new ColVO();
                $obj->deserialize($value);
                array_push($this->ColList, $obj);
            }
        }

        if (array_key_exists("ExpressionList",$param) and $param["ExpressionList"] !== null) {
            $this->ExpressionList = [];
            foreach ($param["ExpressionList"] as $key => $value){
                $obj = new ExpressionVO();
                $obj->deserialize($value);
                array_push($this->ExpressionList, $obj);
            }
        }

        if (array_key_exists("AccessType",$param) and $param["AccessType"] !== null) {
            $this->AccessType = $param["AccessType"];
        }

        if (array_key_exists("SourceCategory",$param) and $param["SourceCategory"] !== null) {
            $this->SourceCategory = $param["SourceCategory"];
        }

        if (array_key_exists("LogicalViewId",$param) and $param["LogicalViewId"] !== null) {
            $this->LogicalViewId = $param["LogicalViewId"];
        }
    }
}
