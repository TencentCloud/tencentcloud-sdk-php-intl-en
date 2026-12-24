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
 * Custom guardrail processing behavior configuration.
 *
 * @method string getDirection() Obtain <p>Detection direction. Valid values: input, output, and both.</p>
 * @method void setDirection(string $Direction) Set <p>Detection direction. Valid values: input, output, and both.</p>
 * @method string getHandleAction() Obtain <p>Action after a hit. block performs blocking or output replacement that meets the conditions. observe only observes and records hits without performing blocking or replacement. The default value is block. Review call exceptions are handled by FailureMode. Do not treat observe as unconditional pass-through for all failures.</p>
 * @method void setHandleAction(string $HandleAction) Set <p>Action after a hit. block performs blocking or output replacement that meets the conditions. observe only observes and records hits without performing blocking or replacement. The default value is block. Review call exceptions are handled by FailureMode. Do not treat observe as unconditional pass-through for all failures.</p>
 * @method integer getTimeoutMs() Obtain <p>Review call timeout, in milliseconds. The value range is 50–5000. The default value is 500. This is not the total duration limit for the entire model generation/SSE connection. For streaming, review HTTP calls are made separately for multiple batches. Set this parameter based on the engine network and processing time. In the example, 5000 is an explicit test value, not the default value.</p>
 * @method void setTimeoutMs(integer $TimeoutMs) Set <p>Review call timeout, in milliseconds. The value range is 50–5000. The default value is 500. This is not the total duration limit for the entire model generation/SSE connection. For streaming, review HTTP calls are made separately for multiple batches. Set this parameter based on the engine network and processing time. In the example, 5000 is an explicit test value, not the default value.</p>
 * @method string getFailureMode() Obtain <p>When errors occur in the review service or review relay, they are handled according to this policy. open allows the request, while closed blocks it.</p>
 * @method void setFailureMode(string $FailureMode) Set <p>When errors occur in the review service or review relay, they are handled according to this policy. open allows the request, while closed blocks it.</p>
 */
class CustomGuardrailBehaviorConfig extends AbstractModel
{
    /**
     * @var string <p>Detection direction. Valid values: input, output, and both.</p>
     */
    public $Direction;

    /**
     * @var string <p>Action after a hit. block performs blocking or output replacement that meets the conditions. observe only observes and records hits without performing blocking or replacement. The default value is block. Review call exceptions are handled by FailureMode. Do not treat observe as unconditional pass-through for all failures.</p>
     */
    public $HandleAction;

    /**
     * @var integer <p>Review call timeout, in milliseconds. The value range is 50–5000. The default value is 500. This is not the total duration limit for the entire model generation/SSE connection. For streaming, review HTTP calls are made separately for multiple batches. Set this parameter based on the engine network and processing time. In the example, 5000 is an explicit test value, not the default value.</p>
     */
    public $TimeoutMs;

    /**
     * @var string <p>When errors occur in the review service or review relay, they are handled according to this policy. open allows the request, while closed blocks it.</p>
     */
    public $FailureMode;

    /**
     * @param string $Direction <p>Detection direction. Valid values: input, output, and both.</p>
     * @param string $HandleAction <p>Action after a hit. block performs blocking or output replacement that meets the conditions. observe only observes and records hits without performing blocking or replacement. The default value is block. Review call exceptions are handled by FailureMode. Do not treat observe as unconditional pass-through for all failures.</p>
     * @param integer $TimeoutMs <p>Review call timeout, in milliseconds. The value range is 50–5000. The default value is 500. This is not the total duration limit for the entire model generation/SSE connection. For streaming, review HTTP calls are made separately for multiple batches. Set this parameter based on the engine network and processing time. In the example, 5000 is an explicit test value, not the default value.</p>
     * @param string $FailureMode <p>When errors occur in the review service or review relay, they are handled according to this policy. open allows the request, while closed blocks it.</p>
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
        if (array_key_exists("Direction",$param) and $param["Direction"] !== null) {
            $this->Direction = $param["Direction"];
        }

        if (array_key_exists("HandleAction",$param) and $param["HandleAction"] !== null) {
            $this->HandleAction = $param["HandleAction"];
        }

        if (array_key_exists("TimeoutMs",$param) and $param["TimeoutMs"] !== null) {
            $this->TimeoutMs = $param["TimeoutMs"];
        }

        if (array_key_exists("FailureMode",$param) and $param["FailureMode"] !== null) {
            $this->FailureMode = $param["FailureMode"];
        }
    }
}
