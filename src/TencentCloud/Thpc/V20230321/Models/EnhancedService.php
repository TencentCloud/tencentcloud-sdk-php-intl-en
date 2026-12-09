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
namespace TencentCloud\Thpc\V20230321\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Describes the enablement status and settings of enhanced services for the instance, such as Cloud Security, Tencent Cloud Observability Platform, and other instance agents.
 *
 * @method RunSecurityServiceEnabled getSecurityService() Obtain Enable Cloud Security Service. If this parameter is not specified, Cloud Security Service is enabled by default.
 * @method void setSecurityService(RunSecurityServiceEnabled $SecurityService) Set Enable Cloud Security Service. If this parameter is not specified, Cloud Security Service is enabled by default.
 * @method RunMonitorServiceEnabled getMonitorService() Obtain Enable Tencent Cloud Observability Platform Service. If this parameter is not specified, Tencent Cloud Observability Platform Service is enabled by default.
 * @method void setMonitorService(RunMonitorServiceEnabled $MonitorService) Set Enable Tencent Cloud Observability Platform Service. If this parameter is not specified, Tencent Cloud Observability Platform Service is enabled by default.
 * @method RunAutomationServiceEnabled getAutomationService() Obtain Enable TencentCloud Automation Tools (TAT). If this parameter is not specified, TencentCloud Automation Tools is enabled by default.
 * @method void setAutomationService(RunAutomationServiceEnabled $AutomationService) Set Enable TencentCloud Automation Tools (TAT). If this parameter is not specified, TencentCloud Automation Tools is enabled by default.
 */
class EnhancedService extends AbstractModel
{
    /**
     * @var RunSecurityServiceEnabled Enable Cloud Security Service. If this parameter is not specified, Cloud Security Service is enabled by default.
     */
    public $SecurityService;

    /**
     * @var RunMonitorServiceEnabled Enable Tencent Cloud Observability Platform Service. If this parameter is not specified, Tencent Cloud Observability Platform Service is enabled by default.
     */
    public $MonitorService;

    /**
     * @var RunAutomationServiceEnabled Enable TencentCloud Automation Tools (TAT). If this parameter is not specified, TencentCloud Automation Tools is enabled by default.
     */
    public $AutomationService;

    /**
     * @param RunSecurityServiceEnabled $SecurityService Enable Cloud Security Service. If this parameter is not specified, Cloud Security Service is enabled by default.
     * @param RunMonitorServiceEnabled $MonitorService Enable Tencent Cloud Observability Platform Service. If this parameter is not specified, Tencent Cloud Observability Platform Service is enabled by default.
     * @param RunAutomationServiceEnabled $AutomationService Enable TencentCloud Automation Tools (TAT). If this parameter is not specified, TencentCloud Automation Tools is enabled by default.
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
        if (array_key_exists("SecurityService",$param) and $param["SecurityService"] !== null) {
            $this->SecurityService = new RunSecurityServiceEnabled();
            $this->SecurityService->deserialize($param["SecurityService"]);
        }

        if (array_key_exists("MonitorService",$param) and $param["MonitorService"] !== null) {
            $this->MonitorService = new RunMonitorServiceEnabled();
            $this->MonitorService->deserialize($param["MonitorService"]);
        }

        if (array_key_exists("AutomationService",$param) and $param["AutomationService"] !== null) {
            $this->AutomationService = new RunAutomationServiceEnabled();
            $this->AutomationService->deserialize($param["AutomationService"]);
        }
    }
}
