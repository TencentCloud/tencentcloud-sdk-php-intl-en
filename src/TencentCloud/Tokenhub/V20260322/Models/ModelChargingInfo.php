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
 * Billing information of the model
 *
 * @method string getType() Obtain Billing type. Valid values: Uniform (unified billing), Tiered (tiered billing).
 * @method void setType(string $Type) Set Billing type. Valid values: Uniform (unified billing), Tiered (tiered billing).
 * @method string getName() Obtain Billing item name. For tiered billing, it indicates the interval flag. For unified billing, it is empty.
 * @method void setName(string $Name) Set Billing item name. For tiered billing, it indicates the interval flag. For unified billing, it is empty.
 * @method string getScenario() Obtain Billing scenario, used to distinguish billing for different features of the same product.
 * @method void setScenario(string $Scenario) Set Billing scenario, used to distinguish billing for different features of the same product.
 * @method array getChargingItems() Obtain Billing entry list. The sequence is the frontend display order.
 * @method void setChargingItems(array $ChargingItems) Set Billing entry list. The sequence is the frontend display order.
 * @method string getChargeUnit() Obtain Billing unit. Values: TOKEN, COUNT, CREDIT, PICTURE.
 * @method void setChargeUnit(string $ChargeUnit) Set Billing unit. Values: TOKEN, COUNT, CREDIT, PICTURE.
 * @method string getReference() Obtain Billing reference link.
 * @method void setReference(string $Reference) Set Billing reference link.
 */
class ModelChargingInfo extends AbstractModel
{
    /**
     * @var string Billing type. Valid values: Uniform (unified billing), Tiered (tiered billing).
     */
    public $Type;

    /**
     * @var string Billing item name. For tiered billing, it indicates the interval flag. For unified billing, it is empty.
     */
    public $Name;

    /**
     * @var string Billing scenario, used to distinguish billing for different features of the same product.
     */
    public $Scenario;

    /**
     * @var array Billing entry list. The sequence is the frontend display order.
     */
    public $ChargingItems;

    /**
     * @var string Billing unit. Values: TOKEN, COUNT, CREDIT, PICTURE.
     */
    public $ChargeUnit;

    /**
     * @var string Billing reference link.
     */
    public $Reference;

    /**
     * @param string $Type Billing type. Valid values: Uniform (unified billing), Tiered (tiered billing).
     * @param string $Name Billing item name. For tiered billing, it indicates the interval flag. For unified billing, it is empty.
     * @param string $Scenario Billing scenario, used to distinguish billing for different features of the same product.
     * @param array $ChargingItems Billing entry list. The sequence is the frontend display order.
     * @param string $ChargeUnit Billing unit. Values: TOKEN, COUNT, CREDIT, PICTURE.
     * @param string $Reference Billing reference link.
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Scenario",$param) and $param["Scenario"] !== null) {
            $this->Scenario = $param["Scenario"];
        }

        if (array_key_exists("ChargingItems",$param) and $param["ChargingItems"] !== null) {
            $this->ChargingItems = [];
            foreach ($param["ChargingItems"] as $key => $value){
                $obj = new ModelChargingItem();
                $obj->deserialize($value);
                array_push($this->ChargingItems, $obj);
            }
        }

        if (array_key_exists("ChargeUnit",$param) and $param["ChargeUnit"] !== null) {
            $this->ChargeUnit = $param["ChargeUnit"];
        }

        if (array_key_exists("Reference",$param) and $param["Reference"] !== null) {
            $this->Reference = $param["Reference"];
        }
    }
}
