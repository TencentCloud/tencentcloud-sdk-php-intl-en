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
 * @method string getName() Obtain Field name.
 * @method void setName(string $Name) Set Field name.
 * @method string getType() Obtain Field type
 * @method void setType(string $Type) Set Field type
 * @method string getComment() Obtain Field description.
 * @method void setComment(string $Comment) Set Field description.
 * @method string getFieldSetting() Obtain Field setting.
 * @method void setFieldSetting(string $FieldSetting) Set Field setting.
 * @method boolean getIsPrimaryKey() Obtain Indicates whether it is a primary key.
 * @method void setIsPrimaryKey(boolean $IsPrimaryKey) Set Indicates whether it is a primary key.
 * @method DataMaskStrategyInfo getDataMaskStrategyInfo() Obtain Field policy.
 * @method void setDataMaskStrategyInfo(DataMaskStrategyInfo $DataMaskStrategyInfo) Set Field policy.
 * @method array getTags() Obtain List of field-level tags. Returned only when `FetchOption.FetchTags=true` in the request. Not returned by default.
 * @method void setTags(array $Tags) Set List of field-level tags. Returned only when `FetchOption.FetchTags=true` in the request. Not returned by default.
 * @method DictDimensionInfo getDictDimension() Obtain Dictionary dimension information associated with the field. Returned only when `FetchOption.FetchDictDimensions=true` in the request. Not returned by default. Empty if the field is not associated with any dictionary dimension.
 * @method void setDictDimension(DictDimensionInfo $DictDimension) Set Dictionary dimension information associated with the field. Returned only when `FetchOption.FetchDictDimensions=true` in the request. Not returned by default. Empty if the field is not associated with any dictionary dimension.
 */
class ColumnInfo extends AbstractModel
{
    /**
     * @var string Field name.
     */
    public $Name;

    /**
     * @var string Field type
     */
    public $Type;

    /**
     * @var string Field description.
     */
    public $Comment;

    /**
     * @var string Field setting.
     */
    public $FieldSetting;

    /**
     * @var boolean Indicates whether it is a primary key.
     */
    public $IsPrimaryKey;

    /**
     * @var DataMaskStrategyInfo Field policy.
     */
    public $DataMaskStrategyInfo;

    /**
     * @var array List of field-level tags. Returned only when `FetchOption.FetchTags=true` in the request. Not returned by default.
     */
    public $Tags;

    /**
     * @var DictDimensionInfo Dictionary dimension information associated with the field. Returned only when `FetchOption.FetchDictDimensions=true` in the request. Not returned by default. Empty if the field is not associated with any dictionary dimension.
     */
    public $DictDimension;

    /**
     * @param string $Name Field name.
     * @param string $Type Field type
     * @param string $Comment Field description.
     * @param string $FieldSetting Field setting.
     * @param boolean $IsPrimaryKey Indicates whether it is a primary key.
     * @param DataMaskStrategyInfo $DataMaskStrategyInfo Field policy.
     * @param array $Tags List of field-level tags. Returned only when `FetchOption.FetchTags=true` in the request. Not returned by default.
     * @param DictDimensionInfo $DictDimension Dictionary dimension information associated with the field. Returned only when `FetchOption.FetchDictDimensions=true` in the request. Not returned by default. Empty if the field is not associated with any dictionary dimension.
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("FieldSetting",$param) and $param["FieldSetting"] !== null) {
            $this->FieldSetting = $param["FieldSetting"];
        }

        if (array_key_exists("IsPrimaryKey",$param) and $param["IsPrimaryKey"] !== null) {
            $this->IsPrimaryKey = $param["IsPrimaryKey"];
        }

        if (array_key_exists("DataMaskStrategyInfo",$param) and $param["DataMaskStrategyInfo"] !== null) {
            $this->DataMaskStrategyInfo = new DataMaskStrategyInfo();
            $this->DataMaskStrategyInfo->deserialize($param["DataMaskStrategyInfo"]);
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new CommonTagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("DictDimension",$param) and $param["DictDimension"] !== null) {
            $this->DictDimension = new DictDimensionInfo();
            $this->DictDimension->deserialize($param["DictDimension"]);
        }
    }
}
