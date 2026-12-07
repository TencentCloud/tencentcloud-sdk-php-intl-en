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
 * DescribeAppReportOverviewData request structure.
 *
 * @method integer getDataType() Obtain <p>Data type.</p><p>Valid values:</p><ul><li>1: Production data</li><li>0: Non-production data.</li></ul>
 * @method void setDataType(integer $DataType) Set <p>Data type.</p><p>Valid values:</p><ul><li>1: Production data</li><li>0: Non-production data.</li></ul>
 * @method integer getMNPEngineType() Obtain <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
 * @method void setMNPEngineType(integer $MNPEngineType) Set <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
 * @method array getApplicationIds() Obtain <p>List of superapp IDs. The array can contain only one superapp ID.</p>
 * @method void setApplicationIds(array $ApplicationIds) Set <p>List of superapp IDs. The array can contain only one superapp ID.</p>
 * @method string getPlatformId() Obtain <p>Platform ID.</p>
 * @method void setPlatformId(string $PlatformId) Set <p>Platform ID.</p>
 */
class DescribeAppReportOverviewDataRequest extends AbstractModel
{
    /**
     * @var integer <p>Data type.</p><p>Valid values:</p><ul><li>1: Production data</li><li>0: Non-production data.</li></ul>
     */
    public $DataType;

    /**
     * @var integer <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
     */
    public $MNPEngineType;

    /**
     * @var array <p>List of superapp IDs. The array can contain only one superapp ID.</p>
     */
    public $ApplicationIds;

    /**
     * @var string <p>Platform ID.</p>
     */
    public $PlatformId;

    /**
     * @param integer $DataType <p>Data type.</p><p>Valid values:</p><ul><li>1: Production data</li><li>0: Non-production data.</li></ul>
     * @param integer $MNPEngineType <p>Mini program or mini game type.</p><p>Valid values:</p><ul><li>0: Mini program</li><li>1: Mini game</li><li>100: All.</li></ul>
     * @param array $ApplicationIds <p>List of superapp IDs. The array can contain only one superapp ID.</p>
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
        if (array_key_exists("DataType",$param) and $param["DataType"] !== null) {
            $this->DataType = $param["DataType"];
        }

        if (array_key_exists("MNPEngineType",$param) and $param["MNPEngineType"] !== null) {
            $this->MNPEngineType = $param["MNPEngineType"];
        }

        if (array_key_exists("ApplicationIds",$param) and $param["ApplicationIds"] !== null) {
            $this->ApplicationIds = $param["ApplicationIds"];
        }

        if (array_key_exists("PlatformId",$param) and $param["PlatformId"] !== null) {
            $this->PlatformId = $param["PlatformId"];
        }
    }
}
