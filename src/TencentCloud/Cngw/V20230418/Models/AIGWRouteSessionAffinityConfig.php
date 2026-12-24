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
 * CMR session affinity configuration.
 *
 * @method boolean getEnabled() Obtain <p>Whether to enable session affinity.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Whether to enable session affinity.</p>
 * @method string getSessionKeySource() Obtain <p>Affinity parameter type.</p><p>Enumeration values:</p><ul><li>header: Request header</li><li>consumer: Consumer</li></ul>
 * @method void setSessionKeySource(string $SessionKeySource) Set <p>Affinity parameter type.</p><p>Enumeration values:</p><ul><li>header: Request header</li><li>consumer: Consumer</li></ul>
 * @method integer getTTLSeconds() Obtain <p>Affinity validity period.</p><p>Unit: seconds (s)</p>
 * @method void setTTLSeconds(integer $TTLSeconds) Set <p>Affinity validity period.</p><p>Unit: seconds (s)</p>
 * @method string getHeaderName() Obtain <p>Request header parameter name.</p>
 * @method void setHeaderName(string $HeaderName) Set <p>Request header parameter name.</p>
 */
class AIGWRouteSessionAffinityConfig extends AbstractModel
{
    /**
     * @var boolean <p>Whether to enable session affinity.</p>
     */
    public $Enabled;

    /**
     * @var string <p>Affinity parameter type.</p><p>Enumeration values:</p><ul><li>header: Request header</li><li>consumer: Consumer</li></ul>
     */
    public $SessionKeySource;

    /**
     * @var integer <p>Affinity validity period.</p><p>Unit: seconds (s)</p>
     */
    public $TTLSeconds;

    /**
     * @var string <p>Request header parameter name.</p>
     */
    public $HeaderName;

    /**
     * @param boolean $Enabled <p>Whether to enable session affinity.</p>
     * @param string $SessionKeySource <p>Affinity parameter type.</p><p>Enumeration values:</p><ul><li>header: Request header</li><li>consumer: Consumer</li></ul>
     * @param integer $TTLSeconds <p>Affinity validity period.</p><p>Unit: seconds (s)</p>
     * @param string $HeaderName <p>Request header parameter name.</p>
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("SessionKeySource",$param) and $param["SessionKeySource"] !== null) {
            $this->SessionKeySource = $param["SessionKeySource"];
        }

        if (array_key_exists("TTLSeconds",$param) and $param["TTLSeconds"] !== null) {
            $this->TTLSeconds = $param["TTLSeconds"];
        }

        if (array_key_exists("HeaderName",$param) and $param["HeaderName"] !== null) {
            $this->HeaderName = $param["HeaderName"];
        }
    }
}
