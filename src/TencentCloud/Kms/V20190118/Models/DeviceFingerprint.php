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
namespace TencentCloud\Kms\V20190118\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Device fingerprint
 *
 * @method string getIdentity() Obtain <p>Fingerprint information, collected by the device fingerprint collection tool. The format must meet the regular expression: ^[0-9a-f]{8}[-][0-9a-f]{14}[-][0-9a-f]{14}[-][0-9a-f]{14}[-][0-9a-f]{16}$</p>
 * @method void setIdentity(string $Identity) Set <p>Fingerprint information, collected by the device fingerprint collection tool. The format must meet the regular expression: ^[0-9a-f]{8}[-][0-9a-f]{14}[-][0-9a-f]{14}[-][0-9a-f]{14}[-][0-9a-f]{16}$</p>
 * @method string getDescription() Obtain <p>Description, such as IP and device name. A maximum of 1,024 bytes.</p>
 * @method void setDescription(string $Description) Set <p>Description, such as IP and device name. A maximum of 1,024 bytes.</p>
 */
class DeviceFingerprint extends AbstractModel
{
    /**
     * @var string <p>Fingerprint information, collected by the device fingerprint collection tool. The format must meet the regular expression: ^[0-9a-f]{8}[-][0-9a-f]{14}[-][0-9a-f]{14}[-][0-9a-f]{14}[-][0-9a-f]{16}$</p>
     */
    public $Identity;

    /**
     * @var string <p>Description, such as IP and device name. A maximum of 1,024 bytes.</p>
     */
    public $Description;

    /**
     * @param string $Identity <p>Fingerprint information, collected by the device fingerprint collection tool. The format must meet the regular expression: ^[0-9a-f]{8}[-][0-9a-f]{14}[-][0-9a-f]{14}[-][0-9a-f]{14}[-][0-9a-f]{16}$</p>
     * @param string $Description <p>Description, such as IP and device name. A maximum of 1,024 bytes.</p>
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
        if (array_key_exists("Identity",$param) and $param["Identity"] !== null) {
            $this->Identity = $param["Identity"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }
    }
}
