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
 * Response result of the unit price for creating an AI gateway model service.
 *
 * @method boolean getSuccess() Obtain <p>Whether the model unit price configuration is created successfully.</p><p>Enumeration values:</p><ul><li>true: Created successfully</li><li>false: Failed to create</li></ul>
 * @method void setSuccess(boolean $Success) Set <p>Whether the model unit price configuration is created successfully.</p><p>Enumeration values:</p><ul><li>true: Created successfully</li><li>false: Failed to create</li></ul>
 * @method string getModelPriceId() Obtain <p>Model unit price Id.</p>
 * @method void setModelPriceId(string $ModelPriceId) Set <p>Model unit price Id.</p>
 */
class AIGWLLMModelPriceCreationResult extends AbstractModel
{
    /**
     * @var boolean <p>Whether the model unit price configuration is created successfully.</p><p>Enumeration values:</p><ul><li>true: Created successfully</li><li>false: Failed to create</li></ul>
     */
    public $Success;

    /**
     * @var string <p>Model unit price Id.</p>
     */
    public $ModelPriceId;

    /**
     * @param boolean $Success <p>Whether the model unit price configuration is created successfully.</p><p>Enumeration values:</p><ul><li>true: Created successfully</li><li>false: Failed to create</li></ul>
     * @param string $ModelPriceId <p>Model unit price Id.</p>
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
        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("ModelPriceId",$param) and $param["ModelPriceId"] !== null) {
            $this->ModelPriceId = $param["ModelPriceId"];
        }
    }
}
