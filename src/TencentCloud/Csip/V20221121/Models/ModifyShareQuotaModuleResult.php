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
 * Processing result of a single module
 *
 * @method string getModule() Obtain Billing module
Valid values:
AKSK: Cloud API exception monitoring
DNS: DNS threat monitoring
SDL: Log analysis
DSPM: Data security posture management
CSPM: Cloud security posture management
CWP: Host security
IMAGE_SCAN: Container image scanning
CONTAINER: Container security
NET_SCAN: Network vulnerability scanning
 * @method void setModule(string $Module) Set Billing module
Valid values:
AKSK: Cloud API exception monitoring
DNS: DNS threat monitoring
SDL: Log analysis
DSPM: Data security posture management
CSPM: Cloud security posture management
CWP: Host security
IMAGE_SCAN: Container image scanning
CONTAINER: Container security
NET_SCAN: Network vulnerability scanning
 * @method boolean getStatus() Obtain Indicates whether the module is written successfully. true indicates success, and false indicates failure. For the failure cause, see Msg.
 * @method void setStatus(boolean $Status) Set Indicates whether the module is written successfully. true indicates success, and false indicates failure. For the failure cause, see Msg.
 * @method string getMsg() Obtain Module-level result description. If the write is successful, the value is success; if all incoming accounts are removed, the value is all shared appids skipped; if the write fails, the value is the failure cause (for example, no active order).
 * @method void setMsg(string $Msg) Set Module-level result description. If the write is successful, the value is success; if all incoming accounts are removed, the value is all shared appids skipped; if the write fails, the value is the failure cause (for example, no active order).
 * @method array getSuccessAppIDList() Obtain List of account AppIDs that are actually written to sharing for this module (conflicting accounts are removed). The maximum number is the number of organization members. Duplicate values are not supported. If the module fails, this parameter is an empty array.
 * @method void setSuccessAppIDList(array $SuccessAppIDList) Set List of account AppIDs that are actually written to sharing for this module (conflicting accounts are removed). The maximum number is the number of organization members. Duplicate values are not supported. If the module fails, this parameter is an empty array.
 * @method array getSkippedAppIDList() Obtain List of accounts removed from this module and the removal reasons. The maximum number is the number of organization members. If no account is removed, this parameter is an empty array.
 * @method void setSkippedAppIDList(array $SkippedAppIDList) Set List of accounts removed from this module and the removal reasons. The maximum number is the number of organization members. If no account is removed, this parameter is an empty array.
 */
class ModifyShareQuotaModuleResult extends AbstractModel
{
    /**
     * @var string Billing module
Valid values:
AKSK: Cloud API exception monitoring
DNS: DNS threat monitoring
SDL: Log analysis
DSPM: Data security posture management
CSPM: Cloud security posture management
CWP: Host security
IMAGE_SCAN: Container image scanning
CONTAINER: Container security
NET_SCAN: Network vulnerability scanning
     */
    public $Module;

    /**
     * @var boolean Indicates whether the module is written successfully. true indicates success, and false indicates failure. For the failure cause, see Msg.
     */
    public $Status;

    /**
     * @var string Module-level result description. If the write is successful, the value is success; if all incoming accounts are removed, the value is all shared appids skipped; if the write fails, the value is the failure cause (for example, no active order).
     */
    public $Msg;

    /**
     * @var array List of account AppIDs that are actually written to sharing for this module (conflicting accounts are removed). The maximum number is the number of organization members. Duplicate values are not supported. If the module fails, this parameter is an empty array.
     */
    public $SuccessAppIDList;

    /**
     * @var array List of accounts removed from this module and the removal reasons. The maximum number is the number of organization members. If no account is removed, this parameter is an empty array.
     */
    public $SkippedAppIDList;

    /**
     * @param string $Module Billing module
Valid values:
AKSK: Cloud API exception monitoring
DNS: DNS threat monitoring
SDL: Log analysis
DSPM: Data security posture management
CSPM: Cloud security posture management
CWP: Host security
IMAGE_SCAN: Container image scanning
CONTAINER: Container security
NET_SCAN: Network vulnerability scanning
     * @param boolean $Status Indicates whether the module is written successfully. true indicates success, and false indicates failure. For the failure cause, see Msg.
     * @param string $Msg Module-level result description. If the write is successful, the value is success; if all incoming accounts are removed, the value is all shared appids skipped; if the write fails, the value is the failure cause (for example, no active order).
     * @param array $SuccessAppIDList List of account AppIDs that are actually written to sharing for this module (conflicting accounts are removed). The maximum number is the number of organization members. Duplicate values are not supported. If the module fails, this parameter is an empty array.
     * @param array $SkippedAppIDList List of accounts removed from this module and the removal reasons. The maximum number is the number of organization members. If no account is removed, this parameter is an empty array.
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

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Msg",$param) and $param["Msg"] !== null) {
            $this->Msg = $param["Msg"];
        }

        if (array_key_exists("SuccessAppIDList",$param) and $param["SuccessAppIDList"] !== null) {
            $this->SuccessAppIDList = $param["SuccessAppIDList"];
        }

        if (array_key_exists("SkippedAppIDList",$param) and $param["SkippedAppIDList"] !== null) {
            $this->SkippedAppIDList = [];
            foreach ($param["SkippedAppIDList"] as $key => $value){
                $obj = new SkippedAppInfo();
                $obj->deserialize($value);
                array_push($this->SkippedAppIDList, $obj);
            }
        }
    }
}
