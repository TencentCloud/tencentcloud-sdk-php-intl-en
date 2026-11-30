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
 * Basic information of the credential
 *
 * @method string getSecretName() Obtain <p>Credential name</p>
 * @method void setSecretName(string $SecretName) Set <p>Credential name</p>
 * @method string getDescription() Obtain <p>Description of the credential</p>
 * @method void setDescription(string $Description) Set <p>Description of the credential</p>
 * @method string getKmsKeyId() Obtain <p>KMS KeyId used to encrypt the credential</p>
 * @method void setKmsKeyId(string $KmsKeyId) Set <p>KMS KeyId used to encrypt the credential</p>
 * @method integer getCreateUin() Obtain <p>Creator UIN</p>
 * @method void setCreateUin(integer $CreateUin) Set <p>Creator UIN</p>
 * @method string getStatus() Obtain <p>Credential status: Enabled, Disabled, PendingDelete, Creating, Failed</p>
 * @method void setStatus(string $Status) Set <p>Credential status: Enabled, Disabled, PendingDelete, Creating, Failed</p>
 * @method integer getDeleteTime() Obtain <p>Deletion date of the credential, valid when the status is PendingDelete, in unix timestamp</p>
 * @method void setDeleteTime(integer $DeleteTime) Set <p>Deletion date of the credential, valid when the status is PendingDelete, in unix timestamp</p>
 * @method integer getCreateTime() Obtain <p>Creation time of the credential, in unix timestamp</p>
 * @method void setCreateTime(integer $CreateTime) Set <p>Creation time of the credential, in unix timestamp</p>
 * @method string getKmsKeyType() Obtain <p>KMS CMK type used to encrypt the credential. DEFAULT indicates the default key created by SecretsManager, and CUSTOMER indicates a user-specified key</p>
 * @method void setKmsKeyType(string $KmsKeyType) Set <p>KMS CMK type used to encrypt the credential. DEFAULT indicates the default key created by SecretsManager, and CUSTOMER indicates a user-specified key</p>
 * @method integer getRotationStatus() Obtain <p>1: -- Rotation enabled; 0: -- Rotation disabled</p>
 * @method void setRotationStatus(integer $RotationStatus) Set <p>1: -- Rotation enabled; 0: -- Rotation disabled</p>
 * @method integer getNextRotationTime() Obtain <p>Start time of the next rotation, in unix timestamp</p>
 * @method void setNextRotationTime(integer $NextRotationTime) Set <p>Start time of the next rotation, in unix timestamp</p>
 * @method integer getSecretType() Obtain <p>0: -- User-defined credential; <br>1: -- Cloud product credential; <br>2: -- SSH key pair credential; <br>3: -- Cloud API key pair credential; <br>4: -- Redis credential;</p>
 * @method void setSecretType(integer $SecretType) Set <p>0: -- User-defined credential; <br>1: -- Cloud product credential; <br>2: -- SSH key pair credential; <br>3: -- Cloud API key pair credential; <br>4: -- Redis credential;</p>
 * @method string getProductName() Obtain <p>Cloud product name, effective only when SecretType is 1, that is, the credential type is cloud product credential</p>
 * @method void setProductName(string $ProductName) Set <p>Cloud product name, effective only when SecretType is 1, that is, the credential type is cloud product credential</p>
 * @method string getResourceName() Obtain <p>Effective when the credential type is SSH key pair credential, used to indicate the name of the SSH key pair credential.</p>
 * @method void setResourceName(string $ResourceName) Set <p>Effective when the credential type is SSH key pair credential, used to indicate the name of the SSH key pair credential.</p>
 * @method integer getProjectID() Obtain <p>Effective when the credential type is SSH key pair credential, used to indicate the project ID to which the SSH key pair belongs.</p>
 * @method void setProjectID(integer $ProjectID) Set <p>Effective when the credential type is SSH key pair credential, used to indicate the project ID to which the SSH key pair belongs.</p>
 * @method array getAssociatedInstanceIDs() Obtain <p>Effective when the credential type is SSH key pair credential, used to indicate the ID of the CVM instance associated with the SSH key pair.</p>
 * @method void setAssociatedInstanceIDs(array $AssociatedInstanceIDs) Set <p>Effective when the credential type is SSH key pair credential, used to indicate the ID of the CVM instance associated with the SSH key pair.</p>
 * @method integer getTargetUin() Obtain <p>Effective when the credential type is cloud API key pair credential, used to indicate the UIN of the user to which the cloud API key pair belongs.</p>
 * @method void setTargetUin(integer $TargetUin) Set <p>Effective when the credential type is cloud API key pair credential, used to indicate the UIN of the user to which the cloud API key pair belongs.</p>
 * @method integer getRotationFrequency() Obtain <p>Rotation frequency, in days, effective when rotation is enabled.</p>
 * @method void setRotationFrequency(integer $RotationFrequency) Set <p>Rotation frequency, in days, effective when rotation is enabled.</p>
 * @method string getResourceID() Obtain <p>ID of the cloud product instance corresponding to the cloud product credential.</p>
 * @method void setResourceID(string $ResourceID) Set <p>ID of the cloud product instance corresponding to the cloud product credential.</p>
 * @method string getRotationBeginTime() Obtain <p>User-specified start time of rotation.</p>
 * @method void setRotationBeginTime(string $RotationBeginTime) Set <p>User-specified start time of rotation.</p>
 * @method integer getEncryptType() Obtain <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Soft key encryption</li></ul><p>Default value: 0</p>
 * @method void setEncryptType(integer $EncryptType) Set <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Soft key encryption</li></ul><p>Default value: 0</p>
 * @method boolean getEncryptSwitching() Obtain <p>Credential key encryption switching in progress</p>
 * @method void setEncryptSwitching(boolean $EncryptSwitching) Set <p>Credential key encryption switching in progress</p>
 * @method string getCreateUinString() Obtain <p>Creator UIN string</p>
 * @method void setCreateUinString(string $CreateUinString) Set <p>Creator UIN string</p>
 * @method string getTargetUinString() Obtain <p>Owner UIN string</p><p>Used for compatibility with uint64 to prevent precision loss</p>
 * @method void setTargetUinString(string $TargetUinString) Set <p>Owner UIN string</p><p>Used for compatibility with uint64 to prevent precision loss</p>
 */
class SecretMetadata extends AbstractModel
{
    /**
     * @var string <p>Credential name</p>
     */
    public $SecretName;

    /**
     * @var string <p>Description of the credential</p>
     */
    public $Description;

    /**
     * @var string <p>KMS KeyId used to encrypt the credential</p>
     */
    public $KmsKeyId;

    /**
     * @var integer <p>Creator UIN</p>
     */
    public $CreateUin;

    /**
     * @var string <p>Credential status: Enabled, Disabled, PendingDelete, Creating, Failed</p>
     */
    public $Status;

    /**
     * @var integer <p>Deletion date of the credential, valid when the status is PendingDelete, in unix timestamp</p>
     */
    public $DeleteTime;

    /**
     * @var integer <p>Creation time of the credential, in unix timestamp</p>
     */
    public $CreateTime;

    /**
     * @var string <p>KMS CMK type used to encrypt the credential. DEFAULT indicates the default key created by SecretsManager, and CUSTOMER indicates a user-specified key</p>
     */
    public $KmsKeyType;

    /**
     * @var integer <p>1: -- Rotation enabled; 0: -- Rotation disabled</p>
     */
    public $RotationStatus;

    /**
     * @var integer <p>Start time of the next rotation, in unix timestamp</p>
     */
    public $NextRotationTime;

    /**
     * @var integer <p>0: -- User-defined credential; <br>1: -- Cloud product credential; <br>2: -- SSH key pair credential; <br>3: -- Cloud API key pair credential; <br>4: -- Redis credential;</p>
     */
    public $SecretType;

    /**
     * @var string <p>Cloud product name, effective only when SecretType is 1, that is, the credential type is cloud product credential</p>
     */
    public $ProductName;

    /**
     * @var string <p>Effective when the credential type is SSH key pair credential, used to indicate the name of the SSH key pair credential.</p>
     */
    public $ResourceName;

    /**
     * @var integer <p>Effective when the credential type is SSH key pair credential, used to indicate the project ID to which the SSH key pair belongs.</p>
     */
    public $ProjectID;

    /**
     * @var array <p>Effective when the credential type is SSH key pair credential, used to indicate the ID of the CVM instance associated with the SSH key pair.</p>
     */
    public $AssociatedInstanceIDs;

    /**
     * @var integer <p>Effective when the credential type is cloud API key pair credential, used to indicate the UIN of the user to which the cloud API key pair belongs.</p>
     */
    public $TargetUin;

    /**
     * @var integer <p>Rotation frequency, in days, effective when rotation is enabled.</p>
     */
    public $RotationFrequency;

    /**
     * @var string <p>ID of the cloud product instance corresponding to the cloud product credential.</p>
     */
    public $ResourceID;

    /**
     * @var string <p>User-specified start time of rotation.</p>
     */
    public $RotationBeginTime;

    /**
     * @var integer <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Soft key encryption</li></ul><p>Default value: 0</p>
     */
    public $EncryptType;

    /**
     * @var boolean <p>Credential key encryption switching in progress</p>
     */
    public $EncryptSwitching;

    /**
     * @var string <p>Creator UIN string</p>
     */
    public $CreateUinString;

    /**
     * @var string <p>Owner UIN string</p><p>Used for compatibility with uint64 to prevent precision loss</p>
     */
    public $TargetUinString;

    /**
     * @param string $SecretName <p>Credential name</p>
     * @param string $Description <p>Description of the credential</p>
     * @param string $KmsKeyId <p>KMS KeyId used to encrypt the credential</p>
     * @param integer $CreateUin <p>Creator UIN</p>
     * @param string $Status <p>Credential status: Enabled, Disabled, PendingDelete, Creating, Failed</p>
     * @param integer $DeleteTime <p>Deletion date of the credential, valid when the status is PendingDelete, in unix timestamp</p>
     * @param integer $CreateTime <p>Creation time of the credential, in unix timestamp</p>
     * @param string $KmsKeyType <p>KMS CMK type used to encrypt the credential. DEFAULT indicates the default key created by SecretsManager, and CUSTOMER indicates a user-specified key</p>
     * @param integer $RotationStatus <p>1: -- Rotation enabled; 0: -- Rotation disabled</p>
     * @param integer $NextRotationTime <p>Start time of the next rotation, in unix timestamp</p>
     * @param integer $SecretType <p>0: -- User-defined credential; <br>1: -- Cloud product credential; <br>2: -- SSH key pair credential; <br>3: -- Cloud API key pair credential; <br>4: -- Redis credential;</p>
     * @param string $ProductName <p>Cloud product name, effective only when SecretType is 1, that is, the credential type is cloud product credential</p>
     * @param string $ResourceName <p>Effective when the credential type is SSH key pair credential, used to indicate the name of the SSH key pair credential.</p>
     * @param integer $ProjectID <p>Effective when the credential type is SSH key pair credential, used to indicate the project ID to which the SSH key pair belongs.</p>
     * @param array $AssociatedInstanceIDs <p>Effective when the credential type is SSH key pair credential, used to indicate the ID of the CVM instance associated with the SSH key pair.</p>
     * @param integer $TargetUin <p>Effective when the credential type is cloud API key pair credential, used to indicate the UIN of the user to which the cloud API key pair belongs.</p>
     * @param integer $RotationFrequency <p>Rotation frequency, in days, effective when rotation is enabled.</p>
     * @param string $ResourceID <p>ID of the cloud product instance corresponding to the cloud product credential.</p>
     * @param string $RotationBeginTime <p>User-specified start time of rotation.</p>
     * @param integer $EncryptType <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Soft key encryption</li></ul><p>Default value: 0</p>
     * @param boolean $EncryptSwitching <p>Credential key encryption switching in progress</p>
     * @param string $CreateUinString <p>Creator UIN string</p>
     * @param string $TargetUinString <p>Owner UIN string</p><p>Used for compatibility with uint64 to prevent precision loss</p>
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

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("KmsKeyId",$param) and $param["KmsKeyId"] !== null) {
            $this->KmsKeyId = $param["KmsKeyId"];
        }

        if (array_key_exists("CreateUin",$param) and $param["CreateUin"] !== null) {
            $this->CreateUin = $param["CreateUin"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("DeleteTime",$param) and $param["DeleteTime"] !== null) {
            $this->DeleteTime = $param["DeleteTime"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("KmsKeyType",$param) and $param["KmsKeyType"] !== null) {
            $this->KmsKeyType = $param["KmsKeyType"];
        }

        if (array_key_exists("RotationStatus",$param) and $param["RotationStatus"] !== null) {
            $this->RotationStatus = $param["RotationStatus"];
        }

        if (array_key_exists("NextRotationTime",$param) and $param["NextRotationTime"] !== null) {
            $this->NextRotationTime = $param["NextRotationTime"];
        }

        if (array_key_exists("SecretType",$param) and $param["SecretType"] !== null) {
            $this->SecretType = $param["SecretType"];
        }

        if (array_key_exists("ProductName",$param) and $param["ProductName"] !== null) {
            $this->ProductName = $param["ProductName"];
        }

        if (array_key_exists("ResourceName",$param) and $param["ResourceName"] !== null) {
            $this->ResourceName = $param["ResourceName"];
        }

        if (array_key_exists("ProjectID",$param) and $param["ProjectID"] !== null) {
            $this->ProjectID = $param["ProjectID"];
        }

        if (array_key_exists("AssociatedInstanceIDs",$param) and $param["AssociatedInstanceIDs"] !== null) {
            $this->AssociatedInstanceIDs = $param["AssociatedInstanceIDs"];
        }

        if (array_key_exists("TargetUin",$param) and $param["TargetUin"] !== null) {
            $this->TargetUin = $param["TargetUin"];
        }

        if (array_key_exists("RotationFrequency",$param) and $param["RotationFrequency"] !== null) {
            $this->RotationFrequency = $param["RotationFrequency"];
        }

        if (array_key_exists("ResourceID",$param) and $param["ResourceID"] !== null) {
            $this->ResourceID = $param["ResourceID"];
        }

        if (array_key_exists("RotationBeginTime",$param) and $param["RotationBeginTime"] !== null) {
            $this->RotationBeginTime = $param["RotationBeginTime"];
        }

        if (array_key_exists("EncryptType",$param) and $param["EncryptType"] !== null) {
            $this->EncryptType = $param["EncryptType"];
        }

        if (array_key_exists("EncryptSwitching",$param) and $param["EncryptSwitching"] !== null) {
            $this->EncryptSwitching = $param["EncryptSwitching"];
        }

        if (array_key_exists("CreateUinString",$param) and $param["CreateUinString"] !== null) {
            $this->CreateUinString = $param["CreateUinString"];
        }

        if (array_key_exists("TargetUinString",$param) and $param["TargetUinString"] !== null) {
            $this->TargetUinString = $param["TargetUinString"];
        }
    }
}
