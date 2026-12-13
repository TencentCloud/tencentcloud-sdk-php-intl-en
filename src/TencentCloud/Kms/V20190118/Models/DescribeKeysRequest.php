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
namespace TencentCloud\Kms\V20190118\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeKeys request structure.
 *
 * @method array getKeyIds() Obtain <p>List of CMK IDs to query. A maximum of 100 KeyIds are supported for a batch query. You can obtain the IDs by calling the API to query the CMK list or viewing them in the CMK list in the console.</p>
 * @method void setKeyIds(array $KeyIds) Set <p>List of CMK IDs to query. A maximum of 100 KeyIds are supported for a batch query. You can obtain the IDs by calling the API to query the CMK list or viewing them in the CMK list in the console.</p>
 * @method MemberAccount getMemberAccount() Obtain <p>Member account information of the trusted service. This parameter is valid only when the current account is an administrator or delegated administrator.</p>
 * @method void setMemberAccount(MemberAccount $MemberAccount) Set <p>Member account information of the trusted service. This parameter is valid only when the current account is an administrator or delegated administrator.</p>
 */
class DescribeKeysRequest extends AbstractModel
{
    /**
     * @var array <p>List of CMK IDs to query. A maximum of 100 KeyIds are supported for a batch query. You can obtain the IDs by calling the API to query the CMK list or viewing them in the CMK list in the console.</p>
     */
    public $KeyIds;

    /**
     * @var MemberAccount <p>Member account information of the trusted service. This parameter is valid only when the current account is an administrator or delegated administrator.</p>
     */
    public $MemberAccount;

    /**
     * @param array $KeyIds <p>List of CMK IDs to query. A maximum of 100 KeyIds are supported for a batch query. You can obtain the IDs by calling the API to query the CMK list or viewing them in the CMK list in the console.</p>
     * @param MemberAccount $MemberAccount <p>Member account information of the trusted service. This parameter is valid only when the current account is an administrator or delegated administrator.</p>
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
        if (array_key_exists("KeyIds",$param) and $param["KeyIds"] !== null) {
            $this->KeyIds = $param["KeyIds"];
        }

        if (array_key_exists("MemberAccount",$param) and $param["MemberAccount"] !== null) {
            $this->MemberAccount = new MemberAccount();
            $this->MemberAccount->deserialize($param["MemberAccount"]);
        }
    }
}
