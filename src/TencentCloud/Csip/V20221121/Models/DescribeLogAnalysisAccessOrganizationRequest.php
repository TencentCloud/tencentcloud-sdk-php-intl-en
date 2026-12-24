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
 * DescribeLogAnalysisAccessOrganization request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method OrganizationLogAccessFilter getFilter() Obtain <p>Filtering and pagination. If not specified, the first 100 entries are returned.</p>
 * @method void setFilter(OrganizationLogAccessFilter $Filter) Set <p>Filtering and pagination. If not specified, the first 100 entries are returned.</p>
 */
class DescribeLogAnalysisAccessOrganizationRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var OrganizationLogAccessFilter <p>Filtering and pagination. If not specified, the first 100 entries are returned.</p>
     */
    public $Filter;

    /**
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param OrganizationLogAccessFilter $Filter <p>Filtering and pagination. If not specified, the first 100 entries are returned.</p>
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
            $this->Filter = new OrganizationLogAccessFilter();
            $this->Filter->deserialize($param["Filter"]);
        }
    }
}
