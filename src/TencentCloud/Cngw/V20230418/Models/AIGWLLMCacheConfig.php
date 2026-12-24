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
 * Model API cache configuration
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getResourceType() Obtain <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
 * @method void setResourceType(string $ResourceType) Set <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
 * @method string getResourceId() Obtain <p>Resource ID.</p>
 * @method void setResourceId(string $ResourceId) Set <p>Resource ID.</p>
 * @method string getResourceName() Obtain <p>Resource name.</p>
 * @method void setResourceName(string $ResourceName) Set <p>Resource name.</p>
 * @method boolean getEnable() Obtain <p>Whether to enable.</p>
 * @method void setEnable(boolean $Enable) Set <p>Whether to enable.</p>
 * @method AIGWExactCacheConfig getExactCache() Obtain <p>Precise cache configuration.</p>
 * @method void setExactCache(AIGWExactCacheConfig $ExactCache) Set <p>Precise cache configuration.</p>
 * @method AIGWSemanticCacheConfig getSemanticCache() Obtain <p>Semantic cache configuration.</p>
 * @method void setSemanticCache(AIGWSemanticCacheConfig $SemanticCache) Set <p>Semantic cache configuration.</p>
 * @method boolean getEnableCacheIsolation() Obtain <p>Enable cache isolation.</p>
 * @method void setEnableCacheIsolation(boolean $EnableCacheIsolation) Set <p>Enable cache isolation.</p>
 * @method string getCacheIsolationDimension() Obtain <p>Cache isolation dimension.</p>
 * @method void setCacheIsolationDimension(string $CacheIsolationDimension) Set <p>Cache isolation dimension.</p>
 * @method boolean getCacheOnlySuccess() Obtain <p>Cache only successful requests.</p>
 * @method void setCacheOnlySuccess(boolean $CacheOnlySuccess) Set <p>Cache only successful requests.</p>
 * @method boolean getCacheHeaderIndicator() Obtain <p>Cache header identifier.</p>
 * @method void setCacheHeaderIndicator(boolean $CacheHeaderIndicator) Set <p>Cache header identifier.</p>
 * @method array getCacheTypes() Obtain <p>List of cache types.</p>
 * @method void setCacheTypes(array $CacheTypes) Set <p>List of cache types.</p>
 * @method string getCreateTime() Obtain <p>Creation time.</p><p>Format: yyyy-MM-dd HH-mm-ss.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p><p>Format: yyyy-MM-dd HH-mm-ss.</p>
 * @method string getModifyTime() Obtain <p>Modification time.</p><p>Format: yyyy-MM-dd HH-mm-ss.</p>
 * @method void setModifyTime(string $ModifyTime) Set <p>Modification time.</p><p>Format: yyyy-MM-dd HH-mm-ss.</p>
 */
class AIGWLLMCacheConfig extends AbstractModel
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
     * @var string <p>Resource name.</p>
     */
    public $ResourceName;

    /**
     * @var boolean <p>Whether to enable.</p>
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
     * @var boolean <p>Enable cache isolation.</p>
     */
    public $EnableCacheIsolation;

    /**
     * @var string <p>Cache isolation dimension.</p>
     */
    public $CacheIsolationDimension;

    /**
     * @var boolean <p>Cache only successful requests.</p>
     */
    public $CacheOnlySuccess;

    /**
     * @var boolean <p>Cache header identifier.</p>
     */
    public $CacheHeaderIndicator;

    /**
     * @var array <p>List of cache types.</p>
     */
    public $CacheTypes;

    /**
     * @var string <p>Creation time.</p><p>Format: yyyy-MM-dd HH-mm-ss.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Modification time.</p><p>Format: yyyy-MM-dd HH-mm-ss.</p>
     */
    public $ModifyTime;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $ResourceType <p>Resource type.</p><p>Enumeration values:</p><ul><li>ModelAPI: model API</li></ul>
     * @param string $ResourceId <p>Resource ID.</p>
     * @param string $ResourceName <p>Resource name.</p>
     * @param boolean $Enable <p>Whether to enable.</p>
     * @param AIGWExactCacheConfig $ExactCache <p>Precise cache configuration.</p>
     * @param AIGWSemanticCacheConfig $SemanticCache <p>Semantic cache configuration.</p>
     * @param boolean $EnableCacheIsolation <p>Enable cache isolation.</p>
     * @param string $CacheIsolationDimension <p>Cache isolation dimension.</p>
     * @param boolean $CacheOnlySuccess <p>Cache only successful requests.</p>
     * @param boolean $CacheHeaderIndicator <p>Cache header identifier.</p>
     * @param array $CacheTypes <p>List of cache types.</p>
     * @param string $CreateTime <p>Creation time.</p><p>Format: yyyy-MM-dd HH-mm-ss.</p>
     * @param string $ModifyTime <p>Modification time.</p><p>Format: yyyy-MM-dd HH-mm-ss.</p>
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

        if (array_key_exists("ResourceName",$param) and $param["ResourceName"] !== null) {
            $this->ResourceName = $param["ResourceName"];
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

        if (array_key_exists("CacheTypes",$param) and $param["CacheTypes"] !== null) {
            $this->CacheTypes = $param["CacheTypes"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }
    }
}
