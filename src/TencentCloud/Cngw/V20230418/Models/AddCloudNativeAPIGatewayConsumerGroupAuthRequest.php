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
 * AddCloudNativeAPIGatewayConsumerGroupAuth request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance id.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance id.</p>
 * @method string getResourceType() Obtain <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
 * @method void setResourceType(string $ResourceType) Set <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
 * @method string getResourceId() Obtain <p>ID of the corresponding resource.</p><ul><li>When ResourceType=ModelAPI, it is the model API ID.</li><li>When ResourceType=MCPServer, it is the MCP Server ID.</li></ul>
 * @method void setResourceId(string $ResourceId) Set <p>ID of the corresponding resource.</p><ul><li>When ResourceType=ModelAPI, it is the model API ID.</li><li>When ResourceType=MCPServer, it is the MCP Server ID.</li></ul>
 * @method array getConsumerGroupIds() Obtain <p>List of consumer group IDs (each ID starting with cg-), with a length of 1 to 10.</p>
 * @method void setConsumerGroupIds(array $ConsumerGroupIds) Set <p>List of consumer group IDs (each ID starting with cg-), with a length of 1 to 10.</p>
 * @method array getModelScopes() Obtain <p>Available scope of the AI gateway model.</p>
 * @method void setModelScopes(array $ModelScopes) Set <p>Available scope of the AI gateway model.</p>
 */
class AddCloudNativeAPIGatewayConsumerGroupAuthRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance id.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>ID of the corresponding resource.</p><ul><li>When ResourceType=ModelAPI, it is the model API ID.</li><li>When ResourceType=MCPServer, it is the MCP Server ID.</li></ul>
     */
    public $ResourceId;

    /**
     * @var array <p>List of consumer group IDs (each ID starting with cg-), with a length of 1 to 10.</p>
     */
    public $ConsumerGroupIds;

    /**
     * @var array <p>Available scope of the AI gateway model.</p>
     */
    public $ModelScopes;

    /**
     * @param string $GatewayId <p>Gateway instance id.</p>
     * @param string $ResourceType <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
     * @param string $ResourceId <p>ID of the corresponding resource.</p><ul><li>When ResourceType=ModelAPI, it is the model API ID.</li><li>When ResourceType=MCPServer, it is the MCP Server ID.</li></ul>
     * @param array $ConsumerGroupIds <p>List of consumer group IDs (each ID starting with cg-), with a length of 1 to 10.</p>
     * @param array $ModelScopes <p>Available scope of the AI gateway model.</p>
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

        if (array_key_exists("ConsumerGroupIds",$param) and $param["ConsumerGroupIds"] !== null) {
            $this->ConsumerGroupIds = $param["ConsumerGroupIds"];
        }

        if (array_key_exists("ModelScopes",$param) and $param["ModelScopes"] !== null) {
            $this->ModelScopes = [];
            foreach ($param["ModelScopes"] as $key => $value){
                $obj = new AIGWModelScope();
                $obj->deserialize($value);
                array_push($this->ModelScopes, $obj);
            }
        }
    }
}
