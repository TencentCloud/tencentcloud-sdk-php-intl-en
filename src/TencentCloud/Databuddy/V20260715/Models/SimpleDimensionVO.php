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
 * Dimension brief information.
 *
 * @method string getId() Obtain <p>Dimension ID</p>
 * @method void setId(string $Id) Set <p>Dimension ID</p>
 * @method string getName() Obtain <p>Dimension identifier</p>
 * @method void setName(string $Name) Set <p>Dimension identifier</p>
 * @method string getLabel() Obtain <p>Dimension label</p>
 * @method void setLabel(string $Label) Set <p>Dimension label</p>
 * @method integer getType() Obtain <p>Dimension type: 0-common dimension, 1-time dimension, 2-dictionary dimension</p>
 * @method void setType(integer $Type) Set <p>Dimension type: 0-common dimension, 1-time dimension, 2-dictionary dimension</p>
 * @method string getDescription() Obtain <p>Dimension description</p>
 * @method void setDescription(string $Description) Set <p>Dimension description</p>
 * @method string getColName() Obtain <p>Dimension field name</p>
 * @method void setColName(string $ColName) Set <p>Dimension field name</p>
 * @method DimensionTypeParamVO getTypeParam() Obtain <p>Dimension parameter JSON</p>
 * @method void setTypeParam(DimensionTypeParamVO $TypeParam) Set <p>Dimension parameter JSON</p>
 * @method string getDictCodeId() Obtain <p>Dictionary code ID</p>
 * @method void setDictCodeId(string $DictCodeId) Set <p>Dictionary code ID</p>
 * @method string getSourceId() Obtain <p>Source ID</p>
 * @method void setSourceId(string $SourceId) Set <p>Source ID</p>
 * @method SourceVO getSource() Obtain <p>Source table information</p>
 * @method void setSource(SourceVO $Source) Set <p>Source table information</p>
 * @method string getOwnerId() Obtain <p>Owner ID</p>
 * @method void setOwnerId(string $OwnerId) Set <p>Owner ID</p>
 * @method string getOwner() Obtain <p>Owner name</p>
 * @method void setOwner(string $Owner) Set <p>Owner name</p>
 * @method string getUpdateTime() Obtain <p>Update time (timestamp in milliseconds)</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Update time (timestamp in milliseconds)</p>
 * @method string getLogicalViewId() Obtain <p>Logical view ID</p>
 * @method void setLogicalViewId(string $LogicalViewId) Set <p>Logical view ID</p>
 * @method string getLogicalViewName() Obtain <p>Logical view name</p>
 * @method void setLogicalViewName(string $LogicalViewName) Set <p>Logical view name</p>
 * @method integer getSourceCategory() Obtain <p>Source type: 0 - data table, 1 - logical view</p>
 * @method void setSourceCategory(integer $SourceCategory) Set <p>Source type: 0 - data table, 1 - logical view</p>
 * @method boolean getHasColumnPermission() Obtain <p>Indicates whether the user has query permission for this dimension.</p>
 * @method void setHasColumnPermission(boolean $HasColumnPermission) Set <p>Indicates whether the user has query permission for this dimension.</p>
 * @method array getSourceList() Obtain All source fields associated with the dimension (for dimension display in metric details/model details). Both physical tables and logical views support multiple fields and can be mixed.
 * @method void setSourceList(array $SourceList) Set All source fields associated with the dimension (for dimension display in metric details/model details). Both physical tables and logical views support multiple fields and can be mixed.
 * @method integer getSourceCount() Obtain Number of associated sources (= length of SourceList; 1 for a single-source dimension)
 * @method void setSourceCount(integer $SourceCount) Set Number of associated sources (= length of SourceList; 1 for a single-source dimension)
 */
class SimpleDimensionVO extends AbstractModel
{
    /**
     * @var string <p>Dimension ID</p>
     */
    public $Id;

    /**
     * @var string <p>Dimension identifier</p>
     */
    public $Name;

    /**
     * @var string <p>Dimension label</p>
     */
    public $Label;

    /**
     * @var integer <p>Dimension type: 0-common dimension, 1-time dimension, 2-dictionary dimension</p>
     */
    public $Type;

    /**
     * @var string <p>Dimension description</p>
     */
    public $Description;

    /**
     * @var string <p>Dimension field name</p>
     */
    public $ColName;

    /**
     * @var DimensionTypeParamVO <p>Dimension parameter JSON</p>
     */
    public $TypeParam;

    /**
     * @var string <p>Dictionary code ID</p>
     */
    public $DictCodeId;

    /**
     * @var string <p>Source ID</p>
     */
    public $SourceId;

    /**
     * @var SourceVO <p>Source table information</p>
     */
    public $Source;

    /**
     * @var string <p>Owner ID</p>
     */
    public $OwnerId;

    /**
     * @var string <p>Owner name</p>
     */
    public $Owner;

    /**
     * @var string <p>Update time (timestamp in milliseconds)</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>Logical view ID</p>
     */
    public $LogicalViewId;

    /**
     * @var string <p>Logical view name</p>
     */
    public $LogicalViewName;

    /**
     * @var integer <p>Source type: 0 - data table, 1 - logical view</p>
     */
    public $SourceCategory;

    /**
     * @var boolean <p>Indicates whether the user has query permission for this dimension.</p>
     */
    public $HasColumnPermission;

    /**
     * @var array All source fields associated with the dimension (for dimension display in metric details/model details). Both physical tables and logical views support multiple fields and can be mixed.
     */
    public $SourceList;

    /**
     * @var integer Number of associated sources (= length of SourceList; 1 for a single-source dimension)
     */
    public $SourceCount;

    /**
     * @param string $Id <p>Dimension ID</p>
     * @param string $Name <p>Dimension identifier</p>
     * @param string $Label <p>Dimension label</p>
     * @param integer $Type <p>Dimension type: 0-common dimension, 1-time dimension, 2-dictionary dimension</p>
     * @param string $Description <p>Dimension description</p>
     * @param string $ColName <p>Dimension field name</p>
     * @param DimensionTypeParamVO $TypeParam <p>Dimension parameter JSON</p>
     * @param string $DictCodeId <p>Dictionary code ID</p>
     * @param string $SourceId <p>Source ID</p>
     * @param SourceVO $Source <p>Source table information</p>
     * @param string $OwnerId <p>Owner ID</p>
     * @param string $Owner <p>Owner name</p>
     * @param string $UpdateTime <p>Update time (timestamp in milliseconds)</p>
     * @param string $LogicalViewId <p>Logical view ID</p>
     * @param string $LogicalViewName <p>Logical view name</p>
     * @param integer $SourceCategory <p>Source type: 0 - data table, 1 - logical view</p>
     * @param boolean $HasColumnPermission <p>Indicates whether the user has query permission for this dimension.</p>
     * @param array $SourceList All source fields associated with the dimension (for dimension display in metric details/model details). Both physical tables and logical views support multiple fields and can be mixed.
     * @param integer $SourceCount Number of associated sources (= length of SourceList; 1 for a single-source dimension)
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ColName",$param) and $param["ColName"] !== null) {
            $this->ColName = $param["ColName"];
        }

        if (array_key_exists("TypeParam",$param) and $param["TypeParam"] !== null) {
            $this->TypeParam = new DimensionTypeParamVO();
            $this->TypeParam->deserialize($param["TypeParam"]);
        }

        if (array_key_exists("DictCodeId",$param) and $param["DictCodeId"] !== null) {
            $this->DictCodeId = $param["DictCodeId"];
        }

        if (array_key_exists("SourceId",$param) and $param["SourceId"] !== null) {
            $this->SourceId = $param["SourceId"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = new SourceVO();
            $this->Source->deserialize($param["Source"]);
        }

        if (array_key_exists("OwnerId",$param) and $param["OwnerId"] !== null) {
            $this->OwnerId = $param["OwnerId"];
        }

        if (array_key_exists("Owner",$param) and $param["Owner"] !== null) {
            $this->Owner = $param["Owner"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("LogicalViewId",$param) and $param["LogicalViewId"] !== null) {
            $this->LogicalViewId = $param["LogicalViewId"];
        }

        if (array_key_exists("LogicalViewName",$param) and $param["LogicalViewName"] !== null) {
            $this->LogicalViewName = $param["LogicalViewName"];
        }

        if (array_key_exists("SourceCategory",$param) and $param["SourceCategory"] !== null) {
            $this->SourceCategory = $param["SourceCategory"];
        }

        if (array_key_exists("HasColumnPermission",$param) and $param["HasColumnPermission"] !== null) {
            $this->HasColumnPermission = $param["HasColumnPermission"];
        }

        if (array_key_exists("SourceList",$param) and $param["SourceList"] !== null) {
            $this->SourceList = [];
            foreach ($param["SourceList"] as $key => $value){
                $obj = new DimensionSourceVO();
                $obj->deserialize($value);
                array_push($this->SourceList, $obj);
            }
        }

        if (array_key_exists("SourceCount",$param) and $param["SourceCount"] !== null) {
            $this->SourceCount = $param["SourceCount"];
        }
    }
}
