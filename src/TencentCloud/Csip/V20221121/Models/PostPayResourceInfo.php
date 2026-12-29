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
 * Postpaid resource information.
 *
 * @method string getModule() Obtain Postpaid module
Valid values:
COS_AUDIT_POST: postpaid object storage anomaly detection
SKILL_SCAN_POST: postpaid Skill security detection
CONTAINER_POST: postpaid container security elastic scaling
CWP_POST: postpaid host security elastic scaling
 * @method void setModule(string $Module) Set Postpaid module
Valid values:
COS_AUDIT_POST: postpaid object storage anomaly detection
SKILL_SCAN_POST: postpaid Skill security detection
CONTAINER_POST: postpaid container security elastic scaling
CWP_POST: postpaid host security elastic scaling
 * @method string getStatus() Obtain Postpaid resource status
Valid values:
NOT_OPENED: not activated
NORMAL: normal
ISOLATED: isolated
 * @method void setStatus(string $Status) Set Postpaid resource status
Valid values:
NOT_OPENED: not activated
NORMAL: normal
ISOLATED: isolated
 * @method string getResourceId() Obtain Postpaid resource ID. It is an empty string when the service is not activated.
 * @method void setResourceId(string $ResourceId) Set Postpaid resource ID. It is an empty string when the service is not activated.
 * @method string getBeginTime() Obtain Resource start time. If no resource exists or the start time is empty, 1970-01-01T00:00:00Z is returned.
Parameter format: YYYY-MM-DDTHH:mm:ssZ (ISO8601 format)
 * @method void setBeginTime(string $BeginTime) Set Resource start time. If no resource exists or the start time is empty, 1970-01-01T00:00:00Z is returned.
Parameter format: YYYY-MM-DDTHH:mm:ssZ (ISO8601 format)
 * @method array getInquireKeys() Obtain Billing items currently activated for the resource. It is returned in both normal and isolated states, and is an empty array when the service is not activated.
Postpaid purchase does not limit billing items. Whether it takes effect depends on whether it includes the expected items corresponding to the prepaid configuration, which can be used to determine whether a configuration change is required.
 * @method void setInquireKeys(array $InquireKeys) Set Billing items currently activated for the resource. It is returned in both normal and isolated states, and is an empty array when the service is not activated.
Postpaid purchase does not limit billing items. Whether it takes effect depends on whether it includes the expected items corresponding to the prepaid configuration, which can be used to determine whether a configuration change is required.
 */
class PostPayResourceInfo extends AbstractModel
{
    /**
     * @var string Postpaid module
Valid values:
COS_AUDIT_POST: postpaid object storage anomaly detection
SKILL_SCAN_POST: postpaid Skill security detection
CONTAINER_POST: postpaid container security elastic scaling
CWP_POST: postpaid host security elastic scaling
     */
    public $Module;

    /**
     * @var string Postpaid resource status
Valid values:
NOT_OPENED: not activated
NORMAL: normal
ISOLATED: isolated
     */
    public $Status;

    /**
     * @var string Postpaid resource ID. It is an empty string when the service is not activated.
     */
    public $ResourceId;

    /**
     * @var string Resource start time. If no resource exists or the start time is empty, 1970-01-01T00:00:00Z is returned.
Parameter format: YYYY-MM-DDTHH:mm:ssZ (ISO8601 format)
     */
    public $BeginTime;

    /**
     * @var array Billing items currently activated for the resource. It is returned in both normal and isolated states, and is an empty array when the service is not activated.
Postpaid purchase does not limit billing items. Whether it takes effect depends on whether it includes the expected items corresponding to the prepaid configuration, which can be used to determine whether a configuration change is required.
     */
    public $InquireKeys;

    /**
     * @param string $Module Postpaid module
Valid values:
COS_AUDIT_POST: postpaid object storage anomaly detection
SKILL_SCAN_POST: postpaid Skill security detection
CONTAINER_POST: postpaid container security elastic scaling
CWP_POST: postpaid host security elastic scaling
     * @param string $Status Postpaid resource status
Valid values:
NOT_OPENED: not activated
NORMAL: normal
ISOLATED: isolated
     * @param string $ResourceId Postpaid resource ID. It is an empty string when the service is not activated.
     * @param string $BeginTime Resource start time. If no resource exists or the start time is empty, 1970-01-01T00:00:00Z is returned.
Parameter format: YYYY-MM-DDTHH:mm:ssZ (ISO8601 format)
     * @param array $InquireKeys Billing items currently activated for the resource. It is returned in both normal and isolated states, and is an empty array when the service is not activated.
Postpaid purchase does not limit billing items. Whether it takes effect depends on whether it includes the expected items corresponding to the prepaid configuration, which can be used to determine whether a configuration change is required.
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

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("BeginTime",$param) and $param["BeginTime"] !== null) {
            $this->BeginTime = $param["BeginTime"];
        }

        if (array_key_exists("InquireKeys",$param) and $param["InquireKeys"] !== null) {
            $this->InquireKeys = $param["InquireKeys"];
        }
    }
}
