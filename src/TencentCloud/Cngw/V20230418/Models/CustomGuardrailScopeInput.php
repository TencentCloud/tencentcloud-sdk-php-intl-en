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
 * Effective scope of the custom guardrail.
 *
 * @method string getBindType() Obtain <p>Binding method: resource explicitly specifies the business resource; global covers the currently supported business resources in the gateway, is associated by the platform to its Kong Route, and coordinates binding as supported resources change. It does not create an independent Kong global plugin. The same Route cannot be occupied by multiple custom guardrail policies at the same time.</p>
 * @method void setBindType(string $BindType) Set <p>Binding method: resource explicitly specifies the business resource; global covers the currently supported business resources in the gateway, is associated by the platform to its Kong Route, and coordinates binding as supported resources change. It does not create an independent Kong global plugin. The same Route cannot be occupied by multiple custom guardrail policies at the same time.</p>
 * @method array getResources() Obtain <p>Required when BindType=resource. 1 to 200 resources. The ResourceType/ResourceId combination must not be duplicated. When BindType=global, do not specify resources or pass []. When Scope is passed in Modify, the entire scope is replaced, not incrementally appended. Dify/Custom Agent and Legacy SSE MCP are not included for now.</p>
 * @method void setResources(array $Resources) Set <p>Required when BindType=resource. 1 to 200 resources. The ResourceType/ResourceId combination must not be duplicated. When BindType=global, do not specify resources or pass []. When Scope is passed in Modify, the entire scope is replaced, not incrementally appended. Dify/Custom Agent and Legacy SSE MCP are not included for now.</p>
 */
class CustomGuardrailScopeInput extends AbstractModel
{
    /**
     * @var string <p>Binding method: resource explicitly specifies the business resource; global covers the currently supported business resources in the gateway, is associated by the platform to its Kong Route, and coordinates binding as supported resources change. It does not create an independent Kong global plugin. The same Route cannot be occupied by multiple custom guardrail policies at the same time.</p>
     */
    public $BindType;

    /**
     * @var array <p>Required when BindType=resource. 1 to 200 resources. The ResourceType/ResourceId combination must not be duplicated. When BindType=global, do not specify resources or pass []. When Scope is passed in Modify, the entire scope is replaced, not incrementally appended. Dify/Custom Agent and Legacy SSE MCP are not included for now.</p>
     */
    public $Resources;

    /**
     * @param string $BindType <p>Binding method: resource explicitly specifies the business resource; global covers the currently supported business resources in the gateway, is associated by the platform to its Kong Route, and coordinates binding as supported resources change. It does not create an independent Kong global plugin. The same Route cannot be occupied by multiple custom guardrail policies at the same time.</p>
     * @param array $Resources <p>Required when BindType=resource. 1 to 200 resources. The ResourceType/ResourceId combination must not be duplicated. When BindType=global, do not specify resources or pass []. When Scope is passed in Modify, the entire scope is replaced, not incrementally appended. Dify/Custom Agent and Legacy SSE MCP are not included for now.</p>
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
        if (array_key_exists("BindType",$param) and $param["BindType"] !== null) {
            $this->BindType = $param["BindType"];
        }

        if (array_key_exists("Resources",$param) and $param["Resources"] !== null) {
            $this->Resources = [];
            foreach ($param["Resources"] as $key => $value){
                $obj = new CustomGuardrailResourceRefInput();
                $obj->deserialize($value);
                array_push($this->Resources, $obj);
            }
        }
    }
}
