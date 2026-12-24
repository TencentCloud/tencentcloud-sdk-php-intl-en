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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * List of quotas associated with the AI gateway consumer group and alarm statistics for the complete relationship scope.
 *
 * @method integer getTotalCount() Obtain <p>Total number of rules after filtering and before pagination.</p>
 * @method void setTotalCount(integer $TotalCount) Set <p>Total number of rules after filtering and before pagination.</p>
 * @method array getDataList() Obtain <p>Paginated quota details. An empty result is [].</p>
 * @method void setDataList(array $DataList) Set <p>Paginated quota details. An empty result is [].</p>
 * @method AIGWQuotaAlarmStatistics getAlarmStatistics() Obtain <p>Alarm statistics after filtering by relationship scope, QuotaType, and PeriodUnit. This is not affected by AlarmLevels or pagination.</p>
 * @method void setAlarmStatistics(AIGWQuotaAlarmStatistics $AlarmStatistics) Set <p>Alarm statistics after filtering by relationship scope, QuotaType, and PeriodUnit. This is not affected by AlarmLevels or pagination.</p>
 * @method string getOrganizationRevision() Obtain <p>Opaque digest of the current organization directory version. It is for diagnostic purposes only and is not a save parameter or concurrency lock.</p>
 * @method void setOrganizationRevision(string $OrganizationRevision) Set <p>Opaque digest of the current organization directory version. It is for diagnostic purposes only and is not a save parameter or concurrency lock.</p>
 */
class AIGWConsumerGroupAIQuotaListResult extends AbstractModel
{
    /**
     * @var integer <p>Total number of rules after filtering and before pagination.</p>
     */
    public $TotalCount;

    /**
     * @var array <p>Paginated quota details. An empty result is [].</p>
     */
    public $DataList;

    /**
     * @var AIGWQuotaAlarmStatistics <p>Alarm statistics after filtering by relationship scope, QuotaType, and PeriodUnit. This is not affected by AlarmLevels or pagination.</p>
     */
    public $AlarmStatistics;

    /**
     * @var string <p>Opaque digest of the current organization directory version. It is for diagnostic purposes only and is not a save parameter or concurrency lock.</p>
     */
    public $OrganizationRevision;

    /**
     * @param integer $TotalCount <p>Total number of rules after filtering and before pagination.</p>
     * @param array $DataList <p>Paginated quota details. An empty result is [].</p>
     * @param AIGWQuotaAlarmStatistics $AlarmStatistics <p>Alarm statistics after filtering by relationship scope, QuotaType, and PeriodUnit. This is not affected by AlarmLevels or pagination.</p>
     * @param string $OrganizationRevision <p>Opaque digest of the current organization directory version. It is for diagnostic purposes only and is not a save parameter or concurrency lock.</p>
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
        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("DataList",$param) and $param["DataList"] !== null) {
            $this->DataList = [];
            foreach ($param["DataList"] as $key => $value){
                $obj = new AIGWQuotaRelationListItem();
                $obj->deserialize($value);
                array_push($this->DataList, $obj);
            }
        }

        if (array_key_exists("AlarmStatistics",$param) and $param["AlarmStatistics"] !== null) {
            $this->AlarmStatistics = new AIGWQuotaAlarmStatistics();
            $this->AlarmStatistics->deserialize($param["AlarmStatistics"]);
        }

        if (array_key_exists("OrganizationRevision",$param) and $param["OrganizationRevision"] !== null) {
            $this->OrganizationRevision = $param["OrganizationRevision"];
        }
    }
}
