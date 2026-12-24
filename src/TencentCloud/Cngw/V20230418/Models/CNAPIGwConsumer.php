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
 * Consumer structure.
 *
 * @method string getConsumerId() Obtain <p>Consumer ID.</p>
 * @method void setConsumerId(string $ConsumerId) Set <p>Consumer ID.</p>
 * @method string getName() Obtain <p>Name.</p>
 * @method void setName(string $Name) Set <p>Name.</p>
 * @method string getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p>
 * @method string getModifyTime() Obtain <p>Update time yyyy-MM-dd hh:mm:ss</p>
 * @method void setModifyTime(string $ModifyTime) Set <p>Update time yyyy-MM-dd hh:mm:ss</p>
 * @method string getPriority() Obtain <p>Consumer priority.</p><p>Enumeration values:</p><ul><li>High: High priority</li><li>Medium: Medium priority</li><li>Low: Low priority</li></ul>
 * @method void setPriority(string $Priority) Set <p>Consumer priority.</p><p>Enumeration values:</p><ul><li>High: High priority</li><li>Medium: Medium priority</li><li>Low: Low priority</li></ul>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method array getConsumerGroups() Obtain <p>Consumer group.</p>
 * @method void setConsumerGroups(array $ConsumerGroups) Set <p>Consumer group.</p>
 * @method string getSyncStatus() Obtain <p>Synchronization status.</p><p>Enumeration values:</p><ul><li>Fail: Failed</li></ul>
 * @method void setSyncStatus(string $SyncStatus) Set <p>Synchronization status.</p><p>Enumeration values:</p><ul><li>Fail: Failed</li></ul>
 * @method string getSourceType() Obtain <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelService: Model service</li><li>Consumer: Consumer</li><li>SecretKey: Secret key</li></ul>
 * @method void setSourceType(string $SourceType) Set <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelService: Model service</li><li>Consumer: Consumer</li><li>SecretKey: Secret key</li></ul>
 * @method string getSyncedVersion() Obtain <p>Synchronization version.</p>
 * @method void setSyncedVersion(string $SyncedVersion) Set <p>Synchronization version.</p>
 * @method string getDisplayName() Obtain <p>Display name of the consumer. The directory synchronization object can be different from the login name.</p>
 * @method void setDisplayName(string $DisplayName) Set <p>Display name of the consumer. The directory synchronization object can be different from the login name.</p>
 * @method string getUserName() Obtain <p>Consumer login name.</p>
 * @method void setUserName(string $UserName) Set <p>Consumer login name.</p>
 * @method string getStatus() Obtain <p>Directory consumer status: active / disabled / soft_deleted. The original values of the existing API are retained and not converted to AIGW enums.</p>
 * @method void setStatus(string $Status) Set <p>Directory consumer status: active / disabled / soft_deleted. The original values of the existing API are retained and not converted to AIGW enums.</p>
 * @method string getOrigin() Obtain <p>Consumer source: manual / sync. Directory isolation and read-only rules for synchronization objects are retained.</p>
 * @method void setOrigin(string $Origin) Set <p>Consumer source: manual / sync. Directory isolation and read-only rules for synchronization objects are retained.</p>
 * @method string getSyncSourceId() Obtain <p>ID of the synchronization source that created this consumer. This can be empty for manual consumers.</p>
 * @method void setSyncSourceId(string $SyncSourceId) Set <p>ID of the synchronization source that created this consumer. This can be empty for manual consumers.</p>
 * @method string getExternalId() Obtain <p>Stable identifier of the object in the external directory. This can be empty for manual consumers.</p>
 * @method void setExternalId(string $ExternalId) Set <p>Stable identifier of the object in the external directory. This can be empty for manual consumers.</p>
 * @method AIGWModelScope getModelScope() Obtain <p>Available scope of the model.</p>
 * @method void setModelScope(AIGWModelScope $ModelScope) Set <p>Available scope of the model.</p>
 * @method array getEffectiveAllowedModels() Obtain <p>Effective model + provider details.</p>
 * @method void setEffectiveAllowedModels(array $EffectiveAllowedModels) Set <p>Effective model + provider details.</p>
 * @method AIGWConsumerModelScope getConsumerInheritModelScope() Obtain <p>Model scope inherited from the consumer group.</p>
 * @method void setConsumerInheritModelScope(AIGWConsumerModelScope $ConsumerInheritModelScope) Set <p>Model scope inherited from the consumer group.</p>
 */
class CNAPIGwConsumer extends AbstractModel
{
    /**
     * @var string <p>Consumer ID.</p>
     */
    public $ConsumerId;

    /**
     * @var string <p>Name.</p>
     */
    public $Name;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Update time yyyy-MM-dd hh:mm:ss</p>
     */
    public $ModifyTime;

    /**
     * @var string <p>Consumer priority.</p><p>Enumeration values:</p><ul><li>High: High priority</li><li>Medium: Medium priority</li><li>Low: Low priority</li></ul>
     */
    public $Priority;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var array <p>Consumer group.</p>
     */
    public $ConsumerGroups;

    /**
     * @var string <p>Synchronization status.</p><p>Enumeration values:</p><ul><li>Fail: Failed</li></ul>
     */
    public $SyncStatus;

    /**
     * @var string <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelService: Model service</li><li>Consumer: Consumer</li><li>SecretKey: Secret key</li></ul>
     */
    public $SourceType;

    /**
     * @var string <p>Synchronization version.</p>
     */
    public $SyncedVersion;

    /**
     * @var string <p>Display name of the consumer. The directory synchronization object can be different from the login name.</p>
     */
    public $DisplayName;

    /**
     * @var string <p>Consumer login name.</p>
     */
    public $UserName;

    /**
     * @var string <p>Directory consumer status: active / disabled / soft_deleted. The original values of the existing API are retained and not converted to AIGW enums.</p>
     */
    public $Status;

    /**
     * @var string <p>Consumer source: manual / sync. Directory isolation and read-only rules for synchronization objects are retained.</p>
     */
    public $Origin;

    /**
     * @var string <p>ID of the synchronization source that created this consumer. This can be empty for manual consumers.</p>
     */
    public $SyncSourceId;

    /**
     * @var string <p>Stable identifier of the object in the external directory. This can be empty for manual consumers.</p>
     */
    public $ExternalId;

    /**
     * @var AIGWModelScope <p>Available scope of the model.</p>
     */
    public $ModelScope;

    /**
     * @var array <p>Effective model + provider details.</p>
     */
    public $EffectiveAllowedModels;

    /**
     * @var AIGWConsumerModelScope <p>Model scope inherited from the consumer group.</p>
     */
    public $ConsumerInheritModelScope;

    /**
     * @param string $ConsumerId <p>Consumer ID.</p>
     * @param string $Name <p>Name.</p>
     * @param string $CreateTime <p>Creation time.</p>
     * @param string $ModifyTime <p>Update time yyyy-MM-dd hh:mm:ss</p>
     * @param string $Priority <p>Consumer priority.</p><p>Enumeration values:</p><ul><li>High: High priority</li><li>Medium: Medium priority</li><li>Low: Low priority</li></ul>
     * @param string $Description <p>Description.</p>
     * @param array $ConsumerGroups <p>Consumer group.</p>
     * @param string $SyncStatus <p>Synchronization status.</p><p>Enumeration values:</p><ul><li>Fail: Failed</li></ul>
     * @param string $SourceType <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelService: Model service</li><li>Consumer: Consumer</li><li>SecretKey: Secret key</li></ul>
     * @param string $SyncedVersion <p>Synchronization version.</p>
     * @param string $DisplayName <p>Display name of the consumer. The directory synchronization object can be different from the login name.</p>
     * @param string $UserName <p>Consumer login name.</p>
     * @param string $Status <p>Directory consumer status: active / disabled / soft_deleted. The original values of the existing API are retained and not converted to AIGW enums.</p>
     * @param string $Origin <p>Consumer source: manual / sync. Directory isolation and read-only rules for synchronization objects are retained.</p>
     * @param string $SyncSourceId <p>ID of the synchronization source that created this consumer. This can be empty for manual consumers.</p>
     * @param string $ExternalId <p>Stable identifier of the object in the external directory. This can be empty for manual consumers.</p>
     * @param AIGWModelScope $ModelScope <p>Available scope of the model.</p>
     * @param array $EffectiveAllowedModels <p>Effective model + provider details.</p>
     * @param AIGWConsumerModelScope $ConsumerInheritModelScope <p>Model scope inherited from the consumer group.</p>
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
        if (array_key_exists("ConsumerId",$param) and $param["ConsumerId"] !== null) {
            $this->ConsumerId = $param["ConsumerId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("Priority",$param) and $param["Priority"] !== null) {
            $this->Priority = $param["Priority"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ConsumerGroups",$param) and $param["ConsumerGroups"] !== null) {
            $this->ConsumerGroups = [];
            foreach ($param["ConsumerGroups"] as $key => $value){
                $obj = new CNAPIGwConsumerGroup();
                $obj->deserialize($value);
                array_push($this->ConsumerGroups, $obj);
            }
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

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Origin",$param) and $param["Origin"] !== null) {
            $this->Origin = $param["Origin"];
        }

        if (array_key_exists("SyncSourceId",$param) and $param["SyncSourceId"] !== null) {
            $this->SyncSourceId = $param["SyncSourceId"];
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

        if (array_key_exists("ConsumerInheritModelScope",$param) and $param["ConsumerInheritModelScope"] !== null) {
            $this->ConsumerInheritModelScope = new AIGWConsumerModelScope();
            $this->ConsumerInheritModelScope->deserialize($param["ConsumerInheritModelScope"]);
        }
    }
}
