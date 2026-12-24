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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyCloudNativeAPIGatewayConsumerGroup request structure.
 *
 * @method string getGatewayId() Obtain Gateway instance ID
 * @method void setGatewayId(string $GatewayId) Set Gateway instance ID
 * @method string getConsumerGroupId() Obtain <p>Consumer group ID (starting with cg-).</p>
 * @method void setConsumerGroupId(string $ConsumerGroupId) Set <p>Consumer group ID (starting with cg-).</p>
 * @method string getName() Obtain <p>Consumer group name, up to 60 characters.</p>
 * @method void setName(string $Name) Set <p>Consumer group name, up to 60 characters.</p>
 * @method string getStatus() Obtain <p>Enablement status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li></ul>
 * @method void setStatus(string $Status) Set <p>Enablement status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li></ul>
 * @method string getDescription() Obtain <p>Consumer group description, up to 200 characters.</p>
 * @method void setDescription(string $Description) Set <p>Consumer group description, up to 200 characters.</p>
 */
class ModifyCloudNativeAPIGatewayConsumerGroupRequest extends AbstractModel
{
    /**
     * @var string Gateway instance ID
     */
    public $GatewayId;

    /**
     * @var string <p>Consumer group ID (starting with cg-).</p>
     */
    public $ConsumerGroupId;

    /**
     * @var string <p>Consumer group name, up to 60 characters.</p>
     */
    public $Name;

    /**
     * @var string <p>Enablement status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li></ul>
     */
    public $Status;

    /**
     * @var string <p>Consumer group description, up to 200 characters.</p>
     */
    public $Description;

    /**
     * @param string $GatewayId Gateway instance ID
     * @param string $ConsumerGroupId <p>Consumer group ID (starting with cg-).</p>
     * @param string $Name <p>Consumer group name, up to 60 characters.</p>
     * @param string $Status <p>Enablement status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li></ul>
     * @param string $Description <p>Consumer group description, up to 200 characters.</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("ConsumerGroupId",$param) and $param["ConsumerGroupId"] !== null) {
            $this->ConsumerGroupId = $param["ConsumerGroupId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }
    }
}
