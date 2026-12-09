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
 * ModifyLogAnalysisCLSDeliveryDetail request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method array getDeliveryCategories() Obtain <p>Delivery configuration aggregated by log category.</p>
 * @method void setDeliveryCategories(array $DeliveryCategories) Set <p>Delivery configuration aggregated by log category.</p>
 */
class ModifyLogAnalysisCLSDeliveryDetailRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var array <p>Delivery configuration aggregated by log category.</p>
     */
    public $DeliveryCategories;

    /**
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param array $DeliveryCategories <p>Delivery configuration aggregated by log category.</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("DeliveryCategories",$param) and $param["DeliveryCategories"] !== null) {
            $this->DeliveryCategories = [];
            foreach ($param["DeliveryCategories"] as $key => $value){
                $obj = new LogAnalysisDeliveryCategory();
                $obj->deserialize($value);
                array_push($this->DeliveryCategories, $obj);
            }
        }
    }
}
