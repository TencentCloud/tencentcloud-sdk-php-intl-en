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
 * DeleteCloudNativeAPIGatewayLLMModelPrice request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method integer getId() Obtain <p>Model price ID.</p>
 * @method void setId(integer $Id) Set <p>Model price ID.</p>
 * @method string getModelPriceId() Obtain <p>Model unit price configuration UUID.</p>
 * @method void setModelPriceId(string $ModelPriceId) Set <p>Model unit price configuration UUID.</p>
 */
class DeleteCloudNativeAPIGatewayLLMModelPriceRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>Model price ID.</p>
     * @deprecated
     */
    public $Id;

    /**
     * @var string <p>Model unit price configuration UUID.</p>
     */
    public $ModelPriceId;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param integer $Id <p>Model price ID.</p>
     * @param string $ModelPriceId <p>Model unit price configuration UUID.</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("ModelPriceId",$param) and $param["ModelPriceId"] !== null) {
            $this->ModelPriceId = $param["ModelPriceId"];
        }
    }
}
