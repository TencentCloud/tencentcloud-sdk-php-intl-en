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
 * Decrypt request structure.
 *
 * @method string getCiphertextBlob() Obtain <p>Ciphertext data to be decrypted</p>
 * @method void setCiphertextBlob(string $CiphertextBlob) Set <p>Ciphertext data to be decrypted</p>
 * @method string getEncryptionContext() Obtain <p>json string of key/value pairs. If this parameter is specified in Encrypt, the same parameter must be provided when calling the Decrypt API. A maximum of 1,024 characters is supported.</p>
 * @method void setEncryptionContext(string $EncryptionContext) Set <p>json string of key/value pairs. If this parameter is specified in Encrypt, the same parameter must be provided when calling the Decrypt API. A maximum of 1,024 characters is supported.</p>
 * @method string getEncryptionPublicKey() Obtain <p>Public key string in PEM format. RSA2048, RSA3072, RSA4096, and SM2 public keys are supported. It is used to encrypt the Plaintext value in the returned data. If this parameter is left empty, the Plaintext value will not be encrypted.</p>
 * @method void setEncryptionPublicKey(string $EncryptionPublicKey) Set <p>Public key string in PEM format. RSA2048, RSA3072, RSA4096, and SM2 public keys are supported. It is used to encrypt the Plaintext value in the returned data. If this parameter is left empty, the Plaintext value will not be encrypted.</p>
 * @method string getEncryptionAlgorithm() Obtain <p>Asymmetric encryption algorithm, used together with EncryptionPublicKey to encrypt the returned data. Currently supported algorithms: SM2 (returns ciphertext in C1C3C2 format), SM2_C1C3C2_ASN1 (returns ciphertext in C1C3C2 ASN1 format), RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256. If this parameter is left empty, SM2 is used by default.</p>
 * @method void setEncryptionAlgorithm(string $EncryptionAlgorithm) Set <p>Asymmetric encryption algorithm, used together with EncryptionPublicKey to encrypt the returned data. Currently supported algorithms: SM2 (returns ciphertext in C1C3C2 format), SM2_C1C3C2_ASN1 (returns ciphertext in C1C3C2 ASN1 format), RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256. If this parameter is left empty, SM2 is used by default.</p>
 */
class DecryptRequest extends AbstractModel
{
    /**
     * @var string <p>Ciphertext data to be decrypted</p>
     */
    public $CiphertextBlob;

    /**
     * @var string <p>json string of key/value pairs. If this parameter is specified in Encrypt, the same parameter must be provided when calling the Decrypt API. A maximum of 1,024 characters is supported.</p>
     */
    public $EncryptionContext;

    /**
     * @var string <p>Public key string in PEM format. RSA2048, RSA3072, RSA4096, and SM2 public keys are supported. It is used to encrypt the Plaintext value in the returned data. If this parameter is left empty, the Plaintext value will not be encrypted.</p>
     */
    public $EncryptionPublicKey;

    /**
     * @var string <p>Asymmetric encryption algorithm, used together with EncryptionPublicKey to encrypt the returned data. Currently supported algorithms: SM2 (returns ciphertext in C1C3C2 format), SM2_C1C3C2_ASN1 (returns ciphertext in C1C3C2 ASN1 format), RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256. If this parameter is left empty, SM2 is used by default.</p>
     */
    public $EncryptionAlgorithm;

    /**
     * @param string $CiphertextBlob <p>Ciphertext data to be decrypted</p>
     * @param string $EncryptionContext <p>json string of key/value pairs. If this parameter is specified in Encrypt, the same parameter must be provided when calling the Decrypt API. A maximum of 1,024 characters is supported.</p>
     * @param string $EncryptionPublicKey <p>Public key string in PEM format. RSA2048, RSA3072, RSA4096, and SM2 public keys are supported. It is used to encrypt the Plaintext value in the returned data. If this parameter is left empty, the Plaintext value will not be encrypted.</p>
     * @param string $EncryptionAlgorithm <p>Asymmetric encryption algorithm, used together with EncryptionPublicKey to encrypt the returned data. Currently supported algorithms: SM2 (returns ciphertext in C1C3C2 format), SM2_C1C3C2_ASN1 (returns ciphertext in C1C3C2 ASN1 format), RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256. If this parameter is left empty, SM2 is used by default.</p>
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
        if (array_key_exists("CiphertextBlob",$param) and $param["CiphertextBlob"] !== null) {
            $this->CiphertextBlob = $param["CiphertextBlob"];
        }

        if (array_key_exists("EncryptionContext",$param) and $param["EncryptionContext"] !== null) {
            $this->EncryptionContext = $param["EncryptionContext"];
        }

        if (array_key_exists("EncryptionPublicKey",$param) and $param["EncryptionPublicKey"] !== null) {
            $this->EncryptionPublicKey = $param["EncryptionPublicKey"];
        }

        if (array_key_exists("EncryptionAlgorithm",$param) and $param["EncryptionAlgorithm"] !== null) {
            $this->EncryptionAlgorithm = $param["EncryptionAlgorithm"];
        }
    }
}
