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
 * MCP routing Header rule object.
 *
 * @method string getKey() Obtain <p>Header Key.</p>
 * @method void setKey(string $Key) Set <p>Header Key.</p>
 * @method string getMatchType() Obtain <p>Header matching rule.</p><p>Enumeration values:</p><ul><li>Exact</li><li>Prefix</li><li>Regex</li></ul>
 * @method void setMatchType(string $MatchType) Set <p>Header matching rule.</p><p>Enumeration values:</p><ul><li>Exact</li><li>Prefix</li><li>Regex</li></ul>
 * @method string getValue() Obtain <p>Value to match for the Header.</p>
 * @method void setValue(string $Value) Set <p>Value to match for the Header.</p>
 */
class AIGWHeaderRule extends AbstractModel
{
    /**
     * @var string <p>Header Key.</p>
     */
    public $Key;

    /**
     * @var string <p>Header matching rule.</p><p>Enumeration values:</p><ul><li>Exact</li><li>Prefix</li><li>Regex</li></ul>
     */
    public $MatchType;

    /**
     * @var string <p>Value to match for the Header.</p>
     */
    public $Value;

    /**
     * @param string $Key <p>Header Key.</p>
     * @param string $MatchType <p>Header matching rule.</p><p>Enumeration values:</p><ul><li>Exact</li><li>Prefix</li><li>Regex</li></ul>
     * @param string $Value <p>Value to match for the Header.</p>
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("MatchType",$param) and $param["MatchType"] !== null) {
            $this->MatchType = $param["MatchType"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }
    }
}
