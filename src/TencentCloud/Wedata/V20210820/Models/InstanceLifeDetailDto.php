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
namespace TencentCloud\Wedata\V20210820\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Instance Lifecycle Detail
 *
 * @method string getState() Obtain **Instance status**
- [0] indicates waiting for an event
- [12] indicates waiting for upstream
- [6, 7, 9, 10, 18] indicates waiting to run
- [1, 19, 22] indicates running
- [21] indicates skipped
- [3] indicates failed retry
- [8, 4, 5, 13] indicates failed
- [2] indicates success
 * @method void setState(string $State) Set **Instance status**
- [0] indicates waiting for an event
- [12] indicates waiting for upstream
- [6, 7, 9, 10, 18] indicates waiting to run
- [1, 19, 22] indicates running
- [21] indicates skipped
- [3] indicates failed retry
- [8, 4, 5, 13] indicates failed
- [2] indicates success
 * @method string getStartTime() Obtain Time when the status started
 * @method void setStartTime(string $StartTime) Set Time when the status started
 * @method string getDetailState() Obtain **Instance lifecycle stage status**

- WAIT_UPSTREAM indicates waiting for event/upstream status
- WAIT_RUN indicates waiting for running status
- RUNNING indicates running status
- COMPLETE indicates final state - completed
- FAILED indicates final state - failed retry
- EXPIRED indicates final state - failed
- SKIP_RUNNING indicates final state - branch skipped by upstream branch node
- HISTORY indicates compatibility with historical instances before 2024-03-30. Instances after that date do not need to pay attention to this enum type.
 * @method void setDetailState(string $DetailState) Set **Instance lifecycle stage status**

- WAIT_UPSTREAM indicates waiting for event/upstream status
- WAIT_RUN indicates waiting for running status
- RUNNING indicates running status
- COMPLETE indicates final state - completed
- FAILED indicates final state - failed retry
- EXPIRED indicates final state - failed
- SKIP_RUNNING indicates final state - branch skipped by upstream branch node
- HISTORY indicates compatibility with historical instances before 2024-03-30. Instances after that date do not need to pay attention to this enum type.
 * @method string getEndTime() Obtain Time when the status ended
 * @method void setEndTime(string $EndTime) Set Time when the status ended
 */
class InstanceLifeDetailDto extends AbstractModel
{
    /**
     * @var string **Instance status**
- [0] indicates waiting for an event
- [12] indicates waiting for upstream
- [6, 7, 9, 10, 18] indicates waiting to run
- [1, 19, 22] indicates running
- [21] indicates skipped
- [3] indicates failed retry
- [8, 4, 5, 13] indicates failed
- [2] indicates success
     */
    public $State;

    /**
     * @var string Time when the status started
     */
    public $StartTime;

    /**
     * @var string **Instance lifecycle stage status**

- WAIT_UPSTREAM indicates waiting for event/upstream status
- WAIT_RUN indicates waiting for running status
- RUNNING indicates running status
- COMPLETE indicates final state - completed
- FAILED indicates final state - failed retry
- EXPIRED indicates final state - failed
- SKIP_RUNNING indicates final state - branch skipped by upstream branch node
- HISTORY indicates compatibility with historical instances before 2024-03-30. Instances after that date do not need to pay attention to this enum type.
     */
    public $DetailState;

    /**
     * @var string Time when the status ended
     */
    public $EndTime;

    /**
     * @param string $State **Instance status**
- [0] indicates waiting for an event
- [12] indicates waiting for upstream
- [6, 7, 9, 10, 18] indicates waiting to run
- [1, 19, 22] indicates running
- [21] indicates skipped
- [3] indicates failed retry
- [8, 4, 5, 13] indicates failed
- [2] indicates success
     * @param string $StartTime Time when the status started
     * @param string $DetailState **Instance lifecycle stage status**

- WAIT_UPSTREAM indicates waiting for event/upstream status
- WAIT_RUN indicates waiting for running status
- RUNNING indicates running status
- COMPLETE indicates final state - completed
- FAILED indicates final state - failed retry
- EXPIRED indicates final state - failed
- SKIP_RUNNING indicates final state - branch skipped by upstream branch node
- HISTORY indicates compatibility with historical instances before 2024-03-30. Instances after that date do not need to pay attention to this enum type.
     * @param string $EndTime Time when the status ended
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
        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("DetailState",$param) and $param["DetailState"] !== null) {
            $this->DetailState = $param["DetailState"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }
    }
}
