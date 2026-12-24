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
 * Skill scan statistics (tenant dimension)
 *
 * @method integer getAlertCount() Obtain <p>Number of unresolved alerts from skill scan</p>
 * @method void setAlertCount(integer $AlertCount) Set <p>Number of unresolved alerts from skill scan</p>
 * @method integer getAlertNewCount() Obtain <p>Number of new alerts today, counted by the time when alerts are first generated</p>
 * @method void setAlertNewCount(integer $AlertNewCount) Set <p>Number of new alerts today, counted by the time when alerts are first generated</p>
 * @method integer getAssetCount() Obtain <p>Total number of AI Agent hosts</p>
 * @method void setAssetCount(integer $AssetCount) Set <p>Total number of AI Agent hosts</p>
 */
class SkillScanStat extends AbstractModel
{
    /**
     * @var integer <p>Number of unresolved alerts from skill scan</p>
     */
    public $AlertCount;

    /**
     * @var integer <p>Number of new alerts today, counted by the time when alerts are first generated</p>
     */
    public $AlertNewCount;

    /**
     * @var integer <p>Total number of AI Agent hosts</p>
     */
    public $AssetCount;

    /**
     * @param integer $AlertCount <p>Number of unresolved alerts from skill scan</p>
     * @param integer $AlertNewCount <p>Number of new alerts today, counted by the time when alerts are first generated</p>
     * @param integer $AssetCount <p>Total number of AI Agent hosts</p>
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

        if (array_key_exists("AlertNewCount",$param) and $param["AlertNewCount"] !== null) {
            $this->AlertNewCount = $param["AlertNewCount"];
        }

        if (array_key_exists("AssetCount",$param) and $param["AssetCount"] !== null) {
            $this->AssetCount = $param["AssetCount"];
        }
    }
}
