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
namespace TencentCloud\Ckafka\V20190819\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateSystemMaintenanceTime request structure.
 *
 * @method string getInstanceId() Obtain <p>Id of the ckafka cluster instance</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Id of the ckafka cluster instance</p>
 * @method integer getDuration() Obtain <p>Continuous maintenance duration, 1-24 hours</p>
 * @method void setDuration(integer $Duration) Set <p>Continuous maintenance duration, 1-24 hours</p>
 * @method array getWeek() Obtain <p>Maintenance duration. The first digit represents Monday. 0 indicates no maintenance, and 1 indicates maintenance.</p>
 * @method void setWeek(array $Week) Set <p>Maintenance duration. The first digit represents Monday. 0 indicates no maintenance, and 1 indicates maintenance.</p>
 * @method string getStartTime() Obtain <p>Daily maintenance window start time</p>
 * @method void setStartTime(string $StartTime) Set <p>Daily maintenance window start time</p>
 */
class CreateSystemMaintenanceTimeRequest extends AbstractModel
{
    /**
     * @var string <p>Id of the ckafka cluster instance</p>
     */
    public $InstanceId;

    /**
     * @var integer <p>Continuous maintenance duration, 1-24 hours</p>
     */
    public $Duration;

    /**
     * @var array <p>Maintenance duration. The first digit represents Monday. 0 indicates no maintenance, and 1 indicates maintenance.</p>
     */
    public $Week;

    /**
     * @var string <p>Daily maintenance window start time</p>
     */
    public $StartTime;

    /**
     * @param string $InstanceId <p>Id of the ckafka cluster instance</p>
     * @param integer $Duration <p>Continuous maintenance duration, 1-24 hours</p>
     * @param array $Week <p>Maintenance duration. The first digit represents Monday. 0 indicates no maintenance, and 1 indicates maintenance.</p>
     * @param string $StartTime <p>Daily maintenance window start time</p>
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

        if (array_key_exists("Duration",$param) and $param["Duration"] !== null) {
            $this->Duration = $param["Duration"];
        }

        if (array_key_exists("Week",$param) and $param["Week"] !== null) {
            $this->Week = $param["Week"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }
    }
}
