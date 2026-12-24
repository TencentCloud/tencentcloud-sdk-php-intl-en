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
 * ModifyCloudNativeAPIGatewayConsumer request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance id.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance id.</p>
 * @method string getConsumerId() Obtain <p>Consumer ID.</p>
 * @method void setConsumerId(string $ConsumerId) Set <p>Consumer ID.</p>
 * @method string getName() Obtain <p>Consumer name, up to 60 characters.</p>
 * @method void setName(string $Name) Set <p>Consumer name, up to 60 characters.</p>
 * @method string getPriority() Obtain <p>Consumer priority.</p><p>Enumeration values:</p><ul><li>High: High priority</li><li>Medium: Medium priority</li><li>Low: Low priority</li></ul>
 * @method void setPriority(string $Priority) Set <p>Consumer priority.</p><p>Enumeration values:</p><ul><li>High: High priority</li><li>Medium: Medium priority</li><li>Low: Low priority</li></ul>
 * @method string getDescription() Obtain <p>Consumer description, up to 200 characters.</p>
 * @method void setDescription(string $Description) Set <p>Consumer description, up to 200 characters.</p>
 */
class ModifyCloudNativeAPIGatewayConsumerRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance id.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Consumer ID.</p>
     */
    public $ConsumerId;

    /**
     * @var string <p>Consumer name, up to 60 characters.</p>
     */
    public $Name;

    /**
     * @var string <p>Consumer priority.</p><p>Enumeration values:</p><ul><li>High: High priority</li><li>Medium: Medium priority</li><li>Low: Low priority</li></ul>
     */
    public $Priority;

    /**
     * @var string <p>Consumer description, up to 200 characters.</p>
     */
    public $Description;

    /**
     * @param string $GatewayId <p>Gateway instance id.</p>
     * @param string $ConsumerId <p>Consumer ID.</p>
     * @param string $Name <p>Consumer name, up to 60 characters.</p>
     * @param string $Priority <p>Consumer priority.</p><p>Enumeration values:</p><ul><li>High: High priority</li><li>Medium: Medium priority</li><li>Low: Low priority</li></ul>
     * @param string $Description <p>Consumer description, up to 200 characters.</p>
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

        if (array_key_exists("ConsumerId",$param) and $param["ConsumerId"] !== null) {
            $this->ConsumerId = $param["ConsumerId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Priority",$param) and $param["Priority"] !== null) {
            $this->Priority = $param["Priority"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }
    }
}
