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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Instance information of the inference service.
 *
 * @method string getInstanceId() Obtain <p>Instance ID.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Instance ID.</p>
 * @method string getStatus() Obtain <p>Instance status.</p><p>Valid values:</p><ul><li>Pending: Pending;</li><li>Running: Running;</li><li>Succeeded: Succeeded;</li><li>Failed: Failed;</li><li>Unknown: Unknown.</li></ul>
 * @method void setStatus(string $Status) Set <p>Instance status.</p><p>Valid values:</p><ul><li>Pending: Pending;</li><li>Running: Running;</li><li>Succeeded: Succeeded;</li><li>Failed: Failed;</li><li>Unknown: Unknown.</li></ul>
 * @method string getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p>
 */
class InferenceServiceInstance extends AbstractModel
{
    /**
     * @var string <p>Instance ID.</p>
     */
    public $InstanceId;

    /**
     * @var string <p>Instance status.</p><p>Valid values:</p><ul><li>Pending: Pending;</li><li>Running: Running;</li><li>Succeeded: Succeeded;</li><li>Failed: Failed;</li><li>Unknown: Unknown.</li></ul>
     */
    public $Status;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @param string $InstanceId <p>Instance ID.</p>
     * @param string $Status <p>Instance status.</p><p>Valid values:</p><ul><li>Pending: Pending;</li><li>Running: Running;</li><li>Succeeded: Succeeded;</li><li>Failed: Failed;</li><li>Unknown: Unknown.</li></ul>
     * @param string $CreateTime <p>Creation time.</p>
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

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }
    }
}
