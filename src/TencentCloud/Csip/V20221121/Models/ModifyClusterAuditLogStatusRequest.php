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
 * ModifyClusterAuditLogStatus request structure.
 *
 * @method boolean getAuditLogSwitch() Obtain Audit log switch
 * @method void setAuditLogSwitch(boolean $AuditLogSwitch) Set Audit log switch
 * @method string getClusterAssetId() Obtain Cluster asset id
 * @method void setClusterAssetId(string $ClusterAssetId) Set Cluster asset id
 * @method array getMemberId() Obtain Group Account Member ID
 * @method void setMemberId(array $MemberId) Set Group Account Member ID
 * @method array getOperatedMemberId() Obtain Member ID of the Called Group Account
 * @method void setOperatedMemberId(array $OperatedMemberId) Set Member ID of the Called Group Account
 * @method array getClusterCaMD5List() Obtain List of cluster CA certificate MD5 values, which uniquely identify a cluster. Supports modification of one or more clusters at a time.
 * @method void setClusterCaMD5List(array $ClusterCaMD5List) Set List of cluster CA certificate MD5 values, which uniquely identify a cluster. Supports modification of one or more clusters at a time.
 */
class ModifyClusterAuditLogStatusRequest extends AbstractModel
{
    /**
     * @var boolean Audit log switch
     */
    public $AuditLogSwitch;

    /**
     * @var string Cluster asset id
     */
    public $ClusterAssetId;

    /**
     * @var array Group Account Member ID
     */
    public $MemberId;

    /**
     * @var array Member ID of the Called Group Account
     */
    public $OperatedMemberId;

    /**
     * @var array List of cluster CA certificate MD5 values, which uniquely identify a cluster. Supports modification of one or more clusters at a time.
     */
    public $ClusterCaMD5List;

    /**
     * @param boolean $AuditLogSwitch Audit log switch
     * @param string $ClusterAssetId Cluster asset id
     * @param array $MemberId Group Account Member ID
     * @param array $OperatedMemberId Member ID of the Called Group Account
     * @param array $ClusterCaMD5List List of cluster CA certificate MD5 values, which uniquely identify a cluster. Supports modification of one or more clusters at a time.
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
        if (array_key_exists("AuditLogSwitch",$param) and $param["AuditLogSwitch"] !== null) {
            $this->AuditLogSwitch = $param["AuditLogSwitch"];
        }

        if (array_key_exists("ClusterAssetId",$param) and $param["ClusterAssetId"] !== null) {
            $this->ClusterAssetId = $param["ClusterAssetId"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("OperatedMemberId",$param) and $param["OperatedMemberId"] !== null) {
            $this->OperatedMemberId = $param["OperatedMemberId"];
        }

        if (array_key_exists("ClusterCaMD5List",$param) and $param["ClusterCaMD5List"] !== null) {
            $this->ClusterCaMD5List = $param["ClusterCaMD5List"];
        }
    }
}
