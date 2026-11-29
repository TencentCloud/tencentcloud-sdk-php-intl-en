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
namespace TencentCloud\Antiddos\V20250903\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyProtection request structure.
 *
 * @method string getProtectionId() Obtain <p>ID of the protection instance.</p>
 * @method void setProtectionId(string $ProtectionId) Set <p>ID of the protection instance.</p>
 * @method string getName() Obtain <p>Name of the protection instance.</p><p>Input limit: The name can contain up to 60 characters and must be unique under the same root account.</p>
 * @method void setName(string $Name) Set <p>Name of the protection instance.</p><p>Input limit: The name can contain up to 60 characters and must be unique under the same root account.</p>
 */
class ModifyProtectionRequest extends AbstractModel
{
    /**
     * @var string <p>ID of the protection instance.</p>
     */
    public $ProtectionId;

    /**
     * @var string <p>Name of the protection instance.</p><p>Input limit: The name can contain up to 60 characters and must be unique under the same root account.</p>
     */
    public $Name;

    /**
     * @param string $ProtectionId <p>ID of the protection instance.</p>
     * @param string $Name <p>Name of the protection instance.</p><p>Input limit: The name can contain up to 60 characters and must be unique under the same root account.</p>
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
        if (array_key_exists("ProtectionId",$param) and $param["ProtectionId"] !== null) {
            $this->ProtectionId = $param["ProtectionId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }
    }
}
