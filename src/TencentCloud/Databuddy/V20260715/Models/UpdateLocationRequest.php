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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UpdateLocation request structure.
 *
 * @method string getLocationName() Obtain Storage location name. Required.
 * @method void setLocationName(string $LocationName) Set Storage location name. Required.
 * @method array getUpdates() Obtain List of operations for updating the location. Required.
 * @method void setUpdates(array $Updates) Set List of operations for updating the location. Required.
 * @method string getWorkspaceId() Obtain Unique id of the workspace where the call is made. Required.
 * @method void setWorkspaceId(string $WorkspaceId) Set Unique id of the workspace where the call is made. Required.
 * @method CosEventSubscription getFileEventSubscription() Obtain COS file event subscription configuration. Optional. If not set, the existing subscription remains unchanged (only effective for COS-type locations). If set, the system first resubscribes with the new configuration (overwrites for the same bucket, idempotent), and then updates the Location metadata. Used together with modify_file_event_subscription in Updates to express the on/off operation: if Updates contains this type and this field has a value, the subscription is enabled or edited; if Updates contains this type and this field is not set, the subscription is disabled; if Updates does not contain this type, the default semantics apply (not set means no change, set means overwrite).
 * @method void setFileEventSubscription(CosEventSubscription $FileEventSubscription) Set COS file event subscription configuration. Optional. If not set, the existing subscription remains unchanged (only effective for COS-type locations). If set, the system first resubscribes with the new configuration (overwrites for the same bucket, idempotent), and then updates the Location metadata. Used together with modify_file_event_subscription in Updates to express the on/off operation: if Updates contains this type and this field has a value, the subscription is enabled or edited; if Updates contains this type and this field is not set, the subscription is disabled; if Updates does not contain this type, the default semantics apply (not set means no change, set means overwrite).
 */
class UpdateLocationRequest extends AbstractModel
{
    /**
     * @var string Storage location name. Required.
     */
    public $LocationName;

    /**
     * @var array List of operations for updating the location. Required.
     */
    public $Updates;

    /**
     * @var string Unique id of the workspace where the call is made. Required.
     */
    public $WorkspaceId;

    /**
     * @var CosEventSubscription COS file event subscription configuration. Optional. If not set, the existing subscription remains unchanged (only effective for COS-type locations). If set, the system first resubscribes with the new configuration (overwrites for the same bucket, idempotent), and then updates the Location metadata. Used together with modify_file_event_subscription in Updates to express the on/off operation: if Updates contains this type and this field has a value, the subscription is enabled or edited; if Updates contains this type and this field is not set, the subscription is disabled; if Updates does not contain this type, the default semantics apply (not set means no change, set means overwrite).
     */
    public $FileEventSubscription;

    /**
     * @param string $LocationName Storage location name. Required.
     * @param array $Updates List of operations for updating the location. Required.
     * @param string $WorkspaceId Unique id of the workspace where the call is made. Required.
     * @param CosEventSubscription $FileEventSubscription COS file event subscription configuration. Optional. If not set, the existing subscription remains unchanged (only effective for COS-type locations). If set, the system first resubscribes with the new configuration (overwrites for the same bucket, idempotent), and then updates the Location metadata. Used together with modify_file_event_subscription in Updates to express the on/off operation: if Updates contains this type and this field has a value, the subscription is enabled or edited; if Updates contains this type and this field is not set, the subscription is disabled; if Updates does not contain this type, the default semantics apply (not set means no change, set means overwrite).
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
        if (array_key_exists("LocationName",$param) and $param["LocationName"] !== null) {
            $this->LocationName = $param["LocationName"];
        }

        if (array_key_exists("Updates",$param) and $param["Updates"] !== null) {
            $this->Updates = [];
            foreach ($param["Updates"] as $key => $value){
                $obj = new LocationUpdate();
                $obj->deserialize($value);
                array_push($this->Updates, $obj);
            }
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("FileEventSubscription",$param) and $param["FileEventSubscription"] !== null) {
            $this->FileEventSubscription = new CosEventSubscription();
            $this->FileEventSubscription->deserialize($param["FileEventSubscription"]);
        }
    }
}
