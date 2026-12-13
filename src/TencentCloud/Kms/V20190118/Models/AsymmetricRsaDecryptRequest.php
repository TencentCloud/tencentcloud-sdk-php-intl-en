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
 * AsymmetricRsaDecrypt request structure.
 *
 * @method string getKeyId() Obtain <p>Unique identifier of the CMK</p>
 * @method void setKeyId(string $KeyId) Set <p>Unique identifier of the CMK</p>
 * @method string getCiphertext() Obtain <p>Ciphertext encrypted with PublicKey, Base64-encoded</p>
 * @method void setCiphertext(string $Ciphertext) Set <p>Ciphertext encrypted with PublicKey, Base64-encoded</p>
 * @method string getAlgorithm() Obtain <p>Algorithm used for public key encryption. Currently supported algorithms: RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256</p>
 * @method void setAlgorithm(string $Algorithm) Set <p>Algorithm used for public key encryption. Currently supported algorithms: RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256</p>
 */
class AsymmetricRsaDecryptRequest extends AbstractModel
{
    /**
     * @var string <p>Unique identifier of the CMK</p>
     */
    public $KeyId;

    /**
     * @var string <p>Ciphertext encrypted with PublicKey, Base64-encoded</p>
     */
    public $Ciphertext;

    /**
     * @var string <p>Algorithm used for public key encryption. Currently supported algorithms: RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256</p>
     */
    public $Algorithm;

    /**
     * @param string $KeyId <p>Unique identifier of the CMK</p>
     * @param string $Ciphertext <p>Ciphertext encrypted with PublicKey, Base64-encoded</p>
     * @param string $Algorithm <p>Algorithm used for public key encryption. Currently supported algorithms: RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256</p>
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

        if (array_key_exists("Ciphertext",$param) and $param["Ciphertext"] !== null) {
            $this->Ciphertext = $param["Ciphertext"];
        }

        if (array_key_exists("Algorithm",$param) and $param["Algorithm"] !== null) {
            $this->Algorithm = $param["Algorithm"];
        }
    }
}
