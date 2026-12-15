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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * OpenSSL request structure.
 *
 * @method string getClusterId() Obtain Cluster ID
 * @method void setClusterId(string $ClusterId) Set Cluster ID
 * @method string getInstanceId() Obtain Instance ID.
 * @method void setInstanceId(string $InstanceId) Set Instance ID.
 * @method string getCertType() Obtain <p>Certificate type</p><p>Valid values:</p><ul><li>platform: Cloud certificate</li><li>custom: Custom certificate</li></ul><p>Default value: platform</p>
 * @method void setCertType(string $CertType) Set <p>Certificate type</p><p>Valid values:</p><ul><li>platform: Cloud certificate</li><li>custom: Custom certificate</li></ul><p>Default value: platform</p>
 * @method string getCertId() Obtain <p>Certificate ID. Required when CertType is custom.</p>
 * @method void setCertId(string $CertId) Set <p>Certificate ID. Required when CertType is custom.</p>
 */
class OpenSSLRequest extends AbstractModel
{
    /**
     * @var string Cluster ID
     */
    public $ClusterId;

    /**
     * @var string Instance ID.
     */
    public $InstanceId;

    /**
     * @var string <p>Certificate type</p><p>Valid values:</p><ul><li>platform: Cloud certificate</li><li>custom: Custom certificate</li></ul><p>Default value: platform</p>
     */
    public $CertType;

    /**
     * @var string <p>Certificate ID. Required when CertType is custom.</p>
     */
    public $CertId;

    /**
     * @param string $ClusterId Cluster ID
     * @param string $InstanceId Instance ID.
     * @param string $CertType <p>Certificate type</p><p>Valid values:</p><ul><li>platform: Cloud certificate</li><li>custom: Custom certificate</li></ul><p>Default value: platform</p>
     * @param string $CertId <p>Certificate ID. Required when CertType is custom.</p>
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
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("CertType",$param) and $param["CertType"] !== null) {
            $this->CertType = $param["CertType"];
        }

        if (array_key_exists("CertId",$param) and $param["CertId"] !== null) {
            $this->CertId = $param["CertId"];
        }
    }
}
