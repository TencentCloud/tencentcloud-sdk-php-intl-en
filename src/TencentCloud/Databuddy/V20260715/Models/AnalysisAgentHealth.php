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
 * Summary of agent health analysis (shared by the list page, details page, and check page). HealthStatus is derived from counts: UNCHECKED is returned if the agent is Stale or has never been successfully checked; NEEDS_ACTION is returned if BlockerCount>0; IMPROVABLE is returned if SuggestionCount>0; otherwise, GOOD is returned.
 *
 * @method string getHealthStatus() Obtain Health status. Valid values: NEEDS_ACTION / IMPROVABLE / GOOD / UNCHECKED
 * @method void setHealthStatus(string $HealthStatus) Set Health status. Valid values: NEEDS_ACTION / IMPROVABLE / GOOD / UNCHECKED
 * @method boolean getStale() Obtain The agent configuration or bound assets have changed after the check, and the result is outdated.
 * @method void setStale(boolean $Stale) Set The agent configuration or bound assets have changed after the check, and the result is outdated.
 * @method integer getBlockerCount() Obtain Number of BLOCKER-level conclusions
 * @method void setBlockerCount(integer $BlockerCount) Set Number of BLOCKER-level conclusions
 * @method integer getSuggestionCount() Obtain Number of SUGGESTION-level conclusions
 * @method void setSuggestionCount(integer $SuggestionCount) Set Number of SUGGESTION-level conclusions
 * @method integer getHintCount() Obtain Number of HINT-level conclusions
 * @method void setHintCount(integer $HintCount) Set Number of HINT-level conclusions
 * @method string getLastCheckTime() Obtain Completion time of the last successful check, in milliseconds timestamp; 0 if no check has ever succeeded.
 * @method void setLastCheckTime(string $LastCheckTime) Set Completion time of the last successful check, in milliseconds timestamp; 0 if no check has ever succeeded.
 * @method string getRunningCheckId() Obtain ID of the check in progress; An empty string indicates no check is in progress.
 * @method void setRunningCheckId(string $RunningCheckId) Set ID of the check in progress; An empty string indicates no check is in progress.
 */
class AnalysisAgentHealth extends AbstractModel
{
    /**
     * @var string Health status. Valid values: NEEDS_ACTION / IMPROVABLE / GOOD / UNCHECKED
     */
    public $HealthStatus;

    /**
     * @var boolean The agent configuration or bound assets have changed after the check, and the result is outdated.
     */
    public $Stale;

    /**
     * @var integer Number of BLOCKER-level conclusions
     */
    public $BlockerCount;

    /**
     * @var integer Number of SUGGESTION-level conclusions
     */
    public $SuggestionCount;

    /**
     * @var integer Number of HINT-level conclusions
     */
    public $HintCount;

    /**
     * @var string Completion time of the last successful check, in milliseconds timestamp; 0 if no check has ever succeeded.
     */
    public $LastCheckTime;

    /**
     * @var string ID of the check in progress; An empty string indicates no check is in progress.
     */
    public $RunningCheckId;

    /**
     * @param string $HealthStatus Health status. Valid values: NEEDS_ACTION / IMPROVABLE / GOOD / UNCHECKED
     * @param boolean $Stale The agent configuration or bound assets have changed after the check, and the result is outdated.
     * @param integer $BlockerCount Number of BLOCKER-level conclusions
     * @param integer $SuggestionCount Number of SUGGESTION-level conclusions
     * @param integer $HintCount Number of HINT-level conclusions
     * @param string $LastCheckTime Completion time of the last successful check, in milliseconds timestamp; 0 if no check has ever succeeded.
     * @param string $RunningCheckId ID of the check in progress; An empty string indicates no check is in progress.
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
        if (array_key_exists("HealthStatus",$param) and $param["HealthStatus"] !== null) {
            $this->HealthStatus = $param["HealthStatus"];
        }

        if (array_key_exists("Stale",$param) and $param["Stale"] !== null) {
            $this->Stale = $param["Stale"];
        }

        if (array_key_exists("BlockerCount",$param) and $param["BlockerCount"] !== null) {
            $this->BlockerCount = $param["BlockerCount"];
        }

        if (array_key_exists("SuggestionCount",$param) and $param["SuggestionCount"] !== null) {
            $this->SuggestionCount = $param["SuggestionCount"];
        }

        if (array_key_exists("HintCount",$param) and $param["HintCount"] !== null) {
            $this->HintCount = $param["HintCount"];
        }

        if (array_key_exists("LastCheckTime",$param) and $param["LastCheckTime"] !== null) {
            $this->LastCheckTime = $param["LastCheckTime"];
        }

        if (array_key_exists("RunningCheckId",$param) and $param["RunningCheckId"] !== null) {
            $this->RunningCheckId = $param["RunningCheckId"];
        }
    }
}
