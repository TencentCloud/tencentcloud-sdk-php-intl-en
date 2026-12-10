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
 * Result returned after deleting a compute resource
 *
 * @method boolean getHasRunningTasks() Obtain Whether there are running tasks (returned in the forced deletion scenario)
 * @method void setHasRunningTasks(boolean $HasRunningTasks) Set Whether there are running tasks (returned in the forced deletion scenario)
 * @method boolean getStatus() Obtain Whether the operation is successful
 * @method void setStatus(boolean $Status) Set Whether the operation is successful
 */
class DeleteComputeRsp extends AbstractModel
{
    /**
     * @var boolean Whether there are running tasks (returned in the forced deletion scenario)
     */
    public $HasRunningTasks;

    /**
     * @var boolean Whether the operation is successful
     */
    public $Status;

    /**
     * @param boolean $HasRunningTasks Whether there are running tasks (returned in the forced deletion scenario)
     * @param boolean $Status Whether the operation is successful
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
        if (array_key_exists("HasRunningTasks",$param) and $param["HasRunningTasks"] !== null) {
            $this->HasRunningTasks = $param["HasRunningTasks"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
