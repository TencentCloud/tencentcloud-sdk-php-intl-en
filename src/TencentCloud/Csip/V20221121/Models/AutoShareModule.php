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
 * Auto-sharing module information.
 *
 * @method string getModule() Obtain Billing module
Valid values:
AKSK: Cloud API anomaly monitoring
DNS: DNS threat monitoring
SDL: Log analysis
DSPM: Data security posture management
CSPM: Cloud security posture management
CWP: Host security
IMAGE_SCAN: Container image scanning
CONTAINER: Container security
NET_SCAN: Network vulnerability scanning.
 * @method void setModule(string $Module) Set Billing module
Valid values:
AKSK: Cloud API anomaly monitoring
DNS: DNS threat monitoring
SDL: Log analysis
DSPM: Data security posture management
CSPM: Cloud security posture management
CWP: Host security
IMAGE_SCAN: Container image scanning
CONTAINER: Container security
NET_SCAN: Network vulnerability scanning.
 * @method boolean getEnabled() Obtain Indicates whether the module is enabled in the saved configuration. true indicates that automatic sharing is enabled, and false indicates that it is not enabled.
 * @method void setEnabled(boolean $Enabled) Set Indicates whether the module is enabled in the saved configuration. true indicates that automatic sharing is enabled, and false indicates that it is not enabled.
 */
class AutoShareModule extends AbstractModel
{
    /**
     * @var string Billing module
Valid values:
AKSK: Cloud API anomaly monitoring
DNS: DNS threat monitoring
SDL: Log analysis
DSPM: Data security posture management
CSPM: Cloud security posture management
CWP: Host security
IMAGE_SCAN: Container image scanning
CONTAINER: Container security
NET_SCAN: Network vulnerability scanning.
     */
    public $Module;

    /**
     * @var boolean Indicates whether the module is enabled in the saved configuration. true indicates that automatic sharing is enabled, and false indicates that it is not enabled.
     */
    public $Enabled;

    /**
     * @param string $Module Billing module
Valid values:
AKSK: Cloud API anomaly monitoring
DNS: DNS threat monitoring
SDL: Log analysis
DSPM: Data security posture management
CSPM: Cloud security posture management
CWP: Host security
IMAGE_SCAN: Container image scanning
CONTAINER: Container security
NET_SCAN: Network vulnerability scanning.
     * @param boolean $Enabled Indicates whether the module is enabled in the saved configuration. true indicates that automatic sharing is enabled, and false indicates that it is not enabled.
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

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }
    }
}
