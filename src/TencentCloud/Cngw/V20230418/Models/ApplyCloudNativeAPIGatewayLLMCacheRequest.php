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
 * ApplyCloudNativeAPIGatewayLLMCache request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getResourceType() Obtain <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
 * @method void setResourceType(string $ResourceType) Set <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
 * @method string getResourceId() Obtain <p>Resource ID.</p>
 * @method void setResourceId(string $ResourceId) Set <p>Resource ID.</p>
 * @method boolean getEnable() Obtain <p>Whether to enable the feature.</p>
 * @method void setEnable(boolean $Enable) Set <p>Whether to enable the feature.</p>
 * @method AIGWExactCacheConfig getExactCache() Obtain <p>Precise cache configuration.</p>
 * @method void setExactCache(AIGWExactCacheConfig $ExactCache) Set <p>Precise cache configuration.</p>
 * @method AIGWSemanticCacheConfig getSemanticCache() Obtain <p>Semantic cache configuration.</p>
 * @method void setSemanticCache(AIGWSemanticCacheConfig $SemanticCache) Set <p>Semantic cache configuration.</p>
 * @method boolean getEnableCacheIsolation() Obtain <p>Whether to enable cache isolation.</p>
 * @method void setEnableCacheIsolation(boolean $EnableCacheIsolation) Set <p>Whether to enable cache isolation.</p>
 * @method string getCacheIsolationDimension() Obtain <p>Cache isolation dimension.</p><p>Enumeration values:</p><ul><li>Consumer: Isolate by consumer</li><li>ConsumerGroup: Isolate by consumer group</li></ul>
 * @method void setCacheIsolationDimension(string $CacheIsolationDimension) Set <p>Cache isolation dimension.</p><p>Enumeration values:</p><ul><li>Consumer: Isolate by consumer</li><li>ConsumerGroup: Isolate by consumer group</li></ul>
 * @method boolean getCacheOnlySuccess() Obtain <p>Cache only successful requests.</p>
 * @method void setCacheOnlySuccess(boolean $CacheOnlySuccess) Set <p>Cache only successful requests.</p>
 * @method boolean getCacheHeaderIndicator() Obtain <p>Cache request header.</p>
 * @method void setCacheHeaderIndicator(boolean $CacheHeaderIndicator) Set <p>Cache request header.</p>
 */
class ApplyCloudNativeAPIGatewayLLMCacheRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>Resource ID.</p>
     */
    public $ResourceId;

    /**
     * @var boolean <p>Whether to enable the feature.</p>
     */
    public $Enable;

    /**
     * @var AIGWExactCacheConfig <p>Precise cache configuration.</p>
     */
    public $ExactCache;

    /**
     * @var AIGWSemanticCacheConfig <p>Semantic cache configuration.</p>
     */
    public $SemanticCache;

    /**
     * @var boolean <p>Whether to enable cache isolation.</p>
     */
    public $EnableCacheIsolation;

    /**
     * @var string <p>Cache isolation dimension.</p><p>Enumeration values:</p><ul><li>Consumer: Isolate by consumer</li><li>ConsumerGroup: Isolate by consumer group</li></ul>
     */
    public $CacheIsolationDimension;

    /**
     * @var boolean <p>Cache only successful requests.</p>
     */
    public $CacheOnlySuccess;

    /**
     * @var boolean <p>Cache request header.</p>
     */
    public $CacheHeaderIndicator;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $ResourceType <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
     * @param string $ResourceId <p>Resource ID.</p>
     * @param boolean $Enable <p>Whether to enable the feature.</p>
     * @param AIGWExactCacheConfig $ExactCache <p>Precise cache configuration.</p>
     * @param AIGWSemanticCacheConfig $SemanticCache <p>Semantic cache configuration.</p>
     * @param boolean $EnableCacheIsolation <p>Whether to enable cache isolation.</p>
     * @param string $CacheIsolationDimension <p>Cache isolation dimension.</p><p>Enumeration values:</p><ul><li>Consumer: Isolate by consumer</li><li>ConsumerGroup: Isolate by consumer group</li></ul>
     * @param boolean $CacheOnlySuccess <p>Cache only successful requests.</p>
     * @param boolean $CacheHeaderIndicator <p>Cache request header.</p>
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

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("ExactCache",$param) and $param["ExactCache"] !== null) {
            $this->ExactCache = new AIGWExactCacheConfig();
            $this->ExactCache->deserialize($param["ExactCache"]);
        }

        if (array_key_exists("SemanticCache",$param) and $param["SemanticCache"] !== null) {
            $this->SemanticCache = new AIGWSemanticCacheConfig();
            $this->SemanticCache->deserialize($param["SemanticCache"]);
        }

        if (array_key_exists("EnableCacheIsolation",$param) and $param["EnableCacheIsolation"] !== null) {
            $this->EnableCacheIsolation = $param["EnableCacheIsolation"];
        }

        if (array_key_exists("CacheIsolationDimension",$param) and $param["CacheIsolationDimension"] !== null) {
            $this->CacheIsolationDimension = $param["CacheIsolationDimension"];
        }

        if (array_key_exists("CacheOnlySuccess",$param) and $param["CacheOnlySuccess"] !== null) {
            $this->CacheOnlySuccess = $param["CacheOnlySuccess"];
        }

        if (array_key_exists("CacheHeaderIndicator",$param) and $param["CacheHeaderIndicator"] !== null) {
            $this->CacheHeaderIndicator = $param["CacheHeaderIndicator"];
        }
    }
}
