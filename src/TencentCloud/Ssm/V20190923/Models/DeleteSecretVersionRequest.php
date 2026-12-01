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
 * DeleteSecretVersion request structure.
 *
 * @method string getSecretName() Obtain <p>Specifies the credential name.</p>
 * @method void setSecretName(string $SecretName) Set <p>Specifies the credential name.</p>
 * @method string getVersionId() Obtain <p>Specifies the version number of the credential to delete under this name.</p><p>Only custom credential versions can be deleted. If the target version holds the Stage_Current label, FailedOperation is returned. You must first migrate the label to another existing version through UpdateSecret. If there are concurrent writes or rotations and the shared write lock is not obtained, OperationDenied is returned.</p>
 * @method void setVersionId(string $VersionId) Set <p>Specifies the version number of the credential to delete under this name.</p><p>Only custom credential versions can be deleted. If the target version holds the Stage_Current label, FailedOperation is returned. You must first migrate the label to another existing version through UpdateSecret. If there are concurrent writes or rotations and the shared write lock is not obtained, OperationDenied is returned.</p>
 */
class DeleteSecretVersionRequest extends AbstractModel
{
    /**
     * @var string <p>Specifies the credential name.</p>
     */
    public $SecretName;

    /**
     * @var string <p>Specifies the version number of the credential to delete under this name.</p><p>Only custom credential versions can be deleted. If the target version holds the Stage_Current label, FailedOperation is returned. You must first migrate the label to another existing version through UpdateSecret. If there are concurrent writes or rotations and the shared write lock is not obtained, OperationDenied is returned.</p>
     */
    public $VersionId;

    /**
     * @param string $SecretName <p>Specifies the credential name.</p>
     * @param string $VersionId <p>Specifies the version number of the credential to delete under this name.</p><p>Only custom credential versions can be deleted. If the target version holds the Stage_Current label, FailedOperation is returned. You must first migrate the label to another existing version through UpdateSecret. If there are concurrent writes or rotations and the shared write lock is not obtained, OperationDenied is returned.</p>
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
    }
}
