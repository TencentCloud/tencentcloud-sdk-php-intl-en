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
 * AI gateway HTTP-to-MCP parameter rewriting configuration
 *
 * @method boolean getEnable() Obtain <p>Whether to enable service-level parameter rewriting.</p>
 * @method void setEnable(boolean $Enable) Set <p>Whether to enable service-level parameter rewriting.</p>
 * @method AIGWMCPServerRequestRewriteConfig getRequest() Obtain <p>Service-level request parameter rewriting configuration.</p>
 * @method void setRequest(AIGWMCPServerRequestRewriteConfig $Request) Set <p>Service-level request parameter rewriting configuration.</p>
 */
class AIGWMCPServerParamRewriteConfig extends AbstractModel
{
    /**
     * @var boolean <p>Whether to enable service-level parameter rewriting.</p>
     */
    public $Enable;

    /**
     * @var AIGWMCPServerRequestRewriteConfig <p>Service-level request parameter rewriting configuration.</p>
     */
    public $Request;

    /**
     * @param boolean $Enable <p>Whether to enable service-level parameter rewriting.</p>
     * @param AIGWMCPServerRequestRewriteConfig $Request <p>Service-level request parameter rewriting configuration.</p>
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
        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("Request",$param) and $param["Request"] !== null) {
            $this->Request = new AIGWMCPServerRequestRewriteConfig();
            $this->Request->deserialize($param["Request"]);
        }
    }
}
