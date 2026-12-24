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
 * DescribeCloudNativeAPIGatewaySecretKey request structure.
 *
 * @method string getGatewayId() Obtain <p>Instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Instance ID.</p>
 * @method string getSecretKeyId() Obtain <p>Secret key id.</p>
 * @method void setSecretKeyId(string $SecretKeyId) Set <p>Secret key id.</p>
 * @method boolean getIncludeCreationInfo() Obtain <p>Optional Boolean. Default value: false. Only when true is passed and the returned record has ResourceType=Consumer, CredentialGenerateType, CreationSource, and BatchId are additionally returned. If omitted or false, these three fields are not returned, and the original fields and response structure remain unchanged. This parameter only controls the displayed fields and does not control whether Filters take effect.</p>
 * @method void setIncludeCreationInfo(boolean $IncludeCreationInfo) Set <p>Optional Boolean. Default value: false. Only when true is passed and the returned record has ResourceType=Consumer, CredentialGenerateType, CreationSource, and BatchId are additionally returned. If omitted or false, these three fields are not returned, and the original fields and response structure remain unchanged. This parameter only controls the displayed fields and does not control whether Filters take effect.</p>
 */
class DescribeCloudNativeAPIGatewaySecretKeyRequest extends AbstractModel
{
    /**
     * @var string <p>Instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Secret key id.</p>
     */
    public $SecretKeyId;

    /**
     * @var boolean <p>Optional Boolean. Default value: false. Only when true is passed and the returned record has ResourceType=Consumer, CredentialGenerateType, CreationSource, and BatchId are additionally returned. If omitted or false, these three fields are not returned, and the original fields and response structure remain unchanged. This parameter only controls the displayed fields and does not control whether Filters take effect.</p>
     */
    public $IncludeCreationInfo;

    /**
     * @param string $GatewayId <p>Instance ID.</p>
     * @param string $SecretKeyId <p>Secret key id.</p>
     * @param boolean $IncludeCreationInfo <p>Optional Boolean. Default value: false. Only when true is passed and the returned record has ResourceType=Consumer, CredentialGenerateType, CreationSource, and BatchId are additionally returned. If omitted or false, these three fields are not returned, and the original fields and response structure remain unchanged. This parameter only controls the displayed fields and does not control whether Filters take effect.</p>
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

        if (array_key_exists("IncludeCreationInfo",$param) and $param["IncludeCreationInfo"] !== null) {
            $this->IncludeCreationInfo = $param["IncludeCreationInfo"];
        }
    }
}
