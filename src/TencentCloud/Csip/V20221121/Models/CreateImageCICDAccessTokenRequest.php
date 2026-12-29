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
 * CreateImageCICDAccessToken request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the group account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the group account.</p>
 * @method string getName() Obtain <p>CI/CD name.</p>
 * @method void setName(string $Name) Set <p>CI/CD name.</p>
 * @method integer getPeriod() Obtain <p>Retention period of scan results (30/60/90/120/150/180 days).</p><p>Unit: day.</p>
 * @method void setPeriod(integer $Period) Set <p>Retention period of scan results (30/60/90/120/150/180 days).</p><p>Unit: day.</p>
 */
class CreateImageCICDAccessTokenRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the group account.</p>
     */
    public $MemberId;

    /**
     * @var string <p>CI/CD name.</p>
     */
    public $Name;

    /**
     * @var integer <p>Retention period of scan results (30/60/90/120/150/180 days).</p><p>Unit: day.</p>
     */
    public $Period;

    /**
     * @param array $MemberId <p>Member id of the group account.</p>
     * @param string $Name <p>CI/CD name.</p>
     * @param integer $Period <p>Retention period of scan results (30/60/90/120/150/180 days).</p><p>Unit: day.</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Period",$param) and $param["Period"] !== null) {
            $this->Period = $param["Period"];
        }
    }
}
