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
 * UnbindCloudNativeAPIGatewaySecretKey request structure.
 *
 * @method string getGatewayId() Obtain Gateway instance ID
 * @method void setGatewayId(string $GatewayId) Set Gateway instance ID
 * @method string getResourceType() Obtain Resource type.
 * @method void setResourceType(string $ResourceType) Set Resource type.
 * @method array getResourceIds() Obtain Resource ID. Currently, at most one is supported.
 * @method void setResourceIds(array $ResourceIds) Set Resource ID. Currently, at most one is supported.
 * @method string getSecretKeyId() Obtain Key id
 * @method void setSecretKeyId(string $SecretKeyId) Set Key id
 */
class UnbindCloudNativeAPIGatewaySecretKeyRequest extends AbstractModel
{
    /**
     * @var string Gateway instance ID
     */
    public $GatewayId;

    /**
     * @var string Resource type.
     */
    public $ResourceType;

    /**
     * @var array Resource ID. Currently, at most one is supported.
     */
    public $ResourceIds;

    /**
     * @var string Key id
     */
    public $SecretKeyId;

    /**
     * @param string $GatewayId Gateway instance ID
     * @param string $ResourceType Resource type.
     * @param array $ResourceIds Resource ID. Currently, at most one is supported.
     * @param string $SecretKeyId Key id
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

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceIds",$param) and $param["ResourceIds"] !== null) {
            $this->ResourceIds = $param["ResourceIds"];
        }

        if (array_key_exists("SecretKeyId",$param) and $param["SecretKeyId"] !== null) {
            $this->SecretKeyId = $param["SecretKeyId"];
        }
    }
}
