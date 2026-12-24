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
 * DeleteAIGWLLMCustomModel request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getCustomModelId() Obtain <p>Custom model ID. It starts with cm- and the rest can only contain letters, digits, hyphens (-), underscores (_), and periods (.), and it must belong to this instance. The ID returned by the create API is cm- plus 8 hexadecimal characters.</p>
 * @method void setCustomModelId(string $CustomModelId) Set <p>Custom model ID. It starts with cm- and the rest can only contain letters, digits, hyphens (-), underscores (_), and periods (.), and it must belong to this instance. The ID returned by the create API is cm- plus 8 hexadecimal characters.</p>
 */
class DeleteAIGWLLMCustomModelRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Custom model ID. It starts with cm- and the rest can only contain letters, digits, hyphens (-), underscores (_), and periods (.), and it must belong to this instance. The ID returned by the create API is cm- plus 8 hexadecimal characters.</p>
     */
    public $CustomModelId;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $CustomModelId <p>Custom model ID. It starts with cm- and the rest can only contain letters, digits, hyphens (-), underscores (_), and periods (.), and it must belong to this instance. The ID returned by the create API is cm- plus 8 hexadecimal characters.</p>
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

        if (array_key_exists("CustomModelId",$param) and $param["CustomModelId"] !== null) {
            $this->CustomModelId = $param["CustomModelId"];
        }
    }
}
