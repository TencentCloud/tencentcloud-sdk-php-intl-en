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
 * Consumer group structure.
 *
 * @method string getConsumerGroupId() Obtain <p>Group id.</p>
 * @method void setConsumerGroupId(string $ConsumerGroupId) Set <p>Group id.</p>
 * @method string getName() Obtain <p>Name.</p>
 * @method void setName(string $Name) Set <p>Name.</p>
 * @method string getStatus() Obtain <p>Status: Disable/Enable.</p>
 * @method void setStatus(string $Status) Set <p>Status: Disable/Enable.</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method string getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p>
 * @method string getModifyTime() Obtain <p>Update time yyyy-MM-dd hh:mm:ss</p>
 * @method void setModifyTime(string $ModifyTime) Set <p>Update time yyyy-MM-dd hh:mm:ss</p>
 * @method integer getBindCount() Obtain <p>Number of bound consumers.</p>
 * @method void setBindCount(integer $BindCount) Set <p>Number of bound consumers.</p>
 * @method string getSyncStatus() Obtain <p>Synchronization status.</p><p>Enumeration values:</p><ul><li>Fail: Failed</li><li>Succes: Succeeded</li></ul>
 * @method void setSyncStatus(string $SyncStatus) Set <p>Synchronization status.</p><p>Enumeration values:</p><ul><li>Fail: Failed</li><li>Succes: Succeeded</li></ul>
 * @method string getSourceType() Obtain <p>Resource type.</p><p>Enumeration values:</p><ul><li>Public: Public</li><li>Private: Private</li><li>SourceDeleted: Source deleted</li></ul>
 * @method void setSourceType(string $SourceType) Set <p>Resource type.</p><p>Enumeration values:</p><ul><li>Public: Public</li><li>Private: Private</li><li>SourceDeleted: Source deleted</li></ul>
 * @method string getSyncedVersion() Obtain <p>Synchronization version.</p>
 * @method void setSyncedVersion(string $SyncedVersion) Set <p>Synchronization version.</p>
 * @method string getExternalId() Obtain <p>Read-only external identifier of the retained organization department. Returned only for SoftDeleted objects. Used for subsequent deletion checks and not displayed on the basic information page.</p>
 * @method void setExternalId(string $ExternalId) Set <p>Read-only external identifier of the retained organization department. Returned only for SoftDeleted objects. Used for subsequent deletion checks and not displayed on the basic information page.</p>
 * @method AIGWModelScope getModelScope() Obtain <p>Available scope of models in the group.</p>
 * @method void setModelScope(AIGWModelScope $ModelScope) Set <p>Available scope of models in the group.</p>
 * @method array getEffectiveAllowedModels() Obtain <p>Effective model + provider details.</p>
 * @method void setEffectiveAllowedModels(array $EffectiveAllowedModels) Set <p>Effective model + provider details.</p>
 */
class CNAPIGwConsumerGroup extends AbstractModel
{
    /**
     * @var string <p>Group id.</p>
     */
    public $ConsumerGroupId;

    /**
     * @var string <p>Name.</p>
     */
    public $Name;

    /**
     * @var string <p>Status: Disable/Enable.</p>
     */
    public $Status;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Update time yyyy-MM-dd hh:mm:ss</p>
     */
    public $ModifyTime;

    /**
     * @var integer <p>Number of bound consumers.</p>
     */
    public $BindCount;

    /**
     * @var string <p>Synchronization status.</p><p>Enumeration values:</p><ul><li>Fail: Failed</li><li>Succes: Succeeded</li></ul>
     */
    public $SyncStatus;

    /**
     * @var string <p>Resource type.</p><p>Enumeration values:</p><ul><li>Public: Public</li><li>Private: Private</li><li>SourceDeleted: Source deleted</li></ul>
     */
    public $SourceType;

    /**
     * @var string <p>Synchronization version.</p>
     */
    public $SyncedVersion;

    /**
     * @var string <p>Read-only external identifier of the retained organization department. Returned only for SoftDeleted objects. Used for subsequent deletion checks and not displayed on the basic information page.</p>
     */
    public $ExternalId;

    /**
     * @var AIGWModelScope <p>Available scope of models in the group.</p>
     */
    public $ModelScope;

    /**
     * @var array <p>Effective model + provider details.</p>
     */
    public $EffectiveAllowedModels;

    /**
     * @param string $ConsumerGroupId <p>Group id.</p>
     * @param string $Name <p>Name.</p>
     * @param string $Status <p>Status: Disable/Enable.</p>
     * @param string $Description <p>Description.</p>
     * @param string $CreateTime <p>Creation time.</p>
     * @param string $ModifyTime <p>Update time yyyy-MM-dd hh:mm:ss</p>
     * @param integer $BindCount <p>Number of bound consumers.</p>
     * @param string $SyncStatus <p>Synchronization status.</p><p>Enumeration values:</p><ul><li>Fail: Failed</li><li>Succes: Succeeded</li></ul>
     * @param string $SourceType <p>Resource type.</p><p>Enumeration values:</p><ul><li>Public: Public</li><li>Private: Private</li><li>SourceDeleted: Source deleted</li></ul>
     * @param string $SyncedVersion <p>Synchronization version.</p>
     * @param string $ExternalId <p>Read-only external identifier of the retained organization department. Returned only for SoftDeleted objects. Used for subsequent deletion checks and not displayed on the basic information page.</p>
     * @param AIGWModelScope $ModelScope <p>Available scope of models in the group.</p>
     * @param array $EffectiveAllowedModels <p>Effective model + provider details.</p>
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

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("BindCount",$param) and $param["BindCount"] !== null) {
            $this->BindCount = $param["BindCount"];
        }

        if (array_key_exists("SyncStatus",$param) and $param["SyncStatus"] !== null) {
            $this->SyncStatus = $param["SyncStatus"];
        }

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }

        if (array_key_exists("SyncedVersion",$param) and $param["SyncedVersion"] !== null) {
            $this->SyncedVersion = $param["SyncedVersion"];
        }

        if (array_key_exists("ExternalId",$param) and $param["ExternalId"] !== null) {
            $this->ExternalId = $param["ExternalId"];
        }

        if (array_key_exists("ModelScope",$param) and $param["ModelScope"] !== null) {
            $this->ModelScope = new AIGWModelScope();
            $this->ModelScope->deserialize($param["ModelScope"]);
        }

        if (array_key_exists("EffectiveAllowedModels",$param) and $param["EffectiveAllowedModels"] !== null) {
            $this->EffectiveAllowedModels = [];
            foreach ($param["EffectiveAllowedModels"] as $key => $value){
                $obj = new AIGWAllowedModel();
                $obj->deserialize($value);
                array_push($this->EffectiveAllowedModels, $obj);
            }
        }
    }
}
