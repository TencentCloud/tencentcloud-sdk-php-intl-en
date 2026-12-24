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
 * Details of LH hosts for which snapshots cannot be created or whose snapshot availability cannot be confirmed.
 *
 * @method string getInstanceId() Obtain Host instance ID
Parameter format: lhins-xxxxxxxx.
 * @method void setInstanceId(string $InstanceId) Set Host instance ID
Parameter format: lhins-xxxxxxxx.
 * @method string getMachineName() Obtain Host name
 * @method void setMachineName(string $MachineName) Set Host name
 * @method string getRegion() Obtain Host region
 * @method void setRegion(string $Region) Set Host region
 * @method string getReasonCode() Obtain Snapshot exception reason code
Valid values:
SNAPSHOT_QUOTA_EXHAUSTED: Snapshot quota exhausted
SNAPSHOT_QUOTA_INSUFFICIENT: Remaining quota is insufficient to cover this task
SNAPSHOT_BUNDLE_NOT_SUPPORTED: The current instance bundle does not support snapshot creation
SNAPSHOT_CHECK_FAILED: Snapshot availability check failed.
 * @method void setReasonCode(string $ReasonCode) Set Snapshot exception reason code
Valid values:
SNAPSHOT_QUOTA_EXHAUSTED: Snapshot quota exhausted
SNAPSHOT_QUOTA_INSUFFICIENT: Remaining quota is insufficient to cover this task
SNAPSHOT_BUNDLE_NOT_SUPPORTED: The current instance bundle does not support snapshot creation
SNAPSHOT_CHECK_FAILED: Snapshot availability check failed.
 * @method string getReasonMessage() Obtain Snapshot exception reason description
 * @method void setReasonMessage(string $ReasonMessage) Set Snapshot exception reason description
 */
class VulFixSnapshotPreCheckItem extends AbstractModel
{
    /**
     * @var string Host instance ID
Parameter format: lhins-xxxxxxxx.
     */
    public $InstanceId;

    /**
     * @var string Host name
     */
    public $MachineName;

    /**
     * @var string Host region
     */
    public $Region;

    /**
     * @var string Snapshot exception reason code
Valid values:
SNAPSHOT_QUOTA_EXHAUSTED: Snapshot quota exhausted
SNAPSHOT_QUOTA_INSUFFICIENT: Remaining quota is insufficient to cover this task
SNAPSHOT_BUNDLE_NOT_SUPPORTED: The current instance bundle does not support snapshot creation
SNAPSHOT_CHECK_FAILED: Snapshot availability check failed.
     */
    public $ReasonCode;

    /**
     * @var string Snapshot exception reason description
     */
    public $ReasonMessage;

    /**
     * @param string $InstanceId Host instance ID
Parameter format: lhins-xxxxxxxx.
     * @param string $MachineName Host name
     * @param string $Region Host region
     * @param string $ReasonCode Snapshot exception reason code
Valid values:
SNAPSHOT_QUOTA_EXHAUSTED: Snapshot quota exhausted
SNAPSHOT_QUOTA_INSUFFICIENT: Remaining quota is insufficient to cover this task
SNAPSHOT_BUNDLE_NOT_SUPPORTED: The current instance bundle does not support snapshot creation
SNAPSHOT_CHECK_FAILED: Snapshot availability check failed.
     * @param string $ReasonMessage Snapshot exception reason description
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("MachineName",$param) and $param["MachineName"] !== null) {
            $this->MachineName = $param["MachineName"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("ReasonCode",$param) and $param["ReasonCode"] !== null) {
            $this->ReasonCode = $param["ReasonCode"];
        }

        if (array_key_exists("ReasonMessage",$param) and $param["ReasonMessage"] !== null) {
            $this->ReasonMessage = $param["ReasonMessage"];
        }
    }
}
