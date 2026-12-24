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
 * DescribeCloudNativeAPIGatewayLLMCache request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getResourceType() Obtain <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
 * @method void setResourceType(string $ResourceType) Set <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
 * @method string getResourceId() Obtain <p>Resource ID.</p>
 * @method void setResourceId(string $ResourceId) Set <p>Resource ID.</p>
 */
class DescribeCloudNativeAPIGatewayLLMCacheRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>Resource ID.</p>
     */
    public $ResourceId;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $ResourceType <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
     * @param string $ResourceId <p>Resource ID.</p>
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

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }
    }
}
