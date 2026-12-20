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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeTokenPlanPersonalPackage request structure.
 *
 * @method string getProductType() Obtain <p>Product type. Parameter values: personal (personal edition), personal-hunyuan (personal edition Hunyuan).</p>
 * @method void setProductType(string $ProductType) Set <p>Product type. Parameter values: personal (personal edition), personal-hunyuan (personal edition Hunyuan).</p>
 */
class DescribeTokenPlanPersonalPackageRequest extends AbstractModel
{
    /**
     * @var string <p>Product type. Parameter values: personal (personal edition), personal-hunyuan (personal edition Hunyuan).</p>
     */
    public $ProductType;

    /**
     * @param string $ProductType <p>Product type. Parameter values: personal (personal edition), personal-hunyuan (personal edition Hunyuan).</p>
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
        if (array_key_exists("ProductType",$param) and $param["ProductType"] !== null) {
            $this->ProductType = $param["ProductType"];
        }
    }
}
