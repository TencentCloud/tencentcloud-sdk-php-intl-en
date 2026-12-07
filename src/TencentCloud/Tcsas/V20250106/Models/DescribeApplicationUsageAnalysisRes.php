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
namespace TencentCloud\Tcsas\V20250106\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Response of the superapp usage analytics query.
 *
 * @method integer getActiveUsers() Obtain <p>Number of active users.</p>
 * @method void setActiveUsers(integer $ActiveUsers) Set <p>Number of active users.</p>
 * @method integer getNewUsers() Obtain <p>Number of new devices.</p>
 * @method void setNewUsers(integer $NewUsers) Set <p>Number of new devices.</p>
 * @method integer getStartsNums() Obtain <p>Number of mini program launches.</p>
 * @method void setStartsNums(integer $StartsNums) Set <p>Number of mini program launches.</p>
 * @method string getAvgUsageDuration() Obtain <p>Average usage duration per user.</p>
 * @method void setAvgUsageDuration(string $AvgUsageDuration) Set <p>Average usage duration per user.</p>
 * @method integer getAdvertImpressions() Obtain <p>Number of valid ad impressions.</p>
 * @method void setAdvertImpressions(integer $AdvertImpressions) Set <p>Number of valid ad impressions.</p>
 * @method string getAdvertEstimatedEarnings() Obtain <p>Estimated ad earnings.</p>
 * @method void setAdvertEstimatedEarnings(string $AdvertEstimatedEarnings) Set <p>Estimated ad earnings.</p>
 */
class DescribeApplicationUsageAnalysisRes extends AbstractModel
{
    /**
     * @var integer <p>Number of active users.</p>
     */
    public $ActiveUsers;

    /**
     * @var integer <p>Number of new devices.</p>
     */
    public $NewUsers;

    /**
     * @var integer <p>Number of mini program launches.</p>
     */
    public $StartsNums;

    /**
     * @var string <p>Average usage duration per user.</p>
     */
    public $AvgUsageDuration;

    /**
     * @var integer <p>Number of valid ad impressions.</p>
     */
    public $AdvertImpressions;

    /**
     * @var string <p>Estimated ad earnings.</p>
     */
    public $AdvertEstimatedEarnings;

    /**
     * @param integer $ActiveUsers <p>Number of active users.</p>
     * @param integer $NewUsers <p>Number of new devices.</p>
     * @param integer $StartsNums <p>Number of mini program launches.</p>
     * @param string $AvgUsageDuration <p>Average usage duration per user.</p>
     * @param integer $AdvertImpressions <p>Number of valid ad impressions.</p>
     * @param string $AdvertEstimatedEarnings <p>Estimated ad earnings.</p>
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
        if (array_key_exists("ActiveUsers",$param) and $param["ActiveUsers"] !== null) {
            $this->ActiveUsers = $param["ActiveUsers"];
        }

        if (array_key_exists("NewUsers",$param) and $param["NewUsers"] !== null) {
            $this->NewUsers = $param["NewUsers"];
        }

        if (array_key_exists("StartsNums",$param) and $param["StartsNums"] !== null) {
            $this->StartsNums = $param["StartsNums"];
        }

        if (array_key_exists("AvgUsageDuration",$param) and $param["AvgUsageDuration"] !== null) {
            $this->AvgUsageDuration = $param["AvgUsageDuration"];
        }

        if (array_key_exists("AdvertImpressions",$param) and $param["AdvertImpressions"] !== null) {
            $this->AdvertImpressions = $param["AdvertImpressions"];
        }

        if (array_key_exists("AdvertEstimatedEarnings",$param) and $param["AdvertEstimatedEarnings"] !== null) {
            $this->AdvertEstimatedEarnings = $param["AdvertEstimatedEarnings"];
        }
    }
}
