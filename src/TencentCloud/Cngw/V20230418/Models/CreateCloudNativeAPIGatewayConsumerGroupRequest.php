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
 * CreateCloudNativeAPIGatewayConsumerGroup request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance id.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance id.</p>
 * @method string getName() Obtain <p>Consumer group name, up to 60 characters. It must be unique within the same gateway.</p>
 * @method void setName(string $Name) Set <p>Consumer group name, up to 60 characters. It must be unique within the same gateway.</p>
 * @method string getStatus() Obtain <p>Enablement status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li></ul>
 * @method void setStatus(string $Status) Set <p>Enablement status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li></ul>
 * @method string getDescription() Obtain <p>Consumer group description, up to 200 characters.</p>
 * @method void setDescription(string $Description) Set <p>Consumer group description, up to 200 characters.</p>
 * @method string getOperationSource() Obtain <p>Call business source. Valid values: Legacy and CustomOrganization. If omitted or an empty string, Legacy is used. Legacy retains the original behavior. CustomOrganization is used for custom organization structures. This field does not replace authentication, does not change resource ownership, and does not override RequestSource. The source is stored in the request content of the operation record.</p>
 * @method void setOperationSource(string $OperationSource) Set <p>Call business source. Valid values: Legacy and CustomOrganization. If omitted or an empty string, Legacy is used. Legacy retains the original behavior. CustomOrganization is used for custom organization structures. This field does not replace authentication, does not change resource ownership, and does not override RequestSource. The source is stored in the request content of the operation record.</p>
 * @method array getParentConsumerGroupIds() Obtain <p>Used only for CustomOrganization. 1–32 UUIDs of custom parent departments under the current gateway. Multiple parent relationships are fully retained. If omitted, the custom root is used. An empty array is invalid. Synced departments or unowned groups cannot be used. This field is not used for Legacy.</p>
 * @method void setParentConsumerGroupIds(array $ParentConsumerGroupIds) Set <p>Used only for CustomOrganization. 1–32 UUIDs of custom parent departments under the current gateway. Multiple parent relationships are fully retained. If omitted, the custom root is used. An empty array is invalid. Synced departments or unowned groups cannot be used. This field is not used for Legacy.</p>
 */
class CreateCloudNativeAPIGatewayConsumerGroupRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance id.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Consumer group name, up to 60 characters. It must be unique within the same gateway.</p>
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
     * @var string <p>Call business source. Valid values: Legacy and CustomOrganization. If omitted or an empty string, Legacy is used. Legacy retains the original behavior. CustomOrganization is used for custom organization structures. This field does not replace authentication, does not change resource ownership, and does not override RequestSource. The source is stored in the request content of the operation record.</p>
     */
    public $OperationSource;

    /**
     * @var array <p>Used only for CustomOrganization. 1–32 UUIDs of custom parent departments under the current gateway. Multiple parent relationships are fully retained. If omitted, the custom root is used. An empty array is invalid. Synced departments or unowned groups cannot be used. This field is not used for Legacy.</p>
     */
    public $ParentConsumerGroupIds;

    /**
     * @param string $GatewayId <p>Gateway instance id.</p>
     * @param string $Name <p>Consumer group name, up to 60 characters. It must be unique within the same gateway.</p>
     * @param string $Status <p>Enablement status.</p><p>Enumeration values:</p><ul><li>Enable: Enable</li><li>Disable: Disable</li></ul>
     * @param string $Description <p>Consumer group description, up to 200 characters.</p>
     * @param string $OperationSource <p>Call business source. Valid values: Legacy and CustomOrganization. If omitted or an empty string, Legacy is used. Legacy retains the original behavior. CustomOrganization is used for custom organization structures. This field does not replace authentication, does not change resource ownership, and does not override RequestSource. The source is stored in the request content of the operation record.</p>
     * @param array $ParentConsumerGroupIds <p>Used only for CustomOrganization. 1–32 UUIDs of custom parent departments under the current gateway. Multiple parent relationships are fully retained. If omitted, the custom root is used. An empty array is invalid. Synced departments or unowned groups cannot be used. This field is not used for Legacy.</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("OperationSource",$param) and $param["OperationSource"] !== null) {
            $this->OperationSource = $param["OperationSource"];
        }

        if (array_key_exists("ParentConsumerGroupIds",$param) and $param["ParentConsumerGroupIds"] !== null) {
            $this->ParentConsumerGroupIds = $param["ParentConsumerGroupIds"];
        }
    }
}
