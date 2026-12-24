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
 * Cloud-native gateway MCP session configuration.
 *
 * @method string getSessionStorage() Obtain <p>Session storage type.</p><p>Valid values:</p><ul><li>memory: memory</li><li>redis: redis</li></ul>
 * @method void setSessionStorage(string $SessionStorage) Set <p>Session storage type.</p><p>Valid values:</p><ul><li>memory: memory</li><li>redis: redis</li></ul>
 * @method AIGWRedisConfig getRedisConfig() Obtain <p>Redis configuration.</p>
 * @method void setRedisConfig(AIGWRedisConfig $RedisConfig) Set <p>Redis configuration.</p>
 */
class AIGWMCPSessionConfig extends AbstractModel
{
    /**
     * @var string <p>Session storage type.</p><p>Valid values:</p><ul><li>memory: memory</li><li>redis: redis</li></ul>
     */
    public $SessionStorage;

    /**
     * @var AIGWRedisConfig <p>Redis configuration.</p>
     */
    public $RedisConfig;

    /**
     * @param string $SessionStorage <p>Session storage type.</p><p>Valid values:</p><ul><li>memory: memory</li><li>redis: redis</li></ul>
     * @param AIGWRedisConfig $RedisConfig <p>Redis configuration.</p>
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
        if (array_key_exists("SessionStorage",$param) and $param["SessionStorage"] !== null) {
            $this->SessionStorage = $param["SessionStorage"];
        }

        if (array_key_exists("RedisConfig",$param) and $param["RedisConfig"] !== null) {
            $this->RedisConfig = new AIGWRedisConfig();
            $this->RedisConfig->deserialize($param["RedisConfig"]);
        }
    }
}
