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
 * Model unit price supplier output parameters
 *
 * @method string getProvider() Obtain <p>Supplier type identifier, such as openai.</p>
 * @method void setProvider(string $Provider) Set <p>Supplier type identifier, such as openai.</p>
 * @method string getProviderName() Obtain <p>Provider name.</p>
 * @method void setProviderName(string $ProviderName) Set <p>Provider name.</p>
 */
class AIGWLLMModelPriceProvider extends AbstractModel
{
    /**
     * @var string <p>Supplier type identifier, such as openai.</p>
     */
    public $Provider;

    /**
     * @var string <p>Provider name.</p>
     */
    public $ProviderName;

    /**
     * @param string $Provider <p>Supplier type identifier, such as openai.</p>
     * @param string $ProviderName <p>Provider name.</p>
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
        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("ProviderName",$param) and $param["ProviderName"] !== null) {
            $this->ProviderName = $param["ProviderName"];
        }
    }
}
