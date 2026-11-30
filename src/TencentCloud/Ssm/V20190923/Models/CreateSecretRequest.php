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
 * CreateSecret request structure.
 *
 * @method string getSecretName() Obtain <p>Credential name, which must be unique within the same region and can contain up to 128 bytes. It can contain only letters, digits, hyphens (-), and underscores (_), and the first character must be a letter or digit. Once created, it cannot be modified.</p>
 * @method void setSecretName(string $SecretName) Set <p>Credential name, which must be unique within the same region and can contain up to 128 bytes. It can contain only letters, digits, hyphens (-), and underscores (_), and the first character must be a letter or digit. Once created, it cannot be modified.</p>
 * @method string getVersionId() Obtain <p>Credential version, which is used together with SecretName to query credential information. It can contain up to 64 bytes and can contain only letters, digits, hyphens (-), underscores (_), and periods (.), and must start with a letter or digit. If it is empty, the default initial credential version is used. This parameter is optional. If it is empty or the credential is a cloud product credential, the version defaults to SSM_Current.</p>
 * @method void setVersionId(string $VersionId) Set <p>Credential version, which is used together with SecretName to query credential information. It can contain up to 64 bytes and can contain only letters, digits, hyphens (-), underscores (_), and periods (.), and must start with a letter or digit. If it is empty, the default initial credential version is used. This parameter is optional. If it is empty or the credential is a cloud product credential, the version defaults to SSM_Current.</p>
 * @method string getDescription() Obtain <p>Description, which is used to describe the purpose in detail. It can contain up to 2048 bytes.</p>
 * @method void setDescription(string $Description) Set <p>Description, which is used to describe the purpose in detail. It can contain up to 2048 bytes.</p>
 * @method string getKmsKeyId() Obtain <p>Specifies the KMS CMK used to encrypt the credential. If it is empty, the CMK created by Secrets Manager by default is used for encryption. You can also specify a KMS CMK created by yourself in the same region for encryption.</p>
 * @method void setKmsKeyId(string $KmsKeyId) Set <p>Specifies the KMS CMK used to encrypt the credential. If it is empty, the CMK created by Secrets Manager by default is used for encryption. You can also specify a KMS CMK created by yourself in the same region for encryption.</p>
 * @method integer getSecretType() Obtain <p>Credential type. The default value is 0, which indicates a custom credential.</p>
 * @method void setSecretType(integer $SecretType) Set <p>Credential type. The default value is 0, which indicates a custom credential.</p>
 * @method string getSecretBinary() Obtain <p>Plaintext of the binary credential after base64 encoding. You must set either SecretBinary or SecretString, but not both. The maximum size is 32 KB.</p>
 * @method void setSecretBinary(string $SecretBinary) Set <p>Plaintext of the binary credential after base64 encoding. You must set either SecretBinary or SecretString, but not both. The maximum size is 32 KB.</p>
 * @method string getSecretString() Obtain <p>Plaintext of the text credential, which does not need to be base64 encoded. You must set either SecretBinary or SecretString, but not both. The maximum size is 32 KB.</p>
 * @method void setSecretString(string $SecretString) Set <p>Plaintext of the text credential, which does not need to be base64 encoded. You must set either SecretBinary or SecretString, but not both. The maximum size is 32 KB.</p>
 * @method string getAdditionalConfig() Obtain <p>JSON string used to specify additional configuration for a specific credential type.</p>
 * @method void setAdditionalConfig(string $AdditionalConfig) Set <p>JSON string used to specify additional configuration for a specific credential type.</p>
 * @method array getTags() Obtain <p>Tag list.</p>
 * @method void setTags(array $Tags) Set <p>Tag list.</p>
 * @method string getKmsHsmClusterId() Obtain <p>ID of the dedicated KMS cluster. This parameter is valid only when KmsKeyId is empty and the user's KMS has a valid HsmClusterId.</p>
 * @method void setKmsHsmClusterId(string $KmsHsmClusterId) Set <p>ID of the dedicated KMS cluster. This parameter is valid only when KmsKeyId is empty and the user's KMS has a valid HsmClusterId.</p>
 * @method integer getEncryptType() Obtain <p>Credential encryption type.</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Software key encryption</li></ul>
 * @method void setEncryptType(integer $EncryptType) Set <p>Credential encryption type.</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Software key encryption</li></ul>
 */
class CreateSecretRequest extends AbstractModel
{
    /**
     * @var string <p>Credential name, which must be unique within the same region and can contain up to 128 bytes. It can contain only letters, digits, hyphens (-), and underscores (_), and the first character must be a letter or digit. Once created, it cannot be modified.</p>
     */
    public $SecretName;

    /**
     * @var string <p>Credential version, which is used together with SecretName to query credential information. It can contain up to 64 bytes and can contain only letters, digits, hyphens (-), underscores (_), and periods (.), and must start with a letter or digit. If it is empty, the default initial credential version is used. This parameter is optional. If it is empty or the credential is a cloud product credential, the version defaults to SSM_Current.</p>
     */
    public $VersionId;

    /**
     * @var string <p>Description, which is used to describe the purpose in detail. It can contain up to 2048 bytes.</p>
     */
    public $Description;

    /**
     * @var string <p>Specifies the KMS CMK used to encrypt the credential. If it is empty, the CMK created by Secrets Manager by default is used for encryption. You can also specify a KMS CMK created by yourself in the same region for encryption.</p>
     */
    public $KmsKeyId;

    /**
     * @var integer <p>Credential type. The default value is 0, which indicates a custom credential.</p>
     */
    public $SecretType;

    /**
     * @var string <p>Plaintext of the binary credential after base64 encoding. You must set either SecretBinary or SecretString, but not both. The maximum size is 32 KB.</p>
     */
    public $SecretBinary;

    /**
     * @var string <p>Plaintext of the text credential, which does not need to be base64 encoded. You must set either SecretBinary or SecretString, but not both. The maximum size is 32 KB.</p>
     */
    public $SecretString;

    /**
     * @var string <p>JSON string used to specify additional configuration for a specific credential type.</p>
     */
    public $AdditionalConfig;

    /**
     * @var array <p>Tag list.</p>
     */
    public $Tags;

    /**
     * @var string <p>ID of the dedicated KMS cluster. This parameter is valid only when KmsKeyId is empty and the user's KMS has a valid HsmClusterId.</p>
     */
    public $KmsHsmClusterId;

    /**
     * @var integer <p>Credential encryption type.</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Software key encryption</li></ul>
     */
    public $EncryptType;

    /**
     * @param string $SecretName <p>Credential name, which must be unique within the same region and can contain up to 128 bytes. It can contain only letters, digits, hyphens (-), and underscores (_), and the first character must be a letter or digit. Once created, it cannot be modified.</p>
     * @param string $VersionId <p>Credential version, which is used together with SecretName to query credential information. It can contain up to 64 bytes and can contain only letters, digits, hyphens (-), underscores (_), and periods (.), and must start with a letter or digit. If it is empty, the default initial credential version is used. This parameter is optional. If it is empty or the credential is a cloud product credential, the version defaults to SSM_Current.</p>
     * @param string $Description <p>Description, which is used to describe the purpose in detail. It can contain up to 2048 bytes.</p>
     * @param string $KmsKeyId <p>Specifies the KMS CMK used to encrypt the credential. If it is empty, the CMK created by Secrets Manager by default is used for encryption. You can also specify a KMS CMK created by yourself in the same region for encryption.</p>
     * @param integer $SecretType <p>Credential type. The default value is 0, which indicates a custom credential.</p>
     * @param string $SecretBinary <p>Plaintext of the binary credential after base64 encoding. You must set either SecretBinary or SecretString, but not both. The maximum size is 32 KB.</p>
     * @param string $SecretString <p>Plaintext of the text credential, which does not need to be base64 encoded. You must set either SecretBinary or SecretString, but not both. The maximum size is 32 KB.</p>
     * @param string $AdditionalConfig <p>JSON string used to specify additional configuration for a specific credential type.</p>
     * @param array $Tags <p>Tag list.</p>
     * @param string $KmsHsmClusterId <p>ID of the dedicated KMS cluster. This parameter is valid only when KmsKeyId is empty and the user's KMS has a valid HsmClusterId.</p>
     * @param integer $EncryptType <p>Credential encryption type.</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Software key encryption</li></ul>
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

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("KmsKeyId",$param) and $param["KmsKeyId"] !== null) {
            $this->KmsKeyId = $param["KmsKeyId"];
        }

        if (array_key_exists("SecretType",$param) and $param["SecretType"] !== null) {
            $this->SecretType = $param["SecretType"];
        }

        if (array_key_exists("SecretBinary",$param) and $param["SecretBinary"] !== null) {
            $this->SecretBinary = $param["SecretBinary"];
        }

        if (array_key_exists("SecretString",$param) and $param["SecretString"] !== null) {
            $this->SecretString = $param["SecretString"];
        }

        if (array_key_exists("AdditionalConfig",$param) and $param["AdditionalConfig"] !== null) {
            $this->AdditionalConfig = $param["AdditionalConfig"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("KmsHsmClusterId",$param) and $param["KmsHsmClusterId"] !== null) {
            $this->KmsHsmClusterId = $param["KmsHsmClusterId"];
        }

        if (array_key_exists("EncryptType",$param) and $param["EncryptType"] !== null) {
            $this->EncryptType = $param["EncryptType"];
        }
    }
}
