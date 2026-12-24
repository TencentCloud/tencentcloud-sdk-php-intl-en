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
 * Custom guardrail business resource reference.
 *
 * @method string getResourceType() Obtain <p>Business resource type to be reviewed: model_api (Model API); mcp_server (MCP Server, currently supporting Streamable HTTP); agent_api (Agent API, currently supporting A2A).</p>
 * @method void setResourceType(string $ResourceType) Set <p>Business resource type to be reviewed: model_api (Model API); mcp_server (MCP Server, currently supporting Streamable HTTP); agent_api (Agent API, currently supporting A2A).</p>
 * @method string getResourceId() Obtain <p>ID of the managed business resource of the above type. It can be obtained from DescribeAIGWCustomGuardrailBindableResources. It is neither the review engine ServiceId nor the Kong RouteId. Use the ID returned by the API as is.</p>
 * @method void setResourceId(string $ResourceId) Set <p>ID of the managed business resource of the above type. It can be obtained from DescribeAIGWCustomGuardrailBindableResources. It is neither the review engine ServiceId nor the Kong RouteId. Use the ID returned by the API as is.</p>
 */
class CustomGuardrailResourceRefInput extends AbstractModel
{
    /**
     * @var string <p>Business resource type to be reviewed: model_api (Model API); mcp_server (MCP Server, currently supporting Streamable HTTP); agent_api (Agent API, currently supporting A2A).</p>
     */
    public $ResourceType;

    /**
     * @var string <p>ID of the managed business resource of the above type. It can be obtained from DescribeAIGWCustomGuardrailBindableResources. It is neither the review engine ServiceId nor the Kong RouteId. Use the ID returned by the API as is.</p>
     */
    public $ResourceId;

    /**
     * @param string $ResourceType <p>Business resource type to be reviewed: model_api (Model API); mcp_server (MCP Server, currently supporting Streamable HTTP); agent_api (Agent API, currently supporting A2A).</p>
     * @param string $ResourceId <p>ID of the managed business resource of the above type. It can be obtained from DescribeAIGWCustomGuardrailBindableResources. It is neither the review engine ServiceId nor the Kong RouteId. Use the ID returned by the API as is.</p>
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
        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }
    }
}
