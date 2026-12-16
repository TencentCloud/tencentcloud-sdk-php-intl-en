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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * serverless elastic quota.
 *
 * @method string getInstanceType() Obtain <p>Instance type.</p><p>Valid values:</p><ul><li>rw: read/write</li><li>ro: read-only</li></ul>
 * @method void setInstanceType(string $InstanceType) Set <p>Instance type.</p><p>Valid values:</p><ul><li>rw: read/write</li><li>ro: read-only</li></ul>
 * @method float getMaxCcu() Obtain <p>Maximum CCU.</p>
 * @method void setMaxCcu(float $MaxCcu) Set <p>Maximum CCU.</p>
 * @method boolean getEnabled() Obtain <p>Switch.</p>
 * @method void setEnabled(boolean $Enabled) Set <p>Switch.</p>
 */
class ServerlessQuotaConfig extends AbstractModel
{
    /**
     * @var string <p>Instance type.</p><p>Valid values:</p><ul><li>rw: read/write</li><li>ro: read-only</li></ul>
     */
    public $InstanceType;

    /**
     * @var float <p>Maximum CCU.</p>
     */
    public $MaxCcu;

    /**
     * @var boolean <p>Switch.</p>
     */
    public $Enabled;

    /**
     * @param string $InstanceType <p>Instance type.</p><p>Valid values:</p><ul><li>rw: read/write</li><li>ro: read-only</li></ul>
     * @param float $MaxCcu <p>Maximum CCU.</p>
     * @param boolean $Enabled <p>Switch.</p>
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
        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("MaxCcu",$param) and $param["MaxCcu"] !== null) {
            $this->MaxCcu = $param["MaxCcu"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }
    }
}
