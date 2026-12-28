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
 * DescribeClusterDefendQuotaInfo request structure.
 *
 * @method array getAppIDList() Obtain List of AppIDs of the accounts to which the clusters to be protected belong. The maximum number is the number of member accounts accessible to the current account. Duplicate values are automatically deduplicated. The value cannot be 0 and must be within the range of member accounts accessible to the current account. If this parameter is not specified, the member account corresponding to MemberId is used (if MemberId is not specified, the current logged-in account is used). You can obtain this value from the AppID field in the response of DescribeClusterListV2.
 * @method void setAppIDList(array $AppIDList) Set List of AppIDs of the accounts to which the clusters to be protected belong. The maximum number is the number of member accounts accessible to the current account. Duplicate values are automatically deduplicated. The value cannot be 0 and must be within the range of member accounts accessible to the current account. If this parameter is not specified, the member account corresponding to MemberId is used (if MemberId is not specified, the current logged-in account is used). You can obtain this value from the AppID field in the response of DescribeClusterListV2.
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 */
class DescribeClusterDefendQuotaInfoRequest extends AbstractModel
{
    /**
     * @var array List of AppIDs of the accounts to which the clusters to be protected belong. The maximum number is the number of member accounts accessible to the current account. Duplicate values are automatically deduplicated. The value cannot be 0 and must be within the range of member accounts accessible to the current account. If this parameter is not specified, the member account corresponding to MemberId is used (if MemberId is not specified, the current logged-in account is used). You can obtain this value from the AppID field in the response of DescribeClusterListV2.
     */
    public $AppIDList;

    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @param array $AppIDList List of AppIDs of the accounts to which the clusters to be protected belong. The maximum number is the number of member accounts accessible to the current account. Duplicate values are automatically deduplicated. The value cannot be 0 and must be within the range of member accounts accessible to the current account. If this parameter is not specified, the member account corresponding to MemberId is used (if MemberId is not specified, the current logged-in account is used). You can obtain this value from the AppID field in the response of DescribeClusterListV2.
     * @param array $MemberId <p>Member id of the organization account.</p>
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
        if (array_key_exists("AppIDList",$param) and $param["AppIDList"] !== null) {
            $this->AppIDList = $param["AppIDList"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
