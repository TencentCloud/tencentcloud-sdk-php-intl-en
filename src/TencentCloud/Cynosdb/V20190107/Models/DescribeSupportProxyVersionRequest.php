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
 * DescribeSupportProxyVersion request structure.
 *
 * @method string getClusterId() Obtain <p>Cluster ID. Either this parameter or Zone/DbVersion/CynosVersion is required: It is required when querying proxy versions supported by existing clusters; If not passed, it indicates a pre-creation query scenario, in which case Zone, DbVersion, and CynosVersion must be passed at the same time.</p>
 * @method void setClusterId(string $ClusterId) Set <p>Cluster ID. Either this parameter or Zone/DbVersion/CynosVersion is required: It is required when querying proxy versions supported by existing clusters; If not passed, it indicates a pre-creation query scenario, in which case Zone, DbVersion, and CynosVersion must be passed at the same time.</p>
 * @method string getProxyGroupId() Obtain <p>Database proxy group ID. It is valid only when ClusterId is passed. If passed, the current proxy version is returned.</p>
 * @method void setProxyGroupId(string $ProxyGroupId) Set <p>Database proxy group ID. It is valid only when ClusterId is passed. If passed, the current proxy version is returned.</p>
 * @method string getZone() Obtain <p>AZ, such as ap-guangzhou-3. It is required in the pre-creation query scenario (when ClusterId is not passed).</p>
 * @method void setZone(string $Zone) Set <p>AZ, such as ap-guangzhou-3. It is required in the pre-creation query scenario (when ClusterId is not passed).</p>
 * @method string getDbVersion() Obtain <p>Database engine version, such as 5.7 and 8.0. It is required in the pre-creation query scenario (when ClusterId is not passed).</p>
 * @method void setDbVersion(string $DbVersion) Set <p>Database engine version, such as 5.7 and 8.0. It is required in the pre-creation query scenario (when ClusterId is not passed).</p>
 * @method string getCynosVersion() Obtain <p>Target kernel version, such as 3.1.20.001. It is required in the pre-creation query scenario (when ClusterId is not passed).</p>
 * @method void setCynosVersion(string $CynosVersion) Set <p>Target kernel version, such as 3.1.20.001. It is required in the pre-creation query scenario (when ClusterId is not passed).</p>
 * @method string getStorageVersion() Obtain <p>Storage version. Valid values: 1.0 and 2.0. This parameter is optional and valid only in the pre-creation query scenario.</p>
 * @method void setStorageVersion(string $StorageVersion) Set <p>Storage version. Valid values: 1.0 and 2.0. This parameter is optional and valid only in the pre-creation query scenario.</p>
 */
class DescribeSupportProxyVersionRequest extends AbstractModel
{
    /**
     * @var string <p>Cluster ID. Either this parameter or Zone/DbVersion/CynosVersion is required: It is required when querying proxy versions supported by existing clusters; If not passed, it indicates a pre-creation query scenario, in which case Zone, DbVersion, and CynosVersion must be passed at the same time.</p>
     */
    public $ClusterId;

    /**
     * @var string <p>Database proxy group ID. It is valid only when ClusterId is passed. If passed, the current proxy version is returned.</p>
     */
    public $ProxyGroupId;

    /**
     * @var string <p>AZ, such as ap-guangzhou-3. It is required in the pre-creation query scenario (when ClusterId is not passed).</p>
     */
    public $Zone;

    /**
     * @var string <p>Database engine version, such as 5.7 and 8.0. It is required in the pre-creation query scenario (when ClusterId is not passed).</p>
     */
    public $DbVersion;

    /**
     * @var string <p>Target kernel version, such as 3.1.20.001. It is required in the pre-creation query scenario (when ClusterId is not passed).</p>
     */
    public $CynosVersion;

    /**
     * @var string <p>Storage version. Valid values: 1.0 and 2.0. This parameter is optional and valid only in the pre-creation query scenario.</p>
     */
    public $StorageVersion;

    /**
     * @param string $ClusterId <p>Cluster ID. Either this parameter or Zone/DbVersion/CynosVersion is required: It is required when querying proxy versions supported by existing clusters; If not passed, it indicates a pre-creation query scenario, in which case Zone, DbVersion, and CynosVersion must be passed at the same time.</p>
     * @param string $ProxyGroupId <p>Database proxy group ID. It is valid only when ClusterId is passed. If passed, the current proxy version is returned.</p>
     * @param string $Zone <p>AZ, such as ap-guangzhou-3. It is required in the pre-creation query scenario (when ClusterId is not passed).</p>
     * @param string $DbVersion <p>Database engine version, such as 5.7 and 8.0. It is required in the pre-creation query scenario (when ClusterId is not passed).</p>
     * @param string $CynosVersion <p>Target kernel version, such as 3.1.20.001. It is required in the pre-creation query scenario (when ClusterId is not passed).</p>
     * @param string $StorageVersion <p>Storage version. Valid values: 1.0 and 2.0. This parameter is optional and valid only in the pre-creation query scenario.</p>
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

        if (array_key_exists("ProxyGroupId",$param) and $param["ProxyGroupId"] !== null) {
            $this->ProxyGroupId = $param["ProxyGroupId"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("DbVersion",$param) and $param["DbVersion"] !== null) {
            $this->DbVersion = $param["DbVersion"];
        }

        if (array_key_exists("CynosVersion",$param) and $param["CynosVersion"] !== null) {
            $this->CynosVersion = $param["CynosVersion"];
        }

        if (array_key_exists("StorageVersion",$param) and $param["StorageVersion"] !== null) {
            $this->StorageVersion = $param["StorageVersion"];
        }
    }
}
