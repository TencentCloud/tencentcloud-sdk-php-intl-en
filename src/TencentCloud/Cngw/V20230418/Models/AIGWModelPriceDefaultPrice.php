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
 * Default price used when time-based pricing does not match any time period.
 *
 * @method string getInputPrice() Obtain <p>Model input unit price.</p>
 * @method void setInputPrice(string $InputPrice) Set <p>Model input unit price.</p>
 * @method string getCachedInputPrice() Obtain <p>Model cache hit input unit price.</p>
 * @method void setCachedInputPrice(string $CachedInputPrice) Set <p>Model cache hit input unit price.</p>
 * @method string getOutputPrice() Obtain <p>Model output unit price.</p>
 * @method void setOutputPrice(string $OutputPrice) Set <p>Model output unit price.</p>
 */
class AIGWModelPriceDefaultPrice extends AbstractModel
{
    /**
     * @var string <p>Model input unit price.</p>
     */
    public $InputPrice;

    /**
     * @var string <p>Model cache hit input unit price.</p>
     */
    public $CachedInputPrice;

    /**
     * @var string <p>Model output unit price.</p>
     */
    public $OutputPrice;

    /**
     * @param string $InputPrice <p>Model input unit price.</p>
     * @param string $CachedInputPrice <p>Model cache hit input unit price.</p>
     * @param string $OutputPrice <p>Model output unit price.</p>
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
        if (array_key_exists("InputPrice",$param) and $param["InputPrice"] !== null) {
            $this->InputPrice = $param["InputPrice"];
        }

        if (array_key_exists("CachedInputPrice",$param) and $param["CachedInputPrice"] !== null) {
            $this->CachedInputPrice = $param["CachedInputPrice"];
        }

        if (array_key_exists("OutputPrice",$param) and $param["OutputPrice"] !== null) {
            $this->OutputPrice = $param["OutputPrice"];
        }
    }
}
