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
 * AI gateway custom Header credential configuration
 *
 * @method string getHeaderName() Obtain <p>Header name.</p>
 * @method void setHeaderName(string $HeaderName) Set <p>Header name.</p>
 * @method string getHeaderValue() Obtain <p>Header value.</p>
 * @method void setHeaderValue(string $HeaderValue) Set <p>Header value.</p>
 */
class AIGWCustomHeaderCredentialConfig extends AbstractModel
{
    /**
     * @var string <p>Header name.</p>
     */
    public $HeaderName;

    /**
     * @var string <p>Header value.</p>
     */
    public $HeaderValue;

    /**
     * @param string $HeaderName <p>Header name.</p>
     * @param string $HeaderValue <p>Header value.</p>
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
        if (array_key_exists("HeaderName",$param) and $param["HeaderName"] !== null) {
            $this->HeaderName = $param["HeaderName"];
        }

        if (array_key_exists("HeaderValue",$param) and $param["HeaderValue"] !== null) {
            $this->HeaderValue = $param["HeaderValue"];
        }
    }
}
