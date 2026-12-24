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
 * CLB configuration. This parameter takes effect only when the service source (ServiceSource) is specified and SourceId is not empty.
 *
 * @method string getAlgorithm() Obtain <p>Load balancing type.</p><p>Valid values:</p><ul><li>RoundRobin: round robin</li><li>WeightedRoundRobin: weighted round robin</li><li>LeastConnections: least connections</li><li>Random: random</li></ul><p>Default value: RoundRobin.</p>
 * @method void setAlgorithm(string $Algorithm) Set <p>Load balancing type.</p><p>Valid values:</p><ul><li>RoundRobin: round robin</li><li>WeightedRoundRobin: weighted round robin</li><li>LeastConnections: least connections</li><li>Random: random</li></ul><p>Default value: RoundRobin.</p>
 */
class AIGWLoadBalanceConfig extends AbstractModel
{
    /**
     * @var string <p>Load balancing type.</p><p>Valid values:</p><ul><li>RoundRobin: round robin</li><li>WeightedRoundRobin: weighted round robin</li><li>LeastConnections: least connections</li><li>Random: random</li></ul><p>Default value: RoundRobin.</p>
     */
    public $Algorithm;

    /**
     * @param string $Algorithm <p>Load balancing type.</p><p>Valid values:</p><ul><li>RoundRobin: round robin</li><li>WeightedRoundRobin: weighted round robin</li><li>LeastConnections: least connections</li><li>Random: random</li></ul><p>Default value: RoundRobin.</p>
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
        if (array_key_exists("Algorithm",$param) and $param["Algorithm"] !== null) {
            $this->Algorithm = $param["Algorithm"];
        }
    }
}
