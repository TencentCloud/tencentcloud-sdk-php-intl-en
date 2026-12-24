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
 * Semantic cache configuration
 *
 * @method boolean getEnable() Obtain <p>Enable semantic cache.</p>
 * @method void setEnable(boolean $Enable) Set <p>Enable semantic cache.</p>
 * @method float getSimilarityThreshold() Obtain <p>Semantic similarity.</p>
 * @method void setSimilarityThreshold(float $SimilarityThreshold) Set <p>Semantic similarity.</p>
 * @method integer getMaxTokenDistance() Obtain <p>Maximum token distance.</p>
 * @method void setMaxTokenDistance(integer $MaxTokenDistance) Set <p>Maximum token distance.</p>
 * @method integer getTTL() Obtain <p>Cache timeout period.</p><p>Unit: second.</p>
 * @method void setTTL(integer $TTL) Set <p>Cache timeout period.</p><p>Unit: second.</p>
 * @method AIGWVDBConfig getVDBConfig() Obtain <p>vdb configuration.</p>
 * @method void setVDBConfig(AIGWVDBConfig $VDBConfig) Set <p>vdb configuration.</p>
 * @method string getVectorStoreType() Obtain <p>Semantic cache configuration type.</p><p>Valid values:</p><ul><li>ES: ES</li><li>VDB: VDB</li></ul>
 * @method void setVectorStoreType(string $VectorStoreType) Set <p>Semantic cache configuration type.</p><p>Valid values:</p><ul><li>ES: ES</li><li>VDB: VDB</li></ul>
 * @method AIGWESConfig getESConfig() Obtain <p>ES configuration information.</p>
 * @method void setESConfig(AIGWESConfig $ESConfig) Set <p>ES configuration information.</p>
 */
class AIGWSemanticCacheConfig extends AbstractModel
{
    /**
     * @var boolean <p>Enable semantic cache.</p>
     */
    public $Enable;

    /**
     * @var float <p>Semantic similarity.</p>
     */
    public $SimilarityThreshold;

    /**
     * @var integer <p>Maximum token distance.</p>
     */
    public $MaxTokenDistance;

    /**
     * @var integer <p>Cache timeout period.</p><p>Unit: second.</p>
     */
    public $TTL;

    /**
     * @var AIGWVDBConfig <p>vdb configuration.</p>
     */
    public $VDBConfig;

    /**
     * @var string <p>Semantic cache configuration type.</p><p>Valid values:</p><ul><li>ES: ES</li><li>VDB: VDB</li></ul>
     */
    public $VectorStoreType;

    /**
     * @var AIGWESConfig <p>ES configuration information.</p>
     */
    public $ESConfig;

    /**
     * @param boolean $Enable <p>Enable semantic cache.</p>
     * @param float $SimilarityThreshold <p>Semantic similarity.</p>
     * @param integer $MaxTokenDistance <p>Maximum token distance.</p>
     * @param integer $TTL <p>Cache timeout period.</p><p>Unit: second.</p>
     * @param AIGWVDBConfig $VDBConfig <p>vdb configuration.</p>
     * @param string $VectorStoreType <p>Semantic cache configuration type.</p><p>Valid values:</p><ul><li>ES: ES</li><li>VDB: VDB</li></ul>
     * @param AIGWESConfig $ESConfig <p>ES configuration information.</p>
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

        if (array_key_exists("SimilarityThreshold",$param) and $param["SimilarityThreshold"] !== null) {
            $this->SimilarityThreshold = $param["SimilarityThreshold"];
        }

        if (array_key_exists("MaxTokenDistance",$param) and $param["MaxTokenDistance"] !== null) {
            $this->MaxTokenDistance = $param["MaxTokenDistance"];
        }

        if (array_key_exists("TTL",$param) and $param["TTL"] !== null) {
            $this->TTL = $param["TTL"];
        }

        if (array_key_exists("VDBConfig",$param) and $param["VDBConfig"] !== null) {
            $this->VDBConfig = new AIGWVDBConfig();
            $this->VDBConfig->deserialize($param["VDBConfig"]);
        }

        if (array_key_exists("VectorStoreType",$param) and $param["VectorStoreType"] !== null) {
            $this->VectorStoreType = $param["VectorStoreType"];
        }

        if (array_key_exists("ESConfig",$param) and $param["ESConfig"] !== null) {
            $this->ESConfig = new AIGWESConfig();
            $this->ESConfig->deserialize($param["ESConfig"]);
        }
    }
}
