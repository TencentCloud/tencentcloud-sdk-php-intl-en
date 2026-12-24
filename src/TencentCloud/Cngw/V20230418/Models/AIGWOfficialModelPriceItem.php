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
 * AI gateway model official price structure.
 *
 * @method string getPriceType() Obtain <p>Unit price type.</p><p>Enumeration values:</p><ul><li>Fixed: fixed price</li><li>Tiered: tiered price</li></ul>
 * @method void setPriceType(string $PriceType) Set <p>Unit price type.</p><p>Enumeration values:</p><ul><li>Fixed: fixed price</li><li>Tiered: tiered price</li></ul>
 * @method string getPriceUnit() Obtain <p>Unit price measurement unit.</p><p>Enumeration values:</p><ul><li>Per1KTokens: per 1K Tokens</li><li>Per1MTokens: per 1M Tokens</li></ul>
 * @method void setPriceUnit(string $PriceUnit) Set <p>Unit price measurement unit.</p><p>Enumeration values:</p><ul><li>Per1KTokens: per 1K Tokens</li><li>Per1MTokens: per 1M Tokens</li></ul>
 * @method string getCurrency() Obtain <p>Currency unit.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul><p>Currently, only CNY is supported.</p>
 * @method void setCurrency(string $Currency) Set <p>Currency unit.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul><p>Currently, only CNY is supported.</p>
 * @method string getInputPrice() Obtain <p>Model input unit price.</p>
 * @method void setInputPrice(string $InputPrice) Set <p>Model input unit price.</p>
 * @method string getCachedInputPrice() Obtain <p>Cache hit model input unit price.</p>
 * @method void setCachedInputPrice(string $CachedInputPrice) Set <p>Cache hit model input unit price.</p>
 * @method string getOutputPrice() Obtain <p>Model output unit price.</p>
 * @method void setOutputPrice(string $OutputPrice) Set <p>Model output unit price.</p>
 * @method array getTiers() Obtain <p>Tiered price configuration.</p>
 * @method void setTiers(array $Tiers) Set <p>Tiered price configuration.</p>
 * @method array getTimePeriods() Obtain <p>Time-based unit price configuration.</p>
 * @method void setTimePeriods(array $TimePeriods) Set <p>Time-based unit price configuration.</p>
 * @method AIGWModelPriceDefaultPrice getDefaultPrice() Obtain <p>Default price used when time-based billing does not hit any time period.</p>
 * @method void setDefaultPrice(AIGWModelPriceDefaultPrice $DefaultPrice) Set <p>Default price used when time-based billing does not hit any time period.</p>
 */
class AIGWOfficialModelPriceItem extends AbstractModel
{
    /**
     * @var string <p>Unit price type.</p><p>Enumeration values:</p><ul><li>Fixed: fixed price</li><li>Tiered: tiered price</li></ul>
     */
    public $PriceType;

    /**
     * @var string <p>Unit price measurement unit.</p><p>Enumeration values:</p><ul><li>Per1KTokens: per 1K Tokens</li><li>Per1MTokens: per 1M Tokens</li></ul>
     */
    public $PriceUnit;

    /**
     * @var string <p>Currency unit.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul><p>Currently, only CNY is supported.</p>
     */
    public $Currency;

    /**
     * @var string <p>Model input unit price.</p>
     */
    public $InputPrice;

    /**
     * @var string <p>Cache hit model input unit price.</p>
     */
    public $CachedInputPrice;

    /**
     * @var string <p>Model output unit price.</p>
     */
    public $OutputPrice;

    /**
     * @var array <p>Tiered price configuration.</p>
     */
    public $Tiers;

    /**
     * @var array <p>Time-based unit price configuration.</p>
     */
    public $TimePeriods;

    /**
     * @var AIGWModelPriceDefaultPrice <p>Default price used when time-based billing does not hit any time period.</p>
     */
    public $DefaultPrice;

    /**
     * @param string $PriceType <p>Unit price type.</p><p>Enumeration values:</p><ul><li>Fixed: fixed price</li><li>Tiered: tiered price</li></ul>
     * @param string $PriceUnit <p>Unit price measurement unit.</p><p>Enumeration values:</p><ul><li>Per1KTokens: per 1K Tokens</li><li>Per1MTokens: per 1M Tokens</li></ul>
     * @param string $Currency <p>Currency unit.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul><p>Currently, only CNY is supported.</p>
     * @param string $InputPrice <p>Model input unit price.</p>
     * @param string $CachedInputPrice <p>Cache hit model input unit price.</p>
     * @param string $OutputPrice <p>Model output unit price.</p>
     * @param array $Tiers <p>Tiered price configuration.</p>
     * @param array $TimePeriods <p>Time-based unit price configuration.</p>
     * @param AIGWModelPriceDefaultPrice $DefaultPrice <p>Default price used when time-based billing does not hit any time period.</p>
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
        if (array_key_exists("PriceType",$param) and $param["PriceType"] !== null) {
            $this->PriceType = $param["PriceType"];
        }

        if (array_key_exists("PriceUnit",$param) and $param["PriceUnit"] !== null) {
            $this->PriceUnit = $param["PriceUnit"];
        }

        if (array_key_exists("Currency",$param) and $param["Currency"] !== null) {
            $this->Currency = $param["Currency"];
        }

        if (array_key_exists("InputPrice",$param) and $param["InputPrice"] !== null) {
            $this->InputPrice = $param["InputPrice"];
        }

        if (array_key_exists("CachedInputPrice",$param) and $param["CachedInputPrice"] !== null) {
            $this->CachedInputPrice = $param["CachedInputPrice"];
        }

        if (array_key_exists("OutputPrice",$param) and $param["OutputPrice"] !== null) {
            $this->OutputPrice = $param["OutputPrice"];
        }

        if (array_key_exists("Tiers",$param) and $param["Tiers"] !== null) {
            $this->Tiers = [];
            foreach ($param["Tiers"] as $key => $value){
                $obj = new AIGWLLMModelPriceTier();
                $obj->deserialize($value);
                array_push($this->Tiers, $obj);
            }
        }

        if (array_key_exists("TimePeriods",$param) and $param["TimePeriods"] !== null) {
            $this->TimePeriods = [];
            foreach ($param["TimePeriods"] as $key => $value){
                $obj = new AIGWModelPriceTimePeriodItem();
                $obj->deserialize($value);
                array_push($this->TimePeriods, $obj);
            }
        }

        if (array_key_exists("DefaultPrice",$param) and $param["DefaultPrice"] !== null) {
            $this->DefaultPrice = new AIGWModelPriceDefaultPrice();
            $this->DefaultPrice->deserialize($param["DefaultPrice"]);
        }
    }
}
