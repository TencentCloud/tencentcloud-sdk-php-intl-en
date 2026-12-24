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
 * Fixed unit price billing item for the model, sharing the top-level PriceUnit.
 *
 * @method string getItemCode() Obtain Code of the fixed billable item returned by the catalog. Custom condition expressions are not supported.
 * @method void setItemCode(string $ItemCode) Set Code of the fixed billable item returned by the catalog. Custom condition expressions are not supported.
 * @method string getPrice() Obtain Non-negative decimal string of the unit price in CNY, with up to 8 integer digits and 8 decimal digits. Zero price is allowed. Scientific notation is not supported.
 * @method void setPrice(string $Price) Set Non-negative decimal string of the unit price in CNY, with up to 8 integer digits and 8 decimal digits. Zero price is allowed. Scientific notation is not supported.
 */
class AIGWLLMModelPriceBillingItem extends AbstractModel
{
    /**
     * @var string Code of the fixed billable item returned by the catalog. Custom condition expressions are not supported.
     */
    public $ItemCode;

    /**
     * @var string Non-negative decimal string of the unit price in CNY, with up to 8 integer digits and 8 decimal digits. Zero price is allowed. Scientific notation is not supported.
     */
    public $Price;

    /**
     * @param string $ItemCode Code of the fixed billable item returned by the catalog. Custom condition expressions are not supported.
     * @param string $Price Non-negative decimal string of the unit price in CNY, with up to 8 integer digits and 8 decimal digits. Zero price is allowed. Scientific notation is not supported.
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
        if (array_key_exists("ItemCode",$param) and $param["ItemCode"] !== null) {
            $this->ItemCode = $param["ItemCode"];
        }

        if (array_key_exists("Price",$param) and $param["Price"] !== null) {
            $this->Price = $param["Price"];
        }
    }
}
