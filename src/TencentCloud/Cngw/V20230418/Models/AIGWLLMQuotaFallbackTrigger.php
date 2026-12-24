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
 * Quota fallback trigger information for cloud-native gateway ModelAPI.
 *
 * @method integer getThresholdPercent() Obtain <p>Quota awareness threshold percentage (shared by RPM and TPM).</p><p>Value range: [0, 99].</p>
 * @method void setThresholdPercent(integer $ThresholdPercent) Set <p>Quota awareness threshold percentage (shared by RPM and TPM).</p><p>Value range: [0, 99].</p>
 * @method string getCheckDimension() Obtain <p>Check dimension policy.</p><p>Enumeration values:</p><ul><li>AnyInsufficient: Triggered when either RPM or TPM is insufficient.</li><li>AllInsufficient: Triggered only when both RPM and TPM are insufficient.</li></ul>
 * @method void setCheckDimension(string $CheckDimension) Set <p>Check dimension policy.</p><p>Enumeration values:</p><ul><li>AnyInsufficient: Triggered when either RPM or TPM is insufficient.</li><li>AllInsufficient: Triggered only when both RPM and TPM are insufficient.</li></ul>
 */
class AIGWLLMQuotaFallbackTrigger extends AbstractModel
{
    /**
     * @var integer <p>Quota awareness threshold percentage (shared by RPM and TPM).</p><p>Value range: [0, 99].</p>
     */
    public $ThresholdPercent;

    /**
     * @var string <p>Check dimension policy.</p><p>Enumeration values:</p><ul><li>AnyInsufficient: Triggered when either RPM or TPM is insufficient.</li><li>AllInsufficient: Triggered only when both RPM and TPM are insufficient.</li></ul>
     */
    public $CheckDimension;

    /**
     * @param integer $ThresholdPercent <p>Quota awareness threshold percentage (shared by RPM and TPM).</p><p>Value range: [0, 99].</p>
     * @param string $CheckDimension <p>Check dimension policy.</p><p>Enumeration values:</p><ul><li>AnyInsufficient: Triggered when either RPM or TPM is insufficient.</li><li>AllInsufficient: Triggered only when both RPM and TPM are insufficient.</li></ul>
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
        if (array_key_exists("ThresholdPercent",$param) and $param["ThresholdPercent"] !== null) {
            $this->ThresholdPercent = $param["ThresholdPercent"];
        }

        if (array_key_exists("CheckDimension",$param) and $param["CheckDimension"] !== null) {
            $this->CheckDimension = $param["CheckDimension"];
        }
    }
}
