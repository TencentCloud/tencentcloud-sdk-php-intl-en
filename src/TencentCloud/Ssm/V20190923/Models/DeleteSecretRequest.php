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
 * DeleteSecret request structure.
 *
 * @method string getSecretName() Obtain <p>Specifies the name of the credential to delete.</p>
 * @method void setSecretName(string $SecretName) Set <p>Specifies the name of the credential to delete.</p>
 * @method integer getRecoveryWindowInDays() Obtain <p>Specifies the scheduled deletion date, in days. 0 (default) indicates immediate deletion, and 1-30 indicates the number of days to retain before permanent deletion.<br>When the credential type is SSH key pair credential, this field can only be set to 0.</p>
 * @method void setRecoveryWindowInDays(integer $RecoveryWindowInDays) Set <p>Specifies the scheduled deletion date, in days. 0 (default) indicates immediate deletion, and 1-30 indicates the number of days to retain before permanent deletion.<br>When the credential type is SSH key pair credential, this field can only be set to 0.</p>
 * @method boolean getCleanSSHKey() Obtain <p>This field is valid when the credential type is SSH key pair credential. Valid values:<br>True -- Cleans up not only the SSH key information stored in this credential, but also the SSH key pair on the CVM side. Note that if the SSH key is bound to a CVM instance at this time, the cleanup will fail.<br>False -- Cleans up only the SSH key information stored in this credential, and does not clean up on the CVM side.</p>
 * @method void setCleanSSHKey(boolean $CleanSSHKey) Set <p>This field is valid when the credential type is SSH key pair credential. Valid values:<br>True -- Cleans up not only the SSH key information stored in this credential, but also the SSH key pair on the CVM side. Note that if the SSH key is bound to a CVM instance at this time, the cleanup will fail.<br>False -- Cleans up only the SSH key information stored in this credential, and does not clean up on the CVM side.</p>
 * @method integer getDeleteMode() Obtain <p>Deletion mode</p><p>Valid values:</p><ul><li>0: Deletes only the credential.</li><li>1: Deletes both the credential and the account.</li></ul>
 * @method void setDeleteMode(integer $DeleteMode) Set <p>Deletion mode</p><p>Valid values:</p><ul><li>0: Deletes only the credential.</li><li>1: Deletes both the credential and the account.</li></ul>
 */
class DeleteSecretRequest extends AbstractModel
{
    /**
     * @var string <p>Specifies the name of the credential to delete.</p>
     */
    public $SecretName;

    /**
     * @var integer <p>Specifies the scheduled deletion date, in days. 0 (default) indicates immediate deletion, and 1-30 indicates the number of days to retain before permanent deletion.<br>When the credential type is SSH key pair credential, this field can only be set to 0.</p>
     */
    public $RecoveryWindowInDays;

    /**
     * @var boolean <p>This field is valid when the credential type is SSH key pair credential. Valid values:<br>True -- Cleans up not only the SSH key information stored in this credential, but also the SSH key pair on the CVM side. Note that if the SSH key is bound to a CVM instance at this time, the cleanup will fail.<br>False -- Cleans up only the SSH key information stored in this credential, and does not clean up on the CVM side.</p>
     */
    public $CleanSSHKey;

    /**
     * @var integer <p>Deletion mode</p><p>Valid values:</p><ul><li>0: Deletes only the credential.</li><li>1: Deletes both the credential and the account.</li></ul>
     */
    public $DeleteMode;

    /**
     * @param string $SecretName <p>Specifies the name of the credential to delete.</p>
     * @param integer $RecoveryWindowInDays <p>Specifies the scheduled deletion date, in days. 0 (default) indicates immediate deletion, and 1-30 indicates the number of days to retain before permanent deletion.<br>When the credential type is SSH key pair credential, this field can only be set to 0.</p>
     * @param boolean $CleanSSHKey <p>This field is valid when the credential type is SSH key pair credential. Valid values:<br>True -- Cleans up not only the SSH key information stored in this credential, but also the SSH key pair on the CVM side. Note that if the SSH key is bound to a CVM instance at this time, the cleanup will fail.<br>False -- Cleans up only the SSH key information stored in this credential, and does not clean up on the CVM side.</p>
     * @param integer $DeleteMode <p>Deletion mode</p><p>Valid values:</p><ul><li>0: Deletes only the credential.</li><li>1: Deletes both the credential and the account.</li></ul>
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

        if (array_key_exists("RecoveryWindowInDays",$param) and $param["RecoveryWindowInDays"] !== null) {
            $this->RecoveryWindowInDays = $param["RecoveryWindowInDays"];
        }

        if (array_key_exists("CleanSSHKey",$param) and $param["CleanSSHKey"] !== null) {
            $this->CleanSSHKey = $param["CleanSSHKey"];
        }

        if (array_key_exists("DeleteMode",$param) and $param["DeleteMode"] !== null) {
            $this->DeleteMode = $param["DeleteMode"];
        }
    }
}
