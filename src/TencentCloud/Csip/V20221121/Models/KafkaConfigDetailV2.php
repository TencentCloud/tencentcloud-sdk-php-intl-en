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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * User Kafka Configuration
 *
 * @method string getKafkaName() Obtain <p>Instance name, for example, Cloud Mirror test environment.</p>
 * @method void setKafkaName(string $KafkaName) Set <p>Instance name, for example, Cloud Mirror test environment.</p>
 * @method string getKafkaId() Obtain <p>Instance ID, for example, ckafka-ce80kte5.</p>
 * @method void setKafkaId(string $KafkaId) Set <p>Instance ID, for example, ckafka-ce80kte5.</p>
 * @method integer getAccessMethod() Obtain <p>Access mode. 1: public domain access; 2: support environment access; 3: other access; 4: vpc access.</p>
 * @method void setAccessMethod(integer $AccessMethod) Set <p>Access mode. 1: public domain access; 2: support environment access; 3: other access; 4: vpc access.</p>
 * @method string getKafkaAddr() Obtain <p>Access address.</p>
 * @method void setKafkaAddr(string $KafkaAddr) Set <p>Access address.</p>
 * @method string getUserName() Obtain <p>Username.</p>
 * @method void setUserName(string $UserName) Set <p>Username.</p>
 * @method integer getHasPwd() Obtain <p>0: no password; 1: password required.</p>
 * @method void setHasPwd(integer $HasPwd) Set <p>0: no password; 1: password required.</p>
 * @method string getPassword() Obtain <p>Password.</p>
 * @method void setPassword(string $Password) Set <p>Password.</p>
 * @method integer getEnableSSL() Obtain <p>Whether to enable SSL.</p>
 * @method void setEnableSSL(integer $EnableSSL) Set <p>Whether to enable SSL.</p>
 * @method string getCkafkaUin() Obtain <p>kafka uin</p>
 * @method void setCkafkaUin(string $CkafkaUin) Set <p>kafka uin</p>
 * @method string getRegion() Obtain <p>Region.</p>
 * @method void setRegion(string $Region) Set <p>Region.</p>
 * @method integer getBandWidth() Obtain <p>Peak bandwidth.</p>
 * @method void setBandWidth(integer $BandWidth) Set <p>Peak bandwidth.</p>
 * @method integer getDiskSize() Obtain <p>Disk capacity.</p>
 * @method void setDiskSize(integer $DiskSize) Set <p>Disk capacity.</p>
 * @method string getKafkaVersion() Obtain <p>kafka version.</p>
 * @method void setKafkaVersion(string $KafkaVersion) Set <p>kafka version.</p>
 * @method string getVpcId() Obtain <p>vpcid</p>
 * @method void setVpcId(string $VpcId) Set <p>vpcid</p>
 * @method string getSubnetId() Obtain <p>Subnet id.</p>
 * @method void setSubnetId(string $SubnetId) Set <p>Subnet id.</p>
 * @method integer getInstanceStatus() Obtain <p>Delivery status. 1: Healthy; 2: Warning; 3: Abnormal.</p>
 * @method void setInstanceStatus(integer $InstanceStatus) Set <p>Delivery status. 1: Healthy; 2: Warning; 3: Abnormal.</p>
 * @method integer getPasswordType() Obtain <p>Password format type. 0: Ciphertext; 1: Plaintext.</p><p>Valid values:</p><ul><li>0: Ciphertext</li><li>1: Plaintext</li></ul>
 * @method void setPasswordType(integer $PasswordType) Set <p>Password format type. 0: Ciphertext; 1: Plaintext.</p><p>Valid values:</p><ul><li>0: Ciphertext</li><li>1: Plaintext</li></ul>
 */
class KafkaConfigDetailV2 extends AbstractModel
{
    /**
     * @var string <p>Instance name, for example, Cloud Mirror test environment.</p>
     */
    public $KafkaName;

    /**
     * @var string <p>Instance ID, for example, ckafka-ce80kte5.</p>
     */
    public $KafkaId;

    /**
     * @var integer <p>Access mode. 1: public domain access; 2: support environment access; 3: other access; 4: vpc access.</p>
     */
    public $AccessMethod;

    /**
     * @var string <p>Access address.</p>
     */
    public $KafkaAddr;

    /**
     * @var string <p>Username.</p>
     */
    public $UserName;

    /**
     * @var integer <p>0: no password; 1: password required.</p>
     */
    public $HasPwd;

    /**
     * @var string <p>Password.</p>
     */
    public $Password;

    /**
     * @var integer <p>Whether to enable SSL.</p>
     */
    public $EnableSSL;

    /**
     * @var string <p>kafka uin</p>
     */
    public $CkafkaUin;

    /**
     * @var string <p>Region.</p>
     */
    public $Region;

    /**
     * @var integer <p>Peak bandwidth.</p>
     */
    public $BandWidth;

    /**
     * @var integer <p>Disk capacity.</p>
     */
    public $DiskSize;

    /**
     * @var string <p>kafka version.</p>
     */
    public $KafkaVersion;

    /**
     * @var string <p>vpcid</p>
     */
    public $VpcId;

    /**
     * @var string <p>Subnet id.</p>
     */
    public $SubnetId;

    /**
     * @var integer <p>Delivery status. 1: Healthy; 2: Warning; 3: Abnormal.</p>
     */
    public $InstanceStatus;

    /**
     * @var integer <p>Password format type. 0: Ciphertext; 1: Plaintext.</p><p>Valid values:</p><ul><li>0: Ciphertext</li><li>1: Plaintext</li></ul>
     */
    public $PasswordType;

    /**
     * @param string $KafkaName <p>Instance name, for example, Cloud Mirror test environment.</p>
     * @param string $KafkaId <p>Instance ID, for example, ckafka-ce80kte5.</p>
     * @param integer $AccessMethod <p>Access mode. 1: public domain access; 2: support environment access; 3: other access; 4: vpc access.</p>
     * @param string $KafkaAddr <p>Access address.</p>
     * @param string $UserName <p>Username.</p>
     * @param integer $HasPwd <p>0: no password; 1: password required.</p>
     * @param string $Password <p>Password.</p>
     * @param integer $EnableSSL <p>Whether to enable SSL.</p>
     * @param string $CkafkaUin <p>kafka uin</p>
     * @param string $Region <p>Region.</p>
     * @param integer $BandWidth <p>Peak bandwidth.</p>
     * @param integer $DiskSize <p>Disk capacity.</p>
     * @param string $KafkaVersion <p>kafka version.</p>
     * @param string $VpcId <p>vpcid</p>
     * @param string $SubnetId <p>Subnet id.</p>
     * @param integer $InstanceStatus <p>Delivery status. 1: Healthy; 2: Warning; 3: Abnormal.</p>
     * @param integer $PasswordType <p>Password format type. 0: Ciphertext; 1: Plaintext.</p><p>Valid values:</p><ul><li>0: Ciphertext</li><li>1: Plaintext</li></ul>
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
        if (array_key_exists("KafkaName",$param) and $param["KafkaName"] !== null) {
            $this->KafkaName = $param["KafkaName"];
        }

        if (array_key_exists("KafkaId",$param) and $param["KafkaId"] !== null) {
            $this->KafkaId = $param["KafkaId"];
        }

        if (array_key_exists("AccessMethod",$param) and $param["AccessMethod"] !== null) {
            $this->AccessMethod = $param["AccessMethod"];
        }

        if (array_key_exists("KafkaAddr",$param) and $param["KafkaAddr"] !== null) {
            $this->KafkaAddr = $param["KafkaAddr"];
        }

        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("HasPwd",$param) and $param["HasPwd"] !== null) {
            $this->HasPwd = $param["HasPwd"];
        }

        if (array_key_exists("Password",$param) and $param["Password"] !== null) {
            $this->Password = $param["Password"];
        }

        if (array_key_exists("EnableSSL",$param) and $param["EnableSSL"] !== null) {
            $this->EnableSSL = $param["EnableSSL"];
        }

        if (array_key_exists("CkafkaUin",$param) and $param["CkafkaUin"] !== null) {
            $this->CkafkaUin = $param["CkafkaUin"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("BandWidth",$param) and $param["BandWidth"] !== null) {
            $this->BandWidth = $param["BandWidth"];
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("KafkaVersion",$param) and $param["KafkaVersion"] !== null) {
            $this->KafkaVersion = $param["KafkaVersion"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("InstanceStatus",$param) and $param["InstanceStatus"] !== null) {
            $this->InstanceStatus = $param["InstanceStatus"];
        }

        if (array_key_exists("PasswordType",$param) and $param["PasswordType"] !== null) {
            $this->PasswordType = $param["PasswordType"];
        }
    }
}
