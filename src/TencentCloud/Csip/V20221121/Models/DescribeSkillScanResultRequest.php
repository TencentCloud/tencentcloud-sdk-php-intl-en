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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeSkillScanResult request structure.
 *
 * @method string getContentHash() Obtain <p>SHA256 Hash of the ZIP file.<br>Parameter format: sha256:&lt;64-bit hex&gt;</p>
 * @method void setContentHash(string $ContentHash) Set <p>SHA256 Hash of the ZIP file.<br>Parameter format: sha256:&lt;64-bit hex&gt;</p>
 * @method integer getEngineVersion() Obtain <p>Specifies the engine version number.<br>For valid values, see the response of the CreateSkillScan API.</p>
 * @method void setEngineVersion(integer $EngineVersion) Set <p>Specifies the engine version number.<br>For valid values, see the response of the CreateSkillScan API.</p>
 * @method integer getReportURLExpireHours() Obtain <p>Validity period of the signed report URL.<br>Unit: hour.<br>Default value: 8760 (1 year).<br>Note: This parameter takes effect on the returned ReportURL.</p>
 * @method void setReportURLExpireHours(integer $ReportURLExpireHours) Set <p>Validity period of the signed report URL.<br>Unit: hour.<br>Default value: 8760 (1 year).<br>Note: This parameter takes effect on the returned ReportURL.</p>
 */
class DescribeSkillScanResultRequest extends AbstractModel
{
    /**
     * @var string <p>SHA256 Hash of the ZIP file.<br>Parameter format: sha256:&lt;64-bit hex&gt;</p>
     */
    public $ContentHash;

    /**
     * @var integer <p>Specifies the engine version number.<br>For valid values, see the response of the CreateSkillScan API.</p>
     */
    public $EngineVersion;

    /**
     * @var integer <p>Validity period of the signed report URL.<br>Unit: hour.<br>Default value: 8760 (1 year).<br>Note: This parameter takes effect on the returned ReportURL.</p>
     */
    public $ReportURLExpireHours;

    /**
     * @param string $ContentHash <p>SHA256 Hash of the ZIP file.<br>Parameter format: sha256:&lt;64-bit hex&gt;</p>
     * @param integer $EngineVersion <p>Specifies the engine version number.<br>For valid values, see the response of the CreateSkillScan API.</p>
     * @param integer $ReportURLExpireHours <p>Validity period of the signed report URL.<br>Unit: hour.<br>Default value: 8760 (1 year).<br>Note: This parameter takes effect on the returned ReportURL.</p>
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
        if (array_key_exists("ContentHash",$param) and $param["ContentHash"] !== null) {
            $this->ContentHash = $param["ContentHash"];
        }

        if (array_key_exists("EngineVersion",$param) and $param["EngineVersion"] !== null) {
            $this->EngineVersion = $param["EngineVersion"];
        }

        if (array_key_exists("ReportURLExpireHours",$param) and $param["ReportURLExpireHours"] !== null) {
            $this->ReportURLExpireHours = $param["ReportURLExpireHours"];
        }
    }
}
