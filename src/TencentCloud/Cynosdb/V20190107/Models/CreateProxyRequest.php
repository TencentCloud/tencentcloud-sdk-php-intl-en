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
 * CreateProxy request structure.
 *
 * @method string getClusterId() Obtain <p>Cluster ID.</p>
 * @method void setClusterId(string $ClusterId) Set <p>Cluster ID.</p>
 * @method integer getCpu() Obtain <p>Number of cpu cores</p>
 * @method void setCpu(integer $Cpu) Set <p>Number of cpu cores</p>
 * @method integer getMem() Obtain <p>Memory</p>
 * @method void setMem(integer $Mem) Set <p>Memory</p>
 * @method string getProxyVersion() Obtain <p>Proxy kernel version. If not specified, the latest stable version is used by default (for allowlist users, the appoint policy prevails). If explicitly specified, the system checks in real time whether the version is in the set of proxy versions supported by the current cluster. If not, an error is returned. If the cluster has read-only instances with columnar indexes enabled, the selected version must not be lower than the minimum version required for columnar forwarding (for example, 1.4.7).</p>
 * @method void setProxyVersion(string $ProxyVersion) Set <p>Proxy kernel version. If not specified, the latest stable version is used by default (for allowlist users, the appoint policy prevails). If explicitly specified, the system checks in real time whether the version is in the set of proxy versions supported by the current cluster. If not, an error is returned. If the cluster has read-only instances with columnar indexes enabled, the selected version must not be lower than the minimum version required for columnar forwarding (for example, 1.4.7).</p>
 * @method string getUniqueVpcId() Obtain <p>VPC ID. By default, it is the same as the cluster VPC ID.</p>
 * @method void setUniqueVpcId(string $UniqueVpcId) Set <p>VPC ID. By default, it is the same as the cluster VPC ID.</p>
 * @method string getUniqueSubnetId() Obtain <p>VPC subnet ID. By default, it is the same as the cluster subnet ID.</p>
 * @method void setUniqueSubnetId(string $UniqueSubnetId) Set <p>VPC subnet ID. By default, it is the same as the cluster subnet ID.</p>
 * @method integer getProxyCount() Obtain <p>Number of database proxy group nodes. This parameter is no longer recommended. Use ProxyZones instead.</p>
 * @method void setProxyCount(integer $ProxyCount) Set <p>Number of database proxy group nodes. This parameter is no longer recommended. Use ProxyZones instead.</p>
 * @method string getConnectionPoolType() Obtain <p>Connection pool type: SessionConnectionPool (session-level connection pool)</p>
 * @method void setConnectionPoolType(string $ConnectionPoolType) Set <p>Connection pool type: SessionConnectionPool (session-level connection pool)</p>
 * @method string getOpenConnectionPool() Obtain <p>Whether to enable the connection pool. yes: enable; no: disable.</p>
 * @method void setOpenConnectionPool(string $OpenConnectionPool) Set <p>Whether to enable the connection pool. yes: enable; no: disable.</p>
 * @method integer getConnectionPoolTimeOut() Obtain <p>Connection pool threshold, in seconds.</p>
 * @method void setConnectionPoolTimeOut(integer $ConnectionPoolTimeOut) Set <p>Connection pool threshold, in seconds.</p>
 * @method array getSecurityGroupIds() Obtain <p>Array of security group IDs.</p>
 * @method void setSecurityGroupIds(array $SecurityGroupIds) Set <p>Array of security group IDs.</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method array getProxyZones() Obtain <p>Database node information. Either this parameter or ProxyCount must be specified.</p>
 * @method void setProxyZones(array $ProxyZones) Set <p>Database node information. Either this parameter or ProxyCount must be specified.</p>
 */
class CreateProxyRequest extends AbstractModel
{
    /**
     * @var string <p>Cluster ID.</p>
     */
    public $ClusterId;

    /**
     * @var integer <p>Number of cpu cores</p>
     */
    public $Cpu;

    /**
     * @var integer <p>Memory</p>
     */
    public $Mem;

    /**
     * @var string <p>Proxy kernel version. If not specified, the latest stable version is used by default (for allowlist users, the appoint policy prevails). If explicitly specified, the system checks in real time whether the version is in the set of proxy versions supported by the current cluster. If not, an error is returned. If the cluster has read-only instances with columnar indexes enabled, the selected version must not be lower than the minimum version required for columnar forwarding (for example, 1.4.7).</p>
     */
    public $ProxyVersion;

    /**
     * @var string <p>VPC ID. By default, it is the same as the cluster VPC ID.</p>
     */
    public $UniqueVpcId;

    /**
     * @var string <p>VPC subnet ID. By default, it is the same as the cluster subnet ID.</p>
     */
    public $UniqueSubnetId;

    /**
     * @var integer <p>Number of database proxy group nodes. This parameter is no longer recommended. Use ProxyZones instead.</p>
     */
    public $ProxyCount;

    /**
     * @var string <p>Connection pool type: SessionConnectionPool (session-level connection pool)</p>
     */
    public $ConnectionPoolType;

    /**
     * @var string <p>Whether to enable the connection pool. yes: enable; no: disable.</p>
     */
    public $OpenConnectionPool;

    /**
     * @var integer <p>Connection pool threshold, in seconds.</p>
     */
    public $ConnectionPoolTimeOut;

    /**
     * @var array <p>Array of security group IDs.</p>
     */
    public $SecurityGroupIds;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var array <p>Database node information. Either this parameter or ProxyCount must be specified.</p>
     */
    public $ProxyZones;

    /**
     * @param string $ClusterId <p>Cluster ID.</p>
     * @param integer $Cpu <p>Number of cpu cores</p>
     * @param integer $Mem <p>Memory</p>
     * @param string $ProxyVersion <p>Proxy kernel version. If not specified, the latest stable version is used by default (for allowlist users, the appoint policy prevails). If explicitly specified, the system checks in real time whether the version is in the set of proxy versions supported by the current cluster. If not, an error is returned. If the cluster has read-only instances with columnar indexes enabled, the selected version must not be lower than the minimum version required for columnar forwarding (for example, 1.4.7).</p>
     * @param string $UniqueVpcId <p>VPC ID. By default, it is the same as the cluster VPC ID.</p>
     * @param string $UniqueSubnetId <p>VPC subnet ID. By default, it is the same as the cluster subnet ID.</p>
     * @param integer $ProxyCount <p>Number of database proxy group nodes. This parameter is no longer recommended. Use ProxyZones instead.</p>
     * @param string $ConnectionPoolType <p>Connection pool type: SessionConnectionPool (session-level connection pool)</p>
     * @param string $OpenConnectionPool <p>Whether to enable the connection pool. yes: enable; no: disable.</p>
     * @param integer $ConnectionPoolTimeOut <p>Connection pool threshold, in seconds.</p>
     * @param array $SecurityGroupIds <p>Array of security group IDs.</p>
     * @param string $Description <p>Description.</p>
     * @param array $ProxyZones <p>Database node information. Either this parameter or ProxyCount must be specified.</p>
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
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Mem",$param) and $param["Mem"] !== null) {
            $this->Mem = $param["Mem"];
        }

        if (array_key_exists("ProxyVersion",$param) and $param["ProxyVersion"] !== null) {
            $this->ProxyVersion = $param["ProxyVersion"];
        }

        if (array_key_exists("UniqueVpcId",$param) and $param["UniqueVpcId"] !== null) {
            $this->UniqueVpcId = $param["UniqueVpcId"];
        }

        if (array_key_exists("UniqueSubnetId",$param) and $param["UniqueSubnetId"] !== null) {
            $this->UniqueSubnetId = $param["UniqueSubnetId"];
        }

        if (array_key_exists("ProxyCount",$param) and $param["ProxyCount"] !== null) {
            $this->ProxyCount = $param["ProxyCount"];
        }

        if (array_key_exists("ConnectionPoolType",$param) and $param["ConnectionPoolType"] !== null) {
            $this->ConnectionPoolType = $param["ConnectionPoolType"];
        }

        if (array_key_exists("OpenConnectionPool",$param) and $param["OpenConnectionPool"] !== null) {
            $this->OpenConnectionPool = $param["OpenConnectionPool"];
        }

        if (array_key_exists("ConnectionPoolTimeOut",$param) and $param["ConnectionPoolTimeOut"] !== null) {
            $this->ConnectionPoolTimeOut = $param["ConnectionPoolTimeOut"];
        }

        if (array_key_exists("SecurityGroupIds",$param) and $param["SecurityGroupIds"] !== null) {
            $this->SecurityGroupIds = $param["SecurityGroupIds"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ProxyZones",$param) and $param["ProxyZones"] !== null) {
            $this->ProxyZones = [];
            foreach ($param["ProxyZones"] as $key => $value){
                $obj = new ProxyZone();
                $obj->deserialize($value);
                array_push($this->ProxyZones, $obj);
            }
        }
    }
}
