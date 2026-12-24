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
 * Log category.
 *
 * @method string getProduct() Obtain Product name.
 * @method void setProduct(string $Product) Set Product name.
 * @method string getProductName() Obtain Product name.
 * @method void setProductName(string $ProductName) Set Product name.
 * @method string getLogCategory() Obtain Product category.
 * @method void setLogCategory(string $LogCategory) Set Product category.
 * @method string getLogCategoryName() Obtain Product category name.
 * @method void setLogCategoryName(string $LogCategoryName) Set Product category name.
 * @method array getLogSubCategory() Obtain Product subcategory.
 * @method void setLogSubCategory(array $LogSubCategory) Set Product subcategory.
 */
class LogAnalysisProductCategory extends AbstractModel
{
    /**
     * @var string Product name.
     */
    public $Product;

    /**
     * @var string Product name.
     */
    public $ProductName;

    /**
     * @var string Product category.
     */
    public $LogCategory;

    /**
     * @var string Product category name.
     */
    public $LogCategoryName;

    /**
     * @var array Product subcategory.
     */
    public $LogSubCategory;

    /**
     * @param string $Product Product name.
     * @param string $ProductName Product name.
     * @param string $LogCategory Product category.
     * @param string $LogCategoryName Product category name.
     * @param array $LogSubCategory Product subcategory.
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
        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = $param["Product"];
        }

        if (array_key_exists("ProductName",$param) and $param["ProductName"] !== null) {
            $this->ProductName = $param["ProductName"];
        }

        if (array_key_exists("LogCategory",$param) and $param["LogCategory"] !== null) {
            $this->LogCategory = $param["LogCategory"];
        }

        if (array_key_exists("LogCategoryName",$param) and $param["LogCategoryName"] !== null) {
            $this->LogCategoryName = $param["LogCategoryName"];
        }

        if (array_key_exists("LogSubCategory",$param) and $param["LogSubCategory"] !== null) {
            $this->LogSubCategory = [];
            foreach ($param["LogSubCategory"] as $key => $value){
                $obj = new KeyValue();
                $obj->deserialize($value);
                array_push($this->LogSubCategory, $obj);
            }
        }
    }
}
