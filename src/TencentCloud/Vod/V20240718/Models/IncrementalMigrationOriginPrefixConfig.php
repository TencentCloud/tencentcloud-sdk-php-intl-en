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
namespace TencentCloud\Vod\V20240718\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Incremental migration origin server address prefix configuration.
 *
 * @method string getPrefix() Obtain Prefix of the origin server address. For example, if you fill in `test/`, the back-to-source address will be `http(s)://<back-to-source domain name>/test/<file name>`.
 * @method void setPrefix(string $Prefix) Set Prefix of the origin server address. For example, if you fill in `test/`, the back-to-source address will be `http(s)://<back-to-source domain name>/test/<file name>`.
 */
class IncrementalMigrationOriginPrefixConfig extends AbstractModel
{
    /**
     * @var string Prefix of the origin server address. For example, if you fill in `test/`, the back-to-source address will be `http(s)://<back-to-source domain name>/test/<file name>`.
     */
    public $Prefix;

    /**
     * @param string $Prefix Prefix of the origin server address. For example, if you fill in `test/`, the back-to-source address will be `http(s)://<back-to-source domain name>/test/<file name>`.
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
        if (array_key_exists("Prefix",$param) and $param["Prefix"] !== null) {
            $this->Prefix = $param["Prefix"];
        }
    }
}
