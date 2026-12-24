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
 * ModifyAIGWCustomGuardrailPolicy request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getPolicyId() Obtain <p>Policy ID.</p>
 * @method void setPolicyId(string $PolicyId) Set <p>Policy ID.</p>
 * @method string getName() Obtain <p>Policy name, 1 to 64 characters in length.</p>
 * @method void setName(string $Name) Set <p>Policy name, 1 to 64 characters in length.</p>
 * @method string getDescription() Obtain <p>Policy description, up to 200 characters. Pass an empty string to clear it.</p>
 * @method void setDescription(string $Description) Set <p>Policy description, up to 200 characters. Pass an empty string to clear it.</p>
 * @method boolean getEnabled() Obtain <p>Whether to enable the policy.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Whether to enable the policy.</p>
 * @method CustomGuardrailServiceConfigPatch getServiceConfig() Obtain <p>Partial update configuration for the review service.</p>
 * @method void setServiceConfig(CustomGuardrailServiceConfigPatch $ServiceConfig) Set <p>Partial update configuration for the review service.</p>
 * @method CustomGuardrailAuthConfigPatch getAuthConfig() Obtain <p>Partial update configuration for review service authentication.</p>
 * @method void setAuthConfig(CustomGuardrailAuthConfigPatch $AuthConfig) Set <p>Partial update configuration for review service authentication.</p>
 * @method CustomGuardrailDecisionConfigPatch getDecisionConfig() Obtain <p>Partial update configuration for review response determination.</p>
 * @method void setDecisionConfig(CustomGuardrailDecisionConfigPatch $DecisionConfig) Set <p>Partial update configuration for review response determination.</p>
 * @method CustomGuardrailBehaviorConfigPatch getBehaviorConfig() Obtain <p>Partial update configuration for processing actions.</p>
 * @method void setBehaviorConfig(CustomGuardrailBehaviorConfigPatch $BehaviorConfig) Set <p>Partial update configuration for processing actions.</p>
 * @method CustomGuardrailFilterConfigPatch getFilterConfig() Obtain <p>Partial update configuration for filtering and sampling.</p>
 * @method void setFilterConfig(CustomGuardrailFilterConfigPatch $FilterConfig) Set <p>Partial update configuration for filtering and sampling.</p>
 * @method CustomGuardrailScopeInput getScope() Obtain <p>Resource binding scope: global or resource. When modifying, pass the new complete scope instead of appending incrementally.</p>
 * @method void setScope(CustomGuardrailScopeInput $Scope) Set <p>Resource binding scope: global or resource. When modifying, pass the new complete scope instead of appending incrementally.</p>
 */
class ModifyAIGWCustomGuardrailPolicyRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Policy ID.</p>
     */
    public $PolicyId;

    /**
     * @var string <p>Policy name, 1 to 64 characters in length.</p>
     */
    public $Name;

    /**
     * @var string <p>Policy description, up to 200 characters. Pass an empty string to clear it.</p>
     */
    public $Description;

    /**
     * @var boolean <p>Whether to enable the policy.</p>
     */
    public $Enabled;

    /**
     * @var CustomGuardrailServiceConfigPatch <p>Partial update configuration for the review service.</p>
     */
    public $ServiceConfig;

    /**
     * @var CustomGuardrailAuthConfigPatch <p>Partial update configuration for review service authentication.</p>
     */
    public $AuthConfig;

    /**
     * @var CustomGuardrailDecisionConfigPatch <p>Partial update configuration for review response determination.</p>
     */
    public $DecisionConfig;

    /**
     * @var CustomGuardrailBehaviorConfigPatch <p>Partial update configuration for processing actions.</p>
     */
    public $BehaviorConfig;

    /**
     * @var CustomGuardrailFilterConfigPatch <p>Partial update configuration for filtering and sampling.</p>
     */
    public $FilterConfig;

    /**
     * @var CustomGuardrailScopeInput <p>Resource binding scope: global or resource. When modifying, pass the new complete scope instead of appending incrementally.</p>
     */
    public $Scope;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $PolicyId <p>Policy ID.</p>
     * @param string $Name <p>Policy name, 1 to 64 characters in length.</p>
     * @param string $Description <p>Policy description, up to 200 characters. Pass an empty string to clear it.</p>
     * @param boolean $Enabled <p>Whether to enable the policy.</p>
     * @param CustomGuardrailServiceConfigPatch $ServiceConfig <p>Partial update configuration for the review service.</p>
     * @param CustomGuardrailAuthConfigPatch $AuthConfig <p>Partial update configuration for review service authentication.</p>
     * @param CustomGuardrailDecisionConfigPatch $DecisionConfig <p>Partial update configuration for review response determination.</p>
     * @param CustomGuardrailBehaviorConfigPatch $BehaviorConfig <p>Partial update configuration for processing actions.</p>
     * @param CustomGuardrailFilterConfigPatch $FilterConfig <p>Partial update configuration for filtering and sampling.</p>
     * @param CustomGuardrailScopeInput $Scope <p>Resource binding scope: global or resource. When modifying, pass the new complete scope instead of appending incrementally.</p>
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

        if (array_key_exists("PolicyId",$param) and $param["PolicyId"] !== null) {
            $this->PolicyId = $param["PolicyId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("ServiceConfig",$param) and $param["ServiceConfig"] !== null) {
            $this->ServiceConfig = new CustomGuardrailServiceConfigPatch();
            $this->ServiceConfig->deserialize($param["ServiceConfig"]);
        }

        if (array_key_exists("AuthConfig",$param) and $param["AuthConfig"] !== null) {
            $this->AuthConfig = new CustomGuardrailAuthConfigPatch();
            $this->AuthConfig->deserialize($param["AuthConfig"]);
        }

        if (array_key_exists("DecisionConfig",$param) and $param["DecisionConfig"] !== null) {
            $this->DecisionConfig = new CustomGuardrailDecisionConfigPatch();
            $this->DecisionConfig->deserialize($param["DecisionConfig"]);
        }

        if (array_key_exists("BehaviorConfig",$param) and $param["BehaviorConfig"] !== null) {
            $this->BehaviorConfig = new CustomGuardrailBehaviorConfigPatch();
            $this->BehaviorConfig->deserialize($param["BehaviorConfig"]);
        }

        if (array_key_exists("FilterConfig",$param) and $param["FilterConfig"] !== null) {
            $this->FilterConfig = new CustomGuardrailFilterConfigPatch();
            $this->FilterConfig->deserialize($param["FilterConfig"]);
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = new CustomGuardrailScopeInput();
            $this->Scope->deserialize($param["Scope"]);
        }
    }
}
