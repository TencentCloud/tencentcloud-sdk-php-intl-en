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
 * Log access configuration status of a product.
 *
 * @method string getProduct() Obtain <p>Product code.</p>
 * @method void setProduct(string $Product) Set <p>Product code.</p>
 * @method integer getIsConfig() Obtain <p>Whether access is configured for this product.</p>
Valid values:
0: Not configured
1: Configured
 * @method void setIsConfig(integer $IsConfig) Set <p>Whether access is configured for this product.</p>
Valid values:
0: Not configured
1: Configured
 */
class ProductAccessStatus extends AbstractModel
{
    /**
     * @var string <p>Product code.</p>
     */
    public $Product;

    /**
     * @var integer <p>Whether access is configured for this product.</p>
Valid values:
0: Not configured
1: Configured
     */
    public $IsConfig;

    /**
     * @param string $Product <p>Product code.</p>
     * @param integer $IsConfig <p>Whether access is configured for this product.</p>
Valid values:
0: Not configured
1: Configured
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

        if (array_key_exists("IsConfig",$param) and $param["IsConfig"] !== null) {
            $this->IsConfig = $param["IsConfig"];
        }
    }
}
