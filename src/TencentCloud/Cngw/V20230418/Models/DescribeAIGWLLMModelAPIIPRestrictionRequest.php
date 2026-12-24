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
 * DescribeAIGWLLMModelAPIIPRestriction request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance id.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance id.</p>
 * @method string getModelAPIId() Obtain <p>ModelAPI ID.</p>
 * @method void setModelAPIId(string $ModelAPIId) Set <p>ModelAPI ID.</p>
 */
class DescribeAIGWLLMModelAPIIPRestrictionRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance id.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>ModelAPI ID.</p>
     */
    public $ModelAPIId;

    /**
     * @param string $GatewayId <p>Gateway instance id.</p>
     * @param string $ModelAPIId <p>ModelAPI ID.</p>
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

        if (array_key_exists("ModelAPIId",$param) and $param["ModelAPIId"] !== null) {
            $this->ModelAPIId = $param["ModelAPIId"];
        }
    }
}
