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
namespace TencentCloud\Cdb\V20170320\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyDBInstanceReadOnlyStatus request structure.
 *
 * @method string getInstanceId() Obtain <p>Instance ID in the format of cdb-c1nl9rpv. It is the same as the instance ID displayed in the cloud database console. You can use the <a href="https://www.tencentcloud.com/document/api/236/15872?from_cn_redirect=1">DescribeDBInstances</a> API to query the instance ID, whose value is the `InstanceId` field in the output parameters. This API does not support setting cloud disk edition instances to read-only.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Instance ID in the format of cdb-c1nl9rpv. It is the same as the instance ID displayed in the cloud database console. You can use the <a href="https://www.tencentcloud.com/document/api/236/15872?from_cn_redirect=1">DescribeDBInstances</a> API to query the instance ID, whose value is the `InstanceId` field in the output parameters. This API does not support setting cloud disk edition instances to read-only.</p>
 * @method integer getReadOnly() Obtain <p>Whether to set the instance to read-only. Valid values: 1 (set the instance to read-only) and 0 (cancel the read-only state).</p>
 * @method void setReadOnly(integer $ReadOnly) Set <p>Whether to set the instance to read-only. Valid values: 1 (set the instance to read-only) and 0 (cancel the read-only state).</p>
 */
class ModifyDBInstanceReadOnlyStatusRequest extends AbstractModel
{
    /**
     * @var string <p>Instance ID in the format of cdb-c1nl9rpv. It is the same as the instance ID displayed in the cloud database console. You can use the <a href="https://www.tencentcloud.com/document/api/236/15872?from_cn_redirect=1">DescribeDBInstances</a> API to query the instance ID, whose value is the `InstanceId` field in the output parameters. This API does not support setting cloud disk edition instances to read-only.</p>
     */
    public $InstanceId;

    /**
     * @var integer <p>Whether to set the instance to read-only. Valid values: 1 (set the instance to read-only) and 0 (cancel the read-only state).</p>
     */
    public $ReadOnly;

    /**
     * @param string $InstanceId <p>Instance ID in the format of cdb-c1nl9rpv. It is the same as the instance ID displayed in the cloud database console. You can use the <a href="https://www.tencentcloud.com/document/api/236/15872?from_cn_redirect=1">DescribeDBInstances</a> API to query the instance ID, whose value is the `InstanceId` field in the output parameters. This API does not support setting cloud disk edition instances to read-only.</p>
     * @param integer $ReadOnly <p>Whether to set the instance to read-only. Valid values: 1 (set the instance to read-only) and 0 (cancel the read-only state).</p>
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

        if (array_key_exists("ReadOnly",$param) and $param["ReadOnly"] !== null) {
            $this->ReadOnly = $param["ReadOnly"];
        }
    }
}
