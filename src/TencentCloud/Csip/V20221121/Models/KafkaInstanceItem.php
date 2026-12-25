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
 * CKafka instance information
 *
 * @method string getInstance() Obtain CKafka instance ID.
 * @method void setInstance(string $Instance) Set CKafka instance ID.
 * @method string getInstanceName() Obtain CKafka instance name.
 * @method void setInstanceName(string $InstanceName) Set CKafka instance name.
 * @method string getRegionId() Obtain Region ID of the CKafka instance, for example, ap-guangzhou
 * @method void setRegionId(string $RegionId) Set Region ID of the CKafka instance, for example, ap-guangzhou
 */
class KafkaInstanceItem extends AbstractModel
{
    /**
     * @var string CKafka instance ID.
     */
    public $Instance;

    /**
     * @var string CKafka instance name.
     */
    public $InstanceName;

    /**
     * @var string Region ID of the CKafka instance, for example, ap-guangzhou
     */
    public $RegionId;

    /**
     * @param string $Instance CKafka instance ID.
     * @param string $InstanceName CKafka instance name.
     * @param string $RegionId Region ID of the CKafka instance, for example, ap-guangzhou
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
        if (array_key_exists("Instance",$param) and $param["Instance"] !== null) {
            $this->Instance = $param["Instance"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("RegionId",$param) and $param["RegionId"] !== null) {
            $this->RegionId = $param["RegionId"];
        }
    }
}
