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
 * GetParametersForImport request structure.
 *
 * @method string getKeyId() Obtain <p>Unique identifier of the CMK. The CMK for which key parameters are obtained must be of the EXTERNAL type, that is, a CMK with Type=2 specified when calling CreateKey.</p>
 * @method void setKeyId(string $KeyId) Set <p>Unique identifier of the CMK. The CMK for which key parameters are obtained must be of the EXTERNAL type, that is, a CMK with Type=2 specified when calling CreateKey.</p>
 * @method string getWrappingAlgorithm() Obtain <p>Specifies the algorithm for encrypting key material. Currently supported algorithms: RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256</p>
 * @method void setWrappingAlgorithm(string $WrappingAlgorithm) Set <p>Specifies the algorithm for encrypting key material. Currently supported algorithms: RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256</p>
 * @method string getWrappingKeySpec() Obtain <p>Specifies the type of the key material to encrypt. Currently, only RSA_2048 is supported.</p>
 * @method void setWrappingKeySpec(string $WrappingKeySpec) Set <p>Specifies the type of the key material to encrypt. Currently, only RSA_2048 is supported.</p>
 */
class GetParametersForImportRequest extends AbstractModel
{
    /**
     * @var string <p>Unique identifier of the CMK. The CMK for which key parameters are obtained must be of the EXTERNAL type, that is, a CMK with Type=2 specified when calling CreateKey.</p>
     */
    public $KeyId;

    /**
     * @var string <p>Specifies the algorithm for encrypting key material. Currently supported algorithms: RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256</p>
     */
    public $WrappingAlgorithm;

    /**
     * @var string <p>Specifies the type of the key material to encrypt. Currently, only RSA_2048 is supported.</p>
     */
    public $WrappingKeySpec;

    /**
     * @param string $KeyId <p>Unique identifier of the CMK. The CMK for which key parameters are obtained must be of the EXTERNAL type, that is, a CMK with Type=2 specified when calling CreateKey.</p>
     * @param string $WrappingAlgorithm <p>Specifies the algorithm for encrypting key material. Currently supported algorithms: RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256</p>
     * @param string $WrappingKeySpec <p>Specifies the type of the key material to encrypt. Currently, only RSA_2048 is supported.</p>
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

        if (array_key_exists("WrappingAlgorithm",$param) and $param["WrappingAlgorithm"] !== null) {
            $this->WrappingAlgorithm = $param["WrappingAlgorithm"];
        }

        if (array_key_exists("WrappingKeySpec",$param) and $param["WrappingKeySpec"] !== null) {
            $this->WrappingKeySpec = $param["WrappingKeySpec"];
        }
    }
}
