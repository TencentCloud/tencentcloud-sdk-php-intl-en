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
namespace TencentCloud\Kms\V20190118\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Exclusive edition cluster.
 *
 * @method string getHsmClusterId() Obtain <p>Dedicated cluster Id</p>
 * @method void setHsmClusterId(string $HsmClusterId) Set <p>Dedicated cluster Id</p>
 * @method string getHsmClusterName() Obtain <p>Dedicated cluster name</p>
 * @method void setHsmClusterName(string $HsmClusterName) Set <p>Dedicated cluster name</p>
 * @method integer getCmkUserCount() Obtain <p>Usage of the root key</p><p>Unit: count</p>
 * @method void setCmkUserCount(integer $CmkUserCount) Set <p>Usage of the root key</p><p>Unit: count</p>
 * @method integer getCmkLimit() Obtain <p>Quota of root keys</p><p>Unit: count</p>
 * @method void setCmkLimit(integer $CmkLimit) Set <p>Quota of root keys</p><p>Unit: count</p>
 */
class ExclusiveHSM extends AbstractModel
{
    /**
     * @var string <p>Dedicated cluster Id</p>
     */
    public $HsmClusterId;

    /**
     * @var string <p>Dedicated cluster name</p>
     */
    public $HsmClusterName;

    /**
     * @var integer <p>Usage of the root key</p><p>Unit: count</p>
     */
    public $CmkUserCount;

    /**
     * @var integer <p>Quota of root keys</p><p>Unit: count</p>
     */
    public $CmkLimit;

    /**
     * @param string $HsmClusterId <p>Dedicated cluster Id</p>
     * @param string $HsmClusterName <p>Dedicated cluster name</p>
     * @param integer $CmkUserCount <p>Usage of the root key</p><p>Unit: count</p>
     * @param integer $CmkLimit <p>Quota of root keys</p><p>Unit: count</p>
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
        if (array_key_exists("HsmClusterId",$param) and $param["HsmClusterId"] !== null) {
            $this->HsmClusterId = $param["HsmClusterId"];
        }

        if (array_key_exists("HsmClusterName",$param) and $param["HsmClusterName"] !== null) {
            $this->HsmClusterName = $param["HsmClusterName"];
        }

        if (array_key_exists("CmkUserCount",$param) and $param["CmkUserCount"] !== null) {
            $this->CmkUserCount = $param["CmkUserCount"];
        }

        if (array_key_exists("CmkLimit",$param) and $param["CmkLimit"] !== null) {
            $this->CmkLimit = $param["CmkLimit"];
        }
    }
}
