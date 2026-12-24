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
 * Simple secret key information.
 *
 * @method string getSecretKeyId() Obtain <p>Secret key ID.</p>
 * @method void setSecretKeyId(string $SecretKeyId) Set <p>Secret key ID.</p>
 * @method string getName() Obtain <p>Secret key name.</p>
 * @method void setName(string $Name) Set <p>Secret key name.</p>
 * @method string getStatus() Obtain <p>Enablement status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li></ul>
 * @method void setStatus(string $Status) Set <p>Enablement status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li></ul>
 * @method string getSecretType() Obtain <p>Key type.</p><p>Enumeration values:</p><ul><li>ApiKey: ApiKey type</li></ul>
 * @method void setSecretType(string $SecretType) Set <p>Key type.</p><p>Enumeration values:</p><ul><li>ApiKey: ApiKey type</li></ul>
 * @method string getCreateTime() Obtain <p>Creation time.</p><p>Parameter format: 2026-09-03 14:11:05</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p><p>Parameter format: 2026-09-03 14:11:05</p>
 */
class AIGWSimpleSecretKey extends AbstractModel
{
    /**
     * @var string <p>Secret key ID.</p>
     */
    public $SecretKeyId;

    /**
     * @var string <p>Secret key name.</p>
     */
    public $Name;

    /**
     * @var string <p>Enablement status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li></ul>
     */
    public $Status;

    /**
     * @var string <p>Key type.</p><p>Enumeration values:</p><ul><li>ApiKey: ApiKey type</li></ul>
     */
    public $SecretType;

    /**
     * @var string <p>Creation time.</p><p>Parameter format: 2026-09-03 14:11:05</p>
     */
    public $CreateTime;

    /**
     * @param string $SecretKeyId <p>Secret key ID.</p>
     * @param string $Name <p>Secret key name.</p>
     * @param string $Status <p>Enablement status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li></ul>
     * @param string $SecretType <p>Key type.</p><p>Enumeration values:</p><ul><li>ApiKey: ApiKey type</li></ul>
     * @param string $CreateTime <p>Creation time.</p><p>Parameter format: 2026-09-03 14:11:05</p>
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
        if (array_key_exists("SecretKeyId",$param) and $param["SecretKeyId"] !== null) {
            $this->SecretKeyId = $param["SecretKeyId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("SecretType",$param) and $param["SecretType"] !== null) {
            $this->SecretType = $param["SecretType"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }
    }
}
