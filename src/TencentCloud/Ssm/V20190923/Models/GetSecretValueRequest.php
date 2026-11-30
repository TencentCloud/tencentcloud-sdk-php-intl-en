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
namespace TencentCloud\Ssm\V20190923\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GetSecretValue request structure.
 *
 * @method string getSecretName() Obtain <p>Specifies the name of the credential.</p>
 * @method void setSecretName(string $SecretName) Set <p>Specifies the name of the credential.</p>
 * @method string getVersionId() Obtain <p>Specifies the version ID of the credential to read. If only VersionId is passed, the specified version is read. For cloud product credentials and Redis/MongoDB credentials, the current version can be read through SSM_Current.</p><p>Input limits: If VersionStage is also specified, both must point to the same version; Otherwise, ResourceNotFound is returned.</p><p>For custom, cloud product, and Redis/MongoDB credentials, if neither VersionId nor VersionStage is specified, the version pointed to by the Stage_Current tag is read by default. If this tag is not set, InvalidParameterValue is returned, and it does not fall back to SSM_Current.</p>
 * @method void setVersionId(string $VersionId) Set <p>Specifies the version ID of the credential to read. If only VersionId is passed, the specified version is read. For cloud product credentials and Redis/MongoDB credentials, the current version can be read through SSM_Current.</p><p>Input limits: If VersionStage is also specified, both must point to the same version; Otherwise, ResourceNotFound is returned.</p><p>For custom, cloud product, and Redis/MongoDB credentials, if neither VersionId nor VersionStage is specified, the version pointed to by the Stage_Current tag is read by default. If this tag is not set, InvalidParameterValue is returned, and it does not fall back to SSM_Current.</p>
 * @method string getEncryptionPublicKey() Obtain <p>PEM-format public key used to encrypt the returned credential value. RSA 2048 and SM2 are supported. If not specified, the credential value is returned in the original way.</p>
 * @method void setEncryptionPublicKey(string $EncryptionPublicKey) Set <p>PEM-format public key used to encrypt the returned credential value. RSA 2048 and SM2 are supported. If not specified, the credential value is returned in the original way.</p>
 * @method string getEncryptionAlgorithm() Obtain <p>Asymmetric encryption algorithm. It takes effect only when EncryptionPublicKey is specified. Supported algorithms: SM2, SM2_C1C3C2_ASN1, RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256. The default value is SM2.</p>
 * @method void setEncryptionAlgorithm(string $EncryptionAlgorithm) Set <p>Asymmetric encryption algorithm. It takes effect only when EncryptionPublicKey is specified. Supported algorithms: SM2, SM2_C1C3C2_ASN1, RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256. The default value is SM2.</p>
 * @method string getVersionStage() Obtain <p>Tag used to select the credential version. It supports custom, cloud product, and Redis/MongoDB credentials.</p><p>Valid values:</p><ul><li>Stage_Current: Reads the version bound to the current version tag set by the user. The tag is not set automatically and does not migrate with the account.</li></ul><p>Only Stage_Current is supported, and it is case-sensitive. If only the tag is passed, the value is obtained based on the binding relationship. If it is passed together with VersionId, both must point to the same version. If neither is passed, Stage_Current is resolved by default. If this tag is not set, InvalidParameterValue is returned.</p>
 * @method void setVersionStage(string $VersionStage) Set <p>Tag used to select the credential version. It supports custom, cloud product, and Redis/MongoDB credentials.</p><p>Valid values:</p><ul><li>Stage_Current: Reads the version bound to the current version tag set by the user. The tag is not set automatically and does not migrate with the account.</li></ul><p>Only Stage_Current is supported, and it is case-sensitive. If only the tag is passed, the value is obtained based on the binding relationship. If it is passed together with VersionId, both must point to the same version. If neither is passed, Stage_Current is resolved by default. If this tag is not set, InvalidParameterValue is returned.</p>
 */
class GetSecretValueRequest extends AbstractModel
{
    /**
     * @var string <p>Specifies the name of the credential.</p>
     */
    public $SecretName;

    /**
     * @var string <p>Specifies the version ID of the credential to read. If only VersionId is passed, the specified version is read. For cloud product credentials and Redis/MongoDB credentials, the current version can be read through SSM_Current.</p><p>Input limits: If VersionStage is also specified, both must point to the same version; Otherwise, ResourceNotFound is returned.</p><p>For custom, cloud product, and Redis/MongoDB credentials, if neither VersionId nor VersionStage is specified, the version pointed to by the Stage_Current tag is read by default. If this tag is not set, InvalidParameterValue is returned, and it does not fall back to SSM_Current.</p>
     */
    public $VersionId;

    /**
     * @var string <p>PEM-format public key used to encrypt the returned credential value. RSA 2048 and SM2 are supported. If not specified, the credential value is returned in the original way.</p>
     */
    public $EncryptionPublicKey;

    /**
     * @var string <p>Asymmetric encryption algorithm. It takes effect only when EncryptionPublicKey is specified. Supported algorithms: SM2, SM2_C1C3C2_ASN1, RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256. The default value is SM2.</p>
     */
    public $EncryptionAlgorithm;

    /**
     * @var string <p>Tag used to select the credential version. It supports custom, cloud product, and Redis/MongoDB credentials.</p><p>Valid values:</p><ul><li>Stage_Current: Reads the version bound to the current version tag set by the user. The tag is not set automatically and does not migrate with the account.</li></ul><p>Only Stage_Current is supported, and it is case-sensitive. If only the tag is passed, the value is obtained based on the binding relationship. If it is passed together with VersionId, both must point to the same version. If neither is passed, Stage_Current is resolved by default. If this tag is not set, InvalidParameterValue is returned.</p>
     */
    public $VersionStage;

    /**
     * @param string $SecretName <p>Specifies the name of the credential.</p>
     * @param string $VersionId <p>Specifies the version ID of the credential to read. If only VersionId is passed, the specified version is read. For cloud product credentials and Redis/MongoDB credentials, the current version can be read through SSM_Current.</p><p>Input limits: If VersionStage is also specified, both must point to the same version; Otherwise, ResourceNotFound is returned.</p><p>For custom, cloud product, and Redis/MongoDB credentials, if neither VersionId nor VersionStage is specified, the version pointed to by the Stage_Current tag is read by default. If this tag is not set, InvalidParameterValue is returned, and it does not fall back to SSM_Current.</p>
     * @param string $EncryptionPublicKey <p>PEM-format public key used to encrypt the returned credential value. RSA 2048 and SM2 are supported. If not specified, the credential value is returned in the original way.</p>
     * @param string $EncryptionAlgorithm <p>Asymmetric encryption algorithm. It takes effect only when EncryptionPublicKey is specified. Supported algorithms: SM2, SM2_C1C3C2_ASN1, RSAES_PKCS1_V1_5, RSAES_OAEP_SHA_1, and RSAES_OAEP_SHA_256. The default value is SM2.</p>
     * @param string $VersionStage <p>Tag used to select the credential version. It supports custom, cloud product, and Redis/MongoDB credentials.</p><p>Valid values:</p><ul><li>Stage_Current: Reads the version bound to the current version tag set by the user. The tag is not set automatically and does not migrate with the account.</li></ul><p>Only Stage_Current is supported, and it is case-sensitive. If only the tag is passed, the value is obtained based on the binding relationship. If it is passed together with VersionId, both must point to the same version. If neither is passed, Stage_Current is resolved by default. If this tag is not set, InvalidParameterValue is returned.</p>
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
        if (array_key_exists("SecretName",$param) and $param["SecretName"] !== null) {
            $this->SecretName = $param["SecretName"];
        }

        if (array_key_exists("VersionId",$param) and $param["VersionId"] !== null) {
            $this->VersionId = $param["VersionId"];
        }

        if (array_key_exists("EncryptionPublicKey",$param) and $param["EncryptionPublicKey"] !== null) {
            $this->EncryptionPublicKey = $param["EncryptionPublicKey"];
        }

        if (array_key_exists("EncryptionAlgorithm",$param) and $param["EncryptionAlgorithm"] !== null) {
            $this->EncryptionAlgorithm = $param["EncryptionAlgorithm"];
        }

        if (array_key_exists("VersionStage",$param) and $param["VersionStage"] !== null) {
            $this->VersionStage = $param["VersionStage"];
        }
    }
}
