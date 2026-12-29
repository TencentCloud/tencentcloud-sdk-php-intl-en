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
 * DescribeLocalImageTimedScanTaskPreview request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method Filter getFilter() Obtain <p>Filter.</p>
 * @method void setFilter(Filter $Filter) Set <p>Filter.</p>
 * @method integer getTaskId() Obtain <p>Scheduled task configuration Id.</p>
 * @method void setTaskId(integer $TaskId) Set <p>Scheduled task configuration Id.</p>
 * @method string getTargetType() Obtain <p>Preview type.</p>
 * @method void setTargetType(string $TargetType) Set <p>Preview type.</p>
 */
class DescribeLocalImageTimedScanTaskPreviewRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var Filter <p>Filter.</p>
     */
    public $Filter;

    /**
     * @var integer <p>Scheduled task configuration Id.</p>
     */
    public $TaskId;

    /**
     * @var string <p>Preview type.</p>
     */
    public $TargetType;

    /**
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param Filter $Filter <p>Filter.</p>
     * @param integer $TaskId <p>Scheduled task configuration Id.</p>
     * @param string $TargetType <p>Preview type.</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("Filter",$param) and $param["Filter"] !== null) {
            $this->Filter = new Filter();
            $this->Filter->deserialize($param["Filter"]);
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("TargetType",$param) and $param["TargetType"] !== null) {
            $this->TargetType = $param["TargetType"];
        }
    }
}
