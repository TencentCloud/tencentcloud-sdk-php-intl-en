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
 * GenerateDataKey request structure.
 *
 * @method string getKeyId() Obtain <p>Globally unique identifier of the CMK</p>
 * @method void setKeyId(string $KeyId) Set <p>Globally unique identifier of the CMK</p>
 * @method string getKeySpec() Obtain <p>Specifies the encryption algorithm and size for generating the data key. Valid values: AES_128 and AES_256. Either KeySpec or NumberOfBytes must be specified.</p>
 * @method void setKeySpec(string $KeySpec) Set <p>Specifies the encryption algorithm and size for generating the data key. Valid values: AES_128 and AES_256. Either KeySpec or NumberOfBytes must be specified.</p>
 * @method integer getNumberOfBytes() Obtain <p>Length of the generated data key. If both NumberOfBytes and KeySpec are specified, NumberOfBytes prevails. The minimum value is 1, and the maximum value is 1024. Either KeySpec or NumberOfBytes must be specified.</p>
 * @method void setNumberOfBytes(integer $NumberOfBytes) Set <p>Length of the generated data key. If both NumberOfBytes and KeySpec are specified, NumberOfBytes prevails. The minimum value is 1, and the maximum value is 1024. Either KeySpec or NumberOfBytes must be specified.</p>
 * @method string getEncryptionContext() Obtain <p>json string of key/value pairs. If this field is used, the same string must be provided when decrypting the returned DataKey.</p>
 * @method void setEncryptionContext(string $EncryptionContext) Set <p>json string of key/value pairs. If this field is used, the same string must be provided when decrypting the returned DataKey.</p>
 * @method string getEncryptionPublicKey() Obtain <p>Public key string in PEM format. RSA2048, RSA3072, RSA4096, and SM2 public keys are supported. It is used to encrypt the Plaintext value in the returned data. If this parameter is left empty, the Plaintext value will not be encrypted.</p>
 * @method void setEncryptionPublicKey(string $EncryptionPublicKey) Set <p>Public key string in PEM format. RSA2048, RSA3072, RSA4096, and SM2 public keys are supported. It is used to encrypt the Plaintext value in the returned data. If this parameter is left empty, the Plaintext value will not be encrypted.</p>
 * @method string getEncryptionAlgorithm() Obtain <p>Asymmetric encryption algorithm, used together with EncryptionPublicKey to encrypt the returned data. Currently supported algorithms: SM2 (returns ciphertext in C1C3C2 format), SM2_C1C3C2_ASN1 (returns ciphertext in C1C3C2 ASN1 format), RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256. If this parameter is left empty, SM2 is used by default.</p>
 * @method void setEncryptionAlgorithm(string $EncryptionAlgorithm) Set <p>Asymmetric encryption algorithm, used together with EncryptionPublicKey to encrypt the returned data. Currently supported algorithms: SM2 (returns ciphertext in C1C3C2 format), SM2_C1C3C2_ASN1 (returns ciphertext in C1C3C2 ASN1 format), RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256. If this parameter is left empty, SM2 is used by default.</p>
 * @method integer getIsHostedByKms() Obtain <p>Indicates whether the generated data key is hosted by KMS. 1: Hosted by KMS. 0: Not hosted by KMS.</p>
 * @method void setIsHostedByKms(integer $IsHostedByKms) Set <p>Indicates whether the generated data key is hosted by KMS. 1: Hosted by KMS. 0: Not hosted by KMS.</p>
 * @method string getDataKeyName() Obtain <p>Name of the data key. This parameter is required when IsHostedByKms is set to 1. When IsHostedByKms is set to 0, this parameter is optional and KMS does not host the key.</p>
 * @method void setDataKeyName(string $DataKeyName) Set <p>Name of the data key. This parameter is required when IsHostedByKms is set to 1. When IsHostedByKms is set to 0, this parameter is optional and KMS does not host the key.</p>
 * @method string getDescription() Obtain <p>Description of the data key, up to 100 bytes</p>
 * @method void setDescription(string $Description) Set <p>Description of the data key, up to 100 bytes</p>
 * @method string getHsmClusterId() Obtain <p>HSM cluster ID corresponding to KMS Exclusive Edition. If HsmClusterId is specified, it indicates that the root key is in this cluster, and the system will verify whether KeyId corresponds to HsmClusterId.</p>
 * @method void setHsmClusterId(string $HsmClusterId) Set <p>HSM cluster ID corresponding to KMS Exclusive Edition. If HsmClusterId is specified, it indicates that the root key is in this cluster, and the system will verify whether KeyId corresponds to HsmClusterId.</p>
 * @method array getTags() Obtain <p>List of tags. This parameter is valid only when IsHostedByKms=1 and the data key is hosted by kms.</p>
 * @method void setTags(array $Tags) Set <p>List of tags. This parameter is valid only when IsHostedByKms=1 and the data key is hosted by kms.</p>
 */
class GenerateDataKeyRequest extends AbstractModel
{
    /**
     * @var string <p>Globally unique identifier of the CMK</p>
     */
    public $KeyId;

    /**
     * @var string <p>Specifies the encryption algorithm and size for generating the data key. Valid values: AES_128 and AES_256. Either KeySpec or NumberOfBytes must be specified.</p>
     */
    public $KeySpec;

    /**
     * @var integer <p>Length of the generated data key. If both NumberOfBytes and KeySpec are specified, NumberOfBytes prevails. The minimum value is 1, and the maximum value is 1024. Either KeySpec or NumberOfBytes must be specified.</p>
     */
    public $NumberOfBytes;

    /**
     * @var string <p>json string of key/value pairs. If this field is used, the same string must be provided when decrypting the returned DataKey.</p>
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
     * @var integer <p>Indicates whether the generated data key is hosted by KMS. 1: Hosted by KMS. 0: Not hosted by KMS.</p>
     */
    public $IsHostedByKms;

    /**
     * @var string <p>Name of the data key. This parameter is required when IsHostedByKms is set to 1. When IsHostedByKms is set to 0, this parameter is optional and KMS does not host the key.</p>
     */
    public $DataKeyName;

    /**
     * @var string <p>Description of the data key, up to 100 bytes</p>
     */
    public $Description;

    /**
     * @var string <p>HSM cluster ID corresponding to KMS Exclusive Edition. If HsmClusterId is specified, it indicates that the root key is in this cluster, and the system will verify whether KeyId corresponds to HsmClusterId.</p>
     */
    public $HsmClusterId;

    /**
     * @var array <p>List of tags. This parameter is valid only when IsHostedByKms=1 and the data key is hosted by kms.</p>
     */
    public $Tags;

    /**
     * @param string $KeyId <p>Globally unique identifier of the CMK</p>
     * @param string $KeySpec <p>Specifies the encryption algorithm and size for generating the data key. Valid values: AES_128 and AES_256. Either KeySpec or NumberOfBytes must be specified.</p>
     * @param integer $NumberOfBytes <p>Length of the generated data key. If both NumberOfBytes and KeySpec are specified, NumberOfBytes prevails. The minimum value is 1, and the maximum value is 1024. Either KeySpec or NumberOfBytes must be specified.</p>
     * @param string $EncryptionContext <p>json string of key/value pairs. If this field is used, the same string must be provided when decrypting the returned DataKey.</p>
     * @param string $EncryptionPublicKey <p>Public key string in PEM format. RSA2048, RSA3072, RSA4096, and SM2 public keys are supported. It is used to encrypt the Plaintext value in the returned data. If this parameter is left empty, the Plaintext value will not be encrypted.</p>
     * @param string $EncryptionAlgorithm <p>Asymmetric encryption algorithm, used together with EncryptionPublicKey to encrypt the returned data. Currently supported algorithms: SM2 (returns ciphertext in C1C3C2 format), SM2_C1C3C2_ASN1 (returns ciphertext in C1C3C2 ASN1 format), RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256. If this parameter is left empty, SM2 is used by default.</p>
     * @param integer $IsHostedByKms <p>Indicates whether the generated data key is hosted by KMS. 1: Hosted by KMS. 0: Not hosted by KMS.</p>
     * @param string $DataKeyName <p>Name of the data key. This parameter is required when IsHostedByKms is set to 1. When IsHostedByKms is set to 0, this parameter is optional and KMS does not host the key.</p>
     * @param string $Description <p>Description of the data key, up to 100 bytes</p>
     * @param string $HsmClusterId <p>HSM cluster ID corresponding to KMS Exclusive Edition. If HsmClusterId is specified, it indicates that the root key is in this cluster, and the system will verify whether KeyId corresponds to HsmClusterId.</p>
     * @param array $Tags <p>List of tags. This parameter is valid only when IsHostedByKms=1 and the data key is hosted by kms.</p>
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

        if (array_key_exists("KeySpec",$param) and $param["KeySpec"] !== null) {
            $this->KeySpec = $param["KeySpec"];
        }

        if (array_key_exists("NumberOfBytes",$param) and $param["NumberOfBytes"] !== null) {
            $this->NumberOfBytes = $param["NumberOfBytes"];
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

        if (array_key_exists("IsHostedByKms",$param) and $param["IsHostedByKms"] !== null) {
            $this->IsHostedByKms = $param["IsHostedByKms"];
        }

        if (array_key_exists("DataKeyName",$param) and $param["DataKeyName"] !== null) {
            $this->DataKeyName = $param["DataKeyName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("HsmClusterId",$param) and $param["HsmClusterId"] !== null) {
            $this->HsmClusterId = $param["HsmClusterId"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
