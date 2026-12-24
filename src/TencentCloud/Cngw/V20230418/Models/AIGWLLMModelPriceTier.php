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
 * Tiered price of AI gateway models.
 *
 * @method integer getTierIndex() Obtain <p>Tier index of the tiered price.</p><p>Value range: [1, 5].</p>
 * @method void setTierIndex(integer $TierIndex) Set <p>Tier index of the tiered price.</p><p>Value range: [1, 5].</p>
 * @method integer getMinPromptTokens() Obtain <p>Minimum number of input tokens.</p>
 * @method void setMinPromptTokens(integer $MinPromptTokens) Set <p>Minimum number of input tokens.</p>
 * @method string getInputPrice() Obtain <p>Model input unit price.</p>
 * @method void setInputPrice(string $InputPrice) Set <p>Model input unit price.</p>
 * @method string getOutputPrice() Obtain <p>Model output unit price.</p>
 * @method void setOutputPrice(string $OutputPrice) Set <p>Model output unit price.</p>
 * @method integer getMaxPromptTokens() Obtain <p>Maximum number of input tokens.</p>
 * @method void setMaxPromptTokens(integer $MaxPromptTokens) Set <p>Maximum number of input tokens.</p>
 * @method string getCachedInputPrice() Obtain <p>Cache hit model input unit price.</p>
 * @method void setCachedInputPrice(string $CachedInputPrice) Set <p>Cache hit model input unit price.</p>
 */
class AIGWLLMModelPriceTier extends AbstractModel
{
    /**
     * @var integer <p>Tier index of the tiered price.</p><p>Value range: [1, 5].</p>
     */
    public $TierIndex;

    /**
     * @var integer <p>Minimum number of input tokens.</p>
     */
    public $MinPromptTokens;

    /**
     * @var string <p>Model input unit price.</p>
     */
    public $InputPrice;

    /**
     * @var string <p>Model output unit price.</p>
     */
    public $OutputPrice;

    /**
     * @var integer <p>Maximum number of input tokens.</p>
     */
    public $MaxPromptTokens;

    /**
     * @var string <p>Cache hit model input unit price.</p>
     */
    public $CachedInputPrice;

    /**
     * @param integer $TierIndex <p>Tier index of the tiered price.</p><p>Value range: [1, 5].</p>
     * @param integer $MinPromptTokens <p>Minimum number of input tokens.</p>
     * @param string $InputPrice <p>Model input unit price.</p>
     * @param string $OutputPrice <p>Model output unit price.</p>
     * @param integer $MaxPromptTokens <p>Maximum number of input tokens.</p>
     * @param string $CachedInputPrice <p>Cache hit model input unit price.</p>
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
        if (array_key_exists("TierIndex",$param) and $param["TierIndex"] !== null) {
            $this->TierIndex = $param["TierIndex"];
        }

        if (array_key_exists("MinPromptTokens",$param) and $param["MinPromptTokens"] !== null) {
            $this->MinPromptTokens = $param["MinPromptTokens"];
        }

        if (array_key_exists("InputPrice",$param) and $param["InputPrice"] !== null) {
            $this->InputPrice = $param["InputPrice"];
        }

        if (array_key_exists("OutputPrice",$param) and $param["OutputPrice"] !== null) {
            $this->OutputPrice = $param["OutputPrice"];
        }

        if (array_key_exists("MaxPromptTokens",$param) and $param["MaxPromptTokens"] !== null) {
            $this->MaxPromptTokens = $param["MaxPromptTokens"];
        }

        if (array_key_exists("CachedInputPrice",$param) and $param["CachedInputPrice"] !== null) {
            $this->CachedInputPrice = $param["CachedInputPrice"];
        }
    }
}
