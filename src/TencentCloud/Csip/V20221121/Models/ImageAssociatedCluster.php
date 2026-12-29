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
 * Image associated cluster information.
 *
 * @method string getClusterId() Obtain <p>Cluster ID.</p>
 * @method void setClusterId(string $ClusterId) Set <p>Cluster ID.</p>
 * @method string getClusterName() Obtain <p>Cluster name.</p>
 * @method void setClusterName(string $ClusterName) Set <p>Cluster name.</p>
 * @method string getOwnerAccountName() Obtain <p>Account name to which the pod belongs.</p>
 * @method void setOwnerAccountName(string $OwnerAccountName) Set <p>Account name to which the pod belongs.</p>
 * @method integer getOwnerAppId() Obtain <p>appid of the account to which the pod belongs.</p>
 * @method void setOwnerAppId(integer $OwnerAppId) Set <p>appid of the account to which the pod belongs.</p>
 * @method string getOwnerUin() Obtain <p>uin of the account to which the pod belongs.</p>
 * @method void setOwnerUin(string $OwnerUin) Set <p>uin of the account to which the pod belongs.</p>
 * @method string getClusterType() Obtain <p>Cluster type.</p><p>Valid values:</p><ul><li>TKE_MANAGED_CLUSTER: TKE standard cluster</li><li>TKE_INDEPENDENT_CLUSTER: TKE standard cluster (self-maintained Master)</li><li>TKE_SERVERLESS_CLUSTER: TKE Serverless cluster</li><li>SELF_BUILT: Self-built cluster on Tencent Cloud</li><li>SELF_BUILT_OTHER: Non-Tencent Cloud cluster</li></ul>
 * @method void setClusterType(string $ClusterType) Set <p>Cluster type.</p><p>Valid values:</p><ul><li>TKE_MANAGED_CLUSTER: TKE standard cluster</li><li>TKE_INDEPENDENT_CLUSTER: TKE standard cluster (self-maintained Master)</li><li>TKE_SERVERLESS_CLUSTER: TKE Serverless cluster</li><li>SELF_BUILT: Self-built cluster on Tencent Cloud</li><li>SELF_BUILT_OTHER: Non-Tencent Cloud cluster</li></ul>
 * @method string getClusterCaMd5() Obtain <p>Unique cluster Id.</p>
 * @method void setClusterCaMd5(string $ClusterCaMd5) Set <p>Unique cluster Id.</p>
 * @method string getClusterStatus() Obtain <p>Cluster status.</p><p>Valid values:</p><ul><li>Running: Running</li><li>Exception: Exception</li><li>Unknown: Unknown</li><li>Creating: Creating</li></ul>
 * @method void setClusterStatus(string $ClusterStatus) Set <p>Cluster status.</p><p>Valid values:</p><ul><li>Running: Running</li><li>Exception: Exception</li><li>Unknown: Unknown</li><li>Creating: Creating</li></ul>
 */
class ImageAssociatedCluster extends AbstractModel
{
    /**
     * @var string <p>Cluster ID.</p>
     */
    public $ClusterId;

    /**
     * @var string <p>Cluster name.</p>
     */
    public $ClusterName;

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
     * @var string <p>Cluster type.</p><p>Valid values:</p><ul><li>TKE_MANAGED_CLUSTER: TKE standard cluster</li><li>TKE_INDEPENDENT_CLUSTER: TKE standard cluster (self-maintained Master)</li><li>TKE_SERVERLESS_CLUSTER: TKE Serverless cluster</li><li>SELF_BUILT: Self-built cluster on Tencent Cloud</li><li>SELF_BUILT_OTHER: Non-Tencent Cloud cluster</li></ul>
     */
    public $ClusterType;

    /**
     * @var string <p>Unique cluster Id.</p>
     */
    public $ClusterCaMd5;

    /**
     * @var string <p>Cluster status.</p><p>Valid values:</p><ul><li>Running: Running</li><li>Exception: Exception</li><li>Unknown: Unknown</li><li>Creating: Creating</li></ul>
     */
    public $ClusterStatus;

    /**
     * @param string $ClusterId <p>Cluster ID.</p>
     * @param string $ClusterName <p>Cluster name.</p>
     * @param string $OwnerAccountName <p>Account name to which the pod belongs.</p>
     * @param integer $OwnerAppId <p>appid of the account to which the pod belongs.</p>
     * @param string $OwnerUin <p>uin of the account to which the pod belongs.</p>
     * @param string $ClusterType <p>Cluster type.</p><p>Valid values:</p><ul><li>TKE_MANAGED_CLUSTER: TKE standard cluster</li><li>TKE_INDEPENDENT_CLUSTER: TKE standard cluster (self-maintained Master)</li><li>TKE_SERVERLESS_CLUSTER: TKE Serverless cluster</li><li>SELF_BUILT: Self-built cluster on Tencent Cloud</li><li>SELF_BUILT_OTHER: Non-Tencent Cloud cluster</li></ul>
     * @param string $ClusterCaMd5 <p>Unique cluster Id.</p>
     * @param string $ClusterStatus <p>Cluster status.</p><p>Valid values:</p><ul><li>Running: Running</li><li>Exception: Exception</li><li>Unknown: Unknown</li><li>Creating: Creating</li></ul>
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

        if (array_key_exists("ClusterName",$param) and $param["ClusterName"] !== null) {
            $this->ClusterName = $param["ClusterName"];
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

        if (array_key_exists("ClusterType",$param) and $param["ClusterType"] !== null) {
            $this->ClusterType = $param["ClusterType"];
        }

        if (array_key_exists("ClusterCaMd5",$param) and $param["ClusterCaMd5"] !== null) {
            $this->ClusterCaMd5 = $param["ClusterCaMd5"];
        }

        if (array_key_exists("ClusterStatus",$param) and $param["ClusterStatus"] !== null) {
            $this->ClusterStatus = $param["ClusterStatus"];
        }
    }
}
