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
 * Single-module shared account editing item
 *
 * @method string getModule() Obtain Billing module
Valid values:
AKSK: cloud API exception monitoring
DNS: DNS threat monitoring
SDL: log analysis
DSPM: data security posture management
CSPM: cloud security posture management
CWP: host security
IMAGE_SCAN: container image scan
CONTAINER: container security
NET_SCAN: network vulnerability scan
 * @method void setModule(string $Module) Set Billing module
Valid values:
AKSK: cloud API exception monitoring
DNS: DNS threat monitoring
SDL: log analysis
DSPM: data security posture management
CSPM: cloud security posture management
CWP: host security
IMAGE_SCAN: container image scan
CONTAINER: container security
NET_SCAN: network vulnerability scan
 * @method array getSharedAppIDList() Obtain Final list of shared account AppIDs for this module (full replacement).
Input limits: Must be member accounts within the organization, up to the number of organization members. Duplicate accounts are automatically deduplicated. Unmanageable accounts are removed with NOT_MANAGED. Accounts may not be in the list selected by MemberId this time, but must be within the manageable scope of the order account. Passing an empty array (or omitting this field) means disabling sharing for this module.
 * @method void setSharedAppIDList(array $SharedAppIDList) Set Final list of shared account AppIDs for this module (full replacement).
Input limits: Must be member accounts within the organization, up to the number of organization members. Duplicate accounts are automatically deduplicated. Unmanageable accounts are removed with NOT_MANAGED. Accounts may not be in the list selected by MemberId this time, but must be within the manageable scope of the order account. Passing an empty array (or omitting this field) means disabling sharing for this module.
 */
class ModifyShareQuotaModule extends AbstractModel
{
    /**
     * @var string Billing module
Valid values:
AKSK: cloud API exception monitoring
DNS: DNS threat monitoring
SDL: log analysis
DSPM: data security posture management
CSPM: cloud security posture management
CWP: host security
IMAGE_SCAN: container image scan
CONTAINER: container security
NET_SCAN: network vulnerability scan
     */
    public $Module;

    /**
     * @var array Final list of shared account AppIDs for this module (full replacement).
Input limits: Must be member accounts within the organization, up to the number of organization members. Duplicate accounts are automatically deduplicated. Unmanageable accounts are removed with NOT_MANAGED. Accounts may not be in the list selected by MemberId this time, but must be within the manageable scope of the order account. Passing an empty array (or omitting this field) means disabling sharing for this module.
     */
    public $SharedAppIDList;

    /**
     * @param string $Module Billing module
Valid values:
AKSK: cloud API exception monitoring
DNS: DNS threat monitoring
SDL: log analysis
DSPM: data security posture management
CSPM: cloud security posture management
CWP: host security
IMAGE_SCAN: container image scan
CONTAINER: container security
NET_SCAN: network vulnerability scan
     * @param array $SharedAppIDList Final list of shared account AppIDs for this module (full replacement).
Input limits: Must be member accounts within the organization, up to the number of organization members. Duplicate accounts are automatically deduplicated. Unmanageable accounts are removed with NOT_MANAGED. Accounts may not be in the list selected by MemberId this time, but must be within the manageable scope of the order account. Passing an empty array (or omitting this field) means disabling sharing for this module.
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
        if (array_key_exists("Module",$param) and $param["Module"] !== null) {
            $this->Module = $param["Module"];
        }

        if (array_key_exists("SharedAppIDList",$param) and $param["SharedAppIDList"] !== null) {
            $this->SharedAppIDList = $param["SharedAppIDList"];
        }
    }
}
