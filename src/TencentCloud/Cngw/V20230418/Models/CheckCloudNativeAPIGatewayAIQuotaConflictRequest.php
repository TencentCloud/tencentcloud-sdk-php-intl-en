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
 * CheckCloudNativeAPIGatewayAIQuotaConflict request structure.
 *
 * @method string getGatewayId() Obtain <p>Instance id</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Instance id</p>
 * @method string getResourceType() Obtain <p>Resource type.</p><p>Enumeration values:</p><ul><li>Consumer: Consumer</li></ul>
 * @method void setResourceType(string $ResourceType) Set <p>Resource type.</p><p>Enumeration values:</p><ul><li>Consumer: Consumer</li></ul>
 * @method string getQuotaType() Obtain <p>Quota type.</p><p>Enumeration values:</p><ul><li>RequestCount: Number of requests</li><li>TotalToken: Total tokens</li><li>Cost: Cost</li></ul>
 * @method void setQuotaType(string $QuotaType) Set <p>Quota type.</p><p>Enumeration values:</p><ul><li>RequestCount: Number of requests</li><li>TotalToken: Total tokens</li><li>Cost: Cost</li></ul>
 * @method string getPeriodUnit() Obtain <p>Quota period.</p><p>Enumeration values:</p><ul><li>Day: day</li><li>Week: week</li><li>Month: month</li><li>Year: year</li></ul>
 * @method void setPeriodUnit(string $PeriodUnit) Set <p>Quota period.</p><p>Enumeration values:</p><ul><li>Day: day</li><li>Week: week</li><li>Month: month</li><li>Year: year</li></ul>
 * @method string getResourceId() Obtain <p>Resource ID.</p>
 * @method void setResourceId(string $ResourceId) Set <p>Resource ID.</p>
 * @method string getSubResourceType() Obtain <p>Quota sub-resource type.</p><p>Enumeration values:</p><ul><li>ModelService: model service</li><li>MCPServer: MCP service</li><li>MCPTool: MCP tool</li></ul><p>Default value: ModelService</p>
 * @method void setSubResourceType(string $SubResourceType) Set <p>Quota sub-resource type.</p><p>Enumeration values:</p><ul><li>ModelService: model service</li><li>MCPServer: MCP service</li><li>MCPTool: MCP tool</li></ul><p>Default value: ModelService</p>
 * @method string getUserScope() Obtain <p>Required only when ResourceType=User. Each configures an independent quota for each user. Specified configures an independent quota for a specified user. For the same sub-resource type, quota type, and period, enabled rules for specified users take precedence.</p>
 * @method void setUserScope(string $UserScope) Set <p>Required only when ResourceType=User. Each configures an independent quota for each user. Specified configures an independent quota for a specified user. For the same sub-resource type, quota type, and period, enabled rules for specified users take precedence.</p>
 * @method string getUserId() Obtain <p>Required when UserScope=Specified. Omit or pass an empty string when UserScope=Each. After removing leading and trailing ASCII whitespace, the length must be 1–128 bytes. The value is case-sensitive and can contain only letters, digits, and the characters _ - . @.</p>
 * @method void setUserId(string $UserId) Set <p>Required when UserScope=Specified. Omit or pass an empty string when UserScope=Each. After removing leading and trailing ASCII whitespace, the length must be 1–128 bytes. The value is case-sensitive and can contain only letters, digits, and the characters _ - . @.</p>
 */
class CheckCloudNativeAPIGatewayAIQuotaConflictRequest extends AbstractModel
{
    /**
     * @var string <p>Instance id</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Resource type.</p><p>Enumeration values:</p><ul><li>Consumer: Consumer</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>Quota type.</p><p>Enumeration values:</p><ul><li>RequestCount: Number of requests</li><li>TotalToken: Total tokens</li><li>Cost: Cost</li></ul>
     */
    public $QuotaType;

    /**
     * @var string <p>Quota period.</p><p>Enumeration values:</p><ul><li>Day: day</li><li>Week: week</li><li>Month: month</li><li>Year: year</li></ul>
     */
    public $PeriodUnit;

    /**
     * @var string <p>Resource ID.</p>
     */
    public $ResourceId;

    /**
     * @var string <p>Quota sub-resource type.</p><p>Enumeration values:</p><ul><li>ModelService: model service</li><li>MCPServer: MCP service</li><li>MCPTool: MCP tool</li></ul><p>Default value: ModelService</p>
     */
    public $SubResourceType;

    /**
     * @var string <p>Required only when ResourceType=User. Each configures an independent quota for each user. Specified configures an independent quota for a specified user. For the same sub-resource type, quota type, and period, enabled rules for specified users take precedence.</p>
     */
    public $UserScope;

    /**
     * @var string <p>Required when UserScope=Specified. Omit or pass an empty string when UserScope=Each. After removing leading and trailing ASCII whitespace, the length must be 1–128 bytes. The value is case-sensitive and can contain only letters, digits, and the characters _ - . @.</p>
     */
    public $UserId;

    /**
     * @param string $GatewayId <p>Instance id</p>
     * @param string $ResourceType <p>Resource type.</p><p>Enumeration values:</p><ul><li>Consumer: Consumer</li></ul>
     * @param string $QuotaType <p>Quota type.</p><p>Enumeration values:</p><ul><li>RequestCount: Number of requests</li><li>TotalToken: Total tokens</li><li>Cost: Cost</li></ul>
     * @param string $PeriodUnit <p>Quota period.</p><p>Enumeration values:</p><ul><li>Day: day</li><li>Week: week</li><li>Month: month</li><li>Year: year</li></ul>
     * @param string $ResourceId <p>Resource ID.</p>
     * @param string $SubResourceType <p>Quota sub-resource type.</p><p>Enumeration values:</p><ul><li>ModelService: model service</li><li>MCPServer: MCP service</li><li>MCPTool: MCP tool</li></ul><p>Default value: ModelService</p>
     * @param string $UserScope <p>Required only when ResourceType=User. Each configures an independent quota for each user. Specified configures an independent quota for a specified user. For the same sub-resource type, quota type, and period, enabled rules for specified users take precedence.</p>
     * @param string $UserId <p>Required when UserScope=Specified. Omit or pass an empty string when UserScope=Each. After removing leading and trailing ASCII whitespace, the length must be 1–128 bytes. The value is case-sensitive and can contain only letters, digits, and the characters _ - . @.</p>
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

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("QuotaType",$param) and $param["QuotaType"] !== null) {
            $this->QuotaType = $param["QuotaType"];
        }

        if (array_key_exists("PeriodUnit",$param) and $param["PeriodUnit"] !== null) {
            $this->PeriodUnit = $param["PeriodUnit"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("SubResourceType",$param) and $param["SubResourceType"] !== null) {
            $this->SubResourceType = $param["SubResourceType"];
        }

        if (array_key_exists("UserScope",$param) and $param["UserScope"] !== null) {
            $this->UserScope = $param["UserScope"];
        }

        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }
    }
}
