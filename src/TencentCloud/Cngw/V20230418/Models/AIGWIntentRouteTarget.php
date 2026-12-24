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
 * AI gateway intent secondary routing configuration
 *
 * @method array getSelectedTypes() Obtain <p>Policy for secondary routing.</p>
 * @method void setSelectedTypes(array $SelectedTypes) Set <p>Policy for secondary routing.</p>
 * @method array getWeightedConfig() Obtain <p>Weighted routing configuration.</p>
 * @method void setWeightedConfig(array $WeightedConfig) Set <p>Weighted routing configuration.</p>
 * @method AIGWLatencyPriorityConfig getLatencyPriorityConfig() Obtain <p>Delayed routing configuration.</p>
 * @method void setLatencyPriorityConfig(AIGWLatencyPriorityConfig $LatencyPriorityConfig) Set <p>Delayed routing configuration.</p>
 */
class AIGWIntentRouteTarget extends AbstractModel
{
    /**
     * @var array <p>Policy for secondary routing.</p>
     */
    public $SelectedTypes;

    /**
     * @var array <p>Weighted routing configuration.</p>
     */
    public $WeightedConfig;

    /**
     * @var AIGWLatencyPriorityConfig <p>Delayed routing configuration.</p>
     */
    public $LatencyPriorityConfig;

    /**
     * @param array $SelectedTypes <p>Policy for secondary routing.</p>
     * @param array $WeightedConfig <p>Weighted routing configuration.</p>
     * @param AIGWLatencyPriorityConfig $LatencyPriorityConfig <p>Delayed routing configuration.</p>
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
        if (array_key_exists("SelectedTypes",$param) and $param["SelectedTypes"] !== null) {
            $this->SelectedTypes = $param["SelectedTypes"];
        }

        if (array_key_exists("WeightedConfig",$param) and $param["WeightedConfig"] !== null) {
            $this->WeightedConfig = [];
            foreach ($param["WeightedConfig"] as $key => $value){
                $obj = new CloudNativeAPIGatewayLLMModelServiceRouteWeightedStrategy();
                $obj->deserialize($value);
                array_push($this->WeightedConfig, $obj);
            }
        }

        if (array_key_exists("LatencyPriorityConfig",$param) and $param["LatencyPriorityConfig"] !== null) {
            $this->LatencyPriorityConfig = new AIGWLatencyPriorityConfig();
            $this->LatencyPriorityConfig->deserialize($param["LatencyPriorityConfig"]);
        }
    }
}
