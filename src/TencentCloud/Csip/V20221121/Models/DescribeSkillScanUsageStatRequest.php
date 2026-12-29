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
 * DescribeSkillScanUsageStat request structure.
 *
 * @method string getStartTime() Obtain Start time. Statistics on tasks with an upload time not earlier than this moment.
Parameter format: YYYY-MM-DD HH:mm:ss
Maximum length: 128 characters
Recommended to be passed in at the same time as EndTime. If not passed in, this month's data is used by default.
 * @method void setStartTime(string $StartTime) Set Start time. Statistics on tasks with an upload time not earlier than this moment.
Parameter format: YYYY-MM-DD HH:mm:ss
Maximum length: 128 characters
Recommended to be passed in at the same time as EndTime. If not passed in, this month's data is used by default.
 * @method string getEndTime() Obtain End time. Statistics on tasks with an upload time not after this moment.
Parameter format: YYYY-MM-DD HH:mm:ss
Maximum length: 128 characters
Recommended to be passed in at the same time as StartTime. If not passed in, this month's data is used by default.
 * @method void setEndTime(string $EndTime) Set End time. Statistics on tasks with an upload time not after this moment.
Parameter format: YYYY-MM-DD HH:mm:ss
Maximum length: 128 characters
Recommended to be passed in at the same time as StartTime. If not passed in, this month's data is used by default.
 */
class DescribeSkillScanUsageStatRequest extends AbstractModel
{
    /**
     * @var string Start time. Statistics on tasks with an upload time not earlier than this moment.
Parameter format: YYYY-MM-DD HH:mm:ss
Maximum length: 128 characters
Recommended to be passed in at the same time as EndTime. If not passed in, this month's data is used by default.
     */
    public $StartTime;

    /**
     * @var string End time. Statistics on tasks with an upload time not after this moment.
Parameter format: YYYY-MM-DD HH:mm:ss
Maximum length: 128 characters
Recommended to be passed in at the same time as StartTime. If not passed in, this month's data is used by default.
     */
    public $EndTime;

    /**
     * @param string $StartTime Start time. Statistics on tasks with an upload time not earlier than this moment.
Parameter format: YYYY-MM-DD HH:mm:ss
Maximum length: 128 characters
Recommended to be passed in at the same time as EndTime. If not passed in, this month's data is used by default.
     * @param string $EndTime End time. Statistics on tasks with an upload time not after this moment.
Parameter format: YYYY-MM-DD HH:mm:ss
Maximum length: 128 characters
Recommended to be passed in at the same time as StartTime. If not passed in, this month's data is used by default.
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
        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }
    }
}
