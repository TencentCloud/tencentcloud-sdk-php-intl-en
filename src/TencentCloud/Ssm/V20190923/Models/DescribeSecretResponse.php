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
 * DescribeSecret response structure.
 *
 * @method string getSecretName() Obtain <p>Credential name.</p>
 * @method void setSecretName(string $SecretName) Set <p>Credential name.</p>
 * @method string getDescription() Obtain <p>Credential description.</p>
 * @method void setDescription(string $Description) Set <p>Credential description.</p>
 * @method string getKmsKeyId() Obtain <p>KMS CMK ID used for encryption.</p>
 * @method void setKmsKeyId(string $KmsKeyId) Set <p>KMS CMK ID used for encryption.</p>
 * @method integer getCreateUin() Obtain <p>Creator UIN.</p>
 * @method void setCreateUin(integer $CreateUin) Set <p>Creator UIN.</p>
 * @method string getStatus() Obtain <p>Credential status: Enabled, Disabled, PendingDelete, Creating, Failed.</p>
 * @method void setStatus(string $Status) Set <p>Credential status: Enabled, Disabled, PendingDelete, Creating, Failed.</p>
 * @method integer getDeleteTime() Obtain <p>Deletion date, Unix timestamp. The value is 0 for credentials not in the pending deletion status.</p>
 * @method void setDeleteTime(integer $DeleteTime) Set <p>Deletion date, Unix timestamp. The value is 0 for credentials not in the pending deletion status.</p>
 * @method integer getCreateTime() Obtain <p>Creation date.</p>
 * @method void setCreateTime(integer $CreateTime) Set <p>Creation date.</p>
 * @method integer getSecretType() Obtain <p>0 -- user-defined credential type; 1 -- database credential type; 2 -- SSH key pair credential type; 3 -- cloud API key (AKSK) credential type (to use this feature, contact cloud assistant to enable the allowlist separately); 4 -- Redis credential type.</p>
 * @method void setSecretType(integer $SecretType) Set <p>0 -- user-defined credential type; 1 -- database credential type; 2 -- SSH key pair credential type; 3 -- cloud API key (AKSK) credential type (to use this feature, contact cloud assistant to enable the allowlist separately); 4 -- Redis credential type.</p>
 * @method string getProductName() Obtain <p>Cloud product name.</p>
 * @method void setProductName(string $ProductName) Set <p>Cloud product name.</p>
 * @method string getResourceID() Obtain <p>Cloud product instance ID.</p>
 * @method void setResourceID(string $ResourceID) Set <p>Cloud product instance ID.</p>
 * @method boolean getRotationStatus() Obtain <p>Whether to enable rotation: True -- enable rotation; False -- disable rotation.</p>
 * @method void setRotationStatus(boolean $RotationStatus) Set <p>Whether to enable rotation: True -- enable rotation; False -- disable rotation.</p>
 * @method integer getRotationFrequency() Obtain <p>Rotation period, in days by default.</p>
 * @method void setRotationFrequency(integer $RotationFrequency) Set <p>Rotation period, in days by default.</p>
 * @method string getResourceName() Obtain <p>This field is valid when the credential type is SSH key pair credential, and it indicates the name of the SSH key pair credential.</p>
 * @method void setResourceName(string $ResourceName) Set <p>This field is valid when the credential type is SSH key pair credential, and it indicates the name of the SSH key pair credential.</p>
 * @method integer getProjectID() Obtain <p>This field is valid when the credential type is SSH key pair credential, and it indicates the project ID to which the SSH key pair belongs.</p>
 * @method void setProjectID(integer $ProjectID) Set <p>This field is valid when the credential type is SSH key pair credential, and it indicates the project ID to which the SSH key pair belongs.</p>
 * @method array getAssociatedInstanceIDs() Obtain <p>This field is valid when the credential type is SSH key pair credential, and it indicates the ID of the CVM instance associated with the SSH key pair.</p>
 * @method void setAssociatedInstanceIDs(array $AssociatedInstanceIDs) Set <p>This field is valid when the credential type is SSH key pair credential, and it indicates the ID of the CVM instance associated with the SSH key pair.</p>
 * @method integer getTargetUin() Obtain <p>This field is valid when the credential type is cloud API key pair credential, and it indicates the UIN of the user to which the cloud API key pair belongs.</p>
 * @method void setTargetUin(integer $TargetUin) Set <p>This field is valid when the credential type is cloud API key pair credential, and it indicates the UIN of the user to which the cloud API key pair belongs.</p>
 * @method string getAdditionalConfig() Obtain <p>Additional credential configuration</p>
 * @method void setAdditionalConfig(string $AdditionalConfig) Set <p>Additional credential configuration</p>
 * @method integer getEncryptType() Obtain <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Soft key encryption</li></ul><p>Default value: 0</p>
 * @method void setEncryptType(integer $EncryptType) Set <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Soft key encryption</li></ul><p>Default value: 0</p>
 * @method boolean getEncryptSwitching() Obtain <p>Credential update status</p>
 * @method void setEncryptSwitching(boolean $EncryptSwitching) Set <p>Credential update status</p>
 * @method string getCreateUinString() Obtain <p>Creator uin string</p>
 * @method void setCreateUinString(string $CreateUinString) Set <p>Creator uin string</p>
 * @method string getTargetUinString() Obtain <p>UIN string of the user</p>
 * @method void setTargetUinString(string $TargetUinString) Set <p>UIN string of the user</p>
 * @method array getAccountInfoList() Obtain <p>Account information of the corresponding cloud product</p>
 * @method void setAccountInfoList(array $AccountInfoList) Set <p>Account information of the corresponding cloud product</p>
 * @method string getRequestId() Obtain The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
 * @method void setRequestId(string $RequestId) Set The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
 */
class DescribeSecretResponse extends AbstractModel
{
    /**
     * @var string <p>Credential name.</p>
     */
    public $SecretName;

    /**
     * @var string <p>Credential description.</p>
     */
    public $Description;

    /**
     * @var string <p>KMS CMK ID used for encryption.</p>
     */
    public $KmsKeyId;

    /**
     * @var integer <p>Creator UIN.</p>
     */
    public $CreateUin;

    /**
     * @var string <p>Credential status: Enabled, Disabled, PendingDelete, Creating, Failed.</p>
     */
    public $Status;

    /**
     * @var integer <p>Deletion date, Unix timestamp. The value is 0 for credentials not in the pending deletion status.</p>
     */
    public $DeleteTime;

    /**
     * @var integer <p>Creation date.</p>
     */
    public $CreateTime;

    /**
     * @var integer <p>0 -- user-defined credential type; 1 -- database credential type; 2 -- SSH key pair credential type; 3 -- cloud API key (AKSK) credential type (to use this feature, contact cloud assistant to enable the allowlist separately); 4 -- Redis credential type.</p>
     */
    public $SecretType;

    /**
     * @var string <p>Cloud product name.</p>
     */
    public $ProductName;

    /**
     * @var string <p>Cloud product instance ID.</p>
     */
    public $ResourceID;

    /**
     * @var boolean <p>Whether to enable rotation: True -- enable rotation; False -- disable rotation.</p>
     */
    public $RotationStatus;

    /**
     * @var integer <p>Rotation period, in days by default.</p>
     */
    public $RotationFrequency;

    /**
     * @var string <p>This field is valid when the credential type is SSH key pair credential, and it indicates the name of the SSH key pair credential.</p>
     */
    public $ResourceName;

    /**
     * @var integer <p>This field is valid when the credential type is SSH key pair credential, and it indicates the project ID to which the SSH key pair belongs.</p>
     */
    public $ProjectID;

    /**
     * @var array <p>This field is valid when the credential type is SSH key pair credential, and it indicates the ID of the CVM instance associated with the SSH key pair.</p>
     */
    public $AssociatedInstanceIDs;

    /**
     * @var integer <p>This field is valid when the credential type is cloud API key pair credential, and it indicates the UIN of the user to which the cloud API key pair belongs.</p>
     */
    public $TargetUin;

    /**
     * @var string <p>Additional credential configuration</p>
     */
    public $AdditionalConfig;

    /**
     * @var integer <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Soft key encryption</li></ul><p>Default value: 0</p>
     */
    public $EncryptType;

    /**
     * @var boolean <p>Credential update status</p>
     */
    public $EncryptSwitching;

    /**
     * @var string <p>Creator uin string</p>
     */
    public $CreateUinString;

    /**
     * @var string <p>UIN string of the user</p>
     */
    public $TargetUinString;

    /**
     * @var array <p>Account information of the corresponding cloud product</p>
     */
    public $AccountInfoList;

    /**
     * @var string The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
     */
    public $RequestId;

    /**
     * @param string $SecretName <p>Credential name.</p>
     * @param string $Description <p>Credential description.</p>
     * @param string $KmsKeyId <p>KMS CMK ID used for encryption.</p>
     * @param integer $CreateUin <p>Creator UIN.</p>
     * @param string $Status <p>Credential status: Enabled, Disabled, PendingDelete, Creating, Failed.</p>
     * @param integer $DeleteTime <p>Deletion date, Unix timestamp. The value is 0 for credentials not in the pending deletion status.</p>
     * @param integer $CreateTime <p>Creation date.</p>
     * @param integer $SecretType <p>0 -- user-defined credential type; 1 -- database credential type; 2 -- SSH key pair credential type; 3 -- cloud API key (AKSK) credential type (to use this feature, contact cloud assistant to enable the allowlist separately); 4 -- Redis credential type.</p>
     * @param string $ProductName <p>Cloud product name.</p>
     * @param string $ResourceID <p>Cloud product instance ID.</p>
     * @param boolean $RotationStatus <p>Whether to enable rotation: True -- enable rotation; False -- disable rotation.</p>
     * @param integer $RotationFrequency <p>Rotation period, in days by default.</p>
     * @param string $ResourceName <p>This field is valid when the credential type is SSH key pair credential, and it indicates the name of the SSH key pair credential.</p>
     * @param integer $ProjectID <p>This field is valid when the credential type is SSH key pair credential, and it indicates the project ID to which the SSH key pair belongs.</p>
     * @param array $AssociatedInstanceIDs <p>This field is valid when the credential type is SSH key pair credential, and it indicates the ID of the CVM instance associated with the SSH key pair.</p>
     * @param integer $TargetUin <p>This field is valid when the credential type is cloud API key pair credential, and it indicates the UIN of the user to which the cloud API key pair belongs.</p>
     * @param string $AdditionalConfig <p>Additional credential configuration</p>
     * @param integer $EncryptType <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Soft key encryption</li></ul><p>Default value: 0</p>
     * @param boolean $EncryptSwitching <p>Credential update status</p>
     * @param string $CreateUinString <p>Creator uin string</p>
     * @param string $TargetUinString <p>UIN string of the user</p>
     * @param array $AccountInfoList <p>Account information of the corresponding cloud product</p>
     * @param string $RequestId The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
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

        if (array_key_exists("SecretType",$param) and $param["SecretType"] !== null) {
            $this->SecretType = $param["SecretType"];
        }

        if (array_key_exists("ProductName",$param) and $param["ProductName"] !== null) {
            $this->ProductName = $param["ProductName"];
        }

        if (array_key_exists("ResourceID",$param) and $param["ResourceID"] !== null) {
            $this->ResourceID = $param["ResourceID"];
        }

        if (array_key_exists("RotationStatus",$param) and $param["RotationStatus"] !== null) {
            $this->RotationStatus = $param["RotationStatus"];
        }

        if (array_key_exists("RotationFrequency",$param) and $param["RotationFrequency"] !== null) {
            $this->RotationFrequency = $param["RotationFrequency"];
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

        if (array_key_exists("AdditionalConfig",$param) and $param["AdditionalConfig"] !== null) {
            $this->AdditionalConfig = $param["AdditionalConfig"];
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

        if (array_key_exists("AccountInfoList",$param) and $param["AccountInfoList"] !== null) {
            $this->AccountInfoList = [];
            foreach ($param["AccountInfoList"] as $key => $value){
                $obj = new SecretAccountInfo();
                $obj->deserialize($value);
                array_push($this->AccountInfoList, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
