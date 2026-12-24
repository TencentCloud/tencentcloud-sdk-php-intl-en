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
 * Result of querying the custom guardrail policy details.
 *
 * @method string getPolicyId() Obtain <p>Policy ID.</p>
 * @method void setPolicyId(string $PolicyId) Set <p>Policy ID.</p>
 * @method string getName() Obtain <p>Policy name.</p>
 * @method void setName(string $Name) Set <p>Policy name.</p>
 * @method string getDescription() Obtain <p>Policy description.</p>
 * @method void setDescription(string $Description) Set <p>Policy description.</p>
 * @method boolean getEnabled() Obtain <p>Expected enablement status of the policy. To check whether it actually takes effect, check EffectiveEnabled and SyncStatus.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Expected enablement status of the policy. To check whether it actually takes effect, check EffectiveEnabled and SyncStatus.</p>
 * @method boolean getEffectiveEnabled() Obtain <p>Current control plane calculated value. It is true when Enabled=true and SyncStatus=synced. It does not mean that a real service request has passed review, nor does it replace DP synchronization/link verification.</p>
 * @method void setEffectiveEnabled(boolean $EffectiveEnabled) Set <p>Current control plane calculated value. It is true when Enabled=true and SyncStatus=synced. It does not mean that a real service request has passed review, nor does it replace DP synchronization/link verification.</p>
 * @method CustomGuardrailServiceConfig getServiceConfig() Obtain <p>Review service configuration.</p>
 * @method void setServiceConfig(CustomGuardrailServiceConfig $ServiceConfig) Set <p>Review service configuration.</p>
 * @method CustomGuardrailAuthConfig getAuthConfig() Obtain <p>Desensitized view for review engine authentication. Only the authentication type, Header name, and key existence status are returned. ApiKey is not returned.</p>
 * @method void setAuthConfig(CustomGuardrailAuthConfig $AuthConfig) Set <p>Desensitized view for review engine authentication. Only the authentication type, Header name, and key existence status are returned. ApiKey is not returned.</p>
 * @method CustomGuardrailDecisionConfig getDecisionConfig() Obtain <p>Review response determination configuration.</p>
 * @method void setDecisionConfig(CustomGuardrailDecisionConfig $DecisionConfig) Set <p>Review response determination configuration.</p>
 * @method CustomGuardrailBehaviorConfig getBehaviorConfig() Obtain <p>Processing action configuration.</p>
 * @method void setBehaviorConfig(CustomGuardrailBehaviorConfig $BehaviorConfig) Set <p>Processing action configuration.</p>
 * @method CustomGuardrailFilterConfig getFilterConfig() Obtain <p>Filtering and sampling configuration.</p>
 * @method void setFilterConfig(CustomGuardrailFilterConfig $FilterConfig) Set <p>Filtering and sampling configuration.</p>
 * @method CustomGuardrailScope getScope() Obtain <p>Effective scope.</p>
 * @method void setScope(CustomGuardrailScope $Scope) Set <p>Effective scope.</p>
 * @method array getBindings() Obtain <p>Binding and plugin projection information from the business resource to Kong Route. One business resource may correspond to multiple Routes.</p>
 * @method void setBindings(array $Bindings) Set <p>Binding and plugin projection information from the business resource to Kong Route. One business resource may correspond to multiple Routes.</p>
 * @method string getSyncStatus() Obtain <p>Synchronization status. pending: pending synchronization. synced: this configuration synchronization is completed. partial: some resources failed. failed: failed. This field needs to be used together with FailedResources/SyncError. synced does not mean that end-to-end service verification is completed for all data plane instances.</p>
 * @method void setSyncStatus(string $SyncStatus) Set <p>Synchronization status. pending: pending synchronization. synced: this configuration synchronization is completed. partial: some resources failed. failed: failed. This field needs to be used together with FailedResources/SyncError. synced does not mean that end-to-end service verification is completed for all data plane instances.</p>
 * @method string getSyncError() Obtain <p>Summary of configuration synchronization errors. This field may be omitted if there are no errors.</p>
 * @method void setSyncError(string $SyncError) Set <p>Summary of configuration synchronization errors. This field may be omitted if there are no errors.</p>
 * @method string getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p>
 * @method string getModificationTime() Obtain <p>Last modification time.</p>
 * @method void setModificationTime(string $ModificationTime) Set <p>Last modification time.</p>
 */
class DescribeAIGWCustomGuardrailPolicyResult extends AbstractModel
{
    /**
     * @var string <p>Policy ID.</p>
     */
    public $PolicyId;

    /**
     * @var string <p>Policy name.</p>
     */
    public $Name;

    /**
     * @var string <p>Policy description.</p>
     */
    public $Description;

    /**
     * @var boolean <p>Expected enablement status of the policy. To check whether it actually takes effect, check EffectiveEnabled and SyncStatus.</p>
     */
    public $Enabled;

    /**
     * @var boolean <p>Current control plane calculated value. It is true when Enabled=true and SyncStatus=synced. It does not mean that a real service request has passed review, nor does it replace DP synchronization/link verification.</p>
     */
    public $EffectiveEnabled;

    /**
     * @var CustomGuardrailServiceConfig <p>Review service configuration.</p>
     */
    public $ServiceConfig;

    /**
     * @var CustomGuardrailAuthConfig <p>Desensitized view for review engine authentication. Only the authentication type, Header name, and key existence status are returned. ApiKey is not returned.</p>
     */
    public $AuthConfig;

    /**
     * @var CustomGuardrailDecisionConfig <p>Review response determination configuration.</p>
     */
    public $DecisionConfig;

    /**
     * @var CustomGuardrailBehaviorConfig <p>Processing action configuration.</p>
     */
    public $BehaviorConfig;

    /**
     * @var CustomGuardrailFilterConfig <p>Filtering and sampling configuration.</p>
     */
    public $FilterConfig;

    /**
     * @var CustomGuardrailScope <p>Effective scope.</p>
     */
    public $Scope;

    /**
     * @var array <p>Binding and plugin projection information from the business resource to Kong Route. One business resource may correspond to multiple Routes.</p>
     */
    public $Bindings;

    /**
     * @var string <p>Synchronization status. pending: pending synchronization. synced: this configuration synchronization is completed. partial: some resources failed. failed: failed. This field needs to be used together with FailedResources/SyncError. synced does not mean that end-to-end service verification is completed for all data plane instances.</p>
     */
    public $SyncStatus;

    /**
     * @var string <p>Summary of configuration synchronization errors. This field may be omitted if there are no errors.</p>
     */
    public $SyncError;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Last modification time.</p>
     */
    public $ModificationTime;

    /**
     * @param string $PolicyId <p>Policy ID.</p>
     * @param string $Name <p>Policy name.</p>
     * @param string $Description <p>Policy description.</p>
     * @param boolean $Enabled <p>Expected enablement status of the policy. To check whether it actually takes effect, check EffectiveEnabled and SyncStatus.</p>
     * @param boolean $EffectiveEnabled <p>Current control plane calculated value. It is true when Enabled=true and SyncStatus=synced. It does not mean that a real service request has passed review, nor does it replace DP synchronization/link verification.</p>
     * @param CustomGuardrailServiceConfig $ServiceConfig <p>Review service configuration.</p>
     * @param CustomGuardrailAuthConfig $AuthConfig <p>Desensitized view for review engine authentication. Only the authentication type, Header name, and key existence status are returned. ApiKey is not returned.</p>
     * @param CustomGuardrailDecisionConfig $DecisionConfig <p>Review response determination configuration.</p>
     * @param CustomGuardrailBehaviorConfig $BehaviorConfig <p>Processing action configuration.</p>
     * @param CustomGuardrailFilterConfig $FilterConfig <p>Filtering and sampling configuration.</p>
     * @param CustomGuardrailScope $Scope <p>Effective scope.</p>
     * @param array $Bindings <p>Binding and plugin projection information from the business resource to Kong Route. One business resource may correspond to multiple Routes.</p>
     * @param string $SyncStatus <p>Synchronization status. pending: pending synchronization. synced: this configuration synchronization is completed. partial: some resources failed. failed: failed. This field needs to be used together with FailedResources/SyncError. synced does not mean that end-to-end service verification is completed for all data plane instances.</p>
     * @param string $SyncError <p>Summary of configuration synchronization errors. This field may be omitted if there are no errors.</p>
     * @param string $CreateTime <p>Creation time.</p>
     * @param string $ModificationTime <p>Last modification time.</p>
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

        if (array_key_exists("EffectiveEnabled",$param) and $param["EffectiveEnabled"] !== null) {
            $this->EffectiveEnabled = $param["EffectiveEnabled"];
        }

        if (array_key_exists("ServiceConfig",$param) and $param["ServiceConfig"] !== null) {
            $this->ServiceConfig = new CustomGuardrailServiceConfig();
            $this->ServiceConfig->deserialize($param["ServiceConfig"]);
        }

        if (array_key_exists("AuthConfig",$param) and $param["AuthConfig"] !== null) {
            $this->AuthConfig = new CustomGuardrailAuthConfig();
            $this->AuthConfig->deserialize($param["AuthConfig"]);
        }

        if (array_key_exists("DecisionConfig",$param) and $param["DecisionConfig"] !== null) {
            $this->DecisionConfig = new CustomGuardrailDecisionConfig();
            $this->DecisionConfig->deserialize($param["DecisionConfig"]);
        }

        if (array_key_exists("BehaviorConfig",$param) and $param["BehaviorConfig"] !== null) {
            $this->BehaviorConfig = new CustomGuardrailBehaviorConfig();
            $this->BehaviorConfig->deserialize($param["BehaviorConfig"]);
        }

        if (array_key_exists("FilterConfig",$param) and $param["FilterConfig"] !== null) {
            $this->FilterConfig = new CustomGuardrailFilterConfig();
            $this->FilterConfig->deserialize($param["FilterConfig"]);
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = new CustomGuardrailScope();
            $this->Scope->deserialize($param["Scope"]);
        }

        if (array_key_exists("Bindings",$param) and $param["Bindings"] !== null) {
            $this->Bindings = [];
            foreach ($param["Bindings"] as $key => $value){
                $obj = new CustomGuardrailPolicyBinding();
                $obj->deserialize($value);
                array_push($this->Bindings, $obj);
            }
        }

        if (array_key_exists("SyncStatus",$param) and $param["SyncStatus"] !== null) {
            $this->SyncStatus = $param["SyncStatus"];
        }

        if (array_key_exists("SyncError",$param) and $param["SyncError"] !== null) {
            $this->SyncError = $param["SyncError"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModificationTime",$param) and $param["ModificationTime"] !== null) {
            $this->ModificationTime = $param["ModificationTime"];
        }
    }
}
