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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * wrapper for modifying security specifications (distinguishes between not passed and explicitly cleared). If this field is not passed = the original value is retained. If an empty array is passed = it is explicitly cleared. If a non-empty value is passed = it is overwritten and updated.
 *
 * @method array getSecurityTypes() Obtain List of security specifications (overwrite update; empty array = explicitly cleared). Valid values: PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA.
 * @method void setSecurityTypes(array $SecurityTypes) Set List of security specifications (overwrite update; empty array = explicitly cleared). Valid values: PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA.
 */
class UpdateSecurityTypes extends AbstractModel
{
    /**
     * @var array List of security specifications (overwrite update; empty array = explicitly cleared). Valid values: PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA.
     */
    public $SecurityTypes;

    /**
     * @param array $SecurityTypes List of security specifications (overwrite update; empty array = explicitly cleared). Valid values: PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA.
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
        if (array_key_exists("SecurityTypes",$param) and $param["SecurityTypes"] !== null) {
            $this->SecurityTypes = $param["SecurityTypes"];
        }
    }
}
