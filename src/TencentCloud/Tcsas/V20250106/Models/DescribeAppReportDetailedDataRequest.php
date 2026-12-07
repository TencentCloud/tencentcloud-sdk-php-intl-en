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
 * DescribeAppReportDetailedData request structure.
 *
 * @method string getApplicationId() Obtain <p>Superapp ID.</p>
 * @method void setApplicationId(string $ApplicationId) Set <p>Superapp ID.</p>
 * @method integer getTimeBegin() Obtain <p>Start date of the data to query.</p><p>Format: YYYYMMDD.</p>
 * @method void setTimeBegin(integer $TimeBegin) Set <p>Start date of the data to query.</p><p>Format: YYYYMMDD.</p>
 * @method integer getTimeEnd() Obtain <p>End date of the data to query.</p><p>Format: YYYYMMDD.</p>
 * @method void setTimeEnd(integer $TimeEnd) Set <p>End date of the data to query.</p><p>Format: YYYYMMDD.</p>
 * @method integer getMNPEngineType() Obtain <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
 * @method void setMNPEngineType(integer $MNPEngineType) Set <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
 * @method integer getDataType() Obtain <p>Data type.</p><p>Valid values:</p><ul><li>1: Production data</li><li>0: Non-production data.</li></ul>
 * @method void setDataType(integer $DataType) Set <p>Data type.</p><p>Valid values:</p><ul><li>1: Production data</li><li>0: Non-production data.</li></ul>
 * @method integer getOffset() Obtain <p>Pagination offset.</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination offset.</p>
 * @method integer getLimit() Obtain <p>Maximum number of entries to return per page.</p>
 * @method void setLimit(integer $Limit) Set <p>Maximum number of entries to return per page.</p>
 * @method string getPlatformId() Obtain <p>Platform ID.</p>
 * @method void setPlatformId(string $PlatformId) Set <p>Platform ID.</p>
 */
class DescribeAppReportDetailedDataRequest extends AbstractModel
{
    /**
     * @var string <p>Superapp ID.</p>
     */
    public $ApplicationId;

    /**
     * @var integer <p>Start date of the data to query.</p><p>Format: YYYYMMDD.</p>
     */
    public $TimeBegin;

    /**
     * @var integer <p>End date of the data to query.</p><p>Format: YYYYMMDD.</p>
     */
    public $TimeEnd;

    /**
     * @var integer <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
     */
    public $MNPEngineType;

    /**
     * @var integer <p>Data type.</p><p>Valid values:</p><ul><li>1: Production data</li><li>0: Non-production data.</li></ul>
     */
    public $DataType;

    /**
     * @var integer <p>Pagination offset.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Maximum number of entries to return per page.</p>
     */
    public $Limit;

    /**
     * @var string <p>Platform ID.</p>
     */
    public $PlatformId;

    /**
     * @param string $ApplicationId <p>Superapp ID.</p>
     * @param integer $TimeBegin <p>Start date of the data to query.</p><p>Format: YYYYMMDD.</p>
     * @param integer $TimeEnd <p>End date of the data to query.</p><p>Format: YYYYMMDD.</p>
     * @param integer $MNPEngineType <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
     * @param integer $DataType <p>Data type.</p><p>Valid values:</p><ul><li>1: Production data</li><li>0: Non-production data.</li></ul>
     * @param integer $Offset <p>Pagination offset.</p>
     * @param integer $Limit <p>Maximum number of entries to return per page.</p>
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
        if (array_key_exists("ApplicationId",$param) and $param["ApplicationId"] !== null) {
            $this->ApplicationId = $param["ApplicationId"];
        }

        if (array_key_exists("TimeBegin",$param) and $param["TimeBegin"] !== null) {
            $this->TimeBegin = $param["TimeBegin"];
        }

        if (array_key_exists("TimeEnd",$param) and $param["TimeEnd"] !== null) {
            $this->TimeEnd = $param["TimeEnd"];
        }

        if (array_key_exists("MNPEngineType",$param) and $param["MNPEngineType"] !== null) {
            $this->MNPEngineType = $param["MNPEngineType"];
        }

        if (array_key_exists("DataType",$param) and $param["DataType"] !== null) {
            $this->DataType = $param["DataType"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("PlatformId",$param) and $param["PlatformId"] !== null) {
            $this->PlatformId = $param["PlatformId"];
        }
    }
}
