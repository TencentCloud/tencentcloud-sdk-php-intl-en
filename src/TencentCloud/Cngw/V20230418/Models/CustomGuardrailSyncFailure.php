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
 * Synchronization failure information of custom guardrail resources.
 *
 * @method string getResourceType() Obtain <p>Resource type. If the error is at the policy level, this value is policy.</p>
 * @method void setResourceType(string $ResourceType) Set <p>Resource type. If the error is at the policy level, this value is policy.</p>
 * @method string getResourceId() Obtain <p>Resource ID.</p>
 * @method void setResourceId(string $ResourceId) Set <p>Resource ID.</p>
 * @method string getRouteId() Obtain <p>Underlying Kong Route ID.</p>
 * @method void setRouteId(string $RouteId) Set <p>Underlying Kong Route ID.</p>
 * @method string getError() Obtain <p>Error summary.</p>
 * @method void setError(string $Error) Set <p>Error summary.</p>
 */
class CustomGuardrailSyncFailure extends AbstractModel
{
    /**
     * @var string <p>Resource type. If the error is at the policy level, this value is policy.</p>
     */
    public $ResourceType;

    /**
     * @var string <p>Resource ID.</p>
     */
    public $ResourceId;

    /**
     * @var string <p>Underlying Kong Route ID.</p>
     */
    public $RouteId;

    /**
     * @var string <p>Error summary.</p>
     */
    public $Error;

    /**
     * @param string $ResourceType <p>Resource type. If the error is at the policy level, this value is policy.</p>
     * @param string $ResourceId <p>Resource ID.</p>
     * @param string $RouteId <p>Underlying Kong Route ID.</p>
     * @param string $Error <p>Error summary.</p>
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

        if (array_key_exists("RouteId",$param) and $param["RouteId"] !== null) {
            $this->RouteId = $param["RouteId"];
        }

        if (array_key_exists("Error",$param) and $param["Error"] !== null) {
            $this->Error = $param["Error"];
        }
    }
}
