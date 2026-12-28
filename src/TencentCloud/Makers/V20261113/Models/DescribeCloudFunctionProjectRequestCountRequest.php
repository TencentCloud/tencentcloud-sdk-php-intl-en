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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCloudFunctionProjectRequestCount request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method string getStartTime() Obtain <p>Start time in strict ISO 8601 format with an explicit time zone. The maximum span is 32 days.</p>
 * @method void setStartTime(string $StartTime) Set <p>Start time in strict ISO 8601 format with an explicit time zone. The maximum span is 32 days.</p>
 * @method string getEndTime() Obtain <p>End time in the same format as StartTime.</p>
 * @method void setEndTime(string $EndTime) Set <p>End time in the same format as StartTime.</p>
 * @method string getProjectType() Obtain <p>Project type: cloud_function or agent.</p>
 * @method void setProjectType(string $ProjectType) Set <p>Project type: cloud_function or agent.</p>
 */
class DescribeCloudFunctionProjectRequestCountRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Start time in strict ISO 8601 format with an explicit time zone. The maximum span is 32 days.</p>
     */
    public $StartTime;

    /**
     * @var string <p>End time in the same format as StartTime.</p>
     */
    public $EndTime;

    /**
     * @var string <p>Project type: cloud_function or agent.</p>
     */
    public $ProjectType;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param string $StartTime <p>Start time in strict ISO 8601 format with an explicit time zone. The maximum span is 32 days.</p>
     * @param string $EndTime <p>End time in the same format as StartTime.</p>
     * @param string $ProjectType <p>Project type: cloud_function or agent.</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("ProjectType",$param) and $param["ProjectType"] !== null) {
            $this->ProjectType = $param["ProjectType"];
        }
    }
}
