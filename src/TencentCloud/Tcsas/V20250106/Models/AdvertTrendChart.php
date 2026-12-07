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
 * Response containing time-series data of ad metrics.
 *
 * @method array getClicksNumber() Obtain <p>Number of ad clicks.</p>
 * @method void setClicksNumber(array $ClicksNumber) Set <p>Number of ad clicks.</p>
 * @method array getECPM() Obtain <p>Effective cost per mille (eCPM), which is the estimated earnings per 1,000 ad impressions.</p>
 * @method void setECPM(array $ECPM) Set <p>Effective cost per mille (eCPM), which is the estimated earnings per 1,000 ad impressions.</p>
 * @method array getEstimatedEarnings() Obtain <p>Estimated earnings.</p>
 * @method void setEstimatedEarnings(array $EstimatedEarnings) Set <p>Estimated earnings.</p>
 * @method array getImpressions() Obtain <p>Number of ad impressions.</p>
 * @method void setImpressions(array $Impressions) Set <p>Number of ad impressions.</p>
 * @method array getRequestsNumber() Obtain <p>Number of ad requests.</p>
 * @method void setRequestsNumber(array $RequestsNumber) Set <p>Number of ad requests.</p>
 */
class AdvertTrendChart extends AbstractModel
{
    /**
     * @var array <p>Number of ad clicks.</p>
     */
    public $ClicksNumber;

    /**
     * @var array <p>Effective cost per mille (eCPM), which is the estimated earnings per 1,000 ad impressions.</p>
     */
    public $ECPM;

    /**
     * @var array <p>Estimated earnings.</p>
     */
    public $EstimatedEarnings;

    /**
     * @var array <p>Number of ad impressions.</p>
     */
    public $Impressions;

    /**
     * @var array <p>Number of ad requests.</p>
     */
    public $RequestsNumber;

    /**
     * @param array $ClicksNumber <p>Number of ad clicks.</p>
     * @param array $ECPM <p>Effective cost per mille (eCPM), which is the estimated earnings per 1,000 ad impressions.</p>
     * @param array $EstimatedEarnings <p>Estimated earnings.</p>
     * @param array $Impressions <p>Number of ad impressions.</p>
     * @param array $RequestsNumber <p>Number of ad requests.</p>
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
        if (array_key_exists("ClicksNumber",$param) and $param["ClicksNumber"] !== null) {
            $this->ClicksNumber = [];
            foreach ($param["ClicksNumber"] as $key => $value){
                $obj = new AnalysisDataData();
                $obj->deserialize($value);
                array_push($this->ClicksNumber, $obj);
            }
        }

        if (array_key_exists("ECPM",$param) and $param["ECPM"] !== null) {
            $this->ECPM = [];
            foreach ($param["ECPM"] as $key => $value){
                $obj = new AnalysisDataData();
                $obj->deserialize($value);
                array_push($this->ECPM, $obj);
            }
        }

        if (array_key_exists("EstimatedEarnings",$param) and $param["EstimatedEarnings"] !== null) {
            $this->EstimatedEarnings = [];
            foreach ($param["EstimatedEarnings"] as $key => $value){
                $obj = new AnalysisDataData();
                $obj->deserialize($value);
                array_push($this->EstimatedEarnings, $obj);
            }
        }

        if (array_key_exists("Impressions",$param) and $param["Impressions"] !== null) {
            $this->Impressions = [];
            foreach ($param["Impressions"] as $key => $value){
                $obj = new AnalysisDataData();
                $obj->deserialize($value);
                array_push($this->Impressions, $obj);
            }
        }

        if (array_key_exists("RequestsNumber",$param) and $param["RequestsNumber"] !== null) {
            $this->RequestsNumber = [];
            foreach ($param["RequestsNumber"] as $key => $value){
                $obj = new AnalysisDataData();
                $obj->deserialize($value);
                array_push($this->RequestsNumber, $obj);
            }
        }
    }
}
