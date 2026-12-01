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
 * CreateProductSecret request structure.
 *
 * @method string getSecretName() Obtain <p>Credential name, which must be unique within the same region and can contain up to 128 bytes. It can contain only letters, digits, hyphens (-), and underscores (_), and must start with a letter or digit.</p>
 * @method void setSecretName(string $SecretName) Set <p>Credential name, which must be unique within the same region and can contain up to 128 bytes. It can contain only letters, digits, hyphens (-), and underscores (_), and must start with a letter or digit.</p>
 * @method string getUserNamePrefix() Obtain <p>Prefix of the user account name, specified by the user. It can contain up to 8 characters.<br>Valid characters:<br>Digits: [0, 9]<br>Lowercase letters: [a, z]<br>Uppercase letters: [A, Z]<br>Special characters (English symbols): Underscore (_)<br>The prefix must start with an uppercase or lowercase letter.</p>
 * @method void setUserNamePrefix(string $UserNamePrefix) Set <p>Prefix of the user account name, specified by the user. It can contain up to 8 characters.<br>Valid characters:<br>Digits: [0, 9]<br>Lowercase letters: [a, z]<br>Uppercase letters: [A, Z]<br>Special characters (English symbols): Underscore (_)<br>The prefix must start with an uppercase or lowercase letter.</p>
 * @method string getProductName() Obtain <p>Name of the cloud service bound to the credential, such as Mysql. You can call the DescribeSupportedProducts API to obtain the supported cloud service names.</p>
 * @method void setProductName(string $ProductName) Set <p>Name of the cloud service bound to the credential, such as Mysql. You can call the DescribeSupportedProducts API to obtain the supported cloud service names.</p>
 * @method string getInstanceID() Obtain <p>Cloud service instance ID.</p>
 * @method void setInstanceID(string $InstanceID) Set <p>Cloud service instance ID.</p>
 * @method array getDomains() Obtain <p>Domain name of the account, in IP format. % is supported.</p>
 * @method void setDomains(array $Domains) Set <p>Domain name of the account, in IP format. % is supported.</p>
 * @method array getPrivilegesList() Obtain <p>List of permissions to grant when binding the credential to a cloud service instance.</p>
 * @method void setPrivilegesList(array $PrivilegesList) Set <p>List of permissions to grant when binding the credential to a cloud service instance.</p>
 * @method string getDescription() Obtain <p>Description used to describe the purpose in detail, up to 2048 bytes.</p>
 * @method void setDescription(string $Description) Set <p>Description used to describe the purpose in detail, up to 2048 bytes.</p>
 * @method string getKmsKeyId() Obtain <p>Specifies the KMS CMK used to encrypt the credential.<br>If this parameter is empty, the CMK created by Secrets Manager by default is used for encryption.<br>You can also specify a KMS CMK created in the same region for encryption.</p>
 * @method void setKmsKeyId(string $KmsKeyId) Set <p>Specifies the KMS CMK used to encrypt the credential.<br>If this parameter is empty, the CMK created by Secrets Manager by default is used for encryption.<br>You can also specify a KMS CMK created in the same region for encryption.</p>
 * @method array getTags() Obtain <p>Tag list.</p>
 * @method void setTags(array $Tags) Set <p>Tag list.</p>
 * @method string getRotationBeginTime() Obtain <p>User-defined rotation start time in the format of 2006-01-02 15:04:05.<br>This parameter is required when EnableRotation is True.</p>
 * @method void setRotationBeginTime(string $RotationBeginTime) Set <p>User-defined rotation start time in the format of 2006-01-02 15:04:05.<br>This parameter is required when EnableRotation is True.</p>
 * @method boolean getEnableRotation() Obtain <p>Specifies whether to enable rotation.<br>True: Enable<br>False: Disable<br>If this parameter is not specified, False is used by default.</p>
 * @method void setEnableRotation(boolean $EnableRotation) Set <p>Specifies whether to enable rotation.<br>True: Enable<br>False: Disable<br>If this parameter is not specified, False is used by default.</p>
 * @method integer getRotationFrequency() Obtain <p>Rotation period in days. Default value: 1.</p>
 * @method void setRotationFrequency(integer $RotationFrequency) Set <p>Rotation period in days. Default value: 1.</p>
 * @method string getKmsHsmClusterId() Obtain <p>ID of the dedicated KMS cluster. This parameter is valid when KmsKeyId is empty and a valid HsmClusterId exists in the user's KMS.</p>
 * @method void setKmsHsmClusterId(string $KmsHsmClusterId) Set <p>ID of the dedicated KMS cluster. This parameter is valid when KmsKeyId is empty and a valid HsmClusterId exists in the user's KMS.</p>
 * @method string getAccountRemark() Obtain <p>Account remarks</p>
 * @method void setAccountRemark(string $AccountRemark) Set <p>Account remarks</p>
 * @method string getAccountType() Obtain <p>Database account type. This parameter is used only when creating SQL Server credentials. Only L3 is supported.</p><p>Valid values:</p><ul><li>L3: Account with regular permissions</li></ul>
 * @method void setAccountType(string $AccountType) Set <p>Database account type. This parameter is used only when creating SQL Server credentials. Only L3 is supported.</p><p>Valid values:</p><ul><li>L3: Account with regular permissions</li></ul>
 * @method integer getEncryptType() Obtain <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key</li><li>1: Software key</li></ul><p>Default value: 0</p>
 * @method void setEncryptType(integer $EncryptType) Set <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key</li><li>1: Software key</li></ul><p>Default value: 0</p>
 */
class CreateProductSecretRequest extends AbstractModel
{
    /**
     * @var string <p>Credential name, which must be unique within the same region and can contain up to 128 bytes. It can contain only letters, digits, hyphens (-), and underscores (_), and must start with a letter or digit.</p>
     */
    public $SecretName;

    /**
     * @var string <p>Prefix of the user account name, specified by the user. It can contain up to 8 characters.<br>Valid characters:<br>Digits: [0, 9]<br>Lowercase letters: [a, z]<br>Uppercase letters: [A, Z]<br>Special characters (English symbols): Underscore (_)<br>The prefix must start with an uppercase or lowercase letter.</p>
     */
    public $UserNamePrefix;

    /**
     * @var string <p>Name of the cloud service bound to the credential, such as Mysql. You can call the DescribeSupportedProducts API to obtain the supported cloud service names.</p>
     */
    public $ProductName;

    /**
     * @var string <p>Cloud service instance ID.</p>
     */
    public $InstanceID;

    /**
     * @var array <p>Domain name of the account, in IP format. % is supported.</p>
     */
    public $Domains;

    /**
     * @var array <p>List of permissions to grant when binding the credential to a cloud service instance.</p>
     */
    public $PrivilegesList;

    /**
     * @var string <p>Description used to describe the purpose in detail, up to 2048 bytes.</p>
     */
    public $Description;

    /**
     * @var string <p>Specifies the KMS CMK used to encrypt the credential.<br>If this parameter is empty, the CMK created by Secrets Manager by default is used for encryption.<br>You can also specify a KMS CMK created in the same region for encryption.</p>
     */
    public $KmsKeyId;

    /**
     * @var array <p>Tag list.</p>
     */
    public $Tags;

    /**
     * @var string <p>User-defined rotation start time in the format of 2006-01-02 15:04:05.<br>This parameter is required when EnableRotation is True.</p>
     */
    public $RotationBeginTime;

    /**
     * @var boolean <p>Specifies whether to enable rotation.<br>True: Enable<br>False: Disable<br>If this parameter is not specified, False is used by default.</p>
     */
    public $EnableRotation;

    /**
     * @var integer <p>Rotation period in days. Default value: 1.</p>
     */
    public $RotationFrequency;

    /**
     * @var string <p>ID of the dedicated KMS cluster. This parameter is valid when KmsKeyId is empty and a valid HsmClusterId exists in the user's KMS.</p>
     */
    public $KmsHsmClusterId;

    /**
     * @var string <p>Account remarks</p>
     */
    public $AccountRemark;

    /**
     * @var string <p>Database account type. This parameter is used only when creating SQL Server credentials. Only L3 is supported.</p><p>Valid values:</p><ul><li>L3: Account with regular permissions</li></ul>
     */
    public $AccountType;

    /**
     * @var integer <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key</li><li>1: Software key</li></ul><p>Default value: 0</p>
     */
    public $EncryptType;

    /**
     * @param string $SecretName <p>Credential name, which must be unique within the same region and can contain up to 128 bytes. It can contain only letters, digits, hyphens (-), and underscores (_), and must start with a letter or digit.</p>
     * @param string $UserNamePrefix <p>Prefix of the user account name, specified by the user. It can contain up to 8 characters.<br>Valid characters:<br>Digits: [0, 9]<br>Lowercase letters: [a, z]<br>Uppercase letters: [A, Z]<br>Special characters (English symbols): Underscore (_)<br>The prefix must start with an uppercase or lowercase letter.</p>
     * @param string $ProductName <p>Name of the cloud service bound to the credential, such as Mysql. You can call the DescribeSupportedProducts API to obtain the supported cloud service names.</p>
     * @param string $InstanceID <p>Cloud service instance ID.</p>
     * @param array $Domains <p>Domain name of the account, in IP format. % is supported.</p>
     * @param array $PrivilegesList <p>List of permissions to grant when binding the credential to a cloud service instance.</p>
     * @param string $Description <p>Description used to describe the purpose in detail, up to 2048 bytes.</p>
     * @param string $KmsKeyId <p>Specifies the KMS CMK used to encrypt the credential.<br>If this parameter is empty, the CMK created by Secrets Manager by default is used for encryption.<br>You can also specify a KMS CMK created in the same region for encryption.</p>
     * @param array $Tags <p>Tag list.</p>
     * @param string $RotationBeginTime <p>User-defined rotation start time in the format of 2006-01-02 15:04:05.<br>This parameter is required when EnableRotation is True.</p>
     * @param boolean $EnableRotation <p>Specifies whether to enable rotation.<br>True: Enable<br>False: Disable<br>If this parameter is not specified, False is used by default.</p>
     * @param integer $RotationFrequency <p>Rotation period in days. Default value: 1.</p>
     * @param string $KmsHsmClusterId <p>ID of the dedicated KMS cluster. This parameter is valid when KmsKeyId is empty and a valid HsmClusterId exists in the user's KMS.</p>
     * @param string $AccountRemark <p>Account remarks</p>
     * @param string $AccountType <p>Database account type. This parameter is used only when creating SQL Server credentials. Only L3 is supported.</p><p>Valid values:</p><ul><li>L3: Account with regular permissions</li></ul>
     * @param integer $EncryptType <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key</li><li>1: Software key</li></ul><p>Default value: 0</p>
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

        if (array_key_exists("UserNamePrefix",$param) and $param["UserNamePrefix"] !== null) {
            $this->UserNamePrefix = $param["UserNamePrefix"];
        }

        if (array_key_exists("ProductName",$param) and $param["ProductName"] !== null) {
            $this->ProductName = $param["ProductName"];
        }

        if (array_key_exists("InstanceID",$param) and $param["InstanceID"] !== null) {
            $this->InstanceID = $param["InstanceID"];
        }

        if (array_key_exists("Domains",$param) and $param["Domains"] !== null) {
            $this->Domains = $param["Domains"];
        }

        if (array_key_exists("PrivilegesList",$param) and $param["PrivilegesList"] !== null) {
            $this->PrivilegesList = [];
            foreach ($param["PrivilegesList"] as $key => $value){
                $obj = new ProductPrivilegeUnit();
                $obj->deserialize($value);
                array_push($this->PrivilegesList, $obj);
            }
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("KmsKeyId",$param) and $param["KmsKeyId"] !== null) {
            $this->KmsKeyId = $param["KmsKeyId"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("RotationBeginTime",$param) and $param["RotationBeginTime"] !== null) {
            $this->RotationBeginTime = $param["RotationBeginTime"];
        }

        if (array_key_exists("EnableRotation",$param) and $param["EnableRotation"] !== null) {
            $this->EnableRotation = $param["EnableRotation"];
        }

        if (array_key_exists("RotationFrequency",$param) and $param["RotationFrequency"] !== null) {
            $this->RotationFrequency = $param["RotationFrequency"];
        }

        if (array_key_exists("KmsHsmClusterId",$param) and $param["KmsHsmClusterId"] !== null) {
            $this->KmsHsmClusterId = $param["KmsHsmClusterId"];
        }

        if (array_key_exists("AccountRemark",$param) and $param["AccountRemark"] !== null) {
            $this->AccountRemark = $param["AccountRemark"];
        }

        if (array_key_exists("AccountType",$param) and $param["AccountType"] !== null) {
            $this->AccountType = $param["AccountType"];
        }

        if (array_key_exists("EncryptType",$param) and $param["EncryptType"] !== null) {
            $this->EncryptType = $param["EncryptType"];
        }
    }
}
