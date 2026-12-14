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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Brief information of the masking policy associated with the tag (MaskPolicy in Items[] returned by ListTags).
 *
 * @method string getPolicyId() Obtain Masking policy ID (used by the frontend to redirect to the masking policy details page).
 * @method void setPolicyId(string $PolicyId) Set Masking policy ID (used by the frontend to redirect to the masking policy details page).
 * @method string getPolicyName() Obtain Masking policy name.
 * @method void setPolicyName(string $PolicyName) Set Masking policy name.
 * @method string getBindTime() Obtain Time when the association was established (a 13-digit timestamp).
 * @method void setBindTime(string $BindTime) Set Time when the association was established (a 13-digit timestamp).
 */
class TagMaskPolicyBrief extends AbstractModel
{
    /**
     * @var string Masking policy ID (used by the frontend to redirect to the masking policy details page).
     */
    public $PolicyId;

    /**
     * @var string Masking policy name.
     */
    public $PolicyName;

    /**
     * @var string Time when the association was established (a 13-digit timestamp).
     */
    public $BindTime;

    /**
     * @param string $PolicyId Masking policy ID (used by the frontend to redirect to the masking policy details page).
     * @param string $PolicyName Masking policy name.
     * @param string $BindTime Time when the association was established (a 13-digit timestamp).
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
        if (array_key_exists("PolicyId",$param) and $param["PolicyId"] !== null) {
            $this->PolicyId = $param["PolicyId"];
        }

        if (array_key_exists("PolicyName",$param) and $param["PolicyName"] !== null) {
            $this->PolicyName = $param["PolicyName"];
        }

        if (array_key_exists("BindTime",$param) and $param["BindTime"] !== null) {
            $this->BindTime = $param["BindTime"];
        }
    }
}
