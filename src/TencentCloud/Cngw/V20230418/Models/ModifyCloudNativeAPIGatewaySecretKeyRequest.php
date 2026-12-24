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
 * ModifyCloudNativeAPIGatewaySecretKey request structure.
 *
 * @method string getGatewayId() Obtain Instance ID.
 * @method void setGatewayId(string $GatewayId) Set Instance ID.
 * @method string getName() Obtain Key name
 * @method void setName(string $Name) Set Key name
 * @method string getSecretKeyId() Obtain Key id
 * @method void setSecretKeyId(string $SecretKeyId) Set Key id
 * @method string getDescription() Obtain Description, within 200 characters.
 * @method void setDescription(string $Description) Set Description, within 200 characters.
 */
class ModifyCloudNativeAPIGatewaySecretKeyRequest extends AbstractModel
{
    /**
     * @var string Instance ID.
     */
    public $GatewayId;

    /**
     * @var string Key name
     */
    public $Name;

    /**
     * @var string Key id
     */
    public $SecretKeyId;

    /**
     * @var string Description, within 200 characters.
     */
    public $Description;

    /**
     * @param string $GatewayId Instance ID.
     * @param string $Name Key name
     * @param string $SecretKeyId Key id
     * @param string $Description Description, within 200 characters.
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("SecretKeyId",$param) and $param["SecretKeyId"] !== null) {
            $this->SecretKeyId = $param["SecretKeyId"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }
    }
}
