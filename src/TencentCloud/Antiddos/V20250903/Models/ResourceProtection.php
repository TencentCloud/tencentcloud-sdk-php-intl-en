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
 * Protected resources and their bound protection instances.
 *
 * @method string getResource() Obtain <p>Six-segment resource identifier of the protected resource.</p>
 * @method void setResource(string $Resource) Set <p>Six-segment resource identifier of the protected resource.</p>
 * @method string getProtectionId() Obtain <p>ID of the protection instance bound to the resource.</p>
 * @method void setProtectionId(string $ProtectionId) Set <p>ID of the protection instance bound to the resource.</p>
 */
class ResourceProtection extends AbstractModel
{
    /**
     * @var string <p>Six-segment resource identifier of the protected resource.</p>
     */
    public $Resource;

    /**
     * @var string <p>ID of the protection instance bound to the resource.</p>
     */
    public $ProtectionId;

    /**
     * @param string $Resource <p>Six-segment resource identifier of the protected resource.</p>
     * @param string $ProtectionId <p>ID of the protection instance bound to the resource.</p>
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
        if (array_key_exists("Resource",$param) and $param["Resource"] !== null) {
            $this->Resource = $param["Resource"];
        }

        if (array_key_exists("ProtectionId",$param) and $param["ProtectionId"] !== null) {
            $this->ProtectionId = $param["ProtectionId"];
        }
    }
}
