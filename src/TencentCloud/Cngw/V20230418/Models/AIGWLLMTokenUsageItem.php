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
 * Query result of Token usage for a single consumer.
 *
 * @method string getConsumerId() Obtain <p>Consumer Id.</p>
 * @method void setConsumerId(string $ConsumerId) Set <p>Consumer Id.</p>
 * @method string getConsumerName() Obtain <p>Consumer name.</p>
 * @method void setConsumerName(string $ConsumerName) Set <p>Consumer name.</p>
 * @method array getConsumerGroups() Obtain <p>List of consumer group information.</p>
 * @method void setConsumerGroups(array $ConsumerGroups) Set <p>List of consumer group information.</p>
 * @method string getModelServiceId() Obtain <p>ModelService ID.</p>
 * @method void setModelServiceId(string $ModelServiceId) Set <p>ModelService ID.</p>
 * @method string getModelServiceName() Obtain <p>ModelService name.</p>
 * @method void setModelServiceName(string $ModelServiceName) Set <p>ModelService name.</p>
 * @method integer getInputTokens() Obtain <p>Number of input tokens (including cached tokens).</p>
 * @method void setInputTokens(integer $InputTokens) Set <p>Number of input tokens (including cached tokens).</p>
 * @method integer getCacheReadInputTokens() Obtain <p>Number of cached input tokens.</p>
 * @method void setCacheReadInputTokens(integer $CacheReadInputTokens) Set <p>Number of cached input tokens.</p>
 * @method integer getOutputTokens() Obtain <p>Number of output tokens.</p>
 * @method void setOutputTokens(integer $OutputTokens) Set <p>Number of output tokens.</p>
 * @method integer getTotalTokens() Obtain <p>Total number of tokens consumed.</p>
 * @method void setTotalTokens(integer $TotalTokens) Set <p>Total number of tokens consumed.</p>
 * @method integer getRequestCount() Obtain <p>Total number of requests.</p>
 * @method void setRequestCount(integer $RequestCount) Set <p>Total number of requests.</p>
 * @method string getCost() Obtain <p>Cost.</p>
 * @method void setCost(string $Cost) Set <p>Cost.</p>
 * @method string getCurrency() Obtain <p>Cost currency unit.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul><p>Currently, only CNY is supported.</p>
 * @method void setCurrency(string $Currency) Set <p>Cost currency unit.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul><p>Currently, only CNY is supported.</p>
 * @method array getDimensionList() Obtain <p>Dimension key-value pairs aggregated by Dimension. This field is not returned if Dimension is not specified.</p><p>Key order:</p><ul><li>SecretKey: SecretKeyId, SecretKeyName</li><li>Model: ModelName</li><li>ModelAPI: ModelAPIId, ModelAPIName</li><li>ModelService: ModelServiceId, ModelServiceName</li><li>Consumer: ConsumerId, ConsumerName, ConsumerGroupId, ConsumerGroupName, ConsumerGroupPath</li><li>ConsumerGroup group row: ConsumerGroupId, ConsumerGroupName, MemberCount, ConsumerGroupPath</li></ul><p>Starting from version 3.9.8, the ConsumerGroupId, ConsumerGroupName, and ConsumerGroupPath arrays in consumer rows correspond by index, indicating all current direct groups without filtering by IsPrimary. If no group is associated, [] is returned. In group rows, MemberCount indicates the deduplicated number of existing consumers that are not soft-deleted under the current node and its descendants, rather than the number of historically active consumers. If the count is known to be zero, ["0"] is returned; if unknown, [] is returned. The path comes from the current Kong CP directory. For multiple parent nodes, a deterministic display path is used. If metadata is missing, the name falls back to the ID, and the path is []. Earlier versions retain the original fields and omit ConsumerGroupPath.</p><p>For the User dimension, the end user ID is returned through UserId.</p>
 * @method void setDimensionList(array $DimensionList) Set <p>Dimension key-value pairs aggregated by Dimension. This field is not returned if Dimension is not specified.</p><p>Key order:</p><ul><li>SecretKey: SecretKeyId, SecretKeyName</li><li>Model: ModelName</li><li>ModelAPI: ModelAPIId, ModelAPIName</li><li>ModelService: ModelServiceId, ModelServiceName</li><li>Consumer: ConsumerId, ConsumerName, ConsumerGroupId, ConsumerGroupName, ConsumerGroupPath</li><li>ConsumerGroup group row: ConsumerGroupId, ConsumerGroupName, MemberCount, ConsumerGroupPath</li></ul><p>Starting from version 3.9.8, the ConsumerGroupId, ConsumerGroupName, and ConsumerGroupPath arrays in consumer rows correspond by index, indicating all current direct groups without filtering by IsPrimary. If no group is associated, [] is returned. In group rows, MemberCount indicates the deduplicated number of existing consumers that are not soft-deleted under the current node and its descendants, rather than the number of historically active consumers. If the count is known to be zero, ["0"] is returned; if unknown, [] is returned. The path comes from the current Kong CP directory. For multiple parent nodes, a deterministic display path is used. If metadata is missing, the name falls back to the ID, and the path is []. Earlier versions retain the original fields and omit ConsumerGroupPath.</p><p>For the User dimension, the end user ID is returned through UserId.</p>
 * @method string getUserId() Obtain <p>End user ID. If the user is not identified, "Unknown" is returned.</p>
 * @method void setUserId(string $UserId) Set <p>End user ID. If the user is not identified, "Unknown" is returned.</p>
 */
class AIGWLLMTokenUsageItem extends AbstractModel
{
    /**
     * @var string <p>Consumer Id.</p>
     */
    public $ConsumerId;

    /**
     * @var string <p>Consumer name.</p>
     */
    public $ConsumerName;

    /**
     * @var array <p>List of consumer group information.</p>
     */
    public $ConsumerGroups;

    /**
     * @var string <p>ModelService ID.</p>
     */
    public $ModelServiceId;

    /**
     * @var string <p>ModelService name.</p>
     */
    public $ModelServiceName;

    /**
     * @var integer <p>Number of input tokens (including cached tokens).</p>
     */
    public $InputTokens;

    /**
     * @var integer <p>Number of cached input tokens.</p>
     */
    public $CacheReadInputTokens;

    /**
     * @var integer <p>Number of output tokens.</p>
     */
    public $OutputTokens;

    /**
     * @var integer <p>Total number of tokens consumed.</p>
     */
    public $TotalTokens;

    /**
     * @var integer <p>Total number of requests.</p>
     */
    public $RequestCount;

    /**
     * @var string <p>Cost.</p>
     */
    public $Cost;

    /**
     * @var string <p>Cost currency unit.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul><p>Currently, only CNY is supported.</p>
     */
    public $Currency;

    /**
     * @var array <p>Dimension key-value pairs aggregated by Dimension. This field is not returned if Dimension is not specified.</p><p>Key order:</p><ul><li>SecretKey: SecretKeyId, SecretKeyName</li><li>Model: ModelName</li><li>ModelAPI: ModelAPIId, ModelAPIName</li><li>ModelService: ModelServiceId, ModelServiceName</li><li>Consumer: ConsumerId, ConsumerName, ConsumerGroupId, ConsumerGroupName, ConsumerGroupPath</li><li>ConsumerGroup group row: ConsumerGroupId, ConsumerGroupName, MemberCount, ConsumerGroupPath</li></ul><p>Starting from version 3.9.8, the ConsumerGroupId, ConsumerGroupName, and ConsumerGroupPath arrays in consumer rows correspond by index, indicating all current direct groups without filtering by IsPrimary. If no group is associated, [] is returned. In group rows, MemberCount indicates the deduplicated number of existing consumers that are not soft-deleted under the current node and its descendants, rather than the number of historically active consumers. If the count is known to be zero, ["0"] is returned; if unknown, [] is returned. The path comes from the current Kong CP directory. For multiple parent nodes, a deterministic display path is used. If metadata is missing, the name falls back to the ID, and the path is []. Earlier versions retain the original fields and omit ConsumerGroupPath.</p><p>For the User dimension, the end user ID is returned through UserId.</p>
     */
    public $DimensionList;

    /**
     * @var string <p>End user ID. If the user is not identified, "Unknown" is returned.</p>
     */
    public $UserId;

    /**
     * @param string $ConsumerId <p>Consumer Id.</p>
     * @param string $ConsumerName <p>Consumer name.</p>
     * @param array $ConsumerGroups <p>List of consumer group information.</p>
     * @param string $ModelServiceId <p>ModelService ID.</p>
     * @param string $ModelServiceName <p>ModelService name.</p>
     * @param integer $InputTokens <p>Number of input tokens (including cached tokens).</p>
     * @param integer $CacheReadInputTokens <p>Number of cached input tokens.</p>
     * @param integer $OutputTokens <p>Number of output tokens.</p>
     * @param integer $TotalTokens <p>Total number of tokens consumed.</p>
     * @param integer $RequestCount <p>Total number of requests.</p>
     * @param string $Cost <p>Cost.</p>
     * @param string $Currency <p>Cost currency unit.</p><p>Valid values:</p><ul><li>CNY: Chinese Yuan</li></ul><p>Currently, only CNY is supported.</p>
     * @param array $DimensionList <p>Dimension key-value pairs aggregated by Dimension. This field is not returned if Dimension is not specified.</p><p>Key order:</p><ul><li>SecretKey: SecretKeyId, SecretKeyName</li><li>Model: ModelName</li><li>ModelAPI: ModelAPIId, ModelAPIName</li><li>ModelService: ModelServiceId, ModelServiceName</li><li>Consumer: ConsumerId, ConsumerName, ConsumerGroupId, ConsumerGroupName, ConsumerGroupPath</li><li>ConsumerGroup group row: ConsumerGroupId, ConsumerGroupName, MemberCount, ConsumerGroupPath</li></ul><p>Starting from version 3.9.8, the ConsumerGroupId, ConsumerGroupName, and ConsumerGroupPath arrays in consumer rows correspond by index, indicating all current direct groups without filtering by IsPrimary. If no group is associated, [] is returned. In group rows, MemberCount indicates the deduplicated number of existing consumers that are not soft-deleted under the current node and its descendants, rather than the number of historically active consumers. If the count is known to be zero, ["0"] is returned; if unknown, [] is returned. The path comes from the current Kong CP directory. For multiple parent nodes, a deterministic display path is used. If metadata is missing, the name falls back to the ID, and the path is []. Earlier versions retain the original fields and omit ConsumerGroupPath.</p><p>For the User dimension, the end user ID is returned through UserId.</p>
     * @param string $UserId <p>End user ID. If the user is not identified, "Unknown" is returned.</p>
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

        if (array_key_exists("ConsumerName",$param) and $param["ConsumerName"] !== null) {
            $this->ConsumerName = $param["ConsumerName"];
        }

        if (array_key_exists("ConsumerGroups",$param) and $param["ConsumerGroups"] !== null) {
            $this->ConsumerGroups = [];
            foreach ($param["ConsumerGroups"] as $key => $value){
                $obj = new AIGWConsumerGroupBrief();
                $obj->deserialize($value);
                array_push($this->ConsumerGroups, $obj);
            }
        }

        if (array_key_exists("ModelServiceId",$param) and $param["ModelServiceId"] !== null) {
            $this->ModelServiceId = $param["ModelServiceId"];
        }

        if (array_key_exists("ModelServiceName",$param) and $param["ModelServiceName"] !== null) {
            $this->ModelServiceName = $param["ModelServiceName"];
        }

        if (array_key_exists("InputTokens",$param) and $param["InputTokens"] !== null) {
            $this->InputTokens = $param["InputTokens"];
        }

        if (array_key_exists("CacheReadInputTokens",$param) and $param["CacheReadInputTokens"] !== null) {
            $this->CacheReadInputTokens = $param["CacheReadInputTokens"];
        }

        if (array_key_exists("OutputTokens",$param) and $param["OutputTokens"] !== null) {
            $this->OutputTokens = $param["OutputTokens"];
        }

        if (array_key_exists("TotalTokens",$param) and $param["TotalTokens"] !== null) {
            $this->TotalTokens = $param["TotalTokens"];
        }

        if (array_key_exists("RequestCount",$param) and $param["RequestCount"] !== null) {
            $this->RequestCount = $param["RequestCount"];
        }

        if (array_key_exists("Cost",$param) and $param["Cost"] !== null) {
            $this->Cost = $param["Cost"];
        }

        if (array_key_exists("Currency",$param) and $param["Currency"] !== null) {
            $this->Currency = $param["Currency"];
        }

        if (array_key_exists("DimensionList",$param) and $param["DimensionList"] !== null) {
            $this->DimensionList = [];
            foreach ($param["DimensionList"] as $key => $value){
                $obj = new AIGWLLMResourceDimension();
                $obj->deserialize($value);
                array_push($this->DimensionList, $obj);
            }
        }

        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }
    }
}
