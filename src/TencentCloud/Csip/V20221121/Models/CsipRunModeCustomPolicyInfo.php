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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Currently effective custom client runtime policy parameters
 *
 * @method integer getCpu() Obtain <p>CPU limit</p>
 * @method void setCpu(integer $Cpu) Set <p>CPU limit</p>
 * @method integer getMemory() Obtain <p>Memory limit (MB)</p>
 * @method void setMemory(integer $Memory) Set <p>Memory limit (MB)</p>
 * @method integer getNetworkPps() Obtain <p>Network packet rate limit (pps)</p>
 * @method void setNetworkPps(integer $NetworkPps) Set <p>Network packet rate limit (pps)</p>
 */
class CsipRunModeCustomPolicyInfo extends AbstractModel
{
    /**
     * @var integer <p>CPU limit</p>
     */
    public $Cpu;

    /**
     * @var integer <p>Memory limit (MB)</p>
     */
    public $Memory;

    /**
     * @var integer <p>Network packet rate limit (pps)</p>
     */
    public $NetworkPps;

    /**
     * @param integer $Cpu <p>CPU limit</p>
     * @param integer $Memory <p>Memory limit (MB)</p>
     * @param integer $NetworkPps <p>Network packet rate limit (pps)</p>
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
        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("NetworkPps",$param) and $param["NetworkPps"] !== null) {
            $this->NetworkPps = $param["NetworkPps"];
        }
    }
}
