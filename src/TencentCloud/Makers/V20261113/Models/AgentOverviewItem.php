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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Agent overview metric card.
 *
 * @method string getKey() Obtain <p>Metric identifier, such as agent_call, model_call, model_error_rate, model_avg_latency, token_total, and avg_token_per_model.</p>
 * @method void setKey(string $Key) Set <p>Metric identifier, such as agent_call, model_call, model_error_rate, model_avg_latency, token_total, and avg_token_per_model.</p>
 * @method string getLabel() Obtain <p>Metric display name.</p>
 * @method void setLabel(string $Label) Set <p>Metric display name.</p>
 * @method float getValue() Obtain <p>Metric value.</p>
 * @method void setValue(float $Value) Set <p>Metric value.</p>
 * @method string getUnit() Obtain <p>Unit, such as % and s.</p>
 * @method void setUnit(string $Unit) Set <p>Unit, such as % and s.</p>
 * @method float getYoy() Obtain <p>Percentage change compared to the previous period or the same period last year.</p>
 * @method void setYoy(float $Yoy) Set <p>Percentage change compared to the previous period or the same period last year.</p>
 * @method string getDeltaSemantic() Obtain <p>Change semantics: higherIsBetter or lowerIsBetter.</p>
 * @method void setDeltaSemantic(string $DeltaSemantic) Set <p>Change semantics: higherIsBetter or lowerIsBetter.</p>
 */
class AgentOverviewItem extends AbstractModel
{
    /**
     * @var string <p>Metric identifier, such as agent_call, model_call, model_error_rate, model_avg_latency, token_total, and avg_token_per_model.</p>
     */
    public $Key;

    /**
     * @var string <p>Metric display name.</p>
     */
    public $Label;

    /**
     * @var float <p>Metric value.</p>
     */
    public $Value;

    /**
     * @var string <p>Unit, such as % and s.</p>
     */
    public $Unit;

    /**
     * @var float <p>Percentage change compared to the previous period or the same period last year.</p>
     */
    public $Yoy;

    /**
     * @var string <p>Change semantics: higherIsBetter or lowerIsBetter.</p>
     */
    public $DeltaSemantic;

    /**
     * @param string $Key <p>Metric identifier, such as agent_call, model_call, model_error_rate, model_avg_latency, token_total, and avg_token_per_model.</p>
     * @param string $Label <p>Metric display name.</p>
     * @param float $Value <p>Metric value.</p>
     * @param string $Unit <p>Unit, such as % and s.</p>
     * @param float $Yoy <p>Percentage change compared to the previous period or the same period last year.</p>
     * @param string $DeltaSemantic <p>Change semantics: higherIsBetter or lowerIsBetter.</p>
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("Unit",$param) and $param["Unit"] !== null) {
            $this->Unit = $param["Unit"];
        }

        if (array_key_exists("Yoy",$param) and $param["Yoy"] !== null) {
            $this->Yoy = $param["Yoy"];
        }

        if (array_key_exists("DeltaSemantic",$param) and $param["DeltaSemantic"] !== null) {
            $this->DeltaSemantic = $param["DeltaSemantic"];
        }
    }
}
