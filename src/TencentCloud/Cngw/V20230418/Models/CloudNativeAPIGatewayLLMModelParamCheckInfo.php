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
 * LLM-model parameter check information.
 *
 * @method array getAllowModelList() Obtain List of allowed models.
 * @method void setAllowModelList(array $AllowModelList) Set List of allowed models.
 * @method string getModelValidationFailureStrategy() Obtain Handling policy when the model parameter validation fails. Options: Return404 (returns 404) and FallBackToDefaultModel (downgrades to the default model).
 * @method void setModelValidationFailureStrategy(string $ModelValidationFailureStrategy) Set Handling policy when the model parameter validation fails. Options: Return404 (returns 404) and FallBackToDefaultModel (downgrades to the default model).
 */
class CloudNativeAPIGatewayLLMModelParamCheckInfo extends AbstractModel
{
    /**
     * @var array List of allowed models.
     */
    public $AllowModelList;

    /**
     * @var string Handling policy when the model parameter validation fails. Options: Return404 (returns 404) and FallBackToDefaultModel (downgrades to the default model).
     */
    public $ModelValidationFailureStrategy;

    /**
     * @param array $AllowModelList List of allowed models.
     * @param string $ModelValidationFailureStrategy Handling policy when the model parameter validation fails. Options: Return404 (returns 404) and FallBackToDefaultModel (downgrades to the default model).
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
        if (array_key_exists("AllowModelList",$param) and $param["AllowModelList"] !== null) {
            $this->AllowModelList = $param["AllowModelList"];
        }

        if (array_key_exists("ModelValidationFailureStrategy",$param) and $param["ModelValidationFailureStrategy"] !== null) {
            $this->ModelValidationFailureStrategy = $param["ModelValidationFailureStrategy"];
        }
    }
}
