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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Batch proxy access point configuration
 *
 * @method string getUniqueVpcId() Obtain <p>vpc id</p>
 * @method void setUniqueVpcId(string $UniqueVpcId) Set <p>vpc id</p>
 * @method string getUniqueSubnetId() Obtain <p>Subnet ID.</p>
 * @method void setUniqueSubnetId(string $UniqueSubnetId) Set <p>Subnet ID.</p>
 * @method array getSecurityGroupIds() Obtain <p>Security group list.</p>
 * @method void setSecurityGroupIds(array $SecurityGroupIds) Set <p>Security group list.</p>
 * @method string getWeightMode() Obtain <p>Weight mode.</p><p>Valid values:</p><ul><li>system: system allocation</li><li>custom: custom</li></ul>
 * @method void setWeightMode(string $WeightMode) Set <p>Weight mode.</p><p>Valid values:</p><ul><li>system: system allocation</li><li>custom: custom</li></ul>
 * @method string getAutoAddRo() Obtain <p>Whether to automatically add read-only instances.</p><p>Valid values:</p><ul><li>yes: yes</li><li>no: no</li></ul>
 * @method void setAutoAddRo(string $AutoAddRo) Set <p>Whether to automatically add read-only instances.</p><p>Valid values:</p><ul><li>yes: yes</li><li>no: no</li></ul>
 * @method string getRwType() Obtain <p>Read/write type.</p><p>Valid values:</p><ul><li>READWRITE: read/write</li><li>READONLY: read-only</li></ul>
 * @method void setRwType(string $RwType) Set <p>Read/write type.</p><p>Valid values:</p><ul><li>READWRITE: read/write</li><li>READONLY: read-only</li></ul>
 * @method string getFailOver() Obtain <p>Whether to enable failover.</p><p>Valid values:</p><ul><li>yes: yes</li><li>no: no</li></ul>
 * @method void setFailOver(string $FailOver) Set <p>Whether to enable failover.</p><p>Valid values:</p><ul><li>yes: yes</li><li>no: no</li></ul>
 * @method integer getConsistencyTimeOut() Obtain <p>Consistency timeout period.</p>
 * @method void setConsistencyTimeOut(integer $ConsistencyTimeOut) Set <p>Consistency timeout period.</p>
 * @method string getConsistencyType() Obtain <p>Consistency type.</p><p>Valid values:</p><ul><li>eventual: eventual consistency</li><li>global: global consistency</li><li>session: session consistency</li></ul><p>This parameter can be set only when the value of RwType is READWRITE.</p>
 * @method void setConsistencyType(string $ConsistencyType) Set <p>Consistency type.</p><p>Valid values:</p><ul><li>eventual: eventual consistency</li><li>global: global consistency</li><li>session: session consistency</li></ul><p>This parameter can be set only when the value of RwType is READWRITE.</p>
 * @method boolean getTransSplit() Obtain <p>Whether to enable transaction splitting.</p><p>After it is enabled, reads and writes in a transaction are split to different instances for execution.</p>
 * @method void setTransSplit(boolean $TransSplit) Set <p>Whether to enable transaction splitting.</p><p>After it is enabled, reads and writes in a transaction are split to different instances for execution.</p>
 * @method string getAccessMode() Obtain <p>Access mode.</p><p>Valid values:</p><ul><li>nearby: Nearby access</li><li>balance: Balanced allocation</li></ul>
 * @method void setAccessMode(string $AccessMode) Set <p>Access mode.</p><p>Valid values:</p><ul><li>nearby: Nearby access</li><li>balance: Balanced allocation</li></ul>
 * @method array getInstanceWeights() Obtain <p>Instances and weights.</p>
 * @method void setInstanceWeights(array $InstanceWeights) Set <p>Instances and weights.</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method string getLoadBalanceMode() Obtain <p>Automatic load mode.</p><p>Valid values:</p><ul><li>static: Static</li><li>dynamic: Adaptive</li></ul>
 * @method void setLoadBalanceMode(string $LoadBalanceMode) Set <p>Automatic load mode.</p><p>Valid values:</p><ul><li>static: Static</li><li>dynamic: Adaptive</li></ul>
 * @method string getOpenConnectionPool() Obtain <p>Whether to enable connection pool.</p><p>Valid values:</p><ul><li>yes: Enable</li><li>no: Disable</li></ul>
 * @method void setOpenConnectionPool(string $OpenConnectionPool) Set <p>Whether to enable connection pool.</p><p>Valid values:</p><ul><li>yes: Enable</li><li>no: Disable</li></ul>
 * @method string getConnectionPoolType() Obtain <p>Connection pool type.</p><p>Valid values:</p><ul><li>SessionConnectionPool: Session-level connection pool</li><li>TransactionConnectionPool: Transaction-level connection pool</li></ul>
 * @method void setConnectionPoolType(string $ConnectionPoolType) Set <p>Connection pool type.</p><p>Valid values:</p><ul><li>SessionConnectionPool: Session-level connection pool</li><li>TransactionConnectionPool: Transaction-level connection pool</li></ul>
 * @method integer getConnectionPoolTimeOut() Obtain <p>Connection pool threshold.</p>
 * @method void setConnectionPoolTimeOut(integer $ConnectionPoolTimeOut) Set <p>Connection pool threshold.</p>
 */
class ProxyEndPointItem extends AbstractModel
{
    /**
     * @var string <p>vpc id</p>
     */
    public $UniqueVpcId;

    /**
     * @var string <p>Subnet ID.</p>
     */
    public $UniqueSubnetId;

    /**
     * @var array <p>Security group list.</p>
     */
    public $SecurityGroupIds;

    /**
     * @var string <p>Weight mode.</p><p>Valid values:</p><ul><li>system: system allocation</li><li>custom: custom</li></ul>
     */
    public $WeightMode;

    /**
     * @var string <p>Whether to automatically add read-only instances.</p><p>Valid values:</p><ul><li>yes: yes</li><li>no: no</li></ul>
     */
    public $AutoAddRo;

    /**
     * @var string <p>Read/write type.</p><p>Valid values:</p><ul><li>READWRITE: read/write</li><li>READONLY: read-only</li></ul>
     */
    public $RwType;

    /**
     * @var string <p>Whether to enable failover.</p><p>Valid values:</p><ul><li>yes: yes</li><li>no: no</li></ul>
     */
    public $FailOver;

    /**
     * @var integer <p>Consistency timeout period.</p>
     */
    public $ConsistencyTimeOut;

    /**
     * @var string <p>Consistency type.</p><p>Valid values:</p><ul><li>eventual: eventual consistency</li><li>global: global consistency</li><li>session: session consistency</li></ul><p>This parameter can be set only when the value of RwType is READWRITE.</p>
     */
    public $ConsistencyType;

    /**
     * @var boolean <p>Whether to enable transaction splitting.</p><p>After it is enabled, reads and writes in a transaction are split to different instances for execution.</p>
     */
    public $TransSplit;

    /**
     * @var string <p>Access mode.</p><p>Valid values:</p><ul><li>nearby: Nearby access</li><li>balance: Balanced allocation</li></ul>
     */
    public $AccessMode;

    /**
     * @var array <p>Instances and weights.</p>
     */
    public $InstanceWeights;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var string <p>Automatic load mode.</p><p>Valid values:</p><ul><li>static: Static</li><li>dynamic: Adaptive</li></ul>
     */
    public $LoadBalanceMode;

    /**
     * @var string <p>Whether to enable connection pool.</p><p>Valid values:</p><ul><li>yes: Enable</li><li>no: Disable</li></ul>
     */
    public $OpenConnectionPool;

    /**
     * @var string <p>Connection pool type.</p><p>Valid values:</p><ul><li>SessionConnectionPool: Session-level connection pool</li><li>TransactionConnectionPool: Transaction-level connection pool</li></ul>
     */
    public $ConnectionPoolType;

    /**
     * @var integer <p>Connection pool threshold.</p>
     */
    public $ConnectionPoolTimeOut;

    /**
     * @param string $UniqueVpcId <p>vpc id</p>
     * @param string $UniqueSubnetId <p>Subnet ID.</p>
     * @param array $SecurityGroupIds <p>Security group list.</p>
     * @param string $WeightMode <p>Weight mode.</p><p>Valid values:</p><ul><li>system: system allocation</li><li>custom: custom</li></ul>
     * @param string $AutoAddRo <p>Whether to automatically add read-only instances.</p><p>Valid values:</p><ul><li>yes: yes</li><li>no: no</li></ul>
     * @param string $RwType <p>Read/write type.</p><p>Valid values:</p><ul><li>READWRITE: read/write</li><li>READONLY: read-only</li></ul>
     * @param string $FailOver <p>Whether to enable failover.</p><p>Valid values:</p><ul><li>yes: yes</li><li>no: no</li></ul>
     * @param integer $ConsistencyTimeOut <p>Consistency timeout period.</p>
     * @param string $ConsistencyType <p>Consistency type.</p><p>Valid values:</p><ul><li>eventual: eventual consistency</li><li>global: global consistency</li><li>session: session consistency</li></ul><p>This parameter can be set only when the value of RwType is READWRITE.</p>
     * @param boolean $TransSplit <p>Whether to enable transaction splitting.</p><p>After it is enabled, reads and writes in a transaction are split to different instances for execution.</p>
     * @param string $AccessMode <p>Access mode.</p><p>Valid values:</p><ul><li>nearby: Nearby access</li><li>balance: Balanced allocation</li></ul>
     * @param array $InstanceWeights <p>Instances and weights.</p>
     * @param string $Description <p>Description.</p>
     * @param string $LoadBalanceMode <p>Automatic load mode.</p><p>Valid values:</p><ul><li>static: Static</li><li>dynamic: Adaptive</li></ul>
     * @param string $OpenConnectionPool <p>Whether to enable connection pool.</p><p>Valid values:</p><ul><li>yes: Enable</li><li>no: Disable</li></ul>
     * @param string $ConnectionPoolType <p>Connection pool type.</p><p>Valid values:</p><ul><li>SessionConnectionPool: Session-level connection pool</li><li>TransactionConnectionPool: Transaction-level connection pool</li></ul>
     * @param integer $ConnectionPoolTimeOut <p>Connection pool threshold.</p>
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
        if (array_key_exists("UniqueVpcId",$param) and $param["UniqueVpcId"] !== null) {
            $this->UniqueVpcId = $param["UniqueVpcId"];
        }

        if (array_key_exists("UniqueSubnetId",$param) and $param["UniqueSubnetId"] !== null) {
            $this->UniqueSubnetId = $param["UniqueSubnetId"];
        }

        if (array_key_exists("SecurityGroupIds",$param) and $param["SecurityGroupIds"] !== null) {
            $this->SecurityGroupIds = $param["SecurityGroupIds"];
        }

        if (array_key_exists("WeightMode",$param) and $param["WeightMode"] !== null) {
            $this->WeightMode = $param["WeightMode"];
        }

        if (array_key_exists("AutoAddRo",$param) and $param["AutoAddRo"] !== null) {
            $this->AutoAddRo = $param["AutoAddRo"];
        }

        if (array_key_exists("RwType",$param) and $param["RwType"] !== null) {
            $this->RwType = $param["RwType"];
        }

        if (array_key_exists("FailOver",$param) and $param["FailOver"] !== null) {
            $this->FailOver = $param["FailOver"];
        }

        if (array_key_exists("ConsistencyTimeOut",$param) and $param["ConsistencyTimeOut"] !== null) {
            $this->ConsistencyTimeOut = $param["ConsistencyTimeOut"];
        }

        if (array_key_exists("ConsistencyType",$param) and $param["ConsistencyType"] !== null) {
            $this->ConsistencyType = $param["ConsistencyType"];
        }

        if (array_key_exists("TransSplit",$param) and $param["TransSplit"] !== null) {
            $this->TransSplit = $param["TransSplit"];
        }

        if (array_key_exists("AccessMode",$param) and $param["AccessMode"] !== null) {
            $this->AccessMode = $param["AccessMode"];
        }

        if (array_key_exists("InstanceWeights",$param) and $param["InstanceWeights"] !== null) {
            $this->InstanceWeights = [];
            foreach ($param["InstanceWeights"] as $key => $value){
                $obj = new ProxyInstanceWeight();
                $obj->deserialize($value);
                array_push($this->InstanceWeights, $obj);
            }
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("LoadBalanceMode",$param) and $param["LoadBalanceMode"] !== null) {
            $this->LoadBalanceMode = $param["LoadBalanceMode"];
        }

        if (array_key_exists("OpenConnectionPool",$param) and $param["OpenConnectionPool"] !== null) {
            $this->OpenConnectionPool = $param["OpenConnectionPool"];
        }

        if (array_key_exists("ConnectionPoolType",$param) and $param["ConnectionPoolType"] !== null) {
            $this->ConnectionPoolType = $param["ConnectionPoolType"];
        }

        if (array_key_exists("ConnectionPoolTimeOut",$param) and $param["ConnectionPoolTimeOut"] !== null) {
            $this->ConnectionPoolTimeOut = $param["ConnectionPoolTimeOut"];
        }
    }
}
