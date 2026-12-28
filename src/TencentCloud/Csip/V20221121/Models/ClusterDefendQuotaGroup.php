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
 * Cluster protection quota group. Accounts in the group share the same host flagship edition license pool and the same container protection core pool.
 *
 * @method array getAppIDList() Obtain List of AppIDs of accounts in this group, which are accounts in the requested accounts that belong to this group. The maximum number is the same as the number of requested accounts, with no duplicates, and the order is the same as that of the request.
 * @method void setAppIDList(array $AppIDList) Set List of AppIDs of accounts in this group, which are accounts in the requested accounts that belong to this group. The maximum number is the same as the number of requested accounts, with no duplicates, and the order is the same as that of the request.
 * @method ClusterDefendQuotaPool getHostLicense() Obtain Host flagship edition license quota pool.
 * @method void setHostLicense(ClusterDefendQuotaPool $HostLicense) Set Host flagship edition license quota pool.
 * @method ClusterDefendQuotaPool getContainerCore() Obtain Container protection core quota pool.
 * @method void setContainerCore(ClusterDefendQuotaPool $ContainerCore) Set Container protection core quota pool.
 */
class ClusterDefendQuotaGroup extends AbstractModel
{
    /**
     * @var array List of AppIDs of accounts in this group, which are accounts in the requested accounts that belong to this group. The maximum number is the same as the number of requested accounts, with no duplicates, and the order is the same as that of the request.
     */
    public $AppIDList;

    /**
     * @var ClusterDefendQuotaPool Host flagship edition license quota pool.
     */
    public $HostLicense;

    /**
     * @var ClusterDefendQuotaPool Container protection core quota pool.
     */
    public $ContainerCore;

    /**
     * @param array $AppIDList List of AppIDs of accounts in this group, which are accounts in the requested accounts that belong to this group. The maximum number is the same as the number of requested accounts, with no duplicates, and the order is the same as that of the request.
     * @param ClusterDefendQuotaPool $HostLicense Host flagship edition license quota pool.
     * @param ClusterDefendQuotaPool $ContainerCore Container protection core quota pool.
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
        if (array_key_exists("AppIDList",$param) and $param["AppIDList"] !== null) {
            $this->AppIDList = $param["AppIDList"];
        }

        if (array_key_exists("HostLicense",$param) and $param["HostLicense"] !== null) {
            $this->HostLicense = new ClusterDefendQuotaPool();
            $this->HostLicense->deserialize($param["HostLicense"]);
        }

        if (array_key_exists("ContainerCore",$param) and $param["ContainerCore"] !== null) {
            $this->ContainerCore = new ClusterDefendQuotaPool();
            $this->ContainerCore->deserialize($param["ContainerCore"]);
        }
    }
}
