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
 * Result of modifying a custom guardrail policy.
 *
 * @method boolean getSuccess() Obtain <p>Whether this configuration synchronization is fully successful. Even if the TencentCloud API does not return Response.Error, you still need to check this value, SyncStatus, and FailedResources.</p>
 * @method void setSuccess(boolean $Success) Set <p>Whether this configuration synchronization is fully successful. Even if the TencentCloud API does not return Response.Error, you still need to check this value, SyncStatus, and FailedResources.</p>
 * @method CustomGuardrailPolicy getPolicy() Obtain <p>Updated policy.</p>
 * @method void setPolicy(CustomGuardrailPolicy $Policy) Set <p>Updated policy.</p>
 * @method array getAddedResources() Obtain <p>Business resource references successfully synchronized this time. The Modify response does not return a strict incremental difference set.</p>
 * @method void setAddedResources(array $AddedResources) Set <p>Business resource references successfully synchronized this time. The Modify response does not return a strict incremental difference set.</p>
 * @method integer getRemovedCount() Obtain <p>Number of Route bindings removed compared with those before modification. A business resource can have multiple routes, so this number is not equal to the number of business resources.</p>
 * @method void setRemovedCount(integer $RemovedCount) Set <p>Number of Route bindings removed compared with those before modification. A business resource can have multiple routes, so this number is not equal to the number of business resources.</p>
 * @method array getFailedResources() Obtain <p>Failed resources and reasons. If this field is not empty, configuration synchronization still needs to be processed. Do not determine that all operations are successful based on HTTP 200.</p>
 * @method void setFailedResources(array $FailedResources) Set <p>Failed resources and reasons. If this field is not empty, configuration synchronization still needs to be processed. Do not determine that all operations are successful based on HTTP 200.</p>
 * @method string getSyncStatus() Obtain <p>Synchronization status. pending: pending synchronization. synced: this configuration synchronization is completed. partial: some resources failed. failed: failed. This field needs to be used together with FailedResources/SyncError. synced does not mean that end-to-end service verification is completed for all data plane instances.</p>
 * @method void setSyncStatus(string $SyncStatus) Set <p>Synchronization status. pending: pending synchronization. synced: this configuration synchronization is completed. partial: some resources failed. failed: failed. This field needs to be used together with FailedResources/SyncError. synced does not mean that end-to-end service verification is completed for all data plane instances.</p>
 */
class ModifyAIGWCustomGuardrailPolicyResult extends AbstractModel
{
    /**
     * @var boolean <p>Whether this configuration synchronization is fully successful. Even if the TencentCloud API does not return Response.Error, you still need to check this value, SyncStatus, and FailedResources.</p>
     */
    public $Success;

    /**
     * @var CustomGuardrailPolicy <p>Updated policy.</p>
     */
    public $Policy;

    /**
     * @var array <p>Business resource references successfully synchronized this time. The Modify response does not return a strict incremental difference set.</p>
     */
    public $AddedResources;

    /**
     * @var integer <p>Number of Route bindings removed compared with those before modification. A business resource can have multiple routes, so this number is not equal to the number of business resources.</p>
     */
    public $RemovedCount;

    /**
     * @var array <p>Failed resources and reasons. If this field is not empty, configuration synchronization still needs to be processed. Do not determine that all operations are successful based on HTTP 200.</p>
     */
    public $FailedResources;

    /**
     * @var string <p>Synchronization status. pending: pending synchronization. synced: this configuration synchronization is completed. partial: some resources failed. failed: failed. This field needs to be used together with FailedResources/SyncError. synced does not mean that end-to-end service verification is completed for all data plane instances.</p>
     */
    public $SyncStatus;

    /**
     * @param boolean $Success <p>Whether this configuration synchronization is fully successful. Even if the TencentCloud API does not return Response.Error, you still need to check this value, SyncStatus, and FailedResources.</p>
     * @param CustomGuardrailPolicy $Policy <p>Updated policy.</p>
     * @param array $AddedResources <p>Business resource references successfully synchronized this time. The Modify response does not return a strict incremental difference set.</p>
     * @param integer $RemovedCount <p>Number of Route bindings removed compared with those before modification. A business resource can have multiple routes, so this number is not equal to the number of business resources.</p>
     * @param array $FailedResources <p>Failed resources and reasons. If this field is not empty, configuration synchronization still needs to be processed. Do not determine that all operations are successful based on HTTP 200.</p>
     * @param string $SyncStatus <p>Synchronization status. pending: pending synchronization. synced: this configuration synchronization is completed. partial: some resources failed. failed: failed. This field needs to be used together with FailedResources/SyncError. synced does not mean that end-to-end service verification is completed for all data plane instances.</p>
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
        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("Policy",$param) and $param["Policy"] !== null) {
            $this->Policy = new CustomGuardrailPolicy();
            $this->Policy->deserialize($param["Policy"]);
        }

        if (array_key_exists("AddedResources",$param) and $param["AddedResources"] !== null) {
            $this->AddedResources = [];
            foreach ($param["AddedResources"] as $key => $value){
                $obj = new CustomGuardrailResourceRef();
                $obj->deserialize($value);
                array_push($this->AddedResources, $obj);
            }
        }

        if (array_key_exists("RemovedCount",$param) and $param["RemovedCount"] !== null) {
            $this->RemovedCount = $param["RemovedCount"];
        }

        if (array_key_exists("FailedResources",$param) and $param["FailedResources"] !== null) {
            $this->FailedResources = [];
            foreach ($param["FailedResources"] as $key => $value){
                $obj = new CustomGuardrailSyncFailure();
                $obj->deserialize($value);
                array_push($this->FailedResources, $obj);
            }
        }

        if (array_key_exists("SyncStatus",$param) and $param["SyncStatus"] !== null) {
            $this->SyncStatus = $param["SyncStatus"];
        }
    }
}
