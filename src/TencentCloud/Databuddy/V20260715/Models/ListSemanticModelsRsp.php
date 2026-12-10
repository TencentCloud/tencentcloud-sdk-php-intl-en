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
 * ListSemanticModels response.
 *
 * @method array getModels() Obtain This API is used to obtain the model list.
 * @method void setModels(array $Models) Set This API is used to obtain the model list.
 * @method integer getTotalCount() Obtain Total number.
 * @method void setTotalCount(integer $TotalCount) Set Total number.
 * @method integer getPageNumber() Obtain Page number.
 * @method void setPageNumber(integer $PageNumber) Set Page number.
 * @method integer getPageSize() Obtain Page size
 * @method void setPageSize(integer $PageSize) Set Page size
 * @method integer getPublishTotalCount() Obtain Total number of published items.
 * @method void setPublishTotalCount(integer $PublishTotalCount) Set Total number of published items.
 * @method integer getDisableTotalCount() Obtain Total number of offline items.
 * @method void setDisableTotalCount(integer $DisableTotalCount) Set Total number of offline items.
 * @method integer getTotalPageNumber() Obtain Total number of pages that meet the query conditions.
 * @method void setTotalPageNumber(integer $TotalPageNumber) Set Total number of pages that meet the query conditions.
 * @method array getItems() Obtain Model list, which is the same as the Models field.
 * @method void setItems(array $Items) Set Model list, which is the same as the Models field.
 */
class ListSemanticModelsRsp extends AbstractModel
{
    /**
     * @var array This API is used to obtain the model list.
     */
    public $Models;

    /**
     * @var integer Total number.
     */
    public $TotalCount;

    /**
     * @var integer Page number.
     */
    public $PageNumber;

    /**
     * @var integer Page size
     */
    public $PageSize;

    /**
     * @var integer Total number of published items.
     */
    public $PublishTotalCount;

    /**
     * @var integer Total number of offline items.
     */
    public $DisableTotalCount;

    /**
     * @var integer Total number of pages that meet the query conditions.
     */
    public $TotalPageNumber;

    /**
     * @var array Model list, which is the same as the Models field.
     */
    public $Items;

    /**
     * @param array $Models This API is used to obtain the model list.
     * @param integer $TotalCount Total number.
     * @param integer $PageNumber Page number.
     * @param integer $PageSize Page size
     * @param integer $PublishTotalCount Total number of published items.
     * @param integer $DisableTotalCount Total number of offline items.
     * @param integer $TotalPageNumber Total number of pages that meet the query conditions.
     * @param array $Items Model list, which is the same as the Models field.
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
        if (array_key_exists("Models",$param) and $param["Models"] !== null) {
            $this->Models = [];
            foreach ($param["Models"] as $key => $value){
                $obj = new SemanticModelVO();
                $obj->deserialize($value);
                array_push($this->Models, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("PublishTotalCount",$param) and $param["PublishTotalCount"] !== null) {
            $this->PublishTotalCount = $param["PublishTotalCount"];
        }

        if (array_key_exists("DisableTotalCount",$param) and $param["DisableTotalCount"] !== null) {
            $this->DisableTotalCount = $param["DisableTotalCount"];
        }

        if (array_key_exists("TotalPageNumber",$param) and $param["TotalPageNumber"] !== null) {
            $this->TotalPageNumber = $param["TotalPageNumber"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new SemanticModelVO();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }
    }
}
