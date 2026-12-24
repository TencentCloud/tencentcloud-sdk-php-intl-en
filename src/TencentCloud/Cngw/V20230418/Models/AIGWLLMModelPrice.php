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
 * Unit price of AI gateway models.
 *
 * @method string getModelPriceId() Obtain <p>Model unit price UUID.</p>
 * @method void setModelPriceId(string $ModelPriceId) Set <p>Model unit price UUID.</p>
 * @method string getProviderName() Obtain <p>Model provider name.</p>
 * @method void setProviderName(string $ProviderName) Set <p>Model provider name.</p>
 * @method string getCustomProviderName() Obtain <p>Custom model provider name.</p>
 * @method void setCustomProviderName(string $CustomProviderName) Set <p>Custom model provider name.</p>
 * @method string getCustomProviderId() Obtain <p>Bound custom provider ID. This parameter is not returned if no provider is bound.</p>
 * @method void setCustomProviderId(string $CustomProviderId) Set <p>Bound custom provider ID. This parameter is not returned if no provider is bound.</p>
 * @method string getModelName() Obtain <p>Model name.</p>
 * @method void setModelName(string $ModelName) Set <p>Model name.</p>
 * @method string getCurrency() Obtain <p>Currency unit of the model unit price.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul><p>Currently, only CNY is supported.</p>
 * @method void setCurrency(string $Currency) Set <p>Currency unit of the model unit price.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul><p>Currently, only CNY is supported.</p>
 * @method string getInputPrice() Obtain <p>Model input unit price.</p>
 * @method void setInputPrice(string $InputPrice) Set <p>Model input unit price.</p>
 * @method string getOutputPrice() Obtain <p>Model output unit price.</p>
 * @method void setOutputPrice(string $OutputPrice) Set <p>Model output unit price.</p>
 * @method string getPriceUnit() Obtain <p>Supported pricing units include Per1KTokens, Per1MTokens, PerSecond, PerMinute, Per1KCharacters, Per10KCharacters, PerImage, PerRequest, and PerCredit. All billable items in the new format share one unit from the PriceUnits catalog.</p>
 * @method void setPriceUnit(string $PriceUnit) Set <p>Supported pricing units include Per1KTokens, Per1MTokens, PerSecond, PerMinute, Per1KCharacters, Per10KCharacters, PerImage, PerRequest, and PerCredit. All billable items in the new format share one unit from the PriceUnits catalog.</p>
 * @method string getPriceType() Obtain <p>Supported unit price types include Fixed, Tiered, and TimeBased. Multimodal pricing uses Fixed.</p>
 * @method void setPriceType(string $PriceType) Set <p>Supported unit price types include Fixed, Tiered, and TimeBased. Multimodal pricing uses Fixed.</p>
 * @method string getCachedInputPrice() Obtain <p>Model cache hit input unit price.</p>
 * @method void setCachedInputPrice(string $CachedInputPrice) Set <p>Model cache hit input unit price.</p>
 * @method string getCreateTime() Obtain <p>Creation time of the model unit price configuration.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time of the model unit price configuration.</p>
 * @method string getUpdateTime() Obtain <p>Update time of the model unit price configuration.</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Update time of the model unit price configuration.</p>
 * @method array getTiers() Obtain <p>Model tiered price configuration.</p>
 * @method void setTiers(array $Tiers) Set <p>Model tiered price configuration.</p>
 * @method AIGWOfficialModelPriceItem getOfficialPriceStatus() Obtain <p>Official current price status.</p>
 * @method void setOfficialPriceStatus(AIGWOfficialModelPriceItem $OfficialPriceStatus) Set <p>Official current price status.</p>
 * @method array getExtParams() Obtain <p>Additional parameters.</p>
 * @method void setExtParams(array $ExtParams) Set <p>Additional parameters.</p>
 * @method string getProvider() Obtain <p>Model provider.</p>
 * @method void setProvider(string $Provider) Set <p>Model provider.</p>
 * @method array getTimePeriods() Obtain <p>Time-based unit price configuration.</p>
 * @method void setTimePeriods(array $TimePeriods) Set <p>Time-based unit price configuration.</p>
 * @method AIGWModelPriceDefaultPrice getDefaultPrice() Obtain <p>Default price used when time-based billing does not hit any time period.</p>
 * @method void setDefaultPrice(AIGWModelPriceDefaultPrice $DefaultPrice) Set <p>Default price used when time-based billing does not hit any time period.</p>
 * @method string getSceneType() Obtain <p>Model billing scenarios include Chat, Embedding, Rerank, Video, ASR, TTS, and Image.</p>
 * @method void setSceneType(string $SceneType) Set <p>Model billing scenarios include Chat, Embedding, Rerank, Video, ASR, TTS, and Image.</p>
 * @method string getCatalogId() Obtain <p>ID of the billing catalog bound to the model unit price.</p>
 * @method void setCatalogId(string $CatalogId) Set <p>ID of the billing catalog bound to the model unit price.</p>
 * @method integer getCatalogVersion() Obtain <p>Billing catalog version bound to the model unit price.</p>
 * @method void setCatalogVersion(integer $CatalogVersion) Set <p>Billing catalog version bound to the model unit price.</p>
 * @method array getPriceItems() Obtain <p>Configured billable items and unit prices. All billable items share the same PriceUnit.</p>
 * @method void setPriceItems(array $PriceItems) Set <p>Configured billable items and unit prices. All billable items share the same PriceUnit.</p>
 * @method string getProviderId() Obtain <p>Provider ID. The bound custom provider ID is returned first. If no custom provider ID is bound, the catalog ID is returned. This parameter is omitted if no catalog ID is found.</p>
 * @method void setProviderId(string $ProviderId) Set <p>Provider ID. The bound custom provider ID is returned first. If no custom provider ID is bound, the catalog ID is returned. This parameter is omitted if no catalog ID is found.</p>
 */
class AIGWLLMModelPrice extends AbstractModel
{
    /**
     * @var string <p>Model unit price UUID.</p>
     */
    public $ModelPriceId;

    /**
     * @var string <p>Model provider name.</p>
     */
    public $ProviderName;

    /**
     * @var string <p>Custom model provider name.</p>
     */
    public $CustomProviderName;

    /**
     * @var string <p>Bound custom provider ID. This parameter is not returned if no provider is bound.</p>
     */
    public $CustomProviderId;

    /**
     * @var string <p>Model name.</p>
     */
    public $ModelName;

    /**
     * @var string <p>Currency unit of the model unit price.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul><p>Currently, only CNY is supported.</p>
     */
    public $Currency;

    /**
     * @var string <p>Model input unit price.</p>
     */
    public $InputPrice;

    /**
     * @var string <p>Model output unit price.</p>
     */
    public $OutputPrice;

    /**
     * @var string <p>Supported pricing units include Per1KTokens, Per1MTokens, PerSecond, PerMinute, Per1KCharacters, Per10KCharacters, PerImage, PerRequest, and PerCredit. All billable items in the new format share one unit from the PriceUnits catalog.</p>
     */
    public $PriceUnit;

    /**
     * @var string <p>Supported unit price types include Fixed, Tiered, and TimeBased. Multimodal pricing uses Fixed.</p>
     */
    public $PriceType;

    /**
     * @var string <p>Model cache hit input unit price.</p>
     */
    public $CachedInputPrice;

    /**
     * @var string <p>Creation time of the model unit price configuration.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Update time of the model unit price configuration.</p>
     */
    public $UpdateTime;

    /**
     * @var array <p>Model tiered price configuration.</p>
     */
    public $Tiers;

    /**
     * @var AIGWOfficialModelPriceItem <p>Official current price status.</p>
     */
    public $OfficialPriceStatus;

    /**
     * @var array <p>Additional parameters.</p>
     */
    public $ExtParams;

    /**
     * @var string <p>Model provider.</p>
     */
    public $Provider;

    /**
     * @var array <p>Time-based unit price configuration.</p>
     */
    public $TimePeriods;

    /**
     * @var AIGWModelPriceDefaultPrice <p>Default price used when time-based billing does not hit any time period.</p>
     */
    public $DefaultPrice;

    /**
     * @var string <p>Model billing scenarios include Chat, Embedding, Rerank, Video, ASR, TTS, and Image.</p>
     */
    public $SceneType;

    /**
     * @var string <p>ID of the billing catalog bound to the model unit price.</p>
     */
    public $CatalogId;

    /**
     * @var integer <p>Billing catalog version bound to the model unit price.</p>
     */
    public $CatalogVersion;

    /**
     * @var array <p>Configured billable items and unit prices. All billable items share the same PriceUnit.</p>
     */
    public $PriceItems;

    /**
     * @var string <p>Provider ID. The bound custom provider ID is returned first. If no custom provider ID is bound, the catalog ID is returned. This parameter is omitted if no catalog ID is found.</p>
     */
    public $ProviderId;

    /**
     * @param string $ModelPriceId <p>Model unit price UUID.</p>
     * @param string $ProviderName <p>Model provider name.</p>
     * @param string $CustomProviderName <p>Custom model provider name.</p>
     * @param string $CustomProviderId <p>Bound custom provider ID. This parameter is not returned if no provider is bound.</p>
     * @param string $ModelName <p>Model name.</p>
     * @param string $Currency <p>Currency unit of the model unit price.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul><p>Currently, only CNY is supported.</p>
     * @param string $InputPrice <p>Model input unit price.</p>
     * @param string $OutputPrice <p>Model output unit price.</p>
     * @param string $PriceUnit <p>Supported pricing units include Per1KTokens, Per1MTokens, PerSecond, PerMinute, Per1KCharacters, Per10KCharacters, PerImage, PerRequest, and PerCredit. All billable items in the new format share one unit from the PriceUnits catalog.</p>
     * @param string $PriceType <p>Supported unit price types include Fixed, Tiered, and TimeBased. Multimodal pricing uses Fixed.</p>
     * @param string $CachedInputPrice <p>Model cache hit input unit price.</p>
     * @param string $CreateTime <p>Creation time of the model unit price configuration.</p>
     * @param string $UpdateTime <p>Update time of the model unit price configuration.</p>
     * @param array $Tiers <p>Model tiered price configuration.</p>
     * @param AIGWOfficialModelPriceItem $OfficialPriceStatus <p>Official current price status.</p>
     * @param array $ExtParams <p>Additional parameters.</p>
     * @param string $Provider <p>Model provider.</p>
     * @param array $TimePeriods <p>Time-based unit price configuration.</p>
     * @param AIGWModelPriceDefaultPrice $DefaultPrice <p>Default price used when time-based billing does not hit any time period.</p>
     * @param string $SceneType <p>Model billing scenarios include Chat, Embedding, Rerank, Video, ASR, TTS, and Image.</p>
     * @param string $CatalogId <p>ID of the billing catalog bound to the model unit price.</p>
     * @param integer $CatalogVersion <p>Billing catalog version bound to the model unit price.</p>
     * @param array $PriceItems <p>Configured billable items and unit prices. All billable items share the same PriceUnit.</p>
     * @param string $ProviderId <p>Provider ID. The bound custom provider ID is returned first. If no custom provider ID is bound, the catalog ID is returned. This parameter is omitted if no catalog ID is found.</p>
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
        if (array_key_exists("ModelPriceId",$param) and $param["ModelPriceId"] !== null) {
            $this->ModelPriceId = $param["ModelPriceId"];
        }

        if (array_key_exists("ProviderName",$param) and $param["ProviderName"] !== null) {
            $this->ProviderName = $param["ProviderName"];
        }

        if (array_key_exists("CustomProviderName",$param) and $param["CustomProviderName"] !== null) {
            $this->CustomProviderName = $param["CustomProviderName"];
        }

        if (array_key_exists("CustomProviderId",$param) and $param["CustomProviderId"] !== null) {
            $this->CustomProviderId = $param["CustomProviderId"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("Currency",$param) and $param["Currency"] !== null) {
            $this->Currency = $param["Currency"];
        }

        if (array_key_exists("InputPrice",$param) and $param["InputPrice"] !== null) {
            $this->InputPrice = $param["InputPrice"];
        }

        if (array_key_exists("OutputPrice",$param) and $param["OutputPrice"] !== null) {
            $this->OutputPrice = $param["OutputPrice"];
        }

        if (array_key_exists("PriceUnit",$param) and $param["PriceUnit"] !== null) {
            $this->PriceUnit = $param["PriceUnit"];
        }

        if (array_key_exists("PriceType",$param) and $param["PriceType"] !== null) {
            $this->PriceType = $param["PriceType"];
        }

        if (array_key_exists("CachedInputPrice",$param) and $param["CachedInputPrice"] !== null) {
            $this->CachedInputPrice = $param["CachedInputPrice"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Tiers",$param) and $param["Tiers"] !== null) {
            $this->Tiers = [];
            foreach ($param["Tiers"] as $key => $value){
                $obj = new AIGWLLMModelPriceTier();
                $obj->deserialize($value);
                array_push($this->Tiers, $obj);
            }
        }

        if (array_key_exists("OfficialPriceStatus",$param) and $param["OfficialPriceStatus"] !== null) {
            $this->OfficialPriceStatus = new AIGWOfficialModelPriceItem();
            $this->OfficialPriceStatus->deserialize($param["OfficialPriceStatus"]);
        }

        if (array_key_exists("ExtParams",$param) and $param["ExtParams"] !== null) {
            $this->ExtParams = [];
            foreach ($param["ExtParams"] as $key => $value){
                $obj = new KeyValue();
                $obj->deserialize($value);
                array_push($this->ExtParams, $obj);
            }
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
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

        if (array_key_exists("ProviderId",$param) and $param["ProviderId"] !== null) {
            $this->ProviderId = $param["ProviderId"];
        }
    }
}
