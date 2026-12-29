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
 * DescribeLocalImageSensitiveFileDetail request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method string getSecretFileAggId() Obtain <p>Sensitive file id.</p>
 * @method void setSecretFileAggId(string $SecretFileAggId) Set <p>Sensitive file id.</p>
 */
class DescribeLocalImageSensitiveFileDetailRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var string <p>Sensitive file id.</p>
     */
    public $SecretFileAggId;

    /**
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param string $SecretFileAggId <p>Sensitive file id.</p>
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

        if (array_key_exists("SecretFileAggId",$param) and $param["SecretFileAggId"] !== null) {
            $this->SecretFileAggId = $param["SecretFileAggId"];
        }
    }
}
