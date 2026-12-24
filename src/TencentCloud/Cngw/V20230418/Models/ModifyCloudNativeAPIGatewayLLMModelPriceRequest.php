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
 * ModifyCloudNativeAPIGatewayLLMModelPrice request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method integer getId() Obtain <p>Model unit price configuration Id.</p>
 * @method void setId(integer $Id) Set <p>Model unit price configuration Id.</p>
 * @method string getModelPriceId() Obtain <p>Model unit price configuration UUID.</p>
 * @method void setModelPriceId(string $ModelPriceId) Set <p>Model unit price configuration UUID.</p>
 * @method string getInputPrice() Obtain <p>Model input unit price.</p>
 * @method void setInputPrice(string $InputPrice) Set <p>Model input unit price.</p>
 * @method string getOutputPrice() Obtain <p>Model output unit price.</p>
 * @method void setOutputPrice(string $OutputPrice) Set <p>Model output unit price.</p>
 * @method string getPriceType() Obtain <p>Supported unit price types include Fixed, Tiered, and TimeBased. Multimodal pricing supports only Fixed.</p>
 * @method void setPriceType(string $PriceType) Set <p>Supported unit price types include Fixed, Tiered, and TimeBased. Multimodal pricing supports only Fixed.</p>
 * @method string getPriceUnit() Obtain <p>Supported pricing units include Per1KTokens, Per1MTokens, PerSecond, PerMinute, Per1KCharacters, Per10KCharacters, PerImage, PerRequest, and PerCredit. All billable items in the new format share one unit from the PriceUnits catalog.</p>
 * @method void setPriceUnit(string $PriceUnit) Set <p>Supported pricing units include Per1KTokens, Per1MTokens, PerSecond, PerMinute, Per1KCharacters, Per10KCharacters, PerImage, PerRequest, and PerCredit. All billable items in the new format share one unit from the PriceUnits catalog.</p>
 * @method string getCurrency() Obtain <p>Currency unit. Currently, only CNY is supported.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul>
 * @method void setCurrency(string $Currency) Set <p>Currency unit. Currently, only CNY is supported.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul>
 * @method string getCachedInputPrice() Obtain <p>Model cache hit input unit price.</p>
 * @method void setCachedInputPrice(string $CachedInputPrice) Set <p>Model cache hit input unit price.</p>
 * @method array getTiers() Obtain <p>Model tiered price configuration.</p>
 * @method void setTiers(array $Tiers) Set <p>Model tiered price configuration.</p>
 * @method string getProvider() Obtain <p>Model provider type.</p>
 * @method void setProvider(string $Provider) Set <p>Model provider type.</p>
 * @method string getModelName() Obtain <p>Model name.</p>
 * @method void setModelName(string $ModelName) Set <p>Model name.</p>
 * @method string getCustomProviderName() Obtain <p>Custom model provider name.</p>
 * @method void setCustomProviderName(string $CustomProviderName) Set <p>Custom model provider name.</p>
 * @method string getCustomProviderId() Obtain <p>Custom provider ID. Only IDs with the provider- prefix are bound. If this parameter is not passed or is an empty string, no binding is performed. Other values are ignored and are neither stored nor delivered.</p>
 * @method void setCustomProviderId(string $CustomProviderId) Set <p>Custom provider ID. Only IDs with the provider- prefix are bound. If this parameter is not passed or is an empty string, no binding is performed. Other values are ignored and are neither stored nor delivered.</p>
 * @method array getExtParams() Obtain <p>List of additional information.</p>
 * @method void setExtParams(array $ExtParams) Set <p>List of additional information.</p>
 * @method array getTimePeriods() Obtain <p>Time-based unit price configuration.</p>
 * @method void setTimePeriods(array $TimePeriods) Set <p>Time-based unit price configuration.</p>
 * @method AIGWModelPriceDefaultPrice getDefaultPrice() Obtain <p>Default unit price when time-based billing hits any time period.</p>
 * @method void setDefaultPrice(AIGWModelPriceDefaultPrice $DefaultPrice) Set <p>Default unit price when time-based billing hits any time period.</p>
 * @method string getSceneType() Obtain <p>For models with existing multimodal unit prices, the value passed in must be consistent with the original value.</p>
 * @method void setSceneType(string $SceneType) Set <p>For models with existing multimodal unit prices, the value passed in must be consistent with the original value.</p>
 * @method string getCatalogId() Obtain <p>Catalog ID bound to existing multimodal unit prices. The value passed in must be consistent with the original value.</p>
 * @method void setCatalogId(string $CatalogId) Set <p>Catalog ID bound to existing multimodal unit prices. The value passed in must be consistent with the original value.</p>
 * @method integer getCatalogVersion() Obtain <p>Catalog version bound to existing multimodal unit prices. The value passed in must be consistent with the original value.</p>
 * @method void setCatalogVersion(integer $CatalogVersion) Set <p>Catalog version bound to existing multimodal unit prices. The value passed in must be consistent with the original value.</p>
 * @method array getPriceItems() Obtain <p>When passed in, the original list is completely replaced with 1 to 256 catalog billable items, with a maximum of 65535 bytes after serialization.</p>
 * @method void setPriceItems(array $PriceItems) Set <p>When passed in, the original list is completely replaced with 1 to 256 catalog billable items, with a maximum of 65535 bytes after serialization.</p>
 */
class ModifyCloudNativeAPIGatewayLLMModelPriceRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>Model unit price configuration Id.</p>
     * @deprecated
     */
    public $Id;

    /**
     * @var string <p>Model unit price configuration UUID.</p>
     */
    public $ModelPriceId;

    /**
     * @var string <p>Model input unit price.</p>
     */
    public $InputPrice;

    /**
     * @var string <p>Model output unit price.</p>
     */
    public $OutputPrice;

    /**
     * @var string <p>Supported unit price types include Fixed, Tiered, and TimeBased. Multimodal pricing supports only Fixed.</p>
     */
    public $PriceType;

    /**
     * @var string <p>Supported pricing units include Per1KTokens, Per1MTokens, PerSecond, PerMinute, Per1KCharacters, Per10KCharacters, PerImage, PerRequest, and PerCredit. All billable items in the new format share one unit from the PriceUnits catalog.</p>
     */
    public $PriceUnit;

    /**
     * @var string <p>Currency unit. Currently, only CNY is supported.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul>
     */
    public $Currency;

    /**
     * @var string <p>Model cache hit input unit price.</p>
     */
    public $CachedInputPrice;

    /**
     * @var array <p>Model tiered price configuration.</p>
     */
    public $Tiers;

    /**
     * @var string <p>Model provider type.</p>
     */
    public $Provider;

    /**
     * @var string <p>Model name.</p>
     */
    public $ModelName;

    /**
     * @var string <p>Custom model provider name.</p>
     */
    public $CustomProviderName;

    /**
     * @var string <p>Custom provider ID. Only IDs with the provider- prefix are bound. If this parameter is not passed or is an empty string, no binding is performed. Other values are ignored and are neither stored nor delivered.</p>
     */
    public $CustomProviderId;

    /**
     * @var array <p>List of additional information.</p>
     */
    public $ExtParams;

    /**
     * @var array <p>Time-based unit price configuration.</p>
     */
    public $TimePeriods;

    /**
     * @var AIGWModelPriceDefaultPrice <p>Default unit price when time-based billing hits any time period.</p>
     */
    public $DefaultPrice;

    /**
     * @var string <p>For models with existing multimodal unit prices, the value passed in must be consistent with the original value.</p>
     */
    public $SceneType;

    /**
     * @var string <p>Catalog ID bound to existing multimodal unit prices. The value passed in must be consistent with the original value.</p>
     */
    public $CatalogId;

    /**
     * @var integer <p>Catalog version bound to existing multimodal unit prices. The value passed in must be consistent with the original value.</p>
     */
    public $CatalogVersion;

    /**
     * @var array <p>When passed in, the original list is completely replaced with 1 to 256 catalog billable items, with a maximum of 65535 bytes after serialization.</p>
     */
    public $PriceItems;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param integer $Id <p>Model unit price configuration Id.</p>
     * @param string $ModelPriceId <p>Model unit price configuration UUID.</p>
     * @param string $InputPrice <p>Model input unit price.</p>
     * @param string $OutputPrice <p>Model output unit price.</p>
     * @param string $PriceType <p>Supported unit price types include Fixed, Tiered, and TimeBased. Multimodal pricing supports only Fixed.</p>
     * @param string $PriceUnit <p>Supported pricing units include Per1KTokens, Per1MTokens, PerSecond, PerMinute, Per1KCharacters, Per10KCharacters, PerImage, PerRequest, and PerCredit. All billable items in the new format share one unit from the PriceUnits catalog.</p>
     * @param string $Currency <p>Currency unit. Currently, only CNY is supported.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul>
     * @param string $CachedInputPrice <p>Model cache hit input unit price.</p>
     * @param array $Tiers <p>Model tiered price configuration.</p>
     * @param string $Provider <p>Model provider type.</p>
     * @param string $ModelName <p>Model name.</p>
     * @param string $CustomProviderName <p>Custom model provider name.</p>
     * @param string $CustomProviderId <p>Custom provider ID. Only IDs with the provider- prefix are bound. If this parameter is not passed or is an empty string, no binding is performed. Other values are ignored and are neither stored nor delivered.</p>
     * @param array $ExtParams <p>List of additional information.</p>
     * @param array $TimePeriods <p>Time-based unit price configuration.</p>
     * @param AIGWModelPriceDefaultPrice $DefaultPrice <p>Default unit price when time-based billing hits any time period.</p>
     * @param string $SceneType <p>For models with existing multimodal unit prices, the value passed in must be consistent with the original value.</p>
     * @param string $CatalogId <p>Catalog ID bound to existing multimodal unit prices. The value passed in must be consistent with the original value.</p>
     * @param integer $CatalogVersion <p>Catalog version bound to existing multimodal unit prices. The value passed in must be consistent with the original value.</p>
     * @param array $PriceItems <p>When passed in, the original list is completely replaced with 1 to 256 catalog billable items, with a maximum of 65535 bytes after serialization.</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("ModelPriceId",$param) and $param["ModelPriceId"] !== null) {
            $this->ModelPriceId = $param["ModelPriceId"];
        }

        if (array_key_exists("InputPrice",$param) and $param["InputPrice"] !== null) {
            $this->InputPrice = $param["InputPrice"];
        }

        if (array_key_exists("OutputPrice",$param) and $param["OutputPrice"] !== null) {
            $this->OutputPrice = $param["OutputPrice"];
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

        if (array_key_exists("CachedInputPrice",$param) and $param["CachedInputPrice"] !== null) {
            $this->CachedInputPrice = $param["CachedInputPrice"];
        }

        if (array_key_exists("Tiers",$param) and $param["Tiers"] !== null) {
            $this->Tiers = [];
            foreach ($param["Tiers"] as $key => $value){
                $obj = new AIGWLLMModelPriceTier();
                $obj->deserialize($value);
                array_push($this->Tiers, $obj);
            }
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("CustomProviderName",$param) and $param["CustomProviderName"] !== null) {
            $this->CustomProviderName = $param["CustomProviderName"];
        }

        if (array_key_exists("CustomProviderId",$param) and $param["CustomProviderId"] !== null) {
            $this->CustomProviderId = $param["CustomProviderId"];
        }

        if (array_key_exists("ExtParams",$param) and $param["ExtParams"] !== null) {
            $this->ExtParams = [];
            foreach ($param["ExtParams"] as $key => $value){
                $obj = new KeyValue();
                $obj->deserialize($value);
                array_push($this->ExtParams, $obj);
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

        if (array_key_exists("SceneType",$param) and $param["SceneType"] !== null) {
            $this->SceneType = $param["SceneType"];
        }

        if (array_key_exists("CatalogId",$param) and $param["CatalogId"] !== null) {
            $this->CatalogId = $param["CatalogId"];
        }

        if (array_key_exists("CatalogVersion",$param) and $param["CatalogVersion"] !== null) {
            $this->CatalogVersion = $param["CatalogVersion"];
        }

        if (array_key_exists("PriceItems",$param) and $param["PriceItems"] !== null) {
            $this->PriceItems = [];
            foreach ($param["PriceItems"] as $key => $value){
                $obj = new AIGWLLMModelPriceBillingItem();
                $obj->deserialize($value);
                array_push($this->PriceItems, $obj);
            }
        }
    }
}
