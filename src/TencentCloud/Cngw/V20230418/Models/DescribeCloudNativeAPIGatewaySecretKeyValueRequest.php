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
 * DescribeCloudNativeAPIGatewaySecretKeyValue request structure.
 *
 * @method string getGatewayId() Obtain Instance ID.
 * @method void setGatewayId(string $GatewayId) Set Instance ID.
 * @method string getSecretKeyId() Obtain Key id
 * @method void setSecretKeyId(string $SecretKeyId) Set Key id
 * @method string getSecretValueType() Obtain Specifies which half of the AKSK or CAM paired credential to return. Valid values: AccessKey (returns AccessKeyId for AKSK and SecretId for CAM) and SecretKey (returns SecretAccessKey for AKSK and SecretKey for CAM). If not specified, the original behavior is retained, returning only AccessKeyId or SecretId.
 * @method void setSecretValueType(string $SecretValueType) Set Specifies which half of the AKSK or CAM paired credential to return. Valid values: AccessKey (returns AccessKeyId for AKSK and SecretId for CAM) and SecretKey (returns SecretAccessKey for AKSK and SecretKey for CAM). If not specified, the original behavior is retained, returning only AccessKeyId or SecretId.
 */
class DescribeCloudNativeAPIGatewaySecretKeyValueRequest extends AbstractModel
{
    /**
     * @var string Instance ID.
     */
    public $GatewayId;

    /**
     * @var string Key id
     */
    public $SecretKeyId;

    /**
     * @var string Specifies which half of the AKSK or CAM paired credential to return. Valid values: AccessKey (returns AccessKeyId for AKSK and SecretId for CAM) and SecretKey (returns SecretAccessKey for AKSK and SecretKey for CAM). If not specified, the original behavior is retained, returning only AccessKeyId or SecretId.
     */
    public $SecretValueType;

    /**
     * @param string $GatewayId Instance ID.
     * @param string $SecretKeyId Key id
     * @param string $SecretValueType Specifies which half of the AKSK or CAM paired credential to return. Valid values: AccessKey (returns AccessKeyId for AKSK and SecretId for CAM) and SecretKey (returns SecretAccessKey for AKSK and SecretKey for CAM). If not specified, the original behavior is retained, returning only AccessKeyId or SecretId.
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

        if (array_key_exists("SecretKeyId",$param) and $param["SecretKeyId"] !== null) {
            $this->SecretKeyId = $param["SecretKeyId"];
        }

        if (array_key_exists("SecretValueType",$param) and $param["SecretValueType"] !== null) {
            $this->SecretValueType = $param["SecretValueType"];
        }
    }
}
