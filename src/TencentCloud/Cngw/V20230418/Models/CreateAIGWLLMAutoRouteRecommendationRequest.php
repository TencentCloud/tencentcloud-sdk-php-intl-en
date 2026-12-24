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
 * CreateAIGWLLMAutoRouteRecommendation request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway ID.</p>
 * @method array getModelServiceIds() Obtain <p>List of candidate ModelService IDs, 2 to 200 items, no duplicates. Each service belongs to this instance, specifies a model, and has at least one capability feature.</p>
 * @method void setModelServiceIds(array $ModelServiceIds) Set <p>List of candidate ModelService IDs, 2 to 200 items, no duplicates. Each service belongs to this instance, specifies a model, and has at least one capability feature.</p>
 */
class CreateAIGWLLMAutoRouteRecommendationRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway ID.</p>
     */
    public $GatewayId;

    /**
     * @var array <p>List of candidate ModelService IDs, 2 to 200 items, no duplicates. Each service belongs to this instance, specifies a model, and has at least one capability feature.</p>
     */
    public $ModelServiceIds;

    /**
     * @param string $GatewayId <p>Gateway ID.</p>
     * @param array $ModelServiceIds <p>List of candidate ModelService IDs, 2 to 200 items, no duplicates. Each service belongs to this instance, specifies a model, and has at least one capability feature.</p>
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

        if (array_key_exists("ModelServiceIds",$param) and $param["ModelServiceIds"] !== null) {
            $this->ModelServiceIds = $param["ModelServiceIds"];
        }
    }
}
