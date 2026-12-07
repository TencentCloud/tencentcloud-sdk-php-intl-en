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
 * Detailed data of a superapp report.
 *
 * @method integer getActiveDeviceNum() Obtain <p>Number of active devices.</p>
 * @method void setActiveDeviceNum(integer $ActiveDeviceNum) Set <p>Number of active devices.</p>
 * @method string getAdEffectiveShowNum() Obtain <p>Number of valid ad impressions.</p>
 * @method void setAdEffectiveShowNum(string $AdEffectiveShowNum) Set <p>Number of valid ad impressions.</p>
 * @method string getAdEstimatedIncome() Obtain <p>Estimated ad earnings.</p>
 * @method void setAdEstimatedIncome(string $AdEstimatedIncome) Set <p>Estimated ad earnings.</p>
 * @method string getDataTime() Obtain <p>Start date of the data to query.</p><p>Format: YYYYMMDD.</p>
 * @method void setDataTime(string $DataTime) Set <p>Start date of the data to query.</p><p>Format: YYYYMMDD.</p>
 * @method string getMNGAvgDuration() Obtain <p>Average usage duration per user of mini games.</p>
 * @method void setMNGAvgDuration(string $MNGAvgDuration) Set <p>Average usage duration per user of mini games.</p>
 * @method integer getMNGOpenNum() Obtain <p>Number of mini game launches.</p>
 * @method void setMNGOpenNum(integer $MNGOpenNum) Set <p>Number of mini game launches.</p>
 * @method string getMNPAvgDuration() Obtain <p>Average usage duration per user of mini programs.</p>
 * @method void setMNPAvgDuration(string $MNPAvgDuration) Set <p>Average usage duration per user of mini programs.</p>
 * @method integer getMNPOpenNum() Obtain <p>Number of mini program launches.</p>
 * @method void setMNPOpenNum(integer $MNPOpenNum) Set <p>Number of mini program launches.</p>
 * @method integer getNewDeviceNum() Obtain <p>Number of new devices.</p>
 * @method void setNewDeviceNum(integer $NewDeviceNum) Set <p>Number of new devices.</p>
 */
class DescribeAppReportDetailedData extends AbstractModel
{
    /**
     * @var integer <p>Number of active devices.</p>
     */
    public $ActiveDeviceNum;

    /**
     * @var string <p>Number of valid ad impressions.</p>
     */
    public $AdEffectiveShowNum;

    /**
     * @var string <p>Estimated ad earnings.</p>
     */
    public $AdEstimatedIncome;

    /**
     * @var string <p>Start date of the data to query.</p><p>Format: YYYYMMDD.</p>
     */
    public $DataTime;

    /**
     * @var string <p>Average usage duration per user of mini games.</p>
     */
    public $MNGAvgDuration;

    /**
     * @var integer <p>Number of mini game launches.</p>
     */
    public $MNGOpenNum;

    /**
     * @var string <p>Average usage duration per user of mini programs.</p>
     */
    public $MNPAvgDuration;

    /**
     * @var integer <p>Number of mini program launches.</p>
     */
    public $MNPOpenNum;

    /**
     * @var integer <p>Number of new devices.</p>
     */
    public $NewDeviceNum;

    /**
     * @param integer $ActiveDeviceNum <p>Number of active devices.</p>
     * @param string $AdEffectiveShowNum <p>Number of valid ad impressions.</p>
     * @param string $AdEstimatedIncome <p>Estimated ad earnings.</p>
     * @param string $DataTime <p>Start date of the data to query.</p><p>Format: YYYYMMDD.</p>
     * @param string $MNGAvgDuration <p>Average usage duration per user of mini games.</p>
     * @param integer $MNGOpenNum <p>Number of mini game launches.</p>
     * @param string $MNPAvgDuration <p>Average usage duration per user of mini programs.</p>
     * @param integer $MNPOpenNum <p>Number of mini program launches.</p>
     * @param integer $NewDeviceNum <p>Number of new devices.</p>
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
        if (array_key_exists("ActiveDeviceNum",$param) and $param["ActiveDeviceNum"] !== null) {
            $this->ActiveDeviceNum = $param["ActiveDeviceNum"];
        }

        if (array_key_exists("AdEffectiveShowNum",$param) and $param["AdEffectiveShowNum"] !== null) {
            $this->AdEffectiveShowNum = $param["AdEffectiveShowNum"];
        }

        if (array_key_exists("AdEstimatedIncome",$param) and $param["AdEstimatedIncome"] !== null) {
            $this->AdEstimatedIncome = $param["AdEstimatedIncome"];
        }

        if (array_key_exists("DataTime",$param) and $param["DataTime"] !== null) {
            $this->DataTime = $param["DataTime"];
        }

        if (array_key_exists("MNGAvgDuration",$param) and $param["MNGAvgDuration"] !== null) {
            $this->MNGAvgDuration = $param["MNGAvgDuration"];
        }

        if (array_key_exists("MNGOpenNum",$param) and $param["MNGOpenNum"] !== null) {
            $this->MNGOpenNum = $param["MNGOpenNum"];
        }

        if (array_key_exists("MNPAvgDuration",$param) and $param["MNPAvgDuration"] !== null) {
            $this->MNPAvgDuration = $param["MNPAvgDuration"];
        }

        if (array_key_exists("MNPOpenNum",$param) and $param["MNPOpenNum"] !== null) {
            $this->MNPOpenNum = $param["MNPOpenNum"];
        }

        if (array_key_exists("NewDeviceNum",$param) and $param["NewDeviceNum"] !== null) {
            $this->NewDeviceNum = $param["NewDeviceNum"];
        }
    }
}
