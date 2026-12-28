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
 * CreateLocalImageSyncTask request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the group account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the group account.</p>
 * @method string getSyncMode() Obtain <p>Sync mode.</p><p>Valid values:</p><ul><li>CLUSTER: Sync by cluster</li><li>ALL: Full sync</li></ul>
 * @method void setSyncMode(string $SyncMode) Set <p>Sync mode.</p><p>Valid values:</p><ul><li>CLUSTER: Sync by cluster</li><li>ALL: Full sync</li></ul>
 * @method array getClusterCaMd5() Obtain <p>CaMd5 of the cluster to sync.</p>
 * @method void setClusterCaMd5(array $ClusterCaMd5) Set <p>CaMd5 of the cluster to sync.</p>
 * @method array getExcludeClusterCaMd5() Obtain <p>CaMd5 of the cluster excluded from sync.</p>
 * @method void setExcludeClusterCaMd5(array $ExcludeClusterCaMd5) Set <p>CaMd5 of the cluster excluded from sync.</p>
 * @method Filter getFilter() Obtain <p>Filter.</p>
 * @method void setFilter(Filter $Filter) Set <p>Filter.</p>
 */
class CreateLocalImageSyncTaskRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the group account.</p>
     */
    public $MemberId;

    /**
     * @var string <p>Sync mode.</p><p>Valid values:</p><ul><li>CLUSTER: Sync by cluster</li><li>ALL: Full sync</li></ul>
     */
    public $SyncMode;

    /**
     * @var array <p>CaMd5 of the cluster to sync.</p>
     */
    public $ClusterCaMd5;

    /**
     * @var array <p>CaMd5 of the cluster excluded from sync.</p>
     */
    public $ExcludeClusterCaMd5;

    /**
     * @var Filter <p>Filter.</p>
     */
    public $Filter;

    /**
     * @param array $MemberId <p>Member id of the group account.</p>
     * @param string $SyncMode <p>Sync mode.</p><p>Valid values:</p><ul><li>CLUSTER: Sync by cluster</li><li>ALL: Full sync</li></ul>
     * @param array $ClusterCaMd5 <p>CaMd5 of the cluster to sync.</p>
     * @param array $ExcludeClusterCaMd5 <p>CaMd5 of the cluster excluded from sync.</p>
     * @param Filter $Filter <p>Filter.</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("SyncMode",$param) and $param["SyncMode"] !== null) {
            $this->SyncMode = $param["SyncMode"];
        }

        if (array_key_exists("ClusterCaMd5",$param) and $param["ClusterCaMd5"] !== null) {
            $this->ClusterCaMd5 = $param["ClusterCaMd5"];
        }

        if (array_key_exists("ExcludeClusterCaMd5",$param) and $param["ExcludeClusterCaMd5"] !== null) {
            $this->ExcludeClusterCaMd5 = $param["ExcludeClusterCaMd5"];
        }

        if (array_key_exists("Filter",$param) and $param["Filter"] !== null) {
            $this->Filter = new Filter();
            $this->Filter->deserialize($param["Filter"]);
        }
    }
}
