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
 * Result of querying custom guardrail hit records.
 *
 * @method integer getTotalCount() Obtain <p>Total number of audit logs that match the time range and filter conditions, counted before pagination. It is no longer limited to a maximum of 1,000 entries. Abnormal log entries may fail to be parsed as Hits.</p>
 * @method void setTotalCount(integer $TotalCount) Set <p>Total number of audit logs that match the time range and filter conditions, counted before pagination. It is no longer limited to a maximum of 1,000 entries. Abnormal log entries may fail to be parsed as Hits.</p>
 * @method array getHits() Obtain <p>Audit records on the current page, in reverse chronological order. Multiple submissions of the same business request generate multiple records, so the number of records cannot be directly treated as the number of business requests.</p>
 * @method void setHits(array $Hits) Set <p>Audit records on the current page, in reverse chronological order. Multiple submissions of the same business request generate multiple records, so the number of records cannot be directly treated as the number of business requests.</p>
 * @method boolean getTruncated() Obtain <p>Compatibility field. The current paginated query returns false. Use Offset, Limit, and TotalCount for pagination. The limit of 1,000 entries applies only to export APIs.</p>
 * @method void setTruncated(boolean $Truncated) Set <p>Compatibility field. The current paginated query returns false. Use Offset, Limit, and TotalCount for pagination. The limit of 1,000 entries applies only to export APIs.</p>
 */
class DescribeAIGWCustomGuardrailHitsResult extends AbstractModel
{
    /**
     * @var integer <p>Total number of audit logs that match the time range and filter conditions, counted before pagination. It is no longer limited to a maximum of 1,000 entries. Abnormal log entries may fail to be parsed as Hits.</p>
     */
    public $TotalCount;

    /**
     * @var array <p>Audit records on the current page, in reverse chronological order. Multiple submissions of the same business request generate multiple records, so the number of records cannot be directly treated as the number of business requests.</p>
     */
    public $Hits;

    /**
     * @var boolean <p>Compatibility field. The current paginated query returns false. Use Offset, Limit, and TotalCount for pagination. The limit of 1,000 entries applies only to export APIs.</p>
     */
    public $Truncated;

    /**
     * @param integer $TotalCount <p>Total number of audit logs that match the time range and filter conditions, counted before pagination. It is no longer limited to a maximum of 1,000 entries. Abnormal log entries may fail to be parsed as Hits.</p>
     * @param array $Hits <p>Audit records on the current page, in reverse chronological order. Multiple submissions of the same business request generate multiple records, so the number of records cannot be directly treated as the number of business requests.</p>
     * @param boolean $Truncated <p>Compatibility field. The current paginated query returns false. Use Offset, Limit, and TotalCount for pagination. The limit of 1,000 entries applies only to export APIs.</p>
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

        if (array_key_exists("Hits",$param) and $param["Hits"] !== null) {
            $this->Hits = [];
            foreach ($param["Hits"] as $key => $value){
                $obj = new CustomGuardrailHit();
                $obj->deserialize($value);
                array_push($this->Hits, $obj);
            }
        }

        if (array_key_exists("Truncated",$param) and $param["Truncated"] !== null) {
            $this->Truncated = $param["Truncated"];
        }
    }
}
