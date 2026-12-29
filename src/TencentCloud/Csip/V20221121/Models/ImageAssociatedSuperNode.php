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
 * Image associated with a virtual node.
 *
 * @method string getInstanceId() Obtain <p>Instance Id.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Instance Id.</p>
 * @method string getInstanceName() Obtain <p>Instance name.</p>
 * @method void setInstanceName(string $InstanceName) Set <p>Instance name.</p>
 * @method string getOwnerAccountName() Obtain <p>Account name to which the pod belongs.</p>
 * @method void setOwnerAccountName(string $OwnerAccountName) Set <p>Account name to which the pod belongs.</p>
 * @method integer getOwnerAppId() Obtain <p>appid of the account to which the pod belongs.</p>
 * @method void setOwnerAppId(integer $OwnerAppId) Set <p>appid of the account to which the pod belongs.</p>
 * @method string getOwnerUin() Obtain <p>uin of the account to which the pod belongs.</p>
 * @method void setOwnerUin(string $OwnerUin) Set <p>uin of the account to which the pod belongs.</p>
 * @method string getClientStatus() Obtain <p>Client status.</p>
 * @method void setClientStatus(string $ClientStatus) Set <p>Client status.</p>
 * @method string getNodeId() Obtain <p>Node Id.</p>
 * @method void setNodeId(string $NodeId) Set <p>Node Id.</p>
 * @method string getNodeName() Obtain <p>Node name.</p>
 * @method void setNodeName(string $NodeName) Set <p>Node name.</p>
 * @method string getRunStatus() Obtain <p>Node status.</p>
 * @method void setRunStatus(string $RunStatus) Set <p>Node status.</p>
 * @method string getClusterId() Obtain <p>Cluster ID.</p>
 * @method void setClusterId(string $ClusterId) Set <p>Cluster ID.</p>
 * @method string getClusterCaMd5() Obtain <p>Unique cluster Id.</p>
 * @method void setClusterCaMd5(string $ClusterCaMd5) Set <p>Unique cluster Id.</p>
 * @method string getUniqueID() Obtain <p>Unique node Id.</p>
 * @method void setUniqueID(string $UniqueID) Set <p>Unique node Id.</p>
 * @method string getCidrBlock() Obtain <p>Network segment where the node resides.</p>
 * @method void setCidrBlock(string $CidrBlock) Set <p>Network segment where the node resides.</p>
 */
class ImageAssociatedSuperNode extends AbstractModel
{
    /**
     * @var string <p>Instance Id.</p>
     */
    public $InstanceId;

    /**
     * @var string <p>Instance name.</p>
     */
    public $InstanceName;

    /**
     * @var string <p>Account name to which the pod belongs.</p>
     */
    public $OwnerAccountName;

    /**
     * @var integer <p>appid of the account to which the pod belongs.</p>
     */
    public $OwnerAppId;

    /**
     * @var string <p>uin of the account to which the pod belongs.</p>
     */
    public $OwnerUin;

    /**
     * @var string <p>Client status.</p>
     */
    public $ClientStatus;

    /**
     * @var string <p>Node Id.</p>
     */
    public $NodeId;

    /**
     * @var string <p>Node name.</p>
     */
    public $NodeName;

    /**
     * @var string <p>Node status.</p>
     */
    public $RunStatus;

    /**
     * @var string <p>Cluster ID.</p>
     */
    public $ClusterId;

    /**
     * @var string <p>Unique cluster Id.</p>
     */
    public $ClusterCaMd5;

    /**
     * @var string <p>Unique node Id.</p>
     */
    public $UniqueID;

    /**
     * @var string <p>Network segment where the node resides.</p>
     */
    public $CidrBlock;

    /**
     * @param string $InstanceId <p>Instance Id.</p>
     * @param string $InstanceName <p>Instance name.</p>
     * @param string $OwnerAccountName <p>Account name to which the pod belongs.</p>
     * @param integer $OwnerAppId <p>appid of the account to which the pod belongs.</p>
     * @param string $OwnerUin <p>uin of the account to which the pod belongs.</p>
     * @param string $ClientStatus <p>Client status.</p>
     * @param string $NodeId <p>Node Id.</p>
     * @param string $NodeName <p>Node name.</p>
     * @param string $RunStatus <p>Node status.</p>
     * @param string $ClusterId <p>Cluster ID.</p>
     * @param string $ClusterCaMd5 <p>Unique cluster Id.</p>
     * @param string $UniqueID <p>Unique node Id.</p>
     * @param string $CidrBlock <p>Network segment where the node resides.</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("OwnerAccountName",$param) and $param["OwnerAccountName"] !== null) {
            $this->OwnerAccountName = $param["OwnerAccountName"];
        }

        if (array_key_exists("OwnerAppId",$param) and $param["OwnerAppId"] !== null) {
            $this->OwnerAppId = $param["OwnerAppId"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("ClientStatus",$param) and $param["ClientStatus"] !== null) {
            $this->ClientStatus = $param["ClientStatus"];
        }

        if (array_key_exists("NodeId",$param) and $param["NodeId"] !== null) {
            $this->NodeId = $param["NodeId"];
        }

        if (array_key_exists("NodeName",$param) and $param["NodeName"] !== null) {
            $this->NodeName = $param["NodeName"];
        }

        if (array_key_exists("RunStatus",$param) and $param["RunStatus"] !== null) {
            $this->RunStatus = $param["RunStatus"];
        }

        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("ClusterCaMd5",$param) and $param["ClusterCaMd5"] !== null) {
            $this->ClusterCaMd5 = $param["ClusterCaMd5"];
        }

        if (array_key_exists("UniqueID",$param) and $param["UniqueID"] !== null) {
            $this->UniqueID = $param["UniqueID"];
        }

        if (array_key_exists("CidrBlock",$param) and $param["CidrBlock"] !== null) {
            $this->CidrBlock = $param["CidrBlock"];
        }
    }
}
