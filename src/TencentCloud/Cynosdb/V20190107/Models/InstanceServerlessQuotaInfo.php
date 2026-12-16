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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * serverless elastic configuration details of the instance.
 *
 * @method string getInstanceId() Obtain <p>Instance ID.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Instance ID.</p>
 * @method string getInstanceType() Obtain <p>Instance type.</p><p>Valid values:</p><ul><li>rw: read/write</li><li>ro: read-only</li></ul>
 * @method void setInstanceType(string $InstanceType) Set <p>Instance type.</p><p>Valid values:</p><ul><li>rw: read/write</li><li>ro: read-only</li></ul>
 * @method float getMaxCcu() Obtain <p>Maximum CCU specification.</p>
 * @method void setMaxCcu(float $MaxCcu) Set <p>Maximum CCU specification.</p>
 * @method string getStatus() Obtain <p>Serverless elastic enablement status of the instance.</p><p>Valid values:</p><ul><li>opening: enabling</li><li>opened: enabled</li><li>closing: disabling</li><li>closed: disabled</li></ul>
 * @method void setStatus(string $Status) Set <p>Serverless elastic enablement status of the instance.</p><p>Valid values:</p><ul><li>opening: enabling</li><li>opened: enabled</li><li>closing: disabling</li><li>closed: disabled</li></ul>
 * @method string getEnableTime() Obtain <p>Time when Serverless elasticity is enabled.</p>
 * @method void setEnableTime(string $EnableTime) Set <p>Time when Serverless elasticity is enabled.</p>
 */
class InstanceServerlessQuotaInfo extends AbstractModel
{
    /**
     * @var string <p>Instance ID.</p>
     */
    public $InstanceId;

    /**
     * @var string <p>Instance type.</p><p>Valid values:</p><ul><li>rw: read/write</li><li>ro: read-only</li></ul>
     */
    public $InstanceType;

    /**
     * @var float <p>Maximum CCU specification.</p>
     */
    public $MaxCcu;

    /**
     * @var string <p>Serverless elastic enablement status of the instance.</p><p>Valid values:</p><ul><li>opening: enabling</li><li>opened: enabled</li><li>closing: disabling</li><li>closed: disabled</li></ul>
     */
    public $Status;

    /**
     * @var string <p>Time when Serverless elasticity is enabled.</p>
     */
    public $EnableTime;

    /**
     * @param string $InstanceId <p>Instance ID.</p>
     * @param string $InstanceType <p>Instance type.</p><p>Valid values:</p><ul><li>rw: read/write</li><li>ro: read-only</li></ul>
     * @param float $MaxCcu <p>Maximum CCU specification.</p>
     * @param string $Status <p>Serverless elastic enablement status of the instance.</p><p>Valid values:</p><ul><li>opening: enabling</li><li>opened: enabled</li><li>closing: disabling</li><li>closed: disabled</li></ul>
     * @param string $EnableTime <p>Time when Serverless elasticity is enabled.</p>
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

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("MaxCcu",$param) and $param["MaxCcu"] !== null) {
            $this->MaxCcu = $param["MaxCcu"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("EnableTime",$param) and $param["EnableTime"] !== null) {
            $this->EnableTime = $param["EnableTime"];
        }
    }
}
