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
 * Definition of fixed billing items supported by the model.
 *
 * @method string getItemCode() Obtain Code of the fixed billable item.
 * @method void setItemCode(string $ItemCode) Set Code of the fixed billable item.
 * @method string getDisplayName() Obtain Display description of the billable item or fixed tier.
 * @method void setDisplayName(string $DisplayName) Set Display description of the billable item or fixed tier.
 */
class AIGWLLMModelBillingItemDefinition extends AbstractModel
{
    /**
     * @var string Code of the fixed billable item.
     */
    public $ItemCode;

    /**
     * @var string Display description of the billable item or fixed tier.
     */
    public $DisplayName;

    /**
     * @param string $ItemCode Code of the fixed billable item.
     * @param string $DisplayName Display description of the billable item or fixed tier.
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

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }
    }
}
