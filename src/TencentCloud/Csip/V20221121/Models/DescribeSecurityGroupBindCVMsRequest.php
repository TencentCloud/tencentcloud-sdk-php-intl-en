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
 * DescribeSecurityGroupBindCVMs request structure.
 *
 * @method string getSecurityGroupID() Obtain <p>Security group ID<br>Parameter format: In the format of sg-xxxxxxxx<br>Input limit: Cannot be empty and cannot exceed 64 characters<br>Value reference: Obtained from the security group asset list in Asset Center</p>
 * @method void setSecurityGroupID(string $SecurityGroupID) Set <p>Security group ID<br>Parameter format: In the format of sg-xxxxxxxx<br>Input limit: Cannot be empty and cannot exceed 64 characters<br>Value reference: Obtained from the security group asset list in Asset Center</p>
 * @method array getMemberId() Obtain <p>Member id of the group account</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the group account</p>
 */
class DescribeSecurityGroupBindCVMsRequest extends AbstractModel
{
    /**
     * @var string <p>Security group ID<br>Parameter format: In the format of sg-xxxxxxxx<br>Input limit: Cannot be empty and cannot exceed 64 characters<br>Value reference: Obtained from the security group asset list in Asset Center</p>
     */
    public $SecurityGroupID;

    /**
     * @var array <p>Member id of the group account</p>
     */
    public $MemberId;

    /**
     * @param string $SecurityGroupID <p>Security group ID<br>Parameter format: In the format of sg-xxxxxxxx<br>Input limit: Cannot be empty and cannot exceed 64 characters<br>Value reference: Obtained from the security group asset list in Asset Center</p>
     * @param array $MemberId <p>Member id of the group account</p>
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
        if (array_key_exists("SecurityGroupID",$param) and $param["SecurityGroupID"] !== null) {
            $this->SecurityGroupID = $param["SecurityGroupID"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
