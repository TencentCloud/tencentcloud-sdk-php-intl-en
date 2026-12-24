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
 * AI gateway HTTP-to-MCP request-stage parameter rewriting configuration
 *
 * @method array getHeaders() Obtain <p>Header rewriting rule.</p>
 * @method void setHeaders(array $Headers) Set <p>Header rewriting rule.</p>
 */
class AIGWMCPServerRequestRewriteConfig extends AbstractModel
{
    /**
     * @var array <p>Header rewriting rule.</p>
     */
    public $Headers;

    /**
     * @param array $Headers <p>Header rewriting rule.</p>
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
        if (array_key_exists("Headers",$param) and $param["Headers"] !== null) {
            $this->Headers = [];
            foreach ($param["Headers"] as $key => $value){
                $obj = new AIGWMCPServerParamRewriteRule();
                $obj->deserialize($value);
                array_push($this->Headers, $obj);
            }
        }
    }
}
