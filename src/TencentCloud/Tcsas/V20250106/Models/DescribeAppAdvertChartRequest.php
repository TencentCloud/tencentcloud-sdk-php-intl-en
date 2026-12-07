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
 * DescribeAppAdvertChart request structure.
 *
 * @method string getTimeBegin() Obtain <p>Start date of the data to query.</p><p>Format: YYYYMMDD.</p>
 * @method void setTimeBegin(string $TimeBegin) Set <p>Start date of the data to query.</p><p>Format: YYYYMMDD.</p>
 * @method string getTimeEnd() Obtain <p>End date of the data to query.</p><p>Format: YYYYMMDD.</p>
 * @method void setTimeEnd(string $TimeEnd) Set <p>End date of the data to query.</p><p>Format: YYYYMMDD.</p>
 * @method string getAdUnitType() Obtain <p>Type of the ad units to query.</p><p>Valid values:</p><ul><li>1: Banner ad</li><li>2: Rewarded ad</li></ul><p>If you pass an empty string, data of all ad unit types is queried by default.</p>
 * @method void setAdUnitType(string $AdUnitType) Set <p>Type of the ad units to query.</p><p>Valid values:</p><ul><li>1: Banner ad</li><li>2: Rewarded ad</li></ul><p>If you pass an empty string, data of all ad unit types is queried by default.</p>
 * @method array getApplicationIds() Obtain <p>Superapp IDs.</p><p>You can specify only one superapp ID per request.</p>
 * @method void setApplicationIds(array $ApplicationIds) Set <p>Superapp IDs.</p><p>You can specify only one superapp ID per request.</p>
 * @method integer getMNPEngineType() Obtain <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
 * @method void setMNPEngineType(integer $MNPEngineType) Set <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
 * @method integer getDataType() Obtain <p>Data type.</p><p>Valid values:</p><ul><li>1: Production data</li><li>0: Non-production data.</li></ul>
 * @method void setDataType(integer $DataType) Set <p>Data type.</p><p>Valid values:</p><ul><li>1: Production data</li><li>0: Non-production data.</li></ul>
 * @method string getPlatformId() Obtain <p>Platform ID.</p>
 * @method void setPlatformId(string $PlatformId) Set <p>Platform ID.</p>
 */
class DescribeAppAdvertChartRequest extends AbstractModel
{
    /**
     * @var string <p>Start date of the data to query.</p><p>Format: YYYYMMDD.</p>
     */
    public $TimeBegin;

    /**
     * @var string <p>End date of the data to query.</p><p>Format: YYYYMMDD.</p>
     */
    public $TimeEnd;

    /**
     * @var string <p>Type of the ad units to query.</p><p>Valid values:</p><ul><li>1: Banner ad</li><li>2: Rewarded ad</li></ul><p>If you pass an empty string, data of all ad unit types is queried by default.</p>
     */
    public $AdUnitType;

    /**
     * @var array <p>Superapp IDs.</p><p>You can specify only one superapp ID per request.</p>
     */
    public $ApplicationIds;

    /**
     * @var integer <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
     */
    public $MNPEngineType;

    /**
     * @var integer <p>Data type.</p><p>Valid values:</p><ul><li>1: Production data</li><li>0: Non-production data.</li></ul>
     */
    public $DataType;

    /**
     * @var string <p>Platform ID.</p>
     */
    public $PlatformId;

    /**
     * @param string $TimeBegin <p>Start date of the data to query.</p><p>Format: YYYYMMDD.</p>
     * @param string $TimeEnd <p>End date of the data to query.</p><p>Format: YYYYMMDD.</p>
     * @param string $AdUnitType <p>Type of the ad units to query.</p><p>Valid values:</p><ul><li>1: Banner ad</li><li>2: Rewarded ad</li></ul><p>If you pass an empty string, data of all ad unit types is queried by default.</p>
     * @param array $ApplicationIds <p>Superapp IDs.</p><p>You can specify only one superapp ID per request.</p>
     * @param integer $MNPEngineType <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
     * @param integer $DataType <p>Data type.</p><p>Valid values:</p><ul><li>1: Production data</li><li>0: Non-production data.</li></ul>
     * @param string $PlatformId <p>Platform ID.</p>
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
        if (array_key_exists("TimeBegin",$param) and $param["TimeBegin"] !== null) {
            $this->TimeBegin = $param["TimeBegin"];
        }

        if (array_key_exists("TimeEnd",$param) and $param["TimeEnd"] !== null) {
            $this->TimeEnd = $param["TimeEnd"];
        }

        if (array_key_exists("AdUnitType",$param) and $param["AdUnitType"] !== null) {
            $this->AdUnitType = $param["AdUnitType"];
        }

        if (array_key_exists("ApplicationIds",$param) and $param["ApplicationIds"] !== null) {
            $this->ApplicationIds = $param["ApplicationIds"];
        }

        if (array_key_exists("MNPEngineType",$param) and $param["MNPEngineType"] !== null) {
            $this->MNPEngineType = $param["MNPEngineType"];
        }

        if (array_key_exists("DataType",$param) and $param["DataType"] !== null) {
            $this->DataType = $param["DataType"];
        }

        if (array_key_exists("PlatformId",$param) and $param["PlatformId"] !== null) {
            $this->PlatformId = $param["PlatformId"];
        }
    }
}
