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
 * Billing entry
 *
 * @method string getPriceName() Obtain <p>Price dimension flag. Values: Input, Output, Cache, Thinking, BatchInput, BatchOutput, BatchCache, ImageInput, ImageOutput, Search.</p>
 * @method void setPriceName(string $PriceName) Set <p>Price dimension flag. Values: Input, Output, Cache, Thinking, BatchInput, BatchOutput, BatchCache, ImageInput, ImageOutput, Search.</p>
 * @method string getDisplayName() Obtain 
 * @method void setDisplayName(string $DisplayName) Set 
 * @method string getPrice() Obtain <p>Price value.</p>
 * @method void setPrice(string $Price) Set <p>Price value.</p>
 * @method string getPriceUnit() Obtain <p>Price unit. The backend directly provides text in the current language (for example, CNY/million tokens, CNY/image, points/time).</p>
 * @method void setPriceUnit(string $PriceUnit) Set <p>Price unit. The backend directly provides text in the current language (for example, CNY/million tokens, CNY/image, points/time).</p>
 * @method string getPeakPrice() Obtain <p>Peak price. Being empty indicates no peak pricing</p>
 * @method void setPeakPrice(string $PeakPrice) Set <p>Peak price. Being empty indicates no peak pricing</p>
 * @method string getSpecification() Obtain <p>Specifications description. For example, vision/speech models have values (such as with reference video 540P, image-to-video first frame 720P, action control 1080P, audio - unspecified timbre). Other models are empty.</p>
 * @method void setSpecification(string $Specification) Set <p>Specifications description. For example, vision/speech models have values (such as with reference video 540P, image-to-video first frame 720P, action control 1080P, audio - unspecified timbre). Other models are empty.</p>
 * @method string getUsage() Obtain <p>Token amount description. For example, vision/speech models have a value (such as 62,500 Tokens for the first second, and 15,625 Tokens per second subsequently), while other models are empty.</p>
 * @method void setUsage(string $Usage) Set <p>Token amount description. For example, vision/speech models have a value (such as 62,500 Tokens for the first second, and 15,625 Tokens per second subsequently), while other models are empty.</p>
 * @method string getReferencePrice() Obtain <p>Reference/estimated charge description. For example, vision/speech models have values (such as 0.625 CNY for the first second, 0.15625 CNY for each subsequent second). Other models are empty.</p>
 * @method void setReferencePrice(string $ReferencePrice) Set <p>Reference/estimated charge description. For example, vision/speech models have values (such as 0.625 CNY for the first second, 0.15625 CNY for each subsequent second). Other models are empty.</p>
 */
class ModelChargingItem extends AbstractModel
{
    /**
     * @var string <p>Price dimension flag. Values: Input, Output, Cache, Thinking, BatchInput, BatchOutput, BatchCache, ImageInput, ImageOutput, Search.</p>
     */
    public $PriceName;

    /**
     * @var string 
     */
    public $DisplayName;

    /**
     * @var string <p>Price value.</p>
     */
    public $Price;

    /**
     * @var string <p>Price unit. The backend directly provides text in the current language (for example, CNY/million tokens, CNY/image, points/time).</p>
     */
    public $PriceUnit;

    /**
     * @var string <p>Peak price. Being empty indicates no peak pricing</p>
     */
    public $PeakPrice;

    /**
     * @var string <p>Specifications description. For example, vision/speech models have values (such as with reference video 540P, image-to-video first frame 720P, action control 1080P, audio - unspecified timbre). Other models are empty.</p>
     */
    public $Specification;

    /**
     * @var string <p>Token amount description. For example, vision/speech models have a value (such as 62,500 Tokens for the first second, and 15,625 Tokens per second subsequently), while other models are empty.</p>
     */
    public $Usage;

    /**
     * @var string <p>Reference/estimated charge description. For example, vision/speech models have values (such as 0.625 CNY for the first second, 0.15625 CNY for each subsequent second). Other models are empty.</p>
     */
    public $ReferencePrice;

    /**
     * @param string $PriceName <p>Price dimension flag. Values: Input, Output, Cache, Thinking, BatchInput, BatchOutput, BatchCache, ImageInput, ImageOutput, Search.</p>
     * @param string $DisplayName 
     * @param string $Price <p>Price value.</p>
     * @param string $PriceUnit <p>Price unit. The backend directly provides text in the current language (for example, CNY/million tokens, CNY/image, points/time).</p>
     * @param string $PeakPrice <p>Peak price. Being empty indicates no peak pricing</p>
     * @param string $Specification <p>Specifications description. For example, vision/speech models have values (such as with reference video 540P, image-to-video first frame 720P, action control 1080P, audio - unspecified timbre). Other models are empty.</p>
     * @param string $Usage <p>Token amount description. For example, vision/speech models have a value (such as 62,500 Tokens for the first second, and 15,625 Tokens per second subsequently), while other models are empty.</p>
     * @param string $ReferencePrice <p>Reference/estimated charge description. For example, vision/speech models have values (such as 0.625 CNY for the first second, 0.15625 CNY for each subsequent second). Other models are empty.</p>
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
        if (array_key_exists("PriceName",$param) and $param["PriceName"] !== null) {
            $this->PriceName = $param["PriceName"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("Price",$param) and $param["Price"] !== null) {
            $this->Price = $param["Price"];
        }

        if (array_key_exists("PriceUnit",$param) and $param["PriceUnit"] !== null) {
            $this->PriceUnit = $param["PriceUnit"];
        }

        if (array_key_exists("PeakPrice",$param) and $param["PeakPrice"] !== null) {
            $this->PeakPrice = $param["PeakPrice"];
        }

        if (array_key_exists("Specification",$param) and $param["Specification"] !== null) {
            $this->Specification = $param["Specification"];
        }

        if (array_key_exists("Usage",$param) and $param["Usage"] !== null) {
            $this->Usage = $param["Usage"];
        }

        if (array_key_exists("ReferencePrice",$param) and $param["ReferencePrice"] !== null) {
            $this->ReferencePrice = $param["ReferencePrice"];
        }
    }
}
