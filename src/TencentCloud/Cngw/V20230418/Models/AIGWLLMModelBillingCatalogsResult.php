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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Result of querying the billing catalog of multimodal models.
 *
 * @method array getItems() Obtain List of available catalogs after pagination.
 * @method void setItems(array $Items) Set List of available catalogs after pagination.
 * @method integer getTotalCount() Obtain Total number of catalogs before pagination.
 * @method void setTotalCount(integer $TotalCount) Set Total number of catalogs before pagination.
 */
class AIGWLLMModelBillingCatalogsResult extends AbstractModel
{
    /**
     * @var array List of available catalogs after pagination.
     */
    public $Items;

    /**
     * @var integer Total number of catalogs before pagination.
     */
    public $TotalCount;

    /**
     * @param array $Items List of available catalogs after pagination.
     * @param integer $TotalCount Total number of catalogs before pagination.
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
        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new AIGWLLMModelBillingCatalog();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }
    }
}
