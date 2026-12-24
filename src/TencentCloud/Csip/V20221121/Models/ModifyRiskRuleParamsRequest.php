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
 * ModifyRiskRuleParams request structure.
 *
 * @method string getParams() Obtain <p>Custom configuration content.</p>
 * @method void setParams(string $Params) Set <p>Custom configuration content.</p>
 * @method string getRuleID() Obtain <p>Rule ID.</p>
 * @method void setRuleID(string $RuleID) Set <p>Rule ID.</p>
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method array getUserAppIDs() Obtain <p>User AppID.</p>
 * @method void setUserAppIDs(array $UserAppIDs) Set <p>User AppID.</p>
 */
class ModifyRiskRuleParamsRequest extends AbstractModel
{
    /**
     * @var string <p>Custom configuration content.</p>
     */
    public $Params;

    /**
     * @var string <p>Rule ID.</p>
     */
    public $RuleID;

    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var array <p>User AppID.</p>
     */
    public $UserAppIDs;

    /**
     * @param string $Params <p>Custom configuration content.</p>
     * @param string $RuleID <p>Rule ID.</p>
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param array $UserAppIDs <p>User AppID.</p>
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
        if (array_key_exists("Params",$param) and $param["Params"] !== null) {
            $this->Params = $param["Params"];
        }

        if (array_key_exists("RuleID",$param) and $param["RuleID"] !== null) {
            $this->RuleID = $param["RuleID"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("UserAppIDs",$param) and $param["UserAppIDs"] !== null) {
            $this->UserAppIDs = $param["UserAppIDs"];
        }
    }
}
