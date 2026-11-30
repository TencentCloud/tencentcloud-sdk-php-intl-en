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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Mount target information
 *
 * @method string getFileSystemId() Obtain <p>File system ID</p>
 * @method void setFileSystemId(string $FileSystemId) Set <p>File system ID</p>
 * @method string getMountTargetId() Obtain <p>Mount target ID</p>
 * @method void setMountTargetId(string $MountTargetId) Set <p>Mount target ID</p>
 * @method string getIpAddress() Obtain <p>Mount target IP</p>
 * @method void setIpAddress(string $IpAddress) Set <p>Mount target IP</p>
 * @method string getFSID() Obtain <p>Mount root directory</p>
 * @method void setFSID(string $FSID) Set <p>Mount root directory</p>
 * @method string getLifeCycleState() Obtain <p>Mount target status. Creating: Creating; available: Running; <br>Deleting: Deleting; <br>create_failed: Failed to create.</p>
 * @method void setLifeCycleState(string $LifeCycleState) Set <p>Mount target status. Creating: Creating; available: Running; <br>Deleting: Deleting; <br>create_failed: Failed to create.</p>
 * @method string getNetworkInterface() Obtain <p>Network type. Valid values: VPC and CCN.</p>
 * @method void setNetworkInterface(string $NetworkInterface) Set <p>Network type. Valid values: VPC and CCN.</p>
 * @method string getVpcId() Obtain <p>VPC ID</p>
 * @method void setVpcId(string $VpcId) Set <p>VPC ID</p>
 * @method string getVpcName() Obtain <p>VPC name</p>
 * @method void setVpcName(string $VpcName) Set <p>VPC name</p>
 * @method string getSubnetId() Obtain <p>Subnet Id</p>
 * @method void setSubnetId(string $SubnetId) Set <p>Subnet Id</p>
 * @method string getSubnetName() Obtain <p>Subnet name.</p>
 * @method void setSubnetName(string $SubnetName) Set <p>Subnet name.</p>
 * @method string getCcnID() Obtain <p>CCN ID used by CFS Turbo</p>
 * @method void setCcnID(string $CcnID) Set <p>CCN ID used by CFS Turbo</p>
 * @method string getCidrBlock() Obtain <p>Subnet used by CFS Turbo in CCN</p>
 * @method void setCidrBlock(string $CidrBlock) Set <p>Subnet used by CFS Turbo in CCN</p>
 * @method array getServerList() Obtain <p>List of occupied user IPs</p>
 * @method void setServerList(array $ServerList) Set <p>List of occupied user IPs</p>
 * @method boolean getServerListTruncated() Obtain <p>Whether more than 200 IPs are occupied</p>
 * @method void setServerListTruncated(boolean $ServerListTruncated) Set <p>Whether more than 200 IPs are occupied</p>
 */
class MountInfo extends AbstractModel
{
    /**
     * @var string <p>File system ID</p>
     */
    public $FileSystemId;

    /**
     * @var string <p>Mount target ID</p>
     */
    public $MountTargetId;

    /**
     * @var string <p>Mount target IP</p>
     */
    public $IpAddress;

    /**
     * @var string <p>Mount root directory</p>
     */
    public $FSID;

    /**
     * @var string <p>Mount target status. Creating: Creating; available: Running; <br>Deleting: Deleting; <br>create_failed: Failed to create.</p>
     */
    public $LifeCycleState;

    /**
     * @var string <p>Network type. Valid values: VPC and CCN.</p>
     */
    public $NetworkInterface;

    /**
     * @var string <p>VPC ID</p>
     */
    public $VpcId;

    /**
     * @var string <p>VPC name</p>
     */
    public $VpcName;

    /**
     * @var string <p>Subnet Id</p>
     */
    public $SubnetId;

    /**
     * @var string <p>Subnet name.</p>
     */
    public $SubnetName;

    /**
     * @var string <p>CCN ID used by CFS Turbo</p>
     */
    public $CcnID;

    /**
     * @var string <p>Subnet used by CFS Turbo in CCN</p>
     */
    public $CidrBlock;

    /**
     * @var array <p>List of occupied user IPs</p>
     */
    public $ServerList;

    /**
     * @var boolean <p>Whether more than 200 IPs are occupied</p>
     */
    public $ServerListTruncated;

    /**
     * @param string $FileSystemId <p>File system ID</p>
     * @param string $MountTargetId <p>Mount target ID</p>
     * @param string $IpAddress <p>Mount target IP</p>
     * @param string $FSID <p>Mount root directory</p>
     * @param string $LifeCycleState <p>Mount target status. Creating: Creating; available: Running; <br>Deleting: Deleting; <br>create_failed: Failed to create.</p>
     * @param string $NetworkInterface <p>Network type. Valid values: VPC and CCN.</p>
     * @param string $VpcId <p>VPC ID</p>
     * @param string $VpcName <p>VPC name</p>
     * @param string $SubnetId <p>Subnet Id</p>
     * @param string $SubnetName <p>Subnet name.</p>
     * @param string $CcnID <p>CCN ID used by CFS Turbo</p>
     * @param string $CidrBlock <p>Subnet used by CFS Turbo in CCN</p>
     * @param array $ServerList <p>List of occupied user IPs</p>
     * @param boolean $ServerListTruncated <p>Whether more than 200 IPs are occupied</p>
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
        if (array_key_exists("FileSystemId",$param) and $param["FileSystemId"] !== null) {
            $this->FileSystemId = $param["FileSystemId"];
        }

        if (array_key_exists("MountTargetId",$param) and $param["MountTargetId"] !== null) {
            $this->MountTargetId = $param["MountTargetId"];
        }

        if (array_key_exists("IpAddress",$param) and $param["IpAddress"] !== null) {
            $this->IpAddress = $param["IpAddress"];
        }

        if (array_key_exists("FSID",$param) and $param["FSID"] !== null) {
            $this->FSID = $param["FSID"];
        }

        if (array_key_exists("LifeCycleState",$param) and $param["LifeCycleState"] !== null) {
            $this->LifeCycleState = $param["LifeCycleState"];
        }

        if (array_key_exists("NetworkInterface",$param) and $param["NetworkInterface"] !== null) {
            $this->NetworkInterface = $param["NetworkInterface"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("VpcName",$param) and $param["VpcName"] !== null) {
            $this->VpcName = $param["VpcName"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("SubnetName",$param) and $param["SubnetName"] !== null) {
            $this->SubnetName = $param["SubnetName"];
        }

        if (array_key_exists("CcnID",$param) and $param["CcnID"] !== null) {
            $this->CcnID = $param["CcnID"];
        }

        if (array_key_exists("CidrBlock",$param) and $param["CidrBlock"] !== null) {
            $this->CidrBlock = $param["CidrBlock"];
        }

        if (array_key_exists("ServerList",$param) and $param["ServerList"] !== null) {
            $this->ServerList = $param["ServerList"];
        }

        if (array_key_exists("ServerListTruncated",$param) and $param["ServerListTruncated"] !== null) {
            $this->ServerListTruncated = $param["ServerListTruncated"];
        }
    }
}
