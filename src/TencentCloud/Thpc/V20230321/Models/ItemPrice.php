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
namespace TencentCloud\Thpc\V20230321\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Describes the price information of a single item.
 *
 * @method float getOriginalPrice() Obtain Original price of the total prepaid fees, used in prepaid mode, in the unit of CNY.	
 * @method void setOriginalPrice(float $OriginalPrice) Set Original price of the total prepaid fees, used in prepaid mode, in the unit of CNY.	
 * @method float getDiscountPrice() Obtain Discounted price of the total prepaid fees, used in prepaid mode, in the unit of CNY.	
 * @method void setDiscountPrice(float $DiscountPrice) Set Discounted price of the total prepaid fees, used in prepaid mode, in the unit of CNY.	
 * @method float getDiscount() Obtain Discount, such as 20.0 representing 80% off.
 * @method void setDiscount(float $Discount) Set Discount, such as 20.0 representing 80% off.
 * @method float getUnitPrice() Obtain Original price of the total subsequent fees, used in postpaid mode, in the unit of CNY.

If other time range items are returned, such as UnitPriceSecondStep, this item represents the time range of (0, 96) hours; if no other time range items are returned, this item represents the full time range, that is, (0, ∞) hours.
 * @method void setUnitPrice(float $UnitPrice) Set Original price of the total subsequent fees, used in postpaid mode, in the unit of CNY.

If other time range items are returned, such as UnitPriceSecondStep, this item represents the time range of (0, 96) hours; if no other time range items are returned, this item represents the full time range, that is, (0, ∞) hours.
 * @method float getDiscountUnitPrice() Obtain Discounted price of the total subsequent fees, used in postpaid mode, in the unit of CNY.

If other time range items are returned, such as DiscountUnitPriceSecondStep, this item represents the time range of (0, 96) hours; if no other time range items are returned, this item represents the full time range, that is, (0, ∞) hours.
 * @method void setDiscountUnitPrice(float $DiscountUnitPrice) Set Discounted price of the total subsequent fees, used in postpaid mode, in the unit of CNY.

If other time range items are returned, such as DiscountUnitPriceSecondStep, this item represents the time range of (0, 96) hours; if no other time range items are returned, this item represents the full time range, that is, (0, ∞) hours.
 * @method string getChargeUnit() Obtain Subsequent billing unit, used in postpaid mode. Valid values:

HOUR: indicates that the billing unit is calculated on an hourly basis. Currently, the scenarios involving this billing unit include: instances billed by hour (POSTPAID_BY_HOUR) and bandwidth billed by hour (BANDWIDTH_POSTPAID_BY_HOUR):
GB: indicates that the billing unit is calculated on a per-GB basis. Currently, the scenario involving this billing unit is: traffic billed by hour (TRAFFIC_POSTPAID_BY_HOUR).
 * @method void setChargeUnit(string $ChargeUnit) Set Subsequent billing unit, used in postpaid mode. Valid values:

HOUR: indicates that the billing unit is calculated on an hourly basis. Currently, the scenarios involving this billing unit include: instances billed by hour (POSTPAID_BY_HOUR) and bandwidth billed by hour (BANDWIDTH_POSTPAID_BY_HOUR):
GB: indicates that the billing unit is calculated on a per-GB basis. Currently, the scenario involving this billing unit is: traffic billed by hour (TRAFFIC_POSTPAID_BY_HOUR).
 * @method float getUnitPriceDiscount() Obtain Discounted price of the total subsequent fees, used in postpaid mode, in the unit of CNY.

If other time range items are returned, such as UnitPriceDiscount
float, this item represents the time range of (0, 96) hours; if no other time range items are returned, this item represents the full time range, that is, (0, ∞) hours.
 * @method void setUnitPriceDiscount(float $UnitPriceDiscount) Set Discounted price of the total subsequent fees, used in postpaid mode, in the unit of CNY.

If other time range items are returned, such as UnitPriceDiscount
float, this item represents the time range of (0, 96) hours; if no other time range items are returned, this item represents the full time range, that is, (0, ∞) hours.
 */
class ItemPrice extends AbstractModel
{
    /**
     * @var float Original price of the total prepaid fees, used in prepaid mode, in the unit of CNY.	
     */
    public $OriginalPrice;

    /**
     * @var float Discounted price of the total prepaid fees, used in prepaid mode, in the unit of CNY.	
     */
    public $DiscountPrice;

    /**
     * @var float Discount, such as 20.0 representing 80% off.
     */
    public $Discount;

    /**
     * @var float Original price of the total subsequent fees, used in postpaid mode, in the unit of CNY.

If other time range items are returned, such as UnitPriceSecondStep, this item represents the time range of (0, 96) hours; if no other time range items are returned, this item represents the full time range, that is, (0, ∞) hours.
     */
    public $UnitPrice;

    /**
     * @var float Discounted price of the total subsequent fees, used in postpaid mode, in the unit of CNY.

If other time range items are returned, such as DiscountUnitPriceSecondStep, this item represents the time range of (0, 96) hours; if no other time range items are returned, this item represents the full time range, that is, (0, ∞) hours.
     */
    public $DiscountUnitPrice;

    /**
     * @var string Subsequent billing unit, used in postpaid mode. Valid values:

HOUR: indicates that the billing unit is calculated on an hourly basis. Currently, the scenarios involving this billing unit include: instances billed by hour (POSTPAID_BY_HOUR) and bandwidth billed by hour (BANDWIDTH_POSTPAID_BY_HOUR):
GB: indicates that the billing unit is calculated on a per-GB basis. Currently, the scenario involving this billing unit is: traffic billed by hour (TRAFFIC_POSTPAID_BY_HOUR).
     */
    public $ChargeUnit;

    /**
     * @var float Discounted price of the total subsequent fees, used in postpaid mode, in the unit of CNY.

If other time range items are returned, such as UnitPriceDiscount
float, this item represents the time range of (0, 96) hours; if no other time range items are returned, this item represents the full time range, that is, (0, ∞) hours.
     */
    public $UnitPriceDiscount;

    /**
     * @param float $OriginalPrice Original price of the total prepaid fees, used in prepaid mode, in the unit of CNY.	
     * @param float $DiscountPrice Discounted price of the total prepaid fees, used in prepaid mode, in the unit of CNY.	
     * @param float $Discount Discount, such as 20.0 representing 80% off.
     * @param float $UnitPrice Original price of the total subsequent fees, used in postpaid mode, in the unit of CNY.

If other time range items are returned, such as UnitPriceSecondStep, this item represents the time range of (0, 96) hours; if no other time range items are returned, this item represents the full time range, that is, (0, ∞) hours.
     * @param float $DiscountUnitPrice Discounted price of the total subsequent fees, used in postpaid mode, in the unit of CNY.

If other time range items are returned, such as DiscountUnitPriceSecondStep, this item represents the time range of (0, 96) hours; if no other time range items are returned, this item represents the full time range, that is, (0, ∞) hours.
     * @param string $ChargeUnit Subsequent billing unit, used in postpaid mode. Valid values:

HOUR: indicates that the billing unit is calculated on an hourly basis. Currently, the scenarios involving this billing unit include: instances billed by hour (POSTPAID_BY_HOUR) and bandwidth billed by hour (BANDWIDTH_POSTPAID_BY_HOUR):
GB: indicates that the billing unit is calculated on a per-GB basis. Currently, the scenario involving this billing unit is: traffic billed by hour (TRAFFIC_POSTPAID_BY_HOUR).
     * @param float $UnitPriceDiscount Discounted price of the total subsequent fees, used in postpaid mode, in the unit of CNY.

If other time range items are returned, such as UnitPriceDiscount
float, this item represents the time range of (0, 96) hours; if no other time range items are returned, this item represents the full time range, that is, (0, ∞) hours.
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
        if (array_key_exists("OriginalPrice",$param) and $param["OriginalPrice"] !== null) {
            $this->OriginalPrice = $param["OriginalPrice"];
        }

        if (array_key_exists("DiscountPrice",$param) and $param["DiscountPrice"] !== null) {
            $this->DiscountPrice = $param["DiscountPrice"];
        }

        if (array_key_exists("Discount",$param) and $param["Discount"] !== null) {
            $this->Discount = $param["Discount"];
        }

        if (array_key_exists("UnitPrice",$param) and $param["UnitPrice"] !== null) {
            $this->UnitPrice = $param["UnitPrice"];
        }

        if (array_key_exists("DiscountUnitPrice",$param) and $param["DiscountUnitPrice"] !== null) {
            $this->DiscountUnitPrice = $param["DiscountUnitPrice"];
        }

        if (array_key_exists("ChargeUnit",$param) and $param["ChargeUnit"] !== null) {
            $this->ChargeUnit = $param["ChargeUnit"];
        }

        if (array_key_exists("UnitPriceDiscount",$param) and $param["UnitPriceDiscount"] !== null) {
            $this->UnitPriceDiscount = $param["UnitPriceDiscount"];
        }
    }
}
