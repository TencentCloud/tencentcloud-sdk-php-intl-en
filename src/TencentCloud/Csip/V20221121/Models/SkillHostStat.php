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
 * Skill scanning statistics of a single host in the host list
 *
 * @method integer getAlertCount() Obtain <p>Number of unhandled alerts from skill scanning for this host</p>
 * @method void setAlertCount(integer $AlertCount) Set <p>Number of unhandled alerts from skill scanning for this host</p>
 */
class SkillHostStat extends AbstractModel
{
    /**
     * @var integer <p>Number of unhandled alerts from skill scanning for this host</p>
     */
    public $AlertCount;

    /**
     * @param integer $AlertCount <p>Number of unhandled alerts from skill scanning for this host</p>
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
        if (array_key_exists("AlertCount",$param) and $param["AlertCount"] !== null) {
            $this->AlertCount = $param["AlertCount"];
        }
    }
}
