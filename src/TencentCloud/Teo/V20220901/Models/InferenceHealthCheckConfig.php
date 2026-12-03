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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Edge inference health check configuration.
 *
 * @method InferenceProbe getStartupProbe() Obtain <p>Startup probe.</p><p>If not specified, no startup probe check is configured.</p>
 * @method void setStartupProbe(InferenceProbe $StartupProbe) Set <p>Startup probe.</p><p>If not specified, no startup probe check is configured.</p>
 * @method InferenceProbe getLivenessProbe() Obtain <p>Liveness probe.</p><p>If not specified, no liveness probe check is configured.</p>
 * @method void setLivenessProbe(InferenceProbe $LivenessProbe) Set <p>Liveness probe.</p><p>If not specified, no liveness probe check is configured.</p>
 * @method InferenceProbe getReadinessProbe() Obtain <p>Readiness probe.</p><p>If not specified, no readiness probe check is configured.</p>
 * @method void setReadinessProbe(InferenceProbe $ReadinessProbe) Set <p>Readiness probe.</p><p>If not specified, no readiness probe check is configured.</p>
 */
class InferenceHealthCheckConfig extends AbstractModel
{
    /**
     * @var InferenceProbe <p>Startup probe.</p><p>If not specified, no startup probe check is configured.</p>
     */
    public $StartupProbe;

    /**
     * @var InferenceProbe <p>Liveness probe.</p><p>If not specified, no liveness probe check is configured.</p>
     */
    public $LivenessProbe;

    /**
     * @var InferenceProbe <p>Readiness probe.</p><p>If not specified, no readiness probe check is configured.</p>
     */
    public $ReadinessProbe;

    /**
     * @param InferenceProbe $StartupProbe <p>Startup probe.</p><p>If not specified, no startup probe check is configured.</p>
     * @param InferenceProbe $LivenessProbe <p>Liveness probe.</p><p>If not specified, no liveness probe check is configured.</p>
     * @param InferenceProbe $ReadinessProbe <p>Readiness probe.</p><p>If not specified, no readiness probe check is configured.</p>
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
        if (array_key_exists("StartupProbe",$param) and $param["StartupProbe"] !== null) {
            $this->StartupProbe = new InferenceProbe();
            $this->StartupProbe->deserialize($param["StartupProbe"]);
        }

        if (array_key_exists("LivenessProbe",$param) and $param["LivenessProbe"] !== null) {
            $this->LivenessProbe = new InferenceProbe();
            $this->LivenessProbe->deserialize($param["LivenessProbe"]);
        }

        if (array_key_exists("ReadinessProbe",$param) and $param["ReadinessProbe"] !== null) {
            $this->ReadinessProbe = new InferenceProbe();
            $this->ReadinessProbe->deserialize($param["ReadinessProbe"]);
        }
    }
}
