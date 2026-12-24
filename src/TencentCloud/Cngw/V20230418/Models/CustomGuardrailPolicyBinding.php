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
 * Runtime projection of custom security guardrails to Kong Route.
 *
 * @method string getResourceType() Obtain <p>Business resource type.</p>
 * @method void setResourceType(string $ResourceType) Set <p>Business resource type.</p>
 * @method string getResourceId() Obtain <p>Business resource ID.</p>
 * @method void setResourceId(string $ResourceId) Set <p>Business resource ID.</p>
 * @method string getResourceName() Obtain <p>Business resource name.</p>
 * @method void setResourceName(string $ResourceName) Set <p>Business resource name.</p>
 * @method string getPath() Obtain <p>Resource access path.</p>
 * @method void setPath(string $Path) Set <p>Resource access path.</p>
 * @method string getProtocol() Obtain <p>Data plane parsing protocol.</p>
 * @method void setProtocol(string $Protocol) Set <p>Data plane parsing protocol.</p>
 * @method string getRouteId() Obtain <p>Underlying Kong Route ID.</p>
 * @method void setRouteId(string $RouteId) Set <p>Underlying Kong Route ID.</p>
 * @method string getPluginId() Obtain <p>ID of the cngw-ai-custom-guardrail plugin instance bound to the Route. This field may not exist if the plugin is not projected, disabled, or fails to synchronize.</p>
 * @method void setPluginId(string $PluginId) Set <p>ID of the cngw-ai-custom-guardrail plugin instance bound to the Route. This field may not exist if the plugin is not projected, disabled, or fails to synchronize.</p>
 * @method string getSyncStatus() Obtain <p>Synchronization status. pending: pending synchronization. synced: this configuration synchronization is completed. partial: some resources failed. failed: failed. This field needs to be used together with FailedResources/SyncError. synced does not mean that end-to-end service verification is completed for all data plane instances.</p>
 * @method void setSyncStatus(string $SyncStatus) Set <p>Synchronization status. pending: pending synchronization. synced: this configuration synchronization is completed. partial: some resources failed. failed: failed. This field needs to be used together with FailedResources/SyncError. synced does not mean that end-to-end service verification is completed for all data plane instances.</p>
 * @method string getSyncError() Obtain <p>Summary of the last synchronization error.</p>
 * @method void setSyncError(string $SyncError) Set <p>Summary of the last synchronization error.</p>
 */
class CustomGuardrailPolicyBinding extends AbstractModel
{
    /**
     * @var string <p>Business resource type.</p>
     */
    public $ResourceType;

    /**
     * @var string <p>Business resource ID.</p>
     */
    public $ResourceId;

    /**
     * @var string <p>Business resource name.</p>
     */
    public $ResourceName;

    /**
     * @var string <p>Resource access path.</p>
     */
    public $Path;

    /**
     * @var string <p>Data plane parsing protocol.</p>
     */
    public $Protocol;

    /**
     * @var string <p>Underlying Kong Route ID.</p>
     */
    public $RouteId;

    /**
     * @var string <p>ID of the cngw-ai-custom-guardrail plugin instance bound to the Route. This field may not exist if the plugin is not projected, disabled, or fails to synchronize.</p>
     */
    public $PluginId;

    /**
     * @var string <p>Synchronization status. pending: pending synchronization. synced: this configuration synchronization is completed. partial: some resources failed. failed: failed. This field needs to be used together with FailedResources/SyncError. synced does not mean that end-to-end service verification is completed for all data plane instances.</p>
     */
    public $SyncStatus;

    /**
     * @var string <p>Summary of the last synchronization error.</p>
     */
    public $SyncError;

    /**
     * @param string $ResourceType <p>Business resource type.</p>
     * @param string $ResourceId <p>Business resource ID.</p>
     * @param string $ResourceName <p>Business resource name.</p>
     * @param string $Path <p>Resource access path.</p>
     * @param string $Protocol <p>Data plane parsing protocol.</p>
     * @param string $RouteId <p>Underlying Kong Route ID.</p>
     * @param string $PluginId <p>ID of the cngw-ai-custom-guardrail plugin instance bound to the Route. This field may not exist if the plugin is not projected, disabled, or fails to synchronize.</p>
     * @param string $SyncStatus <p>Synchronization status. pending: pending synchronization. synced: this configuration synchronization is completed. partial: some resources failed. failed: failed. This field needs to be used together with FailedResources/SyncError. synced does not mean that end-to-end service verification is completed for all data plane instances.</p>
     * @param string $SyncError <p>Summary of the last synchronization error.</p>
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
        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ResourceName",$param) and $param["ResourceName"] !== null) {
            $this->ResourceName = $param["ResourceName"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("RouteId",$param) and $param["RouteId"] !== null) {
            $this->RouteId = $param["RouteId"];
        }

        if (array_key_exists("PluginId",$param) and $param["PluginId"] !== null) {
            $this->PluginId = $param["PluginId"];
        }

        if (array_key_exists("SyncStatus",$param) and $param["SyncStatus"] !== null) {
            $this->SyncStatus = $param["SyncStatus"];
        }

        if (array_key_exists("SyncError",$param) and $param["SyncError"] !== null) {
            $this->SyncError = $param["SyncError"];
        }
    }
}
