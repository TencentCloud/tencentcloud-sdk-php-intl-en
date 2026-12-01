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
 * PutSecretValue request structure.
 *
 * @method string getSecretName() Obtain <p>Specifies the name of the secret to which a version is to be added.</p>
 * @method void setSecretName(string $SecretName) Set <p>Specifies the name of the secret to which a version is to be added.</p>
 * @method string getVersionId() Obtain <p>Specifies the version number of the new secret version. This parameter is optional. If not specified, the system generates a UUID v4 and returns it through the response field VersionId.</p><p>Format: Up to 64 bytes, consisting of letters, digits, or a combination of - _ . and starting with a letter or digit.</p><p>Each call that omits VersionId generates a new version. To identify the same version or handle retries, the caller should generate and reuse VersionId. If the version number already exists, ResourceInUse.VersionIdExists is returned.</p>
 * @method void setVersionId(string $VersionId) Set <p>Specifies the version number of the new secret version. This parameter is optional. If not specified, the system generates a UUID v4 and returns it through the response field VersionId.</p><p>Format: Up to 64 bytes, consisting of letters, digits, or a combination of - _ . and starting with a letter or digit.</p><p>Each call that omits VersionId generates a new version. To identify the same version or handle retries, the caller should generate and reuse VersionId. If the version number already exists, ResourceInUse.VersionIdExists is returned.</p>
 * @method string getSecretBinary() Obtain <p>Binary secret information, encoded in base64.<br>You must set either SecretBinary or SecretString, but not both.</p>
 * @method void setSecretBinary(string $SecretBinary) Set <p>Binary secret information, encoded in base64.<br>You must set either SecretBinary or SecretString, but not both.</p>
 * @method string getSecretString() Obtain <p>Plaintext of the text secret information (base64 encoding is not required). You must set either SecretBinary or SecretString, but not both.</p>
 * @method void setSecretString(string $SecretString) Set <p>Plaintext of the text secret information (base64 encoding is not required). You must set either SecretBinary or SecretString, but not both.</p>
 * @method string getVersionStage() Obtain <p>Sets a version tag for the new version. Only Stage_Current is supported, and it is case-sensitive. This API supports custom secrets only.</p><p>Input limits: You must specify a non-empty value for either SecretString or SecretBinary, but not both.</p>
 * @method void setVersionStage(string $VersionStage) Set <p>Sets a version tag for the new version. Only Stage_Current is supported, and it is case-sensitive. This API supports custom secrets only.</p><p>Input limits: You must specify a non-empty value for either SecretString or SecretBinary, but not both.</p>
 */
class PutSecretValueRequest extends AbstractModel
{
    /**
     * @var string <p>Specifies the name of the secret to which a version is to be added.</p>
     */
    public $SecretName;

    /**
     * @var string <p>Specifies the version number of the new secret version. This parameter is optional. If not specified, the system generates a UUID v4 and returns it through the response field VersionId.</p><p>Format: Up to 64 bytes, consisting of letters, digits, or a combination of - _ . and starting with a letter or digit.</p><p>Each call that omits VersionId generates a new version. To identify the same version or handle retries, the caller should generate and reuse VersionId. If the version number already exists, ResourceInUse.VersionIdExists is returned.</p>
     */
    public $VersionId;

    /**
     * @var string <p>Binary secret information, encoded in base64.<br>You must set either SecretBinary or SecretString, but not both.</p>
     */
    public $SecretBinary;

    /**
     * @var string <p>Plaintext of the text secret information (base64 encoding is not required). You must set either SecretBinary or SecretString, but not both.</p>
     */
    public $SecretString;

    /**
     * @var string <p>Sets a version tag for the new version. Only Stage_Current is supported, and it is case-sensitive. This API supports custom secrets only.</p><p>Input limits: You must specify a non-empty value for either SecretString or SecretBinary, but not both.</p>
     */
    public $VersionStage;

    /**
     * @param string $SecretName <p>Specifies the name of the secret to which a version is to be added.</p>
     * @param string $VersionId <p>Specifies the version number of the new secret version. This parameter is optional. If not specified, the system generates a UUID v4 and returns it through the response field VersionId.</p><p>Format: Up to 64 bytes, consisting of letters, digits, or a combination of - _ . and starting with a letter or digit.</p><p>Each call that omits VersionId generates a new version. To identify the same version or handle retries, the caller should generate and reuse VersionId. If the version number already exists, ResourceInUse.VersionIdExists is returned.</p>
     * @param string $SecretBinary <p>Binary secret information, encoded in base64.<br>You must set either SecretBinary or SecretString, but not both.</p>
     * @param string $SecretString <p>Plaintext of the text secret information (base64 encoding is not required). You must set either SecretBinary or SecretString, but not both.</p>
     * @param string $VersionStage <p>Sets a version tag for the new version. Only Stage_Current is supported, and it is case-sensitive. This API supports custom secrets only.</p><p>Input limits: You must specify a non-empty value for either SecretString or SecretBinary, but not both.</p>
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

        if (array_key_exists("SecretBinary",$param) and $param["SecretBinary"] !== null) {
            $this->SecretBinary = $param["SecretBinary"];
        }

        if (array_key_exists("SecretString",$param) and $param["SecretString"] !== null) {
            $this->SecretString = $param["SecretString"];
        }

        if (array_key_exists("VersionStage",$param) and $param["VersionStage"] !== null) {
            $this->VersionStage = $param["VersionStage"];
        }
    }
}
