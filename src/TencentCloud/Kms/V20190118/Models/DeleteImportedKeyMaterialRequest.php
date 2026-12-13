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
 * DeleteImportedKeyMaterial request structure.
 *
 * @method string getKeyId() Obtain <p>Specifies the EXTERNAL CMK whose key material is to be deleted. You can obtain the CMK by calling the key list API or viewing it in the CMK list in the console.</p>
 * @method void setKeyId(string $KeyId) Set <p>Specifies the EXTERNAL CMK whose key material is to be deleted. You can obtain the CMK by calling the key list API or viewing it in the CMK list in the console.</p>
 */
class DeleteImportedKeyMaterialRequest extends AbstractModel
{
    /**
     * @var string <p>Specifies the EXTERNAL CMK whose key material is to be deleted. You can obtain the CMK by calling the key list API or viewing it in the CMK list in the console.</p>
     */
    public $KeyId;

    /**
     * @param string $KeyId <p>Specifies the EXTERNAL CMK whose key material is to be deleted. You can obtain the CMK by calling the key list API or viewing it in the CMK list in the console.</p>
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
        if (array_key_exists("KeyId",$param) and $param["KeyId"] !== null) {
            $this->KeyId = $param["KeyId"];
        }
    }
}
