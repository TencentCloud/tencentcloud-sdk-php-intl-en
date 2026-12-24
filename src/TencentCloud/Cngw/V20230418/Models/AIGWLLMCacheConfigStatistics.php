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
 * Cache configuration summary
 *
 * @method integer getEnabledCount() Obtain <p>Total number of enabled items.</p>
 * @method void setEnabledCount(integer $EnabledCount) Set <p>Total number of enabled items.</p>
 * @method integer getExactCacheCount() Obtain <p>Number of precise caches.</p>
 * @method void setExactCacheCount(integer $ExactCacheCount) Set <p>Number of precise caches.</p>
 * @method integer getSemanticCacheCount() Obtain <p>Number of semantic caches.</p>
 * @method void setSemanticCacheCount(integer $SemanticCacheCount) Set <p>Number of semantic caches.</p>
 * @method integer getTotalCount() Obtain <p>Total number of cache configurations.</p>
 * @method void setTotalCount(integer $TotalCount) Set <p>Total number of cache configurations.</p>
 */
class AIGWLLMCacheConfigStatistics extends AbstractModel
{
    /**
     * @var integer <p>Total number of enabled items.</p>
     */
    public $EnabledCount;

    /**
     * @var integer <p>Number of precise caches.</p>
     */
    public $ExactCacheCount;

    /**
     * @var integer <p>Number of semantic caches.</p>
     */
    public $SemanticCacheCount;

    /**
     * @var integer <p>Total number of cache configurations.</p>
     */
    public $TotalCount;

    /**
     * @param integer $EnabledCount <p>Total number of enabled items.</p>
     * @param integer $ExactCacheCount <p>Number of precise caches.</p>
     * @param integer $SemanticCacheCount <p>Number of semantic caches.</p>
     * @param integer $TotalCount <p>Total number of cache configurations.</p>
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
        if (array_key_exists("EnabledCount",$param) and $param["EnabledCount"] !== null) {
            $this->EnabledCount = $param["EnabledCount"];
        }

        if (array_key_exists("ExactCacheCount",$param) and $param["ExactCacheCount"] !== null) {
            $this->ExactCacheCount = $param["ExactCacheCount"];
        }

        if (array_key_exists("SemanticCacheCount",$param) and $param["SemanticCacheCount"] !== null) {
            $this->SemanticCacheCount = $param["SemanticCacheCount"];
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }
    }
}
