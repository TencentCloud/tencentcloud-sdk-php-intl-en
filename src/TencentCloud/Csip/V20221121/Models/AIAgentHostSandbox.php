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
 * Host sandbox information: plugin status is host-level, and ModuleStat is the statistics of each sandbox module.
 *
 * @method string getTrafficPluginInstallStatus() Obtain <p>Traffic sandbox plugin installation status</p><p>Valid values:</p><ul><li>UNINSTALL: Not installed</li><li>INSTALLING: Installing</li><li>INSTALLED: Installed</li><li>INSTALL_FAIL: Installation failed</li></ul>
 * @method void setTrafficPluginInstallStatus(string $TrafficPluginInstallStatus) Set <p>Traffic sandbox plugin installation status</p><p>Valid values:</p><ul><li>UNINSTALL: Not installed</li><li>INSTALLING: Installing</li><li>INSTALLED: Installed</li><li>INSTALL_FAIL: Installation failed</li></ul>
 * @method string getTrafficPluginActivityTime() Obtain <p>Last active time of the traffic sandbox plugin</p>
 * @method void setTrafficPluginActivityTime(string $TrafficPluginActivityTime) Set <p>Last active time of the traffic sandbox plugin</p>
 * @method string getTrafficPluginStatus() Obtain <p>Detailed status of the traffic sandbox plugin. The specific reason is provided when installation fails.</p><p>Valid values:</p><ul><li>SUCCESS: Succeeded</li><li>NOT_SUPPORT: cgroup/netns/kernel not supported</li><li>CONTAINER_NOT_FOUND: Container not found</li><li>REQUIRE_RESTART: Target process restart required</li><li>CA_FAILED: Failed to install the CA certificate</li><li>EBPF_FAILED: Failed to mount eBPF</li><li>IPTABLE_FAILED: Failed to install iptables rules</li><li>REDIRECT_FAILED: Redirector invalid</li></ul>
 * @method void setTrafficPluginStatus(string $TrafficPluginStatus) Set <p>Detailed status of the traffic sandbox plugin. The specific reason is provided when installation fails.</p><p>Valid values:</p><ul><li>SUCCESS: Succeeded</li><li>NOT_SUPPORT: cgroup/netns/kernel not supported</li><li>CONTAINER_NOT_FOUND: Container not found</li><li>REQUIRE_RESTART: Target process restart required</li><li>CA_FAILED: Failed to install the CA certificate</li><li>EBPF_FAILED: Failed to mount eBPF</li><li>IPTABLE_FAILED: Failed to install iptables rules</li><li>REDIRECT_FAILED: Redirector invalid</li></ul>
 * @method string getTrafficPluginMessage() Obtain <p>Status message of the traffic sandbox plugin (generated from the detailed status in the requested language)</p>
 * @method void setTrafficPluginMessage(string $TrafficPluginMessage) Set <p>Status message of the traffic sandbox plugin (generated from the detailed status in the requested language)</p>
 * @method string getCommandPluginInstallStatus() Obtain <p>Command sandbox plugin installation status</p><p>Valid values:</p><ul><li>UNINSTALL: Not installed</li><li>INSTALLING: Installing</li><li>INSTALLED: Installed</li><li>INSTALL_FAIL: Installation failed</li></ul>
 * @method void setCommandPluginInstallStatus(string $CommandPluginInstallStatus) Set <p>Command sandbox plugin installation status</p><p>Valid values:</p><ul><li>UNINSTALL: Not installed</li><li>INSTALLING: Installing</li><li>INSTALLED: Installed</li><li>INSTALL_FAIL: Installation failed</li></ul>
 * @method boolean getAutoHookEnable() Obtain <p>Automatic hook switch of the traffic sandbox. true: enabled; false: disabled</p>
 * @method void setAutoHookEnable(boolean $AutoHookEnable) Set <p>Automatic hook switch of the traffic sandbox. true: enabled; false: disabled</p>
 * @method array getModuleStat() Obtain <p>Statistics of each sandbox module (ACL/DLP/LLM_AUDIT)</p>
 * @method void setModuleStat(array $ModuleStat) Set <p>Statistics of each sandbox module (ACL/DLP/LLM_AUDIT)</p>
 */
class AIAgentHostSandbox extends AbstractModel
{
    /**
     * @var string <p>Traffic sandbox plugin installation status</p><p>Valid values:</p><ul><li>UNINSTALL: Not installed</li><li>INSTALLING: Installing</li><li>INSTALLED: Installed</li><li>INSTALL_FAIL: Installation failed</li></ul>
     */
    public $TrafficPluginInstallStatus;

    /**
     * @var string <p>Last active time of the traffic sandbox plugin</p>
     */
    public $TrafficPluginActivityTime;

    /**
     * @var string <p>Detailed status of the traffic sandbox plugin. The specific reason is provided when installation fails.</p><p>Valid values:</p><ul><li>SUCCESS: Succeeded</li><li>NOT_SUPPORT: cgroup/netns/kernel not supported</li><li>CONTAINER_NOT_FOUND: Container not found</li><li>REQUIRE_RESTART: Target process restart required</li><li>CA_FAILED: Failed to install the CA certificate</li><li>EBPF_FAILED: Failed to mount eBPF</li><li>IPTABLE_FAILED: Failed to install iptables rules</li><li>REDIRECT_FAILED: Redirector invalid</li></ul>
     */
    public $TrafficPluginStatus;

    /**
     * @var string <p>Status message of the traffic sandbox plugin (generated from the detailed status in the requested language)</p>
     */
    public $TrafficPluginMessage;

    /**
     * @var string <p>Command sandbox plugin installation status</p><p>Valid values:</p><ul><li>UNINSTALL: Not installed</li><li>INSTALLING: Installing</li><li>INSTALLED: Installed</li><li>INSTALL_FAIL: Installation failed</li></ul>
     */
    public $CommandPluginInstallStatus;

    /**
     * @var boolean <p>Automatic hook switch of the traffic sandbox. true: enabled; false: disabled</p>
     */
    public $AutoHookEnable;

    /**
     * @var array <p>Statistics of each sandbox module (ACL/DLP/LLM_AUDIT)</p>
     */
    public $ModuleStat;

    /**
     * @param string $TrafficPluginInstallStatus <p>Traffic sandbox plugin installation status</p><p>Valid values:</p><ul><li>UNINSTALL: Not installed</li><li>INSTALLING: Installing</li><li>INSTALLED: Installed</li><li>INSTALL_FAIL: Installation failed</li></ul>
     * @param string $TrafficPluginActivityTime <p>Last active time of the traffic sandbox plugin</p>
     * @param string $TrafficPluginStatus <p>Detailed status of the traffic sandbox plugin. The specific reason is provided when installation fails.</p><p>Valid values:</p><ul><li>SUCCESS: Succeeded</li><li>NOT_SUPPORT: cgroup/netns/kernel not supported</li><li>CONTAINER_NOT_FOUND: Container not found</li><li>REQUIRE_RESTART: Target process restart required</li><li>CA_FAILED: Failed to install the CA certificate</li><li>EBPF_FAILED: Failed to mount eBPF</li><li>IPTABLE_FAILED: Failed to install iptables rules</li><li>REDIRECT_FAILED: Redirector invalid</li></ul>
     * @param string $TrafficPluginMessage <p>Status message of the traffic sandbox plugin (generated from the detailed status in the requested language)</p>
     * @param string $CommandPluginInstallStatus <p>Command sandbox plugin installation status</p><p>Valid values:</p><ul><li>UNINSTALL: Not installed</li><li>INSTALLING: Installing</li><li>INSTALLED: Installed</li><li>INSTALL_FAIL: Installation failed</li></ul>
     * @param boolean $AutoHookEnable <p>Automatic hook switch of the traffic sandbox. true: enabled; false: disabled</p>
     * @param array $ModuleStat <p>Statistics of each sandbox module (ACL/DLP/LLM_AUDIT)</p>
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
        if (array_key_exists("TrafficPluginInstallStatus",$param) and $param["TrafficPluginInstallStatus"] !== null) {
            $this->TrafficPluginInstallStatus = $param["TrafficPluginInstallStatus"];
        }

        if (array_key_exists("TrafficPluginActivityTime",$param) and $param["TrafficPluginActivityTime"] !== null) {
            $this->TrafficPluginActivityTime = $param["TrafficPluginActivityTime"];
        }

        if (array_key_exists("TrafficPluginStatus",$param) and $param["TrafficPluginStatus"] !== null) {
            $this->TrafficPluginStatus = $param["TrafficPluginStatus"];
        }

        if (array_key_exists("TrafficPluginMessage",$param) and $param["TrafficPluginMessage"] !== null) {
            $this->TrafficPluginMessage = $param["TrafficPluginMessage"];
        }

        if (array_key_exists("CommandPluginInstallStatus",$param) and $param["CommandPluginInstallStatus"] !== null) {
            $this->CommandPluginInstallStatus = $param["CommandPluginInstallStatus"];
        }

        if (array_key_exists("AutoHookEnable",$param) and $param["AutoHookEnable"] !== null) {
            $this->AutoHookEnable = $param["AutoHookEnable"];
        }

        if (array_key_exists("ModuleStat",$param) and $param["ModuleStat"] !== null) {
            $this->ModuleStat = [];
            foreach ($param["ModuleStat"] as $key => $value){
                $obj = new SandboxHostStat();
                $obj->deserialize($value);
                array_push($this->ModuleStat, $obj);
            }
        }
    }
}
