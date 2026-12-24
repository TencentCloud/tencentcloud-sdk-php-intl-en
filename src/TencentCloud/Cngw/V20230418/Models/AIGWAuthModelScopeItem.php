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
 * Authorized model access scope of AI gateway
 *
 * @method string getPrincipalId() Obtain <p>Authorized subject ID, such as consumer group or consumer.</p>
 * @method void setPrincipalId(string $PrincipalId) Set <p>Authorized subject ID, such as consumer group or consumer.</p>
 * @method string getPrincipalName() Obtain <p>Authorized subject name, such as consumer group or consumer.</p>
 * @method void setPrincipalName(string $PrincipalName) Set <p>Authorized subject name, such as consumer group or consumer.</p>
 * @method AIGWModelScope getModelScope() Obtain <p>Original configuration of model scope.</p>
 * @method void setModelScope(AIGWModelScope $ModelScope) Set <p>Original configuration of model scope.</p>
 * @method array getEffectiveModelNames() Obtain <p>List of available model names after MAG expansion and order-preserving deduplication.</p>
 * @method void setEffectiveModelNames(array $EffectiveModelNames) Set <p>List of available model names after MAG expansion and order-preserving deduplication.</p>
 * @method array getEffectiveAllowedModels() Obtain <p>Final effective model and provider details.</p>
 * @method void setEffectiveAllowedModels(array $EffectiveAllowedModels) Set <p>Final effective model and provider details.</p>
 */
class AIGWAuthModelScopeItem extends AbstractModel
{
    /**
     * @var string <p>Authorized subject ID, such as consumer group or consumer.</p>
     */
    public $PrincipalId;

    /**
     * @var string <p>Authorized subject name, such as consumer group or consumer.</p>
     */
    public $PrincipalName;

    /**
     * @var AIGWModelScope <p>Original configuration of model scope.</p>
     */
    public $ModelScope;

    /**
     * @var array <p>List of available model names after MAG expansion and order-preserving deduplication.</p>
     */
    public $EffectiveModelNames;

    /**
     * @var array <p>Final effective model and provider details.</p>
     */
    public $EffectiveAllowedModels;

    /**
     * @param string $PrincipalId <p>Authorized subject ID, such as consumer group or consumer.</p>
     * @param string $PrincipalName <p>Authorized subject name, such as consumer group or consumer.</p>
     * @param AIGWModelScope $ModelScope <p>Original configuration of model scope.</p>
     * @param array $EffectiveModelNames <p>List of available model names after MAG expansion and order-preserving deduplication.</p>
     * @param array $EffectiveAllowedModels <p>Final effective model and provider details.</p>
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
        if (array_key_exists("PrincipalId",$param) and $param["PrincipalId"] !== null) {
            $this->PrincipalId = $param["PrincipalId"];
        }

        if (array_key_exists("PrincipalName",$param) and $param["PrincipalName"] !== null) {
            $this->PrincipalName = $param["PrincipalName"];
        }

        if (array_key_exists("ModelScope",$param) and $param["ModelScope"] !== null) {
            $this->ModelScope = new AIGWModelScope();
            $this->ModelScope->deserialize($param["ModelScope"]);
        }

        if (array_key_exists("EffectiveModelNames",$param) and $param["EffectiveModelNames"] !== null) {
            $this->EffectiveModelNames = $param["EffectiveModelNames"];
        }

        if (array_key_exists("EffectiveAllowedModels",$param) and $param["EffectiveAllowedModels"] !== null) {
            $this->EffectiveAllowedModels = [];
            foreach ($param["EffectiveAllowedModels"] as $key => $value){
                $obj = new AIGWAllowedModel();
                $obj->deserialize($value);
                array_push($this->EffectiveAllowedModels, $obj);
            }
        }
    }
}
