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
namespace TencentCloud\Sqlserver\V20180328\Models;
use TencentCloud\Common\AbstractModel;

/**
 * StartDBInstance request structure.
 *
 * @method string getInstanceId() Obtain <p>Instance ID.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Instance ID.</p>
 * @method integer getWaitSwitch() Obtain <p>Pause setting. 0: pause immediately; 1: pause within the maintenance time window. Default value: 0.</p><p>Valid values:</p><ul><li>Pause immediately: 0</li><li>Pause within the maintenance time window: 1</li></ul>
 * @method void setWaitSwitch(integer $WaitSwitch) Set <p>Pause setting. 0: pause immediately; 1: pause within the maintenance time window. Default value: 0.</p><p>Valid values:</p><ul><li>Pause immediately: 0</li><li>Pause within the maintenance time window: 1</li></ul>
 */
class StartDBInstanceRequest extends AbstractModel
{
    /**
     * @var string <p>Instance ID.</p>
     */
    public $InstanceId;

    /**
     * @var integer <p>Pause setting. 0: pause immediately; 1: pause within the maintenance time window. Default value: 0.</p><p>Valid values:</p><ul><li>Pause immediately: 0</li><li>Pause within the maintenance time window: 1</li></ul>
     */
    public $WaitSwitch;

    /**
     * @param string $InstanceId <p>Instance ID.</p>
     * @param integer $WaitSwitch <p>Pause setting. 0: pause immediately; 1: pause within the maintenance time window. Default value: 0.</p><p>Valid values:</p><ul><li>Pause immediately: 0</li><li>Pause within the maintenance time window: 1</li></ul>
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

        if (array_key_exists("WaitSwitch",$param) and $param["WaitSwitch"] !== null) {
            $this->WaitSwitch = $param["WaitSwitch"];
        }
    }
}
