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
 * Exact cache configuration.
 *
 * @method boolean getEnable() Obtain <p>Enable precise cache.</p>
 * @method void setEnable(boolean $Enable) Set <p>Enable precise cache.</p>
 * @method integer getTTL() Obtain <p>Cache timeout period.</p>
 * @method void setTTL(integer $TTL) Set <p>Cache timeout period.</p>
 * @method string getCacheKeyStrategy() Obtain <p>Cache policy.</p>
 * @method void setCacheKeyStrategy(string $CacheKeyStrategy) Set <p>Cache policy.</p>
 * @method string getCacheKeyDimension() Obtain <p>Cache dimension.</p><p>Valid values:</p><ul><li>OnlyMessage: Message only</li><li>MessageWithTool: Message and tool</li></ul>
 * @method void setCacheKeyDimension(string $CacheKeyDimension) Set <p>Cache dimension.</p><p>Valid values:</p><ul><li>OnlyMessage: Message only</li><li>MessageWithTool: Message and tool</li></ul>
 * @method integer getMaxChainDepth() Obtain <p>Maximum conversation depth.</p>
 * @method void setMaxChainDepth(integer $MaxChainDepth) Set <p>Maximum conversation depth.</p>
 * @method AIGWRedisConfig getRedisConfig() Obtain <p>redis configuration.</p>
 * @method void setRedisConfig(AIGWRedisConfig $RedisConfig) Set <p>redis configuration.</p>
 */
class AIGWExactCacheConfig extends AbstractModel
{
    /**
     * @var boolean <p>Enable precise cache.</p>
     */
    public $Enable;

    /**
     * @var integer <p>Cache timeout period.</p>
     */
    public $TTL;

    /**
     * @var string <p>Cache policy.</p>
     */
    public $CacheKeyStrategy;

    /**
     * @var string <p>Cache dimension.</p><p>Valid values:</p><ul><li>OnlyMessage: Message only</li><li>MessageWithTool: Message and tool</li></ul>
     */
    public $CacheKeyDimension;

    /**
     * @var integer <p>Maximum conversation depth.</p>
     */
    public $MaxChainDepth;

    /**
     * @var AIGWRedisConfig <p>redis configuration.</p>
     */
    public $RedisConfig;

    /**
     * @param boolean $Enable <p>Enable precise cache.</p>
     * @param integer $TTL <p>Cache timeout period.</p>
     * @param string $CacheKeyStrategy <p>Cache policy.</p>
     * @param string $CacheKeyDimension <p>Cache dimension.</p><p>Valid values:</p><ul><li>OnlyMessage: Message only</li><li>MessageWithTool: Message and tool</li></ul>
     * @param integer $MaxChainDepth <p>Maximum conversation depth.</p>
     * @param AIGWRedisConfig $RedisConfig <p>redis configuration.</p>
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
        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("TTL",$param) and $param["TTL"] !== null) {
            $this->TTL = $param["TTL"];
        }

        if (array_key_exists("CacheKeyStrategy",$param) and $param["CacheKeyStrategy"] !== null) {
            $this->CacheKeyStrategy = $param["CacheKeyStrategy"];
        }

        if (array_key_exists("CacheKeyDimension",$param) and $param["CacheKeyDimension"] !== null) {
            $this->CacheKeyDimension = $param["CacheKeyDimension"];
        }

        if (array_key_exists("MaxChainDepth",$param) and $param["MaxChainDepth"] !== null) {
            $this->MaxChainDepth = $param["MaxChainDepth"];
        }

        if (array_key_exists("RedisConfig",$param) and $param["RedisConfig"] !== null) {
            $this->RedisConfig = new AIGWRedisConfig();
            $this->RedisConfig->deserialize($param["RedisConfig"]);
        }
    }
}
