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
 * Time window configured for a single model.
 *
 * @method string getModel() Obtain <p>Model name.</p>
 * @method void setModel(string $Model) Set <p>Model name.</p>
 * @method string getProvider() Obtain <p>Model provider identifier. Fill in as required by the corresponding API. It may be omitted in historical responses.</p>
 * @method void setProvider(string $Provider) Set <p>Model provider identifier. Fill in as required by the corresponding API. It may be omitted in historical responses.</p>
 * @method boolean getEnabled() Obtain <p>Whether to enable the time window. false indicates that the time is not limited.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Whether to enable the time window. false indicates that the time is not limited.</p>
 * @method array getRules() Obtain <p>Time window rules within the same mount point. The time window is valid if any rule is met. A maximum of 3 rules is supported.</p>
 * @method void setRules(array $Rules) Set <p>Time window rules within the same mount point. The time window is valid if any rule is met. A maximum of 3 rules is supported.</p>
 */
class AIGWModelTimeWindow extends AbstractModel
{
    /**
     * @var string <p>Model name.</p>
     */
    public $Model;

    /**
     * @var string <p>Model provider identifier. Fill in as required by the corresponding API. It may be omitted in historical responses.</p>
     */
    public $Provider;

    /**
     * @var boolean <p>Whether to enable the time window. false indicates that the time is not limited.</p>
     */
    public $Enabled;

    /**
     * @var array <p>Time window rules within the same mount point. The time window is valid if any rule is met. A maximum of 3 rules is supported.</p>
     */
    public $Rules;

    /**
     * @param string $Model <p>Model name.</p>
     * @param string $Provider <p>Model provider identifier. Fill in as required by the corresponding API. It may be omitted in historical responses.</p>
     * @param boolean $Enabled <p>Whether to enable the time window. false indicates that the time is not limited.</p>
     * @param array $Rules <p>Time window rules within the same mount point. The time window is valid if any rule is met. A maximum of 3 rules is supported.</p>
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
        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("Rules",$param) and $param["Rules"] !== null) {
            $this->Rules = [];
            foreach ($param["Rules"] as $key => $value){
                $obj = new AIGWTimeWindowRule();
                $obj->deserialize($value);
                array_push($this->Rules, $obj);
            }
        }
    }
}
