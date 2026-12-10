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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * COS file event subscription configuration (linkage between Location and COS bucket event delivery to CKafka)
 *
 * @method string getInstanceId() Obtain CKafka instance ID, for example, ckafka-xxxxxxxx (required for subscription)
 * @method void setInstanceId(string $InstanceId) Set CKafka instance ID, for example, ckafka-xxxxxxxx (required for subscription)
 * @method string getTopicName() Obtain CKafka topic name (required for subscription)
 * @method void setTopicName(string $TopicName) Set CKafka topic name (required for subscription)
 * @method string getRoleArn() Obtain Service role name, for example, COSNotifyRole (required for subscription; the server concatenates the full ARN based on the current tenant)
 * @method void setRoleArn(string $RoleArn) Set Service role name, for example, COSNotifyRole (required for subscription; the server concatenates the full ARN based on the current tenant)
 * @method string getRegion() Obtain Region where the COS bucket resides, for example, ap-guangzhou (required for subscription; transitional solution, which may be replaced by automatic server-side resolution and removal in the future)
 * @method void setRegion(string $Region) Set Region where the COS bucket resides, for example, ap-guangzhou (required for subscription; transitional solution, which may be replaced by automatic server-side resolution and removal in the future)
 */
class CosEventSubscription extends AbstractModel
{
    /**
     * @var string CKafka instance ID, for example, ckafka-xxxxxxxx (required for subscription)
     */
    public $InstanceId;

    /**
     * @var string CKafka topic name (required for subscription)
     */
    public $TopicName;

    /**
     * @var string Service role name, for example, COSNotifyRole (required for subscription; the server concatenates the full ARN based on the current tenant)
     */
    public $RoleArn;

    /**
     * @var string Region where the COS bucket resides, for example, ap-guangzhou (required for subscription; transitional solution, which may be replaced by automatic server-side resolution and removal in the future)
     */
    public $Region;

    /**
     * @param string $InstanceId CKafka instance ID, for example, ckafka-xxxxxxxx (required for subscription)
     * @param string $TopicName CKafka topic name (required for subscription)
     * @param string $RoleArn Service role name, for example, COSNotifyRole (required for subscription; the server concatenates the full ARN based on the current tenant)
     * @param string $Region Region where the COS bucket resides, for example, ap-guangzhou (required for subscription; transitional solution, which may be replaced by automatic server-side resolution and removal in the future)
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

        if (array_key_exists("TopicName",$param) and $param["TopicName"] !== null) {
            $this->TopicName = $param["TopicName"];
        }

        if (array_key_exists("RoleArn",$param) and $param["RoleArn"] !== null) {
            $this->RoleArn = $param["RoleArn"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }
    }
}
