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
 * CreateAIGWCustomGuardrailPolicy request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getName() Obtain <p>Policy name, unique within the same gateway, 1 to 64 characters in length.</p>
 * @method void setName(string $Name) Set <p>Policy name, unique within the same gateway, 1 to 64 characters in length.</p>
 * @method CustomGuardrailServiceConfigInput getServiceConfig() Obtain <p>Review service configuration.</p>
 * @method void setServiceConfig(CustomGuardrailServiceConfigInput $ServiceConfig) Set <p>Review service configuration.</p>
 * @method CustomGuardrailDecisionConfigInput getDecisionConfig() Obtain <p>Review response determination configuration.</p>
 * @method void setDecisionConfig(CustomGuardrailDecisionConfigInput $DecisionConfig) Set <p>Review response determination configuration.</p>
 * @method CustomGuardrailScopeInput getScope() Obtain <p>Resource binding scope: global or resource. When modifying, pass the new complete scope instead of appending incrementally.</p>
 * @method void setScope(CustomGuardrailScopeInput $Scope) Set <p>Resource binding scope: global or resource. When modifying, pass the new complete scope instead of appending incrementally.</p>
 * @method CustomGuardrailAuthConfigInput getAuthConfig() Obtain <p>Required. The authentication type must be explicitly selected. For no authentication, enter {"AuthType":"none"}.</p>
 * @method void setAuthConfig(CustomGuardrailAuthConfigInput $AuthConfig) Set <p>Required. The authentication type must be explicitly selected. For no authentication, enter {"AuthType":"none"}.</p>
 * @method CustomGuardrailBehaviorConfigInput getBehaviorConfig() Obtain <p>Required. Direction, HandleAction, TimeoutMs, and FailureMode must all be explicitly specified.</p>
 * @method void setBehaviorConfig(CustomGuardrailBehaviorConfigInput $BehaviorConfig) Set <p>Required. Direction, HandleAction, TimeoutMs, and FailureMode must all be explicitly specified.</p>
 * @method string getDescription() Obtain <p>Policy description, up to 200 characters.</p>
 * @method void setDescription(string $Description) Set <p>Policy description, up to 200 characters.</p>
 * @method boolean getEnabled() Obtain <p>Whether to enable the policy. Default value: true.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Whether to enable the policy. Default value: true.</p>
 * @method CustomGuardrailFilterConfigInput getFilterConfig() Obtain <p>Filtering and sampling configuration.</p>
 * @method void setFilterConfig(CustomGuardrailFilterConfigInput $FilterConfig) Set <p>Filtering and sampling configuration.</p>
 */
class CreateAIGWCustomGuardrailPolicyRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Policy name, unique within the same gateway, 1 to 64 characters in length.</p>
     */
    public $Name;

    /**
     * @var CustomGuardrailServiceConfigInput <p>Review service configuration.</p>
     */
    public $ServiceConfig;

    /**
     * @var CustomGuardrailDecisionConfigInput <p>Review response determination configuration.</p>
     */
    public $DecisionConfig;

    /**
     * @var CustomGuardrailScopeInput <p>Resource binding scope: global or resource. When modifying, pass the new complete scope instead of appending incrementally.</p>
     */
    public $Scope;

    /**
     * @var CustomGuardrailAuthConfigInput <p>Required. The authentication type must be explicitly selected. For no authentication, enter {"AuthType":"none"}.</p>
     */
    public $AuthConfig;

    /**
     * @var CustomGuardrailBehaviorConfigInput <p>Required. Direction, HandleAction, TimeoutMs, and FailureMode must all be explicitly specified.</p>
     */
    public $BehaviorConfig;

    /**
     * @var string <p>Policy description, up to 200 characters.</p>
     */
    public $Description;

    /**
     * @var boolean <p>Whether to enable the policy. Default value: true.</p>
     */
    public $Enabled;

    /**
     * @var CustomGuardrailFilterConfigInput <p>Filtering and sampling configuration.</p>
     */
    public $FilterConfig;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $Name <p>Policy name, unique within the same gateway, 1 to 64 characters in length.</p>
     * @param CustomGuardrailServiceConfigInput $ServiceConfig <p>Review service configuration.</p>
     * @param CustomGuardrailDecisionConfigInput $DecisionConfig <p>Review response determination configuration.</p>
     * @param CustomGuardrailScopeInput $Scope <p>Resource binding scope: global or resource. When modifying, pass the new complete scope instead of appending incrementally.</p>
     * @param CustomGuardrailAuthConfigInput $AuthConfig <p>Required. The authentication type must be explicitly selected. For no authentication, enter {"AuthType":"none"}.</p>
     * @param CustomGuardrailBehaviorConfigInput $BehaviorConfig <p>Required. Direction, HandleAction, TimeoutMs, and FailureMode must all be explicitly specified.</p>
     * @param string $Description <p>Policy description, up to 200 characters.</p>
     * @param boolean $Enabled <p>Whether to enable the policy. Default value: true.</p>
     * @param CustomGuardrailFilterConfigInput $FilterConfig <p>Filtering and sampling configuration.</p>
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

        if (array_key_exists("ServiceConfig",$param) and $param["ServiceConfig"] !== null) {
            $this->ServiceConfig = new CustomGuardrailServiceConfigInput();
            $this->ServiceConfig->deserialize($param["ServiceConfig"]);
        }

        if (array_key_exists("DecisionConfig",$param) and $param["DecisionConfig"] !== null) {
            $this->DecisionConfig = new CustomGuardrailDecisionConfigInput();
            $this->DecisionConfig->deserialize($param["DecisionConfig"]);
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = new CustomGuardrailScopeInput();
            $this->Scope->deserialize($param["Scope"]);
        }

        if (array_key_exists("AuthConfig",$param) and $param["AuthConfig"] !== null) {
            $this->AuthConfig = new CustomGuardrailAuthConfigInput();
            $this->AuthConfig->deserialize($param["AuthConfig"]);
        }

        if (array_key_exists("BehaviorConfig",$param) and $param["BehaviorConfig"] !== null) {
            $this->BehaviorConfig = new CustomGuardrailBehaviorConfigInput();
            $this->BehaviorConfig->deserialize($param["BehaviorConfig"]);
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("FilterConfig",$param) and $param["FilterConfig"] !== null) {
            $this->FilterConfig = new CustomGuardrailFilterConfigInput();
            $this->FilterConfig->deserialize($param["FilterConfig"]);
        }
    }
}
